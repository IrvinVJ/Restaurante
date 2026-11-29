<?php

namespace App\Services;

use App\Models\detalle_orden;
use App\Models\mesa;
use App\Models\orden;
use App\Models\plato;
use App\Models\presupuesto;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Lógica central de pedidos: la usan el mozo (OrdenController),
 * el cliente desde el QR y la pantalla de cocina.
 */
class PedidoService
{
    public const SERIE_TICKET = 'T001';

    /**
     * Crea una orden con su venta y sus platos, y marca la mesa como ocupada.
     *
     * @param  array<int, array{IdPlato:int, Cantidad:int, Nota?:?string}>  $items
     */
    public function crearOrden(int $idMesa, array $items, string $origen = 'mozo', int $estado = orden::ABIERTA): orden
    {
        if (empty($items)) {
            throw ValidationException::withMessages(['items' => 'El pedido no tiene platos.']);
        }

        return DB::transaction(function () use ($idMesa, $items, $origen, $estado) {
            $orden = new orden();
            $orden->IdMesa = $idMesa;
            $orden->IdEstadoOrdens = $estado;
            $orden->Origen = $origen;
            $orden->EstadoCocina = orden::COCINA_PENDIENTE;
            $orden->save();

            $venta = new Venta();
            $venta->IdEstadoVentas = 1;
            $venta->IdOrdens = $orden->IdOrdens;
            $venta->IdTipoDocumento = 1;
            $venta->Serie = self::SERIE_TICKET;
            $venta->Correlativo = $this->siguienteCorrelativo(self::SERIE_TICKET);
            $venta->save();

            DB::table('mesas')->where('IdMesa', $idMesa)->update(['IdEstadoMesas' => mesa::OCUPADA]);

            $this->insertarItems($orden, $items);

            return $orden;
        });
    }

    /** Agrega platos a una orden abierta (siempre permitido, aunque la cocina ya haya empezado). */
    public function agregarItems(orden $orden, array $items): void
    {
        DB::transaction(function () use ($orden, $items) {
            $orden = orden::whereKey($orden->IdOrdens)->lockForUpdate()->firstOrFail();
            $this->asegurarAbierta($orden);
            $this->insertarItems($orden, $items);
            $this->recalcularEstadoCocina($orden);
        });
    }

    /** Solo si el plato sigue "pendiente". */
    public function cambiarCantidad(detalle_orden $detalle, int $cantidad): void
    {
        DB::transaction(function () use ($detalle, $cantidad) {
            $detalle = detalle_orden::whereKey($detalle->IdDetalleOrdens)->lockForUpdate()->firstOrFail();
            $this->asegurarEditable($detalle);

            $detalle->Cantidad = $cantidad;
            $detalle->CostoTotal = $detalle->plato->PrecioPlato * $cantidad;
            $detalle->save();
        });
    }

    /** Solo si el plato sigue "pendiente". Si la orden queda vacía, se anula. */
    public function quitarItem(detalle_orden $detalle): void
    {
        DB::transaction(function () use ($detalle) {
            $detalle = detalle_orden::whereKey($detalle->IdDetalleOrdens)->lockForUpdate()->firstOrFail();
            $this->asegurarEditable($detalle);

            $orden = $detalle->orden;
            $detalle->delete();

            if ($orden->detalleOrdens()->count() === 0) {
                Venta::where('IdOrdens', $orden->IdOrdens)->delete();
                $orden->delete();
                DB::table('mesas')->where('IdMesa', $orden->IdMesa)->update(['IdEstadoMesas' => mesa::LIBRE]);
                return;
            }

            $this->recalcularEstadoCocina($orden);
        });
    }

    /**
     * Acciones de la cocina sobre una orden:
     *  iniciar   -> platos pendientes pasan a "en_proceso"
     *  listo     -> pendientes y en proceso pasan a "listo"
     *  entregado -> todos pasan a "entregado"
     */
    public function accionCocina(orden $orden, string $accion): orden
    {
        $mapa = [
            'iniciar' => [[orden::COCINA_PENDIENTE], orden::COCINA_EN_PROCESO],
            'listo' => [[orden::COCINA_PENDIENTE, orden::COCINA_EN_PROCESO], orden::COCINA_LISTO],
            'entregado' => [[orden::COCINA_PENDIENTE, orden::COCINA_EN_PROCESO, orden::COCINA_LISTO], orden::COCINA_ENTREGADO],
        ];

        if (!isset($mapa[$accion])) {
            throw ValidationException::withMessages(['accion' => 'Acción no válida.']);
        }

        [$desde, $hacia] = $mapa[$accion];

        return DB::transaction(function () use ($orden, $desde, $hacia, $accion) {
            $orden = orden::whereKey($orden->IdOrdens)->lockForUpdate()->firstOrFail();

            detalle_orden::where('IdOrdens', $orden->IdOrdens)
                ->whereIn('EstadoCocina', $desde)
                ->update(['EstadoCocina' => $hacia]);

            if ($accion === 'iniciar' && !$orden->InicioCocinaAt) {
                $orden->InicioCocinaAt = now();
            }
            if ($accion === 'listo') {
                $orden->ListoAt = now();
            }
            $orden->save();

            // Entregado desde cocina = la orden queda Atendida y la mesa libre.
            if ($accion === 'entregado') {
                return $this->cerrarOrden($orden);
            }

            return $this->recalcularEstadoCocina($orden);
        });
    }

    /**
     * Cierra la orden como "Atendida" (IdEstadoOrdens = 2), igual que al
     * guardarla así desde la pantalla de órdenes: descuenta stock según las
     * recetas, la saca de la cocina y deja la mesa libre.
     */
    public function cerrarOrden(orden $orden): orden
    {
        return DB::transaction(function () use ($orden) {
            $orden = orden::whereKey($orden->IdOrdens)->lockForUpdate()->firstOrFail();

            if ((int) $orden->IdEstadoOrdens === orden::ATENDIDA) {
                return $orden;
            }

            $estadoAnterior = (int) $orden->IdEstadoOrdens;
            $detalles = detalle_orden::where('IdOrdens', $orden->IdOrdens)->get();

            $orden->IdEstadoOrdens = orden::ATENDIDA;
            $orden->save();

            $this->ajustarStock($orden, $detalles, $estadoAnterior);
            $this->marcarEntregada($orden);

            DB::table('mesas')->where('IdMesa', $orden->IdMesa)->update(['IdEstadoMesas' => mesa::LIBRE]);

            return $orden;
        });
    }

    /**
     * Ajuste de stock según las recetas (tabla presupuestos).
     * Solo descuenta cuando la orden queda "Atendida". Si ya estaba atendida,
     * descuenta o devuelve solo la diferencia con los platos anteriores.
     */
    public function ajustarStock(orden $orden, $detallesAnteriores, int $estadoAnterior): void
    {
        if ((int) $orden->IdEstadoOrdens !== orden::ATENDIDA) {
            return;
        }

        $recetas = presupuesto::all();

        $calcularConsumo = function ($detalles) use ($recetas) {
            $consumo = [];
            foreach ($detalles as $detalle) {
                foreach ($recetas->where('IdPlato', $detalle->IdPlato) as $r) {
                    $consumo[$r->IdProducto] = ($consumo[$r->IdProducto] ?? 0) + $detalle->Cantidad * $r->Cantidad;
                }
            }
            return $consumo;
        };

        // Si antes no estaba atendida, todavía no se había descontado stock.
        $consumoAnterior = $estadoAnterior === orden::ATENDIDA ? $calcularConsumo($detallesAnteriores) : [];
        $consumoNuevo = $calcularConsumo(detalle_orden::where('IdOrdens', $orden->IdOrdens)->get());

        foreach (array_unique(array_merge(array_keys($consumoAnterior), array_keys($consumoNuevo))) as $idProducto) {
            $diferencia = ($consumoNuevo[$idProducto] ?? 0) - ($consumoAnterior[$idProducto] ?? 0);

            if ($diferencia != 0) {
                // Si aumenta el consumo, descuenta stock. Si disminuye, devuelve la diferencia.
                $producto = Producto::findOrFail($idProducto);
                $producto->Stock -= $diferencia;
                $producto->save();
            }
        }
    }

    /** Al cerrar la orden (Atendida) sale de la pantalla de cocina. */
    public function marcarEntregada(orden $orden): void
    {
        detalle_orden::where('IdOrdens', $orden->IdOrdens)->update(['EstadoCocina' => orden::COCINA_ENTREGADO]);
        $orden->EstadoCocina = orden::COCINA_ENTREGADO;
        $orden->save();
    }

    /** El estado de la orden se deduce del estado de sus platos. */
    public function recalcularEstadoCocina(orden $orden): orden
    {
        $estados = detalle_orden::where('IdOrdens', $orden->IdOrdens)->pluck('EstadoCocina')->unique()->values()->all();

        $orden->EstadoCocina = match (true) {
            empty($estados) => orden::COCINA_PENDIENTE,
            $estados === [orden::COCINA_PENDIENTE] => orden::COCINA_PENDIENTE,
            $estados === [orden::COCINA_ENTREGADO] => orden::COCINA_ENTREGADO,
            !array_intersect($estados, [orden::COCINA_PENDIENTE, orden::COCINA_EN_PROCESO]) => orden::COCINA_LISTO,
            default => orden::COCINA_EN_PROCESO,
        };
        $orden->save();

        return $orden;
    }

    /** Orden abierta de una mesa (la del mozo o la del QR comparten la misma). */
    public function ordenAbiertaDeMesa(int $idMesa): ?orden
    {
        return orden::where('IdMesa', $idMesa)
            ->where('IdEstadoOrdens', orden::ABIERTA)
            ->latest('IdOrdens')
            ->first();
    }

    /** Correlativo de 8 dígitos sin duplicados aunque lleguen dos pedidos a la vez. */
    public function siguienteCorrelativo(string $serie): string
    {
        $ultimo = DB::table('ventas')->where('Serie', $serie)->lockForUpdate()->max(DB::raw('CAST(Correlativo AS UNSIGNED)'));

        return str_pad((string) (((int) $ultimo) + 1), 8, '0', STR_PAD_LEFT);
    }

    private function insertarItems(orden $orden, array $items): void
    {
        $platos = plato::whereIn('IdPlato', array_column($items, 'IdPlato'))->get()->keyBy('IdPlato');

        foreach ($items as $item) {
            $plato = $platos[$item['IdPlato']] ?? null;
            if (!$plato) {
                throw ValidationException::withMessages(['items' => 'Uno de los platos ya no existe.']);
            }
            if (!$plato->Disponible) {
                throw ValidationException::withMessages(['items' => $plato->NombrePlato . ' se acaba de agotar. Quítalo del carrito para continuar.']);
            }

            $detalle = new detalle_orden();
            $detalle->IdOrdens = $orden->IdOrdens;
            $detalle->IdMesa = $orden->IdMesa;
            $detalle->IdPlato = $plato->IdPlato;
            $detalle->Cantidad = (int) $item['Cantidad'];
            $detalle->CostoTotal = $plato->PrecioPlato * (int) $item['Cantidad'];
            $detalle->EstadoCocina = orden::COCINA_PENDIENTE;
            $detalle->Nota = isset($item['Nota']) ? mb_substr(trim((string) $item['Nota']), 0, 150) ?: null : null;
            $detalle->save();
        }
    }

    private function asegurarAbierta(orden $orden): void
    {
        if ((int) $orden->IdEstadoOrdens !== orden::ABIERTA) {
            throw ValidationException::withMessages(['orden' => 'La cuenta de esta mesa ya fue cerrada.']);
        }
    }

    private function asegurarEditable(detalle_orden $detalle): void
    {
        $this->asegurarAbierta($detalle->orden);

        if (!$detalle->esEditablePorCliente()) {
            throw ValidationException::withMessages([
                'item' => 'Este plato ya se está preparando: no se puede cambiar ni quitar. Puedes agregar más platos.',
            ]);
        }
    }
}
