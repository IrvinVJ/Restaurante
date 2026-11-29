<?php

namespace App\Http\Middleware;

use App\Support\Plan;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Uso en rutas: ->middleware('plan:compras')
 * Bloquea el acceso si el plan contratado no incluye el módulo.
 */
class VerificarPlan
{
    public function handle(Request $request, Closure $next, string $modulo): Response
    {
        if (Plan::tiene($modulo)) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 403,
                'message' => 'Tu plan no incluye este módulo.',
            ], 403);
        }

        return response()->view('plan.no-disponible', ['modulo' => $modulo], 403);
    }
}
