<?php

namespace App\Http\Controllers;

use App\Models\detalle_orden;
use App\Models\orden;
use App\Services\PedidoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Pantalla de cocina (Chef / Asistente de Cocina).
 * Muestra las órdenes abiertas por orden de llegada y permite cambiar su estado.
 */
class CocinaController extends Controller
{
    public function __construct(private PedidoService $pedidos)
    {
        $this->middleware('permission:ver-cocina');
    }

    public function index()
    {
        return view('cocina.index');
    }

    public function pedidos(): JsonResponse
    {
        $ordenes = orden::where('IdEstadoOrdens', orden::ABIERTA)
            ->where('EstadoCocina', '!=', orden::COCINA_ENTREGADO)
            ->with(['detalleOrdens' => fn ($q) => $q->orderBy('IdDetalleOrdens'), 'detalleOrdens.plato:IdPlato,NombrePlato'])
            ->orderBy('created_at')
            ->orderBy('IdOrdens')
            ->limit(100)
            ->get();

        return response()->json([
            'ahora' => now()->toIso8601String(),
            'ordenes' => $ordenes->map(fn (orden $o) => [
                'id' => $o->IdOrdens,
                'mesa' => $o->IdMesa,
                'origen' => $o->Origen,
                'estado' => $o->EstadoCocina,
                'creado' => $o->created_at?->toIso8601String(),
                'inicio' => $o->InicioCocinaAt?->toIso8601String(),
                'items' => $o->detalleOrdens->map(fn (detalle_orden $d) => [
                    'id' => $d->IdDetalleOrdens,
                    'plato' => $d->plato->NombrePlato ?? 'Plato',
                    'cantidad' => (int) $d->Cantidad,
                    'nota' => $d->Nota,
                    'estado' => $d->EstadoCocina,
                    'creado' => $d->created_at?->toIso8601String(),
                ])->values(),
            ])->values(),
        ]);
    }

    public function accion(Request $request, orden $orden): JsonResponse
    {
        $datos = $request->validate(['accion' => 'required|in:iniciar,listo,entregado']);

        abort_unless((int) $orden->IdEstadoOrdens === orden::ABIERTA, 422, 'La orden ya fue cerrada.');

        $orden = $this->pedidos->accionCocina($orden, $datos['accion']);

        return response()->json(['id' => $orden->IdOrdens, 'estado' => $orden->EstadoCocina]);
    }
}
