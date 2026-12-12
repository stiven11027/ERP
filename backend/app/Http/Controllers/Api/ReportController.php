<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\CashTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
class ReportController extends Controller
{
    public function __invoke(Request $request){$companyId=$request->attributes->get('company_id');$from=$request->date('from')?->startOfDay()??now()->startOfMonth();$to=$request->date('to')?->endOfDay()??now()->endOfDay();$sales=Sale::where('company_id',$companyId)->whereBetween('sold_at',[$from,$to]);return response()->json(['data'=>['period'=>['from'=>$from,'to'=>$to],'sales_total'=>(float)(clone $sales)->sum('total'),'sales_count'=>(clone $sales)->count(),'average_ticket'=>(float)(clone $sales)->avg('total'),'low_stock_products'=>Product::where('company_id',$companyId)->whereColumn('stock','<=','min_stock')->count()]]);}
    public function csv(Request $request)
    {
        $companyId=$request->attributes->get('company_id'); $from=$request->date('from')?->startOfDay()??now()->startOfMonth(); $to=$request->date('to')?->endOfDay()??now()->endOfDay(); $sales=Sale::where('company_id',$companyId)->whereBetween('sold_at',[$from,$to])->orderBy('sold_at')->cursor();
        return response()->streamDownload(function () use ($sales) { $handle=fopen('php://output','w'); fprintf($handle,"\xEF\xBB\xBF"); fputcsv($handle,['Número','Fecha','Subtotal','Impuestos','Descuento','Total','Método de pago']); foreach($sales as $sale) fputcsv($handle,[$sale->number,$sale->sold_at->toIso8601String(),$sale->subtotal,$sale->tax,$sale->discount,$sale->total,$sale->payment_method]); fclose($handle); }, 'nexo-reporte-ventas.csv', ['Content-Type'=>'text/csv; charset=UTF-8']);
    }
    public function inventoryCsv(Request $request)
    {
        $products=Product::where('company_id',$request->attributes->get('company_id'))->orderBy('name')->cursor(); return response()->streamDownload(function()use($products){$handle=fopen('php://output','w');fprintf($handle,"\xEF\xBB\xBF");fputcsv($handle,['Producto','SKU','Precio','Costo','Stock','Mínimo','Valor']);foreach($products as $product)fputcsv($handle,[$product->name,$product->sku,$product->unit_price,$product->cost_price,$product->stock,$product->min_stock,$product->stock*$product->cost_price]);fclose($handle);},'nexo-inventario.csv',['Content-Type'=>'text/csv; charset=UTF-8']);
    }
    public function financeCsv(Request $request)
    {
        $transactions=CashTransaction::where('company_id',$request->attributes->get('company_id'))->latest('transaction_date')->cursor(); return response()->streamDownload(function()use($transactions){$handle=fopen('php://output','w');fprintf($handle,"\xEF\xBB\xBF");fputcsv($handle,['Fecha','Tipo','Categoría','Descripción','Monto']);foreach($transactions as $transaction)fputcsv($handle,[$transaction->transaction_date,$transaction->type,$transaction->category,$transaction->description,$transaction->amount]);fclose($handle);},'nexo-finanzas.csv',['Content-Type'=>'text/csv; charset=UTF-8']);
    }
    public function topProducts(Request $request)
    {
        $companyId=$request->attributes->get('company_id');$rows=DB::table('sale_items')->join('sales','sales.id','=','sale_items.sale_id')->join('products','products.id','=','sale_items.product_id')->where('sales.company_id',$companyId)->select('products.id','products.name','products.sku',DB::raw('SUM(sale_items.quantity) as units'),DB::raw('SUM(sale_items.line_total) as revenue'))->groupBy('products.id','products.name','products.sku')->orderByDesc('units')->limit(10)->get();return response()->json(['data'=>$rows]);
    }
    public function topCustomers(Request $request)
    {
        $companyId=$request->attributes->get('company_id');$rows=DB::table('sales')->leftJoin('customers','customers.id','=','sales.customer_id')->where('sales.company_id',$companyId)->select('customers.id','customers.name',DB::raw('COUNT(sales.id) as purchases'),DB::raw('SUM(sales.total) as total'))->groupBy('customers.id','customers.name')->orderByDesc('total')->limit(10)->get();return response()->json(['data'=>$rows]);
    }
}
