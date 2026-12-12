<?php

namespace App\Services;

use App\Models\Sale;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class DianGateway
{
    public function status(): array
    {
        return ['configured'=>(bool) config('services.dian.endpoint') && (bool) config('services.dian.api_key'), 'enabled'=>(bool) config('services.dian.enabled'), 'legal_notice'=>'Los comprobantes internos no son facturas electrónicas DIAN.'];
    }

    public function submit(Sale $sale): array
    {
        if ($sale->document_type !== 'invoice') throw new RuntimeException('La venta es un comprobante interno y no puede enviarse a la DIAN.');
        if (! config('services.dian.enabled') || ! config('services.dian.endpoint') || ! config('services.dian.api_key')) throw new RuntimeException('La integración DIAN no está configurada ni habilitada.');
        $response = Http::timeout(15)->withToken(config('services.dian.api_key'))->post(config('services.dian.endpoint'), ['sale_id'=>$sale->id,'company_id'=>$sale->company_id,'number'=>$sale->number,'total'=>$sale->total]);
        if ($response->failed()) throw new RuntimeException('El proveedor DIAN configurado rechazó la solicitud.');
        $payload=$response->json(); $sale->update(['dian_status'=>$payload['status'] ?? 'submitted','dian_cufe'=>$payload['cufe'] ?? null,'legal_status'=>'submitted']); return ['status'=>$sale->dian_status,'cufe'=>$sale->dian_cufe];
    }
}
