<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\CashTransaction;
use Illuminate\Support\Facades\Http;

class BusinessAssistant
{
    public function answer(int $companyId, string $question): array
    {
        $lowStock = Product::where('company_id', $companyId)->whereColumn('stock', '<=', 'min_stock')->get(['name','stock','min_stock'])->toArray();
        $sales = (float) Sale::where('company_id', $companyId)->whereMonth('sold_at', now()->month)->whereYear('sold_at', now()->year)->sum('total');
        $previousSales = (float) Sale::where('company_id', $companyId)->whereBetween('sold_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])->sum('total');
        $expenses = (float) CashTransaction::where('company_id', $companyId)->where('type','expense')->whereBetween('transaction_date',[now()->startOfMonth()->toDateString(),now()->endOfMonth()->toDateString()])->sum('amount');
        $lowRotation = Product::where('company_id',$companyId)->where('active',true)->orderByDesc('stock')->limit(5)->get(['name','stock'])->toArray();
        $trend = $previousSales > 0 ? round((($sales-$previousSales)/$previousSales)*100,1) : null;
        $anomalies = $trend !== null && $trend < -30 ? ['Las ventas cayeron más de 30% frente al mes anterior.'] : [];
        $context = ['sales_this_month'=>$sales,'sales_previous_month'=>$previousSales,'sales_change_percent'=>$trend,'expenses_this_month'=>$expenses,'low_stock'=>$lowStock,'anomalies'=>$anomalies,'low_rotation_candidates'=>$lowRotation];
        $endpoint = config('services.ai.endpoint'); $apiKey = config('services.ai.api_key');
        if ($endpoint && $apiKey) {
            $response = Http::timeout(8)->withToken($apiKey)->post($endpoint, ['model'=>config('services.ai.model'),'messages'=>[['role'=>'system','content'=>'Responde en español. Solo usa el contexto autorizado de la empresa y no inventes cifras.'],['role'=>'user','content'=>$question],['role'=>'system','content'=>'Contexto autorizado: '.json_encode($context, JSON_UNESCAPED_UNICODE)]]]);
            if ($response->successful()) return ['answer'=>$response->json('choices.0.message.content') ?? 'No se recibió una respuesta utilizable.','source'=>'configured_provider','sales_this_month'=>$sales,'low_stock'=>$lowStock];
        }
        $answer=$anomalies ? $anomalies[0] : ($lowStock ? 'Hay productos con stock bajo que requieren reposición.' : 'No se detectan alertas críticas con los datos actuales.');
        return ['answer'=>$answer,'source'=>'safe_fallback','sales_this_month'=>$sales,'sales_previous_month'=>$previousSales,'sales_change_percent'=>$trend,'expenses_this_month'=>$expenses,'low_stock'=>$lowStock,'anomalies'=>$anomalies,'low_rotation_candidates'=>$lowRotation,'suggestions'=>$lowStock?['Revisar compras de los productos con stock bajo.','Configurar una alerta de reposición.']:['Mantener el seguimiento de ventas y margen.']];
    }
}
