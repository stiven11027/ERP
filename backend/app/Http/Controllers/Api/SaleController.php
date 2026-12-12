<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\AccountReceivable;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SalePayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\ReceiptPdfService;

class SaleController extends Controller
{
    public function index(Request $request) { return response()->json(Sale::where('company_id',$request->attributes->get('company_id'))->with('items')->latest('sold_at')->paginate(min($request->integer('per_page',25),100))); }
    public function store(Request $request)
    {
        $companyId = $request->attributes->get('company_id');
        $data = $request->validate(['customer_id'=>['nullable','integer','exists:customers,id'],'payment_method'=>['required','in:cash,card,transfer,credit,mixed'],'payments'=>['required_if:payment_method,mixed','array','min:2'],'payments.*.method'=>['required','in:cash,card,transfer'],'payments.*.amount'=>['required','numeric','gt:0'],'tax'=>['numeric','min:0'],'discount'=>['numeric','min:0'],'items'=>['required','array','min:1'],'items.*.product_id'=>['required','integer','exists:products,id'],'items.*.quantity'=>['required','integer','min:1'],'items.*.unit_price'=>['nullable','numeric','min:0']]);
        if (!empty($data['customer_id'])) abort_unless(Customer::where('company_id', $companyId)->whereKey($data['customer_id'])->exists(), 422, 'El cliente no pertenece a la empresa.');
        $sale = DB::transaction(function () use ($data,$companyId,$request) {
            $subtotal = 0; $items = [];
            foreach ($data['items'] as $line) {
                $product = Product::where('company_id',$companyId)->whereKey($line['product_id'])->lockForUpdate()->firstOrFail();
                abort_if($product->stock < $line['quantity'],422,"Stock insuficiente para {$product->name}.");
                $price = (float) ($line['unit_price'] ?? $product->unit_price); $total = $price * $line['quantity']; $subtotal += $total;
                $items[] = ['product'=>$product,'quantity'=>$line['quantity'],'unit_price'=>$price,'line_total'=>$total];
            }
            $tax = (float) ($data['tax'] ?? 0); $discount = (float) ($data['discount'] ?? 0); $total = $subtotal + $tax - $discount;
            if ($data['payment_method'] === 'mixed') abort_if(abs((float)collect($data['payments'])->sum('amount') - $total) > 0.01,422,'La suma de pagos no coincide con el total.');
            $sale = Sale::create(['company_id'=>$companyId,'customer_id'=>$data['customer_id'] ?? null,'user_id'=>$request->user()->id,'number'=>'NV-'.str_pad((string)(Sale::where('company_id',$companyId)->count()+1),6,'0',STR_PAD_LEFT),'document_type'=>'internal_receipt','legal_status'=>'internal_only','dian_status'=>'not_submitted','status'=>'completed','subtotal'=>$subtotal,'tax'=>$tax,'discount'=>$discount,'total'=>$total,'payment_method'=>$data['payment_method'],'sold_at'=>now()]);
            if ($data['payment_method'] === 'credit') AccountReceivable::create(['company_id'=>$companyId,'customer_id'=>$data['customer_id'] ?? null,'sale_id'=>$sale->id,'amount'=>$total,'due_date'=>now()->addDays(30),'status'=>'open']);
            $payments=$data['payment_method']==='mixed' ? $data['payments'] : [['method'=>$data['payment_method'],'amount'=>$total]]; foreach($payments as $payment) SalePayment::create(['sale_id'=>$sale->id,'method'=>$payment['method'],'amount'=>$payment['amount']]);
            foreach ($items as $item) { $sale->items()->create(['product_id'=>$item['product']->id,'quantity'=>$item['quantity'],'unit_price'=>$item['unit_price'],'line_total'=>$item['line_total']]); $item['product']->decrement('stock',$item['quantity']); \App\Models\InventoryMovement::create(['company_id'=>$companyId,'product_id'=>$item['product']->id,'user_id'=>$request->user()->id,'type'=>'sale','quantity'=>-$item['quantity'],'reference'=>$sale->number]); }
            AuditLog::create(['company_id'=>$companyId,'user_id'=>$request->user()->id,'action'=>'sale.created','auditable_type'=>Sale::class,'auditable_id'=>$sale->id,'metadata'=>['total'=>$total]]);
            return $sale->load('items');
        });
        return response()->json(['data'=>$sale],201);
    }
    public function receipt(Request $request, Sale $sale, ReceiptPdfService $pdf) { abort_unless($sale->company_id === $request->attributes->get('company_id'),404); abort_if($sale->legal_status !== 'internal_only' && !$sale->dian_cufe,422,'El documento electrónico debe descargarse desde el proveedor DIAN.'); return response($pdf->render($sale->load('items')),200,['Content-Type'=>'application/pdf','Content-Disposition'=>'attachment; filename="'.$sale->number.'.pdf"']); }
    public function ticket(Request $request, Sale $sale) { abort_unless($sale->company_id === $request->attributes->get('company_id'),404); $sale->load('items'); $lines=''; foreach($sale->items as $item) $lines.='<tr><td>'.e($item->quantity).' x producto #'.e($item->product_id).'</td><td class="right">$'.number_format((float)$item->line_total,0,',','.').'</td></tr>'; $html='<!doctype html><html lang="es"><head><meta charset="utf-8"><title>'.e($sale->number).'</title><style>@page{size:80mm auto;margin:3mm}body{width:72mm;margin:0;font:12px monospace;color:#000}.center{text-align:center}.right{text-align:right}table{width:100%;border-collapse:collapse}td{padding:2px 0}.total{border-top:1px dashed #000;font-weight:bold;font-size:15px;padding-top:5px}button{width:100%;padding:8px;margin-top:8px}@media print{button{display:none}}</style></head><body><div class="center"><b>NEXO ERP</b><br>COMPROBANTE INTERNO<br>'.e($sale->number).'<br>'.e($sale->sold_at?->format('Y-m-d H:i')).'</div><hr><table>'.$lines.'</table><div class="right total">TOTAL $'.number_format((float)$sale->total,0,',','.').'</div><p class="center">No es factura electrónica DIAN.</p><button onclick="print()">Imprimir</button></body></html>'; return response($html,200,['Content-Type'=>'text/html; charset=UTF-8']); }
}
