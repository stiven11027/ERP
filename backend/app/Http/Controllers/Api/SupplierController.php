<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request) { return response()->json(Supplier::where('company_id',$request->attributes->get('company_id'))->where('active',true)->latest()->paginate(min($request->integer('per_page',25),100))); }
    public function store(Request $request) { $companyId=$request->attributes->get('company_id'); $data=$request->validate(['tax_id'=>['required','string','max:40'],'name'=>['required','string','max:180'],'email'=>['nullable','email'],'phone'=>['nullable','string','max:40'],'address'=>['nullable','string','max:240']]); abort_if(Supplier::where('company_id',$companyId)->where('tax_id',$data['tax_id'])->exists(),422,'El NIT ya existe.'); return response()->json(['data'=>Supplier::create([...$data,'company_id'=>$companyId])],201); }
    public function show(Request $request,Supplier $supplier){abort_unless($supplier->company_id===$request->attributes->get('company_id'),404);return response()->json(['data'=>$supplier]);}
    public function update(Request $request,Supplier $supplier){abort_unless($supplier->company_id===$request->attributes->get('company_id'),404);$data=$request->validate(['name'=>['sometimes','string','max:180'],'email'=>['nullable','email'],'phone'=>['nullable','string','max:40'],'address'=>['nullable','string','max:240'],'active'=>['sometimes','boolean']]);$supplier->update($data);return response()->json(['data'=>$supplier->fresh()]);}
    public function destroy(Request $request,Supplier $supplier){abort_unless($supplier->company_id===$request->attributes->get('company_id'),404);$supplier->delete();return response()->noContent();}
}
