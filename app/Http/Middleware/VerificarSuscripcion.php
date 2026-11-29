<?php

namespace App\Http\Middleware;

use App\Support\Plan;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Bloquea el sistema cuando la suscripción venció (fecha + días de gracia).
 * Se aplica a las rutas internas; login y logout siguen funcionando.
 */
class VerificarSuscripcion
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Plan::vencido()) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 402,
                'message' => 'La suscripción está vencida.',
            ], 402);
        }

        return response()->view('plan.vencido', [], 402);
    }
}
