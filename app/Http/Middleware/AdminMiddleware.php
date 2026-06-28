<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Lógica de Protección:
        // 1. Si el usuario NO está logueado (!Auth::check())
        // 2. O SI está logueado pero su rol NO es 'admin'
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            
            // Lo redirigimos al /home (Dashboard) en lugar de la raíz '/'
            // para que entienda que sigue logueado pero sin permiso.
            return redirect('/home')->with('error', '⛔ Acceso denegado: Se requieren permisos de Administrador.');
        }

        // Si es admin, dejamos pasar la petición
        return $next($request);
    }
}
