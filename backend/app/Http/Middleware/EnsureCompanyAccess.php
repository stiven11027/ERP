<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCompanyAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $companyId = (int) ($request->header('X-Company-Id') ?: $user?->companies()->value('companies.id'));
        abort_unless($user && $companyId && $user->companies()->whereKey($companyId)->exists(), 403, 'No tienes acceso a esta empresa.');
        $request->attributes->set('company_id', $companyId);
        return $next($request);
    }
}
