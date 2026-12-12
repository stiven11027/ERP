<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ObservabilityMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $requestId = (string) Str::uuid(); $started = hrtime(true); $response = $next($request); $durationMs = round((hrtime(true) - $started) / 1_000_000, 2); $bucket = intdiv($response->getStatusCode(), 100).'xx';
        Cache::add('metrics:http_requests_total', 0, now()->addDays(2)); Cache::increment('metrics:http_requests_total'); Cache::add("metrics:http_requests_$bucket", 0, now()->addDays(2)); Cache::increment("metrics:http_requests_$bucket");
        Log::info('http.request', ['request_id'=>$requestId,'method'=>$request->method(),'path'=>$request->path(),'status'=>$response->getStatusCode(),'duration_ms'=>$durationMs,'user_id'=>$request->user()?->id,'company_id'=>$request->attributes->get('company_id')]);
        if ($request->user() && $request->attributes->get('company_id') && in_array($request->method(), ['POST','PUT','PATCH','DELETE'], true)) {
            AuditLog::create(['company_id'=>$request->attributes->get('company_id'),'user_id'=>$request->user()->id,'action'=>$request->method().' '.$request->path(),'ip_address'=>$request->ip(),'metadata'=>['status'=>$response->getStatusCode(),'request_id'=>$requestId]]);
        }
        $response->headers->set('X-Request-Id', $requestId);
        return $response;
    }
}
