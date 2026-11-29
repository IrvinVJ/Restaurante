<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Plan;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');

        $this->middleware('permission:ver-usuario|crear-usuario|editar-usuario|borrar-usuario', ['only' => ['index']]);
        $this->middleware('permission:crear-usuario', ['only' => ['create', 'store']]);
        $this->middleware('permission:editar-usuario', ['only' => ['edit', 'update']]);
        $this->middleware('permission:borrar-usuario', ['only' => ['destroy']]);
    }

    public function index()
    {
        $usuarios = User::all();
        return view('usuarios.index', compact('usuarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if ($this->limiteUsuariosAlcanzado()) {
            return $this->respuestaLimiteUsuarios();
        }

            $usuarios = User::all();
            $roles = Role::pluck('name', 'name')->all();
            return view('usuarios.crear', compact('usuarios', 'roles'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($this->limiteUsuariosAlcanzado()) {
            return $this->respuestaLimiteUsuarios();
        }

        $datos = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|max:255',
            'roles' => 'nullable|array',
            'roles.*' => 'string|exists:roles,name',
        ]);

        try {
            $user = User::create([
                'name' => $datos['name'],
                'email' => $datos['email'],
                'password' => Hash::make($datos['password']),
            ]);
            $user->syncRoles($datos['roles'] ?? []);

            return redirect('usuarios')
                ->with('success', 'El usuario ' . $user->name . ' se creó correctamente.');
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('usuarios.index')
                ->with('error', 'Ocurrió un error al registrar el usuario. Inténtalo nuevamente.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::pluck('name', 'name')->all();
        $userRole = $user->roles->pluck('name', 'name')->all();

        return view('usuarios.editar', compact('user', 'roles', 'userRole'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $datos = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'sometimes|required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|max:255|same:confirm-password',
            'roles' => 'nullable|array',
            'roles.*' => 'string|exists:roles,name',
        ]);

        try {
            $input = ['name' => $datos['name']];
            if (isset($datos['email'])) {
                $input['email'] = $datos['email'];
            }
            if (!empty($datos['password'])) {
                $input['password'] = Hash::make($datos['password']);
            }
            $user->update($input);

            // Un usuario no puede cambiar sus propios roles (evita escalar privilegios)
            if ($user->id !== auth()->id()) {
                $user->syncRoles($datos['roles'] ?? []);
            }

            return redirect('usuarios')
                ->with('success', 'El usuario ' . $user->name . ' se actualizó correctamente.');
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('usuarios.index')
                ->with('error', 'Ocurrió un error al actualizar el usuario. Inténtalo nuevamente.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if ((int) $id === auth()->id()) {
            return redirect('usuarios')->with('error', 'No puedes eliminar tu propio usuario.');
        }
        User::findOrFail($id)->delete();
        return redirect('usuarios')->with('success', 'Usuario eliminado.');
    }

    /** El plan contratado limita la cantidad de usuarios. */
    private function limiteUsuariosAlcanzado(): bool
    {
        $max = Plan::maxUsuarios();

        return $max !== null && User::count() >= $max;
    }

    private function respuestaLimiteUsuarios()
    {
        return redirect()->route('usuarios.index')->with(
            'error',
            'Tu plan ' . Plan::nombre() . ' permite hasta ' . Plan::maxUsuarios() . ' usuarios. Mejora tu plan para agregar más.'
        );
    }

}
