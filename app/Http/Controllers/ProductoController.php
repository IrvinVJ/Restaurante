<?php

namespace App\Http\Controllers;

use App\Models\DetalleIngreso;
use App\Models\Ingreso;
use App\Models\Producto;
use App\Models\UnidadMedida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

use function Laravel\Prompts\select;

class ProductoController extends Controller
{
    function __construct()
    {
        //$this->middleware('auth'); //ya no se le pone esta línea de código prque está en el archivo de rutas web.php

        $this->middleware('permission:ver-producto|crear-producto|editar-producto|borrar-producto', ['only' => ['index']]);
        $this->middleware('permission:crear-producto', ['only' => ['create', 'store']]);
        $this->middleware('permission:editar-producto', ['only' => ['edit', 'update']]);
        $this->middleware('permission:borrar-producto', ['only' => ['destroy']]);
    }

    public function index()
    {
        //$productos = Producto::all();
        $um = UnidadMedida::all();
        $productos = DB::select('select p.IdProducto, p.NombreProducto, p.Stock, p.IdUnidadMedida, p.PrecioProducto, u.IdUnidadMedida, u.DescripcionUM from productos p
        inner join unidad_medidas u
        on p.IdUnidadMedida=u.IdUnidadMedida');
        return view('productos.index', compact('productos', 'um'));
    }



    public function pdf()
    {
        // Traemos los productos con su unidad de medida mediante Eloquent
        $productos = Producto::with('unidadMedida')->get();

        $total = DetalleIngreso::sum('CostoTotal');

        $ingresos = Ingreso::all();
        $total_ing = DetalleIngreso::selectRaw('IdIngreso, sum(CostoTotal) as total')->groupBy('IdIngreso')->get();

        $pdf = Pdf::loadView('productos.pdf', compact('productos', 'total'));

        return $pdf->stream('Reporte_Inventario_' . date('Y-m-d') . '.pdf');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('productos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        request()->validate([
            'NombreProducto' => 'required',
            'Stock' => 'required',
            'IdUnidadMedida' => 'required'
        ]);
        try {
            DB::beginTransaction();
            $producto = new Producto();
            $producto->NombreProducto = $request->NombreProducto;
            $producto->Stock = $request->Stock;
            $producto->PrecioProducto = $request->PrecioProducto;
            $producto->IdUnidadMedida = $request->IdUnidadMedida;
            $producto->save();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }
        return redirect('productos')->with('datos', 'Registro guardado satisfactoriamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($IdProducto)
    {

        $producto = Producto::all();
        $producto = Producto::find($IdProducto);
        $um = UnidadMedida::all();
        return view('productos.edit', compact('producto', 'um'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {

        request()->validate([
            'NombreProducto' => 'required',
            'Stock' => 'required',
            'IdUnidadMedida' => 'required'
        ]);
        try {
            DB::beginTransaction();
            $producto->NombreProducto = $request->NombreProducto;
            $producto->Stock = $request->Stock;
            $producto->PrecioProducto = $request->PrecioProducto;
            $producto->IdUnidadMedida = $request->IdUnidadMedida;
            $producto->save();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }
        return redirect('productos')->with('datos', 'Producto actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        try {
            DB::beginTransaction();
            $producto->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
        }
        return redirect('productos')->with('datos', 'Producto eliminado correctamente!!');
    }
}
