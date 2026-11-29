<?php

namespace App\Http\Controllers;

use App\Models\categoria_plato;
use App\Models\detalle_orden;
use App\Models\plato;
use App\Services\FotoPlatoService;
use App\Support\Plan;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PlatoController extends Controller
{
    function __construct(){
        //$this->middleware('auth'); //ya no se le pone esta línea de código prque está en el archivo de rutas web.php

        $this->middleware('permission:ver-plato|crear-plato|editar-plato|borrar-plato', ['only'=>['index']]);
        $this->middleware('permission:crear-plato',['only' => ['create', 'store']]);
        $this->middleware('permission:editar-plato', ['only'=>['edit','update','disponibilidad']]);
        $this->middleware('permission:borrar-plato', ['only'=>['destroy']]);
    }

    public function index()
    {
        $cat_plato = categoria_plato::all();
        $platos = DB::select('select p.IdPlato, p.NombrePlato, p.PrecioPlato, p.IdCategoriaPlatos, p.Disponible, p.FotoPlato,
        cp.IdCategoriaPlatos, cp.NombreCategoriaPlato from platos p
        inner join categoria_platos cp
        on p.IdCategoriaPlatos=cp.IdCategoriaPlatos');

        return view('platos.index', compact('platos', 'cat_plato'));
    }


    public function pdf(){

        $total_platos = detalle_orden::selectRaw('IdPlato, sum(Cantidad) as cant_platos_pedidos')->groupBy('IdPlato')->get();
        $platos = plato::all();
        $pdf = Pdf::loadView('platos.pdf', compact('platos', 'total_platos'))
              ->setPaper('a4', 'portrait');
        //return view('platos.pdf', compact('total_platos', 'platos'));
        return $pdf->stream('reporte-platos-demanda.pdf');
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
    public function store(Request $request, FotoPlatoService $fotos)
    {
        $datos = $request->validate($this->reglas());

        try {
            $plato = new plato();
            $this->asignar($plato, $datos, $request);

            if ($request->hasFile('FotoPlato') && Plan::tiene('fotos_carta')) {
                $plato->FotoPlato = $fotos->guardar($request->file('FotoPlato'));
            }

            $plato->save();
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            report($e);
            return redirect('platos')->with('error', 'No se pudo guardar el plato. Inténtalo nuevamente.');
        }

        return redirect('platos')->with('success', 'Plato guardado!!');
    }

    /**
     * Display the specified resource.
     */
    public function show(plato $plato)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($IdPlato)
    {
        $plato = plato::findOrFail($IdPlato);
        $cat_plato = categoria_plato::all();

        return view('platos.edit', compact('plato', 'cat_plato'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, plato $plato, FotoPlatoService $fotos)
    {
        $datos = $request->validate($this->reglas() + ['QuitarFoto' => 'nullable|boolean']);

        try {
            $this->asignar($plato, $datos, $request);
            $fotoAnterior = $plato->FotoPlato;

            if (Plan::tiene('fotos_carta')) {
                if ($request->hasFile('FotoPlato')) {
                    $plato->FotoPlato = $fotos->guardar($request->file('FotoPlato'));
                } elseif ($request->boolean('QuitarFoto')) {
                    $plato->FotoPlato = null;
                }
            }

            $plato->save();

            if ($fotoAnterior && $fotoAnterior !== $plato->FotoPlato) {
                $fotos->eliminar($fotoAnterior);
            }
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            report($e);
            return redirect('platos')->with('error', 'No se pudo actualizar el plato. Inténtalo nuevamente.');
        }

        return redirect('platos')->with('success', 'Plato actualizado!!');
    }

    /**
     * Marca el plato como agotado / disponible con un clic.
     */
    public function disponibilidad(Request $request, plato $plato)
    {
        $plato->Disponible = !$plato->Disponible;
        $plato->save();

        $mensaje = $plato->NombrePlato . ($plato->Disponible ? ' vuelve a estar disponible.' : ' marcado como AGOTADO.');

        if ($request->expectsJson()) {
            return response()->json(['id' => $plato->IdPlato, 'disponible' => $plato->Disponible, 'message' => $mensaje]);
        }

        return back()->with('success', $mensaje);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(plato $plato, FotoPlatoService $fotos)
    {
        try {
            $foto = $plato->FotoPlato;
            $plato->delete();
            $fotos->eliminar($foto);
        } catch (Exception $e) {
            // Normalmente: el plato ya tiene pedidos registrados.
            report($e);
            return redirect('platos')->with('error', 'No se puede eliminar un plato que ya tiene pedidos. Puedes marcarlo como agotado.');
        }

        return redirect('platos')->with('success', 'Plato eliminado!!');
    }

    private function reglas(): array
    {
        return [
            'NombrePlato' => 'required|string|max:255',
            'PrecioPlato' => 'required|numeric|min:0|max:99999',
            'IdCategoriaPlatos' => 'required|integer|exists:categoria_platos,IdCategoriaPlatos',
            'Disponible' => 'nullable|boolean',
            // máx. 5 MB; luego se reduce a ~100 KB
            'FotoPlato' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:5120',
        ];
    }

    private function asignar(plato $plato, array $datos, Request $request): void
    {
        $plato->NombrePlato = $datos['NombrePlato'];
        $plato->PrecioPlato = $datos['PrecioPlato'];
        $plato->IdCategoriaPlatos = $datos['IdCategoriaPlatos'];
        $plato->Disponible = $request->has('Disponible') ? $request->boolean('Disponible') : ($plato->Disponible ?? true);
    }
}
