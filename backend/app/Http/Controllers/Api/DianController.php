<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Services\DianGateway;
use Illuminate\Http\Request;
use Throwable;

class DianController extends Controller
{
    public function status(DianGateway $gateway) { return response()->json(['data'=>$gateway->status()]); }
    public function submit(Request $request, Sale $sale, DianGateway $gateway) { abort_unless($sale->company_id === $request->attributes->get('company_id'),404); try { return response()->json(['data'=>$gateway->submit($sale->fresh())]); } catch (Throwable $exception) { return response()->json(['message'=>$exception->getMessage()],422); } }
}
