<?php

namespace App\Http\Controllers;

use App\Models\categoria_plato;
use App\Models\detalle_orden;
use App\Models\Empresa;
use App\Models\mesa;
use App\Models\orden;
use App\Models\plato;
use App\Services\PedidoService;
use App\Support\Plan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Carta pública que abre el cliente al escanear el QR de su mesa.
 * No requiere login: la mesa se identifica por su token secreto.
 */
class QrPedidoController extends Controller
{
    public function __construct(private PedidoService $pedidos)
    {
    }

    public function carta(string $token)
    {
        $mesa = $this->mesa($token);

        $categorias = categoria_plato::orderBy('IdCategoriaPlatos')->get();
        // Agotados al final de cada categoría
        $platos = plato::orderByDesc('Disponible')->orderBy('NombrePlato')
            ->get(['IdPlato', 'NombrePlato', 'PrecioPlato', 'IdCategoriaPlatos', 'Disponible', 'FotoPlato']);
        $empresa = Empresa::orderBy('IdEmpresa')->first();
        $conFotos = Plan::tiene('fotos_carta');

        return view('qr.carta', compact('mesa', 'categorias', 'platos', 'empresa', 'token', 'conFotos'));
    }

    public function estado(string $token): JsonResponse
    {
        $mesa = $this->mesa($token);

        return response()->json($this->resumen($mesa));
    }

    public function agregar(Request $request, string $token): JsonResponse
    {
        $mesa = $this->mesa($token);

        $datos = $request->validate([
            'items' => 'required|array|min:1|max:30',
            'items.*.IdPlato' => 'required|integer|exists:platos,IdPlato',
            'items.*.Cantidad' => 'required|integer|min:1|max:20',
            'items.*.Nota' => 'nullable|string|max:150',
        ]);

        return $this->ejecutar($mesa, function () use ($mesa, $datos) {
            // Se bloquea la mesa para que dos celulares de la misma mesa
            // no creen dos órdenes a la vez.
            DB::transaction(function () use ($mesa, $datos) {
                mesa::whereKey($mesa->IdMesa)->lockForUpdate()->first();
                $orden = $this->pedidos->ordenAbiertaDeMesa($mesa->IdMesa);

                if ($orden) {
                    $this->pedidos->agregarItems($orden, $datos['items']);
                } else {
                    $this->pedidos->crearOrden($mesa->IdMesa, $datos['items'], 'qr');
                }
            });
        });
    }

    public function cambiarCantidad(Request $request, string $token, int $detalle): JsonResponse
    {
        $mesa = $this->mesa($token);
        $datos = $request->validate(['Cantidad' => 'required|integer|min:1|max:20']);

        return $this->ejecutar($mesa, function () use ($mesa, $detalle, $datos) {
            $this->pedidos->cambiarCantidad($this->detalleDeMesa($mesa, $detalle), (int) $datos['Cantidad']);
        });
    }

    public function quitar(string $token, int $detalle): JsonResponse
    {
        $mesa = $this->mesa($token);

        return $this->ejecutar($mesa, function () use ($mesa, $detalle) {
            $this->pedidos->quitarItem($this->detalleDeMesa($mesa, $detalle));
        });
    }

    // ----------------------------------------------------------------

    private function mesa(string $token): mesa
    {
        abort_unless(strlen($token) === 40 && ctype_alnum($token), 404);

        return mesa::where('QrToken', $token)->firstOrFail();
    }

    /** Solo se pueden tocar platos de la orden abierta de ESTA mesa. */
    private function detalleDeMesa(mesa $mesa, int $idDetalle): detalle_orden
    {
        $orden = $this->pedidos->ordenAbiertaDeMesa($mesa->IdMesa);
        abort_unless($orden, 404);

        return detalle_orden::where('IdDetalleOrdens', $idDetalle)
            ->where('IdOrdens', $orden->IdOrdens)
            ->firstOrFail();
    }

    private function ejecutar(mesa $mesa, callable $accion): JsonResponse
    {
        try {
            $accion();
        } catch (ValidationException $e) {
            return response()->json([
                'message' => collect($e->errors())->flatten()->first(),
                'pedido' => $this->resumen($mesa)['pedido'],
            ], 422);
        }

        return response()->json($this->resumen($mesa));
    }

    private function resumen(mesa $mesa): array
    {
        $orden = $this->pedidos->ordenAbiertaDeMesa($mesa->IdMesa);

        if (!$orden) {
            return ['mesa' => $mesa->IdMesa, 'pedido' => null];
        }

        $detalles = $orden->detalleOrdens()->with('plato:IdPlato,NombrePlato')->orderBy('IdDetalleOrdens')->get();

        return [
            'mesa' => $mesa->IdMesa,
            'pedido' => [
                'id' => $orden->IdOrdens,
                'estado' => $orden->EstadoCocina,
                'total' => round((float) $detalles->sum('CostoTotal'), 2),
                'items' => $detalles->map(fn (detalle_orden $d) => [
                    'id' => $d->IdDetalleOrdens,
                    'plato' => $d->plato->NombrePlato ?? 'Plato',
                    'cantidad' => (int) $d->Cantidad,
                    'subtotal' => round((float) $d->CostoTotal, 2),
                    'nota' => $d->Nota,
                    'estado' => $d->EstadoCocina,
                    'editable' => $d->esEditablePorCliente(),
                ])->values(),
            ],
        ];
    }
}
