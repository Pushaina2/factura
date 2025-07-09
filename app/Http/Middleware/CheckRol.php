<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRol
{
    /**
     * Maneja la solicitud entrante.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  mixed  ...$roles  Uno o más roles permitidos.
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = auth()->user();

        // Verifica que el usuario esté autenticado y que su rol esté en la lista de roles permitidos
        if (!$user || !in_array($user->rol, $roles)) {
            abort(403, 'Acceso denegado. No tienes permiso para acceder a esta sección.');
        }

        return $next($request);
    }
}
