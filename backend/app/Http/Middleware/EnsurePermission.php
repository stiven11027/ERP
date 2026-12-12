<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $companyId = (int) $request->attributes->get('company_id');
        $allowed = $request->user()?->roles()
            ->where('roles.company_id', $companyId)
            ->whereHas('permissions', fn ($query) => $query->where('permissions.slug', $permission))
            ->exists();
        abort_unless($allowed, 403, 'No tienes el permiso requerido para esta operación.');
        return $next($request);
    }
}
