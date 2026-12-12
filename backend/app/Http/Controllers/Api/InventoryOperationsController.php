<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\BranchProductStock;
use App\Models\InventoryTransfer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class InventoryOperationsController extends Controller
{
    public function transfers(Request $request) { return response()->json(['data'=>InventoryTransfer::where('company_id',$request->attributes->get('company_id'))->with('items')->latest()->paginate(min($request->integer('per_page',25),100))]); }
    public function storeTransfer(Request $request) { $companyId=$request->attributes->get('company_id'); $data=$request->validate(['from_branch_id'=>['required','exists:branches,id','different:to_branch_id'],'to_branch_id'=>['required','exists:branches,id'],'notes'=>['nullable','string','max:500'],'items'=>['required','array','min:1'],'items.*.product_id'=>['required','exists:products,id'],'items.*.quantity'=>['required','integer','min:1']]); abort_unless(Branch::where('company_id',$companyId)->whereKey($data['from_branch_id'])->exists() && Branch::where('company_id',$companyId)->whereKey($data['to_branch_id'])->exists(),422,'Las sucursales no pertenecen a la empresa.'); $transfer=DB::transaction(function() use($data,$companyId,$request){ $transfer=InventoryTransfer::create(['company_id'=>$companyId,'from_branch_id'=>$data['from_branch_id'],'to_branch_id'=>$data['to_branch_id'],'user_id'=>$request->user()->id,'notes'=>$data['notes']??null]); foreach($data['items'] as $item){$product=Product::where('company_id',$companyId)->whereKey($item['product_id'])->lockForUpdate()->firstOrFail(); $source=BranchProductStock::firstOrCreate(['company_id'=>$companyId,'branch_id'=>$data['from_branch_id'],'product_id'=>$product->id],['quantity'=>$product->stock]); $destination=BranchProductStock::firstOrCreate(['company_id'=>$companyId,'branch_id'=>$data['to_branch_id'],'product_id'=>$product->id],['quantity'=>0]); abort_if($source->quantity < $item['quantity'],422,'Stock insuficiente en la sucursal origen.'); $source->decrement('quantity',$item['quantity']); $destination->increment('quantity',$item['quantity']); $transfer->items()->create(['product_id'=>$product->id,'quantity'=>$item['quantity']]);} return $transfer->load('items'); }); return response()->json(['data'=>$transfer],201); }
}
