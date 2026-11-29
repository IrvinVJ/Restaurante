<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CocinaController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\MesaQrController;
use App\Http\Controllers\QrPedidoController;
use App\Http\Controllers\GraficoController;
use App\Http\Controllers\IngresoController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\OrdenController;
use App\Http\Controllers\PlatoController;
use App\Http\Controllers\PresupuestoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ReservacioneController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/*Route::get('/', function () {
    return view('welcome');
});*/

Route::group(['middleware' => ['auth', 'suscripcion']], function () {
    // ---- Módulos incluidos en todos los planes ----
    Route::get('ventas/pdf', [VentaController::class, 'pdf'])->name('ventas.pdf');
    Route::get('ordens/pdf', [OrdenController::class, 'pdf'])->name('ordens.pdf');
    Route::get('platos/pdf', [PlatoController::class, 'pdf'])->name('platos.pdf');
    Route::resource('usuarios', UsuarioController::class);
    Route::resource('roles', RolController::class);
    Route::post('platos/{plato}/disponibilidad', [PlatoController::class, 'disponibilidad'])->name('platos.disponibilidad');
    Route::resource('platos', PlatoController::class);
    Route::resource('ordens', OrdenController::class);
    Route::resource('clientes', ClienteController::class);
    Route::resource('reservaciones', ReservacioneController::class);
    Route::get('reservacion/{reservacione}', [ReservacioneController::class, 'reservacion'])->name('reservacion.reservacion');
    Route::post('reservacion', [ReservacioneController::class, 'storeorden'])->name('reservacion.storeorden');
    Route::resource('mesas', MesaController::class);
    Route::resource('ventas', VentaController::class);
    Route::resource('empresas', EmpresaController::class);

    // ---- Plan Pro / Premium: compras e inventario ----
    Route::middleware('plan:compras')->group(function () {
        Route::get('productos/pdf', [ProductoController::class, 'pdf'])->name('productos.pdf');
        Route::get('ingresos/pdf', [IngresoController::class, 'pdf'])->name('ingresos.pdf');
        Route::resource('productos', ProductoController::class);
        Route::resource('ingresos', IngresoController::class);
    });

    // ---- Plan Pro / Premium: recetas (presupuesto por plato) ----
    Route::resource('presupuesto', PresupuestoController::class)->middleware('plan:presupuesto');

    // ---- Plan Pro / Premium: reportes con gráficos ----
    Route::resource('graficos', GraficoController::class)->middleware('plan:reportes');

    // ---- Plan Pro / Premium: pedidos por QR y pantalla de cocina ----
    Route::middleware('plan:pedidos_qr')->group(function () {
        Route::get('cocina', [CocinaController::class, 'index'])->name('cocina.index');
        Route::get('cocina/pedidos', [CocinaController::class, 'pedidos'])->name('cocina.pedidos');
        Route::post('cocina/pedidos/{orden}/estado', [CocinaController::class, 'accion'])->name('cocina.accion');
        Route::get('mesas-qr', [MesaQrController::class, 'imprimir'])->name('mesas.qr');
        Route::post('mesas-qr/{mesa}/regenerar', [MesaQrController::class, 'regenerar'])->name('mesas.qr.regenerar');
    });
});

// ---- Carta pública del cliente (sin login, la mesa se identifica por su token QR) ----
Route::prefix('m/{token}')
    ->middleware(['plan:pedidos_qr', 'suscripcion'])
    ->group(function () {
        Route::get('/', [QrPedidoController::class, 'carta'])->middleware('throttle:60,1')->name('qr.carta');
        Route::get('pedido', [QrPedidoController::class, 'estado'])->middleware('throttle:120,1')->name('qr.estado');
        Route::middleware('throttle:30,1')->group(function () {
            Route::post('pedido', [QrPedidoController::class, 'agregar'])->name('qr.agregar');
            Route::patch('pedido/item/{detalle}', [QrPedidoController::class, 'cambiarCantidad'])->whereNumber('detalle')->name('qr.cantidad');
            Route::delete('pedido/item/{detalle}', [QrPedidoController::class, 'quitar'])->whereNumber('detalle')->name('qr.quitar');
        });
    });



Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
