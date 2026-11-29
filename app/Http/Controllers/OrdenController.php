<?php

namespace App\Http\Controllers;

use App\Models\detalle_orden;
use App\Models\estado_orden;
use App\Models\mesa;
use App\Models\orden;
use App\Models\plato;
use App\Services\PedidoService;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrdenController extends Controller
{
    function __construct()
    {
        //$this->middleware('auth'); //ya no se le pone esta línea de código prque está en el archivo de rutas web.php

        $this->middleware('permission:ver-pedido|crear-pedido|editar-pedido|borrar-pedido', ['only' => ['index']]);
        $this->middleware('permission:crear-pedido', ['only' => ['create', 'store']]);
        $this->middleware('permission:editar-pedido', ['only' => ['edit', 'update']]);
        $this->middleware('permission:borrar-pedido', ['only' => ['destroy']]);
    }

    public function index()
    {
        $detalle_ordens = DB::select('select o.IdOrdens, o.IdMesa, o.IdEstadoOrdens, o.created_at,
        eo.IdEstadoOrdens, eo.DescripcionEstadoOrdens,
        m.IdMesa, m.IdEstadoMesas,
        em.IdEstadoMesas, em.DescripcionEstadoMesas,
        p.IdPlato, p.NombrePlato, p.PrecioPlato, p.IdCategoriaPlatos,
        cp.IdCategoriaPlatos, cp.NombreCategoriaPlato,
        deo.IdDetalleOrdens, deo.Cantidad, deo.IdOrdens, deo.IdPlato, deo.IdMesa, deo.CostoTotal
        from detalle_ordens deo
        inner join ordens o
        on deo.IdOrdens = o.IdOrdens
        inner join estado_ordens eo
        on o.IdEstadoOrdens=eo.IdEstadoOrdens
        inner join mesas m
        on o.IdMesa = m.IdMesa
        inner join estado_mesas em
        on m.IdEstadoMesas = em.IdEstadoMesas
        inner join platos p
        on deo.IdPlato = p.IdPlato
        inner join categoria_platos cp
        on p.IdCategoriaPlatos = cp.IdCategoriaPlatos');
        //dd($detalle_ordens);
        $ordens = orden::all();
        $est_o = estado_orden::all();
        $platos = plato::all();
        $mesas = mesa::all();

        // Filtrar las órdenes con IdEstadoOrdens == 2
        $ordens_atendidas = DB::select('
            select o.IdOrdens, o.IdMesa, o.IdEstadoOrdens, o.created_at,
               eo.DescripcionEstadoOrdens,
               m.IdMesa, m.IdEstadoMesas,
               em.DescripcionEstadoMesas,
               SUM(deo.Cantidad) as TotalCantidad,
               SUM(deo.CostoTotal) as TotalCosto
        from detalle_ordens deo
        inner join ordens o on deo.IdOrdens = o.IdOrdens
        inner join estado_ordens eo on o.IdEstadoOrdens = eo.IdEstadoOrdens
        inner join mesas m on o.IdMesa = m.IdMesa
        inner join estado_mesas em on m.IdEstadoMesas = em.IdEstadoMesas
        where o.IdEstadoOrdens = 2
        group by o.IdOrdens, o.IdMesa, o.IdEstadoOrdens, o.created_at,
                 eo.DescripcionEstadoOrdens, m.IdMesa, m.IdEstadoMesas, em.DescripcionEstadoMesas
        ');
        //dd($ordens_atendidas);

        return view('ordens.index', compact('detalle_ordens', 'ordens', 'est_o', 'platos', 'mesas', 'ordens_atendidas'));
    }


    public function pdf()
    {

        $orden_fecha = orden::selectRaw('date(created_at) as fechas, count(IdOrdens) as cantidad')->groupBy('fechas')->get();


        $pdf = Pdf::loadView('ordens.pdf', compact('orden_fecha'))
            ->setPaper('a4', 'portrait');
        //return view('ordens.pdf', compact('orden_fecha'));
        return $pdf->stream('reporte-atenciones-diarias.pdf');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, PedidoService $pedidos)
    {
        $request->validate([
            'IdMesa' => 'required|integer|exists:mesas,IdMesa',
            'IdEstadoOrdens' => 'required|integer|exists:estado_ordens,IdEstadoOrdens',
            'plato' => 'required|array|min:1|max:60',
            'plato.*' => 'required|string|max:50',
        ]);

        // Cada elemento llega como "cantidad idPlato idMesa"
        $items = [];
        foreach ($request->plato as $linea) {
            $partes = explode(' ', trim($linea));
            $cantidad = (int) ($partes[0] ?? 0);
            $idPlato = (int) ($partes[1] ?? 0);
            if ($cantidad < 1 || $cantidad > 100 || $idPlato < 1) {
                return back()->withInput()->with('error', 'Hay un plato con datos inválidos en el pedido.');
            }
            $items[] = ['IdPlato' => $idPlato, 'Cantidad' => $cantidad];
        }

        try {
            $pedidos->crearOrden((int) $request->IdMesa, $items, 'mozo', (int) $request->IdEstadoOrdens);
        } catch (ValidationException $e) {
            return back()->withInput()->with('error', collect($e->errors())->flatten()->first());
        } catch (Exception $e) {
            report($e);
            return back()->withInput()->with('error', 'No se pudo registrar la orden. Inténtalo nuevamente.');
        }

        return redirect('ordens')->with('success', 'Nueva Orden Creada!');
    }

    /**
     * Display the specified resource.
     */
    public function show($IdOrdens)
    {
        $detalle_o = DB::select('select o.IdOrdens, o.IdMesa, o.IdEstadoOrdens, o.created_at,
        eo.IdEstadoOrdens, eo.DescripcionEstadoOrdens,
        m.IdMesa, m.IdEstadoMesas,
        em.IdEstadoMesas, em.DescripcionEstadoMesas,
        p.IdPlato, p.NombrePlato, p.PrecioPlato, p.IdCategoriaPlatos,
        cp.IdCategoriaPlatos, cp.NombreCategoriaPlato,
        deo.IdDetalleOrdens, deo.Cantidad, deo.IdOrdens, deo.IdPlato, deo.IdMesa, deo.CostoTotal
        from detalle_ordens deo
        inner join ordens o
        on deo.IdOrdens = o.IdOrdens
        inner join estado_ordens eo
        on o.IdEstadoOrdens=eo.IdEstadoOrdens
        inner join mesas m
        on o.IdMesa = m.IdMesa
        inner join estado_mesas em
        on m.IdEstadoMesas = em.IdEstadoMesas
        inner join platos p
        on deo.IdPlato = p.IdPlato
        inner join categoria_platos cp
        on p.IdCategoriaPlatos = cp.IdCategoriaPlatos
        where deo.IdOrdens = ?', [(int) $IdOrdens]);

        $total = detalle_orden::where('IdOrdens', $IdOrdens)->sum('CostoTotal');

        return view('ordens.detalles', compact('detalle_o', 'total'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($IdOrdens)
    {
        $ordens = orden::findOrFail($IdOrdens);

        $est_ordens = estado_orden::all();

        $platos = plato::all();

        $detalle_o = detalle_orden::with('plato')
            ->where('IdOrdens', $IdOrdens)
            ->get();

        $mesa = DB::table('ordens as o')
            ->join('mesas as m', 'o.IdMesa', '=', 'm.IdMesa')
            ->where('o.IdOrdens', $IdOrdens)
            ->select('o.IdOrdens', 'o.IdMesa')
            ->get();

        $total = $detalle_o->sum('CostoTotal');

        // Chef / Asistente de Cocina ven los platos en solo lectura.
        $puedeEditarDetalle = auth()->user()->can('editar-detalle-pedido');

        return view('ordens.edit', compact(
            'puedeEditarDetalle',
            'ordens',
            'est_ordens',
            'mesa',
            'platos',
            'detalle_o',
            'total'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, orden $orden, PedidoService $pedidos)
    {
        // Solo quien tiene "editar-detalle-pedido" (Mesero / Gerente) puede tocar los platos.
        // Chef y Asistente de Cocina solo pueden cambiar el estado de la orden.
        $puedeEditarDetalle = $request->user()->can('editar-detalle-pedido');

        $reglas = ['IdEstadoOrdens' => 'required|exists:estado_ordens,IdEstadoOrdens'];
        if ($puedeEditarDetalle) {
            $reglas += [
                'detalles' => 'required|array|min:1',
                'detalles.*.IdDetalleOrdens' => 'nullable|integer',
                'detalles.*.IdPlato' => 'required|exists:platos,IdPlato',
                'detalles.*.Cantidad' => 'required|numeric|min:0.01',
            ];
        }
        $request->validate($reglas);

        try {
            DB::beginTransaction();

            // Guardamos los detalles anteriores para comparar el consumo.
            $detallesAnteriores = detalle_orden::where('IdOrdens', $orden->IdOrdens)->get();
            $estadoAnterior = (int) $orden->IdEstadoOrdens;

            // Actualizamos el estado de la orden.
            $orden->IdEstadoOrdens = $request->IdEstadoOrdens;
            $orden->save();

            if ($puedeEditarDetalle) {
                $idsDetallesRecibidos = [];

                foreach ($request->detalles as $item) {
                    $platoSeleccionado = plato::findOrFail($item['IdPlato']);

                    if (!empty($item['IdDetalleOrdens'])) {
                        // Si viene un ID, actualizamos el detalle existente.
                        $detalle = detalle_orden::where('IdDetalleOrdens', $item['IdDetalleOrdens'])
                            ->where('IdOrdens', $orden->IdOrdens)
                            ->firstOrFail();
                    } else {
                        // Si no viene un ID, creamos un nuevo detalle.
                        $detalle = new detalle_orden();
                        $detalle->IdOrdens = $orden->IdOrdens;
                        $detalle->IdMesa = $orden->IdMesa;
                    }

                    $detalle->IdPlato = $platoSeleccionado->IdPlato;
                    $detalle->Cantidad = $item['Cantidad'];
                    $detalle->CostoTotal = $platoSeleccionado->PrecioPlato * $item['Cantidad'];
                    $detalle->save();

                    $idsDetallesRecibidos[] = $detalle->IdDetalleOrdens;
                }

                // Eliminamos los detalles que fueron retirados de la tabla.
                detalle_orden::where('IdOrdens', $orden->IdOrdens)
                    ->whereNotIn('IdDetalleOrdens', $idsDetallesRecibidos)
                    ->delete();
            }

            // Ajuste de stock (solo cuando el estado final es 2 = Atendida).
            $pedidos->ajustarStock($orden, $detallesAnteriores, $estadoAnterior);

            // Pantalla de cocina: al cerrar la orden sale de la cocina;
            // si sigue abierta, los platos nuevos que agregó el mozo quedan pendientes.
            if ((int) $orden->IdEstadoOrdens === orden::ATENDIDA) {
                $pedidos->marcarEntregada($orden);
            } else {
                $pedidos->recalcularEstadoCocina($orden);
            }

            // La mesa pasa a libre, conservando tu comportamiento actual.
            DB::table('mesas')
                ->where('IdMesa', $orden->IdMesa)
                ->update(['IdEstadoMesas' => 1]);

            DB::commit();

            return redirect('ordens')->with('success', 'Orden actualizada correctamente!');
        } catch (Exception $e) {
            DB::rollBack();
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Error al actualizar la orden. Inténtalo nuevamente.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(orden $orden)
    {
        try {
            DB::beginTransaction();
            $orden->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
        }
        return redirect('ordens')->with('success', 'Orden eliminada!');
    }
}
