<?php

namespace App\Http\Controllers;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RolController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:ver-rol|crear-rol|editar-rol|borrar-rol', ['only' => ['index']]);
        $this->middleware('permission:crear-rol', ['only' => ['create', 'store']]);
        $this->middleware('permission:editar-rol', ['only' => ['edit', 'update']]);
        $this->middleware('permission:borrar-rol', ['only' => ['destroy']]);
    }

    public function index()
    {
        $roles = Role::all();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::get();
        return view('roles.crear', compact('permissions'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'permission' => 'required'
        ]);

        try {
            $role = Role::create(['name' => $request->input('name')]);
            $role->syncPermissions($request->input('permission'));

            return redirect()->route('roles.index')
                ->with('success', 'El rol ' . $role->name . ' se creó correctamente.');
        } catch (\Throwable $e) {
            return redirect()->route('roles.index')
                ->with('error', 'Ocurrió un error al registrar el rol. Inténtalo nuevamente.');
        }
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $role = Role::find($id);
        $permission = Permission::get();
        $rolePermissions = DB::table('role_has_permissions')
            ->where('role_has_permissions.role_id', $id)
            ->pluck('role_has_permissions.permission_id', 'role_has_permissions.permission_id')
            ->all();

        return view('roles.editar', compact('role', 'permission', 'rolePermissions'));
    }

    public function update(Request $request, string $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'permission' => 'required'
        ]);

        try {
            $role = Role::find($id);

            if (!$role) {
                return redirect()->route('roles.index')
                    ->with('error', 'El rol seleccionado no existe.');
            }

            $role->name = $request->input('name');
            $role->save();
            $role->syncPermissions($request->input('permission'));

            return redirect()->route('roles.index')
                ->with('success', 'El rol ' . $role->name . ' se actualizó correctamente.');
        } catch (\Throwable $e) {
            return redirect()->route('roles.index')
                ->with('error', 'Ocurrió un error al actualizar el rol. Inténtalo nuevamente.');
        }
    }

    public function destroy(string $id)
    {
        try {
            DB::table('roles')->where('id', $id)->delete();

            return redirect()->route('roles.index')
                ->with('success', 'El rol se eliminó correctamente.');
        } catch (\Throwable $e) {
            return redirect()->route('roles.index')
                ->with('error', 'No se pudo eliminar el rol porque puede estar en uso.');
        }
    }
}
