<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class EmpresaController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:ver-empresa|crear-empresa|editar-empresa|borrar-empresa', ['only' => ['index', 'show']]);
        $this->middleware('permission:crear-empresa', ['only' => ['create', 'store']]);
        $this->middleware('permission:editar-empresa', ['only' => ['edit', 'update']]);
        $this->middleware('permission:borrar-empresa', ['only' => ['destroy']]);
    }

    // Listar empresas
    public function index()
    {
        $empresas = Empresa::orderBy('IdEmpresa', 'desc')->get();

        return view('empresas.index', compact('empresas'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        return view('empresas.create');
    }

    // Guardar empresa
    public function store(Request $request)
    {
        try {
            $request->validate([
                'NombreEmpresa' => 'required|string|max:255',
                'RucEmpresa' => 'nullable|string|size:11|unique:empresas,RucEmpresa',
                'DireccionEmpresa' => 'nullable|string|max:255',
                'DistritoEmpresa' => 'nullable|string|max:100',
                'ProvinciaEmpresa' => 'nullable|string|max:100',
                'DepartamentoEmpresa' => 'nullable|string|max:100',
                'LogoEmpresa' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);

            $datos = $request->only([
                'NombreEmpresa',
                'RucEmpresa',
                'DireccionEmpresa',
                'DistritoEmpresa',
                'ProvinciaEmpresa',
                'DepartamentoEmpresa',
            ]);

            if ($request->hasFile('LogoEmpresa')) {
                $imagen = $request->file('LogoEmpresa');
                $nombreLimpio = Str::slug(pathinfo($imagen->getClientOriginalName(), PATHINFO_FILENAME));
                $nombreImagen = time() . '_' . ($nombreLimpio ?: 'logo') . '.' . $imagen->getClientOriginalExtension();

                $imagen->storeAs('public/logos', $nombreImagen);
                $datos['LogoEmpresa'] = 'logos/' . $nombreImagen;
            }

            Empresa::create($datos);

            return redirect()->route('empresas.index')
                ->with('success', '¡La empresa se registró correctamente!');
        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Ocurrió un error al registrar la empresa. Por favor, inténtelo nuevamente.')
                ->withInput();
        }
    }

    // Mostrar una empresa
    public function show($IdEmpresa)
    {
        $empresa = Empresa::findOrFail($IdEmpresa);

        return view('empresas.show', compact('empresa'));
    }

    // Mostrar formulario de edición
    public function edit($IdEmpresa)
    {
        $empresa = Empresa::findOrFail($IdEmpresa);

        return view('empresas.edit', compact('empresa'));
    }

    // Actualizar empresa
    public function update(Request $request, $IdEmpresa)
    {
        try {
            $empresa = Empresa::findOrFail($IdEmpresa);

            $request->validate([
                'NombreEmpresa' => 'required|string|max:255',
                'RucEmpresa' => 'nullable|string|size:11|unique:empresas,RucEmpresa,' . $IdEmpresa . ',IdEmpresa',
                'DireccionEmpresa' => 'nullable|string|max:255',
                'DistritoEmpresa' => 'nullable|string|max:100',
                'ProvinciaEmpresa' => 'nullable|string|max:100',
                'DepartamentoEmpresa' => 'nullable|string|max:100',
                'LogoEmpresa' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);

            $datos = $request->only([
                'NombreEmpresa',
                'RucEmpresa',
                'DireccionEmpresa',
                'DistritoEmpresa',
                'ProvinciaEmpresa',
                'DepartamentoEmpresa',
            ]);

            if ($request->hasFile('LogoEmpresa')) {
                if ($empresa->LogoEmpresa && Storage::disk('public')->exists($empresa->LogoEmpresa)) {
                    Storage::disk('public')->delete($empresa->LogoEmpresa);
                }

                $imagen = $request->file('LogoEmpresa');
                $nombreLimpio = Str::slug(pathinfo($imagen->getClientOriginalName(), PATHINFO_FILENAME));
                $nombreImagen = time() . '_' . ($nombreLimpio ?: 'logo') . '.' . $imagen->getClientOriginalExtension();

                $imagen->storeAs('public/logos', $nombreImagen);
                $datos['LogoEmpresa'] = 'logos/' . $nombreImagen;
            }

            $empresa->update($datos);

            return redirect()->route('empresas.index')
                ->with('success', '¡La empresa se actualizó correctamente!');
        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Ocurrió un error al actualizar la empresa. Por favor, inténtelo nuevamente.')
                ->withInput();
        }
    }

    // Eliminar empresa
    public function destroy($IdEmpresa)
    {
        try {
            $empresa = Empresa::findOrFail($IdEmpresa);

            if ($empresa->LogoEmpresa && Storage::disk('public')->exists($empresa->LogoEmpresa)) {
                Storage::disk('public')->delete($empresa->LogoEmpresa);
            }

            $empresa->delete();

            return redirect()->route('empresas.index')
                ->with('success', '¡La empresa se eliminó correctamente!');
        } catch (\Exception $e) {
            return redirect()->route('empresas.index')
                ->with('error', 'Ocurrió un error al eliminar la empresa. Es posible que tenga registros relacionados.');
        }
    }
}
