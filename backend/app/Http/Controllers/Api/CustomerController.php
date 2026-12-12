<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Sale;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request) { return response()->json(Customer::where('company_id', $request->attributes->get('company_id'))->where('active', true)->latest()->paginate(min($request->integer('per_page', 25), 100))); }
    public function store(Request $request) { $companyId = $request->attributes->get('company_id'); $data = $request->validate(['type' => ['required','in:NIT,CC,CE'], 'identification' => ['required','string','max:40'], 'name' => ['required','string','max:180'], 'email' => ['nullable','email'], 'phone' => ['nullable','string','max:40'], 'address' => ['nullable','string','max:240']]); abort_if(Customer::where('company_id',$companyId)->where('identification',$data['identification'])->exists(),422,'La identificación ya existe.'); return response()->json(['data' => Customer::create([...$data,'company_id'=>$companyId])],201); }
    public function show(Request $request, Customer $customer) { abort_unless($customer->company_id === $request->attributes->get('company_id'), 404); return response()->json(['data'=>$customer]); }
    public function update(Request $request, Customer $customer) { abort_unless($customer->company_id === $request->attributes->get('company_id'),404); $data=$request->validate(['name'=>['sometimes','string','max:180'],'email'=>['nullable','email'],'phone'=>['nullable','string','max:40'],'address'=>['nullable','string','max:240'],'active'=>['sometimes','boolean']]); $customer->update($data); return response()->json(['data'=>$customer->fresh()]); }
    public function destroy(Request $request, Customer $customer) { abort_unless($customer->company_id === $request->attributes->get('company_id'),404); $customer->delete(); return response()->noContent(); }
    public function history(Request $request, Customer $customer) { abort_unless($customer->company_id === $request->attributes->get('company_id'),404); return response()->json(['data'=>Sale::where('company_id',$customer->company_id)->where('customer_id',$customer->id)->latest('sold_at')->paginate(min($request->integer('per_page',25),100))]); }
    public function segment(Request $request, Customer $customer) { abort_unless($customer->company_id === $request->attributes->get('company_id'),404); $data=$request->validate(['segment'=>['required','string','max:60']]); $customer->update($data); return response()->json(['data'=>$customer->fresh()]); }
    public function loyalty(Request $request, Customer $customer) { abort_unless($customer->company_id === $request->attributes->get('company_id'),404); $data=$request->validate(['points'=>['required','integer','not_in:0']]); $new=(int)$customer->loyalty_points+(int)$data['points']; abort_if($new<0,422,'Los puntos no pueden ser negativos.'); $customer->update(['loyalty_points'=>$new]); return response()->json(['data'=>$customer->fresh()]); }
}
