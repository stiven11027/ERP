<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\CashTransaction;
use App\Models\AccountReceivable;
use App\Models\AccountPayable;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function index(Request $request) { $q=CashTransaction::where('company_id',$request->attributes->get('company_id'))->latest('transaction_date'); return response()->json(['data'=>$q->paginate(min($request->integer('per_page',25),100)),'summary'=>['income'=>(float)(clone $q)->where('type','income')->sum('amount'),'expense'=>(float)(clone $q)->where('type','expense')->sum('amount')]]); }
    public function store(Request $request) { $data=$request->validate(['type'=>['required','in:income,expense'],'category'=>['required','string','max:80'],'description'=>['required','string','max:240'],'amount'=>['required','numeric','gt:0'],'transaction_date'=>['required','date'],'bank_account_id'=>['nullable','exists:bank_accounts,id']]); $companyId=$request->attributes->get('company_id'); return response()->json(['data'=>CashTransaction::create([...$data,'company_id'=>$companyId,'user_id'=>$request->user()->id])],201); }
    public function receivables(Request $request) { return response()->json(['data'=>AccountReceivable::where('company_id',$request->attributes->get('company_id'))->latest()->paginate(min($request->integer('per_page',25),100))]); }
    public function payReceivable(Request $request, AccountReceivable $receivable) { abort_unless($receivable->company_id===$request->attributes->get('company_id'),404); $data=$request->validate(['amount'=>['required','numeric','gt:0']]); $balance=(float)$receivable->amount-(float)$receivable->paid_amount; abort_if($data['amount']>$balance,422,'El pago supera el saldo pendiente.'); $receivable->paid_amount+=(float)$data['amount']; $receivable->status=(float)$receivable->paid_amount >= (float)$receivable->amount ? 'paid' : 'partial'; $receivable->save(); return response()->json(['data'=>$receivable]); }
    public function payables(Request $request) { return response()->json(['data'=>AccountPayable::where('company_id',$request->attributes->get('company_id'))->latest()->paginate(min($request->integer('per_page',25),100))]); }
    public function payPayable(Request $request, AccountPayable $payable) { abort_unless($payable->company_id===$request->attributes->get('company_id'),404); $data=$request->validate(['amount'=>['required','numeric','gt:0']]); $balance=(float)$payable->amount-(float)$payable->paid_amount; abort_if($data['amount']>$balance,422,'El pago supera el saldo pendiente.'); $payable->paid_amount+=(float)$data['amount']; $payable->status=(float)$payable->paid_amount >= (float)$payable->amount ? 'paid' : 'partial'; $payable->save(); return response()->json(['data'=>$payable]); }
}
