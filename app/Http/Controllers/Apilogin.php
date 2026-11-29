<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class Apilogin extends Controller
{
    /**
     * Login para la API: devuelve un token Sanctum.
     * Solo pueden entrar usuarios con permiso "ver-reporte".
     */
    public function apilogin(Request $request)
    {
        $datos = $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string|max:255',
        ]);

        $user = User::where('email', $datos['email'])->first();

        if (!$user || !Hash::check($datos['password'], $user->password)) {
            return response()->json([
                'status' => 401,
                'message' => 'Email or Password is incorrect!',
            ], 401);
        }

        if (!$user->can('ver-reporte')) {
            return response()->json([
                'status' => 403,
                'message' => 'Access denied! Your user is not authorized.',
            ], 403);
        }

        $token = $user->createToken('api-reportes')->plainTextToken;

        return response()->json([
            'status' => 200,
            'message' => 'Login Success',
            'token' => $token,
            'user' => $user->only(['id', 'name', 'email']),
        ]);
    }

    /**
     * Revoca el token actual.
     */
    public function apilogout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['status' => 200, 'message' => 'Logout Success']);
    }
}
