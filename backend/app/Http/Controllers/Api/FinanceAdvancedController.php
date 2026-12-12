<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\BankTransaction;
use App\Models\Budget;
use App\Models\CashTransaction;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinanceAdvancedController extends Controller
{
    public function accounts(Request $request) { return response()->json(['data'=>BankAccount::where('company_id',$request->attributes->get('company_id'))->latest()->get()]); }
    public function storeAccount(Request $request) { $companyId=$request->attributes->get('company_id'); $data=$request->validate(['name'=>['required','string','max:120'],'bank'=>['nullable','string','max:120'],'account_number'=>['nullable','string','max:60'],'opening_balance'=>['numeric'],'active'=>['boolean']]); return response()->json(['data'=>BankAccount::create([...$data,'company_id'=>$companyId])],201); }
    public function budgets(Request $request) { return response()->json(['data'=>Budget::where('company_id',$request->attributes->get('company_id'))->latest()->paginate(min($request->integer('per_page',25),100))]); }
    public function storeBudget(Request $request) { $data=$request->validate(['name'=>['required','string','max:140'],'category'=>['required','string','max:100'],'amount'=>['required','numeric','gt:0'],'period_start'=>['required','date'],'period_end'=>['required','date','after_or_equal:period_start'],'status'=>['in:active,closed']]); return response()->json(['data'=>Budget::create([...$data,'company_id'=>$request->attributes->get('company_id')])],201); }
    public function bankTransactions(Request $request) { return response()->json(['data'=>BankTransaction::where('company_id',$request->attributes->get('company_id'))->latest('transaction_date')->paginate(min($request->integer('per_page',25),100))]); }
    public function storeBankTransaction(Request $request) { $companyId=$request->attributes->get('company_id'); $data=$request->validate(['bank_account_id'=>['required','exists:bank_accounts,id'],'transaction_date'=>['required','date'],'description'=>['required','string','max:240'],'amount'=>['required','numeric'],'external_reference'=>['nullable','string','max:120']]); abort_unless(BankAccount::where('company_id',$companyId)->whereKey($data['bank_account_id'])->exists(),422,'La cuenta no pertenece a la empresa.'); return response()->json(['data'=>BankTransaction::create([...$data,'company_id'=>$companyId])],201); }
    public function reconcile(Request $request, BankTransaction $transaction) { abort_unless($transaction->company_id===$request->attributes->get('company_id'),404); $transaction->update(['reconciled'=>true]); return response()->json(['data'=>$transaction->fresh()]); }
    public function profitAndLoss(Request $request) { $companyId=$request->attributes->get('company_id'); $from=$request->date('from')?->startOfDay()??now()->startOfMonth(); $to=$request->date('to')?->endOfDay()??now()->endOfDay(); $sales=Sale::where('company_id',$companyId)->whereBetween('sold_at',[$from,$to]); $cash=CashTransaction::where('company_id',$companyId)->whereBetween('transaction_date',[$from->toDateString(),$to->toDateString()]); $salesTotal=(float)$sales->sum('total'); $cogs=(float)DB::table('sale_items')->join('sales','sales.id','=','sale_items.sale_id')->join('products','products.id','=','sale_items.product_id')->where('sales.company_id',$companyId)->whereBetween('sales.sold_at',[$from,$to])->selectRaw('COALESCE(SUM(sale_items.quantity * products.cost_price),0) as cogs')->value('cogs'); $otherIncome=(float)(clone $cash)->where('type','income')->sum('amount'); $expenses=(float)(clone $cash)->where('type','expense')->sum('amount'); $grossProfit=$salesTotal-$cogs; return response()->json(['data'=>['period'=>['from'=>$from,'to'=>$to],'sales'=>$salesTotal,'cost_of_goods_sold'=>$cogs,'other_income'=>$otherIncome,'expenses'=>$expenses,'gross_profit'=>$grossProfit,'net_income'=>$grossProfit+$otherIncome-$expenses]]); }
}
