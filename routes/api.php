<?php

use App\Http\Controllers\Apilogin;
use App\Http\Controllers\Apiproducto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Login con límite de 5 intentos por minuto
Route::post('login', [Apilogin::class, 'apilogin'])->middleware(['throttle:5,1', 'plan:api', 'suscripcion']);

// Todas las rutas de datos requieren token Sanctum (Authorization: Bearer <token>)
Route::middleware(['plan:api', 'suscripcion', 'auth:sanctum', 'throttle:60,1', 'permission:ver-reporte'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user()->only(['id', 'name', 'email']);
    });
    Route::post('logout', [Apilogin::class, 'apilogout']);
    Route::get('producto', [Apiproducto::class, 'apiproducto']);
    Route::get('ingreso', [Apiproducto::class, 'apiingresos']);
    Route::get('venta', [Apiproducto::class, 'apiventas']);
    Route::get('dashboard', [Apiproducto::class, 'apidashboard']);
    Route::get('demandaplatos', [Apiproducto::class, 'apidemandaplatos']);
    Route::get('atencionesdiarias', [Apiproducto::class, 'apiatencionesdiarias']);
});
