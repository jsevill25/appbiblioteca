<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class Admin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }
        // If a non-admin reaches a route protected by this middleware,
        // avoid redirecting to '/home' which can cause redirect loops
        // if the middleware is accidentally applied to the home route.
        if ($request->route()?->named('home') || $request->is('home')) {
            abort(403, 'Acceso denegado. Permisos de administrador requeridos.');
        }
        return redirect('/')->with('error', 'Acceso denegado. Permisos de administrador requeridos.');
    }
}
