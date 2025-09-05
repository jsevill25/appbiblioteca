<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (! $user || ($user->role ?? '') !== 'admin') {
            // Si la petición es AJAX/JSON, devolvemos JSON; si no, mostramos 403 simple.
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized. Admins only.'], 403);
            }
            abort(403, 'Acceso denegado. Solo administradores.');
        }

        return $next($request);
    }
}
