<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // <-- Asegúrate de importar Auth

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Verifica si el usuario está logueado Y si su rol es 'admin'
        if (Auth::check() && Auth::user()->role == 'admin') {
            // 2. Si es admin, déjalo pasar a la siguiente petición
            return $next($request);
        }

        // 3. Si NO es admin, redirígelo a la lista de proyectos ('dashboard')
        //    con un mensaje de error.
        return redirect()->route('dashboard')->with('error', 'No tienes permisos de administrador.');
    }
}