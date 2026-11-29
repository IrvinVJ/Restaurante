<?php

namespace App\Http\Controllers;

use App\Models\DetalleIngreso;
use App\Models\Ingreso;
use App\Models\Producto;
use App\Models\UnidadMedida;
use Barryvdh\DomPDF\Facade\Pdf;
use Countable;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IngresoController extends Controller
{
    function __construct()
    {
        //$this->middleware('auth'); //ya no se le pone esta línea de código prque está en el archivo de rutas web.php

        $this->middleware('permission:ver-ingreso|crear-ingreso|editar-ingreso|borrar-ingreso', ['only' => ['index']]);
        $this->middleware('permission:crear-ingreso', ['only' => ['create', 'store']]);
        $this->middleware('permission:editar-ingreso', ['only' => ['edit', 'update']]);
        $this->middleware('permission:borrar-ingreso', ['only' => ['destroy']]);
    }

    public function index()
    {
        $detalle_ingresos = DB::select('select p.IdProducto, p.NombreProducto, p.Stock, p.IdUnidadMedida, u.IdUnidadMedida, u.DescripcionUM,
        i.IdIngreso, i.created_at,
        di.IdDetalleIngreso, di.IdIngreso, di.IdProducto, di.Cantidad, di.CostoUnitario, di.CostoTotal
        from detalle_ingresos di
        inner join productos p
        on di.IdProducto = p.IdProducto
        inner join unidad_medidas u
        on p.IdUnidadMedida=u.IdUnidadMedida
        inner join ingresos i
        on di.idIngreso=i.IdIngreso');
        $ingresos = Ingreso::all();
        $product = DB::select('select p.IdProducto, p.NombreProducto, p.Stock, p.PrecioProducto, u.DescripcionUM
    from productos p
    inner join unidad_medidas u
    on p.IdUnidadMedida = u.IdUnidadMedida');
        return view('ingresos.index', compact('detalle_ingresos', 'ingresos', 'product'));
    }


    public function pdf()
    {
        $detalle_i = DB::select('select p.IdProducto, p.NombreProducto, p.Stock, p.IdUnidadMedida, u.IdUnidadMedida, u.DescripcionUM,
        i.IdIngreso, i.created_at,
        di.IdDetalleIngreso, di.IdIngreso, di.IdProducto, di.Cantidad, di.CostoUnitario, di.CostoTotal
        from detalle_ingresos di
        inner join productos p
        on di.IdProducto = p.IdProducto
        inner join unidad_medidas u
        on p.IdUnidadMedida=u.IdUnidadMedida
        inner join ingresos i
        on di.idIngreso=i.IdIngreso
        order by i.created_at');
        $ingresos = Ingreso::all();
        $total = DetalleIngreso::sum('CostoTotal');

        $total_ing = DetalleIngreso::selectRaw('IdIngreso, sum(CostoTotal) as total')->groupBy('IdIngreso')->get();


        $pdf = Pdf::loadView('ingresos.pdf', compact('ingresos', 'detalle_i', 'total', 'total_ing'))->setPaper('a4', 'portrait');
        //return view('ingresos.pdf', compact('ingresos', 'detalle_i', 'total', 'total_ing'));
        return $pdf->stream('reporte-compras.pdf');
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            DB::beginTransaction();
            $ingreso = Ingreso::all();
            $product = Producto::all();
            $um = UnidadMedida::all();
            return view('ingresos.create', compact('ingreso', 'producto', 'um'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // dd($request->all());
            DB::beginTransaction();
            //Insertando en la tabla ingreso
            $ingreso = new Ingreso();
            $ingreso->save();

            // Aqui comienza la instrucción para ingresar a productos
            $array = array();
            $array = $request->producto;
            //dd($request);
            //print_r($array);
            $max = count($array); //Obteniendo el tamaño del arreglo
            //dd($max);

            for ($i = 0; $i < $max; $i++) {
                $prod = explode(" ", $array[$i]); //Para borrar el espacio
                //Insertando en la tabla detalle_ingresos
                $detalle = new DetalleIngreso();
                $detalle->IdIngreso = $ingreso->IdIngreso;
                $detalle->IdProducto = $prod[0];
                $detalle->Cantidad = $prod[1];
                //Actualizando stock en la tabla Productos
                $product = Producto::find((int)$prod[0]);
                $product->Stock = $product->Stock + $prod[1];
                // Actualizando el PrecioProducto con el valor de CostoUnitario
                $product->PrecioProducto = $prod[2]; // Asigna el CostoUnitario al PrecioProducto
                $product->save();
                //Continuamos guardando los demás datos en la tabla Detalle_Ingresos
                $detalle->CostoUnitario = $prod[2];
                // El cálculo de costo total
                $detalle->CostoTotal = $prod[2] * $prod[1];
                //Esta linea es para calcular trayendo el precio del producto de la tabla productos
                //$detalle -> CostoTotal = Producto::find($prod[0])->PrecioProducto * $prod[1];
                $detalle->save();
            }
            DB::commit();
        } catch (Exception $e) {
            //dd($e);
            DB::rollBack();
        }
        return redirect('ingresos')->with('datos', 'Ingreso guardado!!');
    }

    /**
     * Display the specified resource.
     */
    public function show($IdIngreso)
    {
        $detalle_i = DB::select('select p.IdProducto, p.NombreProducto, p.Stock, p.IdUnidadMedida, u.IdUnidadMedida, u.DescripcionUM,
        i.IdIngreso, i.created_at,
        di.IdDetalleIngreso, di.IdIngreso, di.IdProducto, di.Cantidad, di.CostoUnitario, di.CostoTotal
        from detalle_ingresos di
        inner join productos p
        on di.IdProducto = p.IdProducto
        inner join unidad_medidas u
        on p.IdUnidadMedida=u.IdUnidadMedida
        inner join ingresos i
        on di.idIngreso=i.IdIngreso
        where di.IdIngreso = ?', [(int) $IdIngreso]);

        $total = DetalleIngreso::where('IdIngreso', $IdIngreso)->sum('CostoTotal');

        return view('ingresos.detalles', compact('detalle_i', 'total'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($IdIngreso)
    {
        $ingresos = Ingreso::findOrFail($IdIngreso);

        // Obtenemos los detalles asociados a este ingreso específico para mostrarlos en la vista de edición
        $detalle_i = DB::select('select di.IdDetalleIngreso, di.IdIngreso, p.IdProducto, p.NombreProducto, di.Cantidad, di.CostoUnitario, di.CostoTotal
    from detalle_ingresos di
    inner join productos p on di.IdProducto = p.IdProducto
    where di.IdIngreso = ?', [$IdIngreso]);

        return view('ingresos.edit', compact('ingresos', 'detalle_i'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ingreso $ingreso)
    {
        try {
            DB::beginTransaction();

            // Validamos los datos recibidos del formulario
            $request->validate([
                'created_at' => 'required|date',
                'detalle_id' => 'required|array',
                'cantidad'   => 'required|array',
                'costo_unitario' => 'required|array'
            ]);

            // 1. Actualizamos la fecha del ingreso
            $ingreso->created_at = $request->created_at;
            $ingreso->save();

            // 2. Leemos los arreglos enviados desde la vista
            $detalleIds = $request->input('detalle_id');
            $cantidades = $request->input('cantidad');
            $costos     = $request->input('costo_unitario');

            foreach ($detalleIds as $index => $detalleId) {
                $nuevaCantidad = $cantidades[$index];
                $nuevoCosto    = $costos[$index];
                $nuevoSubtotal = $nuevaCantidad * $nuevoCosto;

                // Buscamos el detalle del ingreso actual
                $detalle = DetalleIngreso::where('IdDetalleIngreso', $detalleId)
                    ->where('IdIngreso', $ingreso->IdIngreso)
                    ->first();

                if ($detalle) {
                    // Obtenemos el producto asociado para ajustar su stock
                    $producto = Producto::find($detalle->IdProducto);

                    if ($producto) {
                        // Calculamos la diferencia entre la nueva cantidad y la anterior
                        $cantidadAnterior = $detalle->Cantidad;
                        $diferenciaStock  = $nuevaCantidad - $cantidadAnterior;
                        $stockResultante  = $producto->Stock + $diferenciaStock;

                        // VALIDACIÓN: Si el stock resultante es menor a 0, detenemos todo y lanzamos error
                        if ($stockResultante < 0) {
                            throw new \Exception("No se puede actualizar. El stock del producto '{$producto->NombreProducto}' quedaría en negativo ({$stockResultante}). Verifique la cantidad.");
                        }

                        // Actualizamos el stock del producto con la diferencia
                        $producto->Stock = $producto->Stock + $diferenciaStock;
                        $producto->save();
                    }

                    // Actualizamos los valores en el detalle del ingreso
                    $detalle->Cantidad      = $nuevaCantidad;
                    $detalle->CostoUnitario = $nuevoCosto;
                    $detalle->CostoTotal    = $nuevoSubtotal;
                    $detalle->save();
                }
            }

            DB::commit();
            return redirect('ingresos')->with('datos', '¡Ingreso y stock actualizados correctamente!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Ocurrió un error al actualizar el ingreso y el stock. Inténtalo nuevamente.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($IdIngreso)
    {
        try {
            DB::beginTransaction();

            // 1. Buscamos el ingreso principal
            $ingreso = Ingreso::findOrFail($IdIngreso);

            // 2. Obtenemos todos los detalles (productos) asociados a este ingreso
            $detalles = DetalleIngreso::where('IdIngreso', $IdIngreso)->get();

            // 3. Revertimos el stock de cada producto antes de eliminar los detalles
            foreach ($detalles as $detalle) {
                $producto = Producto::find($detalle->IdProducto);

                if ($producto) {
                    // Restamos del stock actual la cantidad que se había registrado en este ingreso
                    $stockResultante = $producto->Stock - $detalle->Cantidad;

                    // Validación opcional: Evitar que el stock quede en negativo al eliminar un ingreso antiguo
                    if ($stockResultante < 0) {
                        throw new \Exception("No se puede eliminar el ingreso. El stock del producto '{$producto->NombreProducto}' quedaría en negativo ({$stockResultante}).");
                    }

                    $producto->Stock = $stockResultante;
                    $producto->save();
                }
            }

            // 4. Eliminamos los detalles del ingreso
            DetalleIngreso::where('IdIngreso', $IdIngreso)->delete();

            // 5. Eliminamos la cabecera del ingreso
            $ingreso->delete();

            DB::commit();

            return redirect('ingresos')->with('datos', '¡El ingreso y el stock fueron eliminados correctamente!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors($e->getMessage());
        }
    }
}
