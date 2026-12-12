<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\AccountReceivable;
use App\Models\AccountPayable;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $companyId = $request->attributes->get('company_id');
        $month = Sale::where('company_id', $companyId)->whereBetween('sold_at', [now()->startOfMonth(), now()->endOfMonth()]);
        $monthExpression = DB::connection()->getDriverName() === 'pgsql' ? "to_char(sold_at, 'YYYY-MM')" : "strftime('%Y-%m', sold_at)";
        return response()->json(['data' => [
            'sales_total' => (float) (clone $month)->sum('total'),
            'sales_count' => (clone $month)->count(),
            'customers_active' => Customer::where('company_id', $companyId)->where('active', true)->count(),
            'inventory_value' => (float) Product::where('company_id', $companyId)->where('active', true)->selectRaw('COALESCE(SUM(stock * cost_price), 0) as value')->value('value'),
            'low_stock' => Product::where('company_id', $companyId)->where('active', true)->whereColumn('stock', '<=', 'min_stock')->count(),
            'accounts_receivable' => (float) AccountReceivable::where('company_id', $companyId)->whereIn('status', ['open','partial'])->sum(DB::raw('amount - paid_amount')),
            'accounts_payable' => (float) AccountPayable::where('company_id', $companyId)->whereIn('status', ['open','partial'])->sum(DB::raw('amount - paid_amount')),
            'recent_movements' => InventoryMovement::where('company_id', $companyId)->latest()->limit(5)->get(),
            'sales_by_month' => Sale::where('company_id', $companyId)->where('sold_at', '>=', now()->subMonths(11)->startOfMonth())->selectRaw("{$monthExpression} as month, SUM(total) as total")->groupBy('month')->orderBy('month')->get(),
        ]]);
    }
}
