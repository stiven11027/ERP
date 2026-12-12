<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use Illuminate\Http\Request;
class OpportunityController extends Controller
{
    public function index(Request $request){return response()->json(Opportunity::where('company_id',$request->attributes->get('company_id'))->latest()->paginate(min($request->integer('per_page',25),100)));}
    public function store(Request $request){$companyId=$request->attributes->get('company_id');$data=$request->validate(['customer_id'=>['nullable','exists:customers,id'],'title'=>['required','string','max:180'],'stage'=>['required','in:lead,qualified,proposal,won,lost'],'value'=>['numeric','min:0'],'probability'=>['integer','min:0','max:100'],'expected_close_at'=>['nullable','date'],'notes'=>['nullable','string']]);if(!empty($data['customer_id']))abort_unless(\App\Models\Customer::where('company_id',$companyId)->whereKey($data['customer_id'])->exists(),422,'El cliente no pertenece a la empresa.');return response()->json(['data'=>Opportunity::create([...$data,'company_id'=>$companyId])],201);}
    public function update(Request $request,Opportunity $opportunity){abort_unless($opportunity->company_id===$request->attributes->get('company_id'),404);$data=$request->validate(['stage'=>['sometimes','in:lead,qualified,proposal,won,lost'],'value'=>['sometimes','numeric','min:0'],'probability'=>['sometimes','integer','min:0','max:100'],'expected_close_at'=>['nullable','date'],'notes'=>['nullable','string']]);$opportunity->update($data);return response()->json(['data'=>$opportunity->fresh()]);}
}
