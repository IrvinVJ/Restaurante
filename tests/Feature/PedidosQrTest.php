<?php

namespace Tests\Feature;

use App\Models\detalle_orden;
use App\Models\mesa;
use App\Models\orden;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PedidosQrTest extends TestCase
{
    use RefreshDatabase;

    private mesa $mesa;
    private User $chef;

    protected function setUp(): void
    {
        parent::setUp();
        config(['planes.actual' => 'pro', 'planes.vence' => null]);

        $this->artisan('restaurante:instalar', [
            '--email' => 'admin@ejemplo.test', '--password' => 'clave-segura-123', '--no-interaction' => true,
        ])->assertSuccessful();

        $this->mesa = mesa::orderBy('IdMesa')->firstOrFail();
        $this->chef = User::factory()->create();
        $this->chef->assignRole('Chef');
    }

    private function url(string $ruta = ''): string
    {
        return '/m/' . $this->mesa->QrToken . $ruta;
    }

    private function pedir(array $items)
    {
        return $this->postJson($this->url('/pedido'), ['items' => $items]);
    }

    public function test_cada_mesa_tiene_token_y_la_carta_abre_sin_login(): void
    {
        $this->assertSame(40, strlen($this->mesa->QrToken));
        $this->get($this->url())->assertOk()->assertSee('Mesa ' . $this->mesa->IdMesa);
    }

    public function test_token_invalido_da_404(): void
    {
        $this->get('/m/' . str_repeat('x', 40))->assertNotFound();
        $this->get('/m/corto')->assertNotFound();
    }

    public function test_cliente_crea_pedido_con_venta_y_mesa_ocupada(): void
    {
        $this->pedir([['IdPlato' => 1, 'Cantidad' => 2, 'Nota' => 'sin cebolla']])
            ->assertOk()
            ->assertJsonPath('pedido.estado', 'pendiente')
            ->assertJsonPath('pedido.items.0.editable', true)
            ->assertJsonPath('pedido.items.0.nota', 'sin cebolla');

        $orden = orden::firstOrFail();
        $this->assertSame('qr', $orden->Origen);
        $this->assertDatabaseHas('ventas', ['IdOrdens' => $orden->IdOrdens, 'Correlativo' => '00000001']);
        $this->assertSame(mesa::OCUPADA, (int) $this->mesa->fresh()->IdEstadoMesas);
    }

    public function test_segundo_envio_se_suma_a_la_misma_orden(): void
    {
        $this->pedir([['IdPlato' => 1, 'Cantidad' => 1]]);
        $this->pedir([['IdPlato' => 2, 'Cantidad' => 1]])->assertJsonCount(2, 'pedido.items');

        $this->assertSame(1, orden::count());
        $this->assertSame(1, Venta::count());
    }

    public function test_pendiente_se_puede_modificar_y_quitar(): void
    {
        $this->pedir([['IdPlato' => 1, 'Cantidad' => 1], ['IdPlato' => 2, 'Cantidad' => 1]]);
        [$a, $b] = detalle_orden::orderBy('IdDetalleOrdens')->get();

        $this->patchJson($this->url('/pedido/item/' . $a->IdDetalleOrdens), ['Cantidad' => 3])
            ->assertOk()->assertJsonPath('pedido.items.0.cantidad', 3);

        $this->deleteJson($this->url('/pedido/item/' . $b->IdDetalleOrdens))
            ->assertOk()->assertJsonCount(1, 'pedido.items');
    }

    public function test_en_proceso_no_se_puede_quitar_ni_modificar_pero_si_agregar(): void
    {
        $this->pedir([['IdPlato' => 1, 'Cantidad' => 1]]);
        $orden = orden::firstOrFail();
        $item = detalle_orden::firstOrFail();

        // La cocina empieza a preparar
        $this->actingAs($this->chef)->postJson('/cocina/pedidos/' . $orden->IdOrdens . '/estado', ['accion' => 'iniciar'])
            ->assertOk()->assertJsonPath('estado', 'en_proceso');
        auth()->logout();

        $this->deleteJson($this->url('/pedido/item/' . $item->IdDetalleOrdens))->assertStatus(422);
        $this->patchJson($this->url('/pedido/item/' . $item->IdDetalleOrdens), ['Cantidad' => 5])->assertStatus(422);
        $this->assertDatabaseHas('detalle_ordens', ['IdDetalleOrdens' => $item->IdDetalleOrdens, 'Cantidad' => 1]);

        // Agregar sí está permitido, y lo nuevo queda pendiente (editable)
        $this->pedir([['IdPlato' => 3, 'Cantidad' => 1]])
            ->assertOk()
            ->assertJsonPath('pedido.estado', 'en_proceso')
            ->assertJsonPath('pedido.items.0.editable', false)
            ->assertJsonPath('pedido.items.1.editable', true);
    }

    public function test_flujo_de_cocina_hasta_entregado(): void
    {
        $this->pedir([['IdPlato' => 1, 'Cantidad' => 1]]);
        $orden = orden::firstOrFail();
        $this->actingAs($this->chef);

        $this->getJson('/cocina/pedidos')->assertOk()->assertJsonPath('ordenes.0.mesa', $this->mesa->IdMesa);

        foreach (['iniciar' => 'en_proceso', 'listo' => 'listo', 'entregado' => 'entregado'] as $accion => $estado) {
            $this->postJson('/cocina/pedidos/' . $orden->IdOrdens . '/estado', ['accion' => $accion])
                ->assertOk()->assertJsonPath('estado', $estado);
        }

        $this->getJson('/cocina/pedidos')->assertJsonCount(0, 'ordenes');

        // Entregado en cocina = orden Atendida (2) y mesa libre
        $this->assertSame(orden::ATENDIDA, (int) $orden->fresh()->IdEstadoOrdens);
        $this->assertSame(mesa::LIBRE, (int) $this->mesa->fresh()->IdEstadoMesas);

        // Si la mesa pide algo más después, se abre una cuenta nueva
        auth()->logout();
        $this->pedir([['IdPlato' => 2, 'Cantidad' => 1]])->assertOk()->assertJsonCount(1, 'pedido.items');
        $this->assertSame(2, orden::count());
    }

    public function test_entregado_en_cocina_descuenta_stock_por_receta(): void
    {
        $idProducto = \DB::table('productos')->insertGetId(array_merge(
            ['NombreProducto' => 'Pescado', 'Stock' => 10, 'PrecioProducto' => 5],
            \Schema::hasColumn('productos', 'IdUnidadMedida') ? ['IdUnidadMedida' => \DB::table('unidad_medidas')->value('IdUnidadMedida')] : []
        ), 'IdProducto');
        \DB::table('presupuestos')->insert(['IdPlato' => 1, 'IdProducto' => $idProducto, 'Cantidad' => 0.5, 'CostoTotal' => 2.5]);

        $this->pedir([['IdPlato' => 1, 'Cantidad' => 2]]);
        $orden = orden::firstOrFail();

        $this->actingAs($this->chef)->postJson('/cocina/pedidos/' . $orden->IdOrdens . '/estado', ['accion' => 'entregado'])->assertOk();
        // Repetir no debe descontar dos veces
        $this->actingAs($this->chef)->postJson('/cocina/pedidos/' . $orden->IdOrdens . '/estado', ['accion' => 'entregado'])->assertStatus(422);

        $this->assertEquals(9, (float) \DB::table('productos')->where('IdProducto', $idProducto)->value('Stock'));
    }

    public function test_chef_no_puede_editar_platos_de_la_orden_pero_si_el_estado(): void
    {
        $this->pedir([['IdPlato' => 1, 'Cantidad' => 1]]);
        $orden = orden::firstOrFail();
        $item = detalle_orden::firstOrFail();

        $this->actingAs($this->chef)->get('/ordens/' . $orden->IdOrdens . '/edit')
            ->assertOk()->assertSee('Solo el mesero puede modificar los platos')->assertDontSee('id="btnAgregarPlato"', false);

        // Aunque envíe platos a mano, se ignoran
        $this->actingAs($this->chef)->put('/ordens/' . $orden->IdOrdens, [
            'IdEstadoOrdens' => orden::ATENDIDA,
            'detalles' => [['IdDetalleOrdens' => $item->IdDetalleOrdens, 'IdPlato' => 2, 'Cantidad' => 9]],
        ])->assertRedirect('ordens');

        $this->assertDatabaseHas('detalle_ordens', ['IdDetalleOrdens' => $item->IdDetalleOrdens, 'IdPlato' => 1, 'Cantidad' => 1]);
        $this->assertSame(orden::ATENDIDA, (int) $orden->fresh()->IdEstadoOrdens);
    }

    public function test_mesero_si_puede_editar_platos_de_la_orden(): void
    {
        $mesero = User::factory()->create();
        $mesero->assignRole('Mesero');
        $this->pedir([['IdPlato' => 1, 'Cantidad' => 1]]);
        $orden = orden::firstOrFail();
        $item = detalle_orden::firstOrFail();

        $this->actingAs($mesero)->get('/ordens/' . $orden->IdOrdens . '/edit')->assertOk()->assertSee('id="btnAgregarPlato"', false);

        $this->actingAs($mesero)->put('/ordens/' . $orden->IdOrdens, [
            'IdEstadoOrdens' => orden::ABIERTA,
            'detalles' => [['IdDetalleOrdens' => $item->IdDetalleOrdens, 'IdPlato' => 1, 'Cantidad' => 3]],
        ])->assertRedirect('ordens');

        $this->assertDatabaseHas('detalle_ordens', ['IdDetalleOrdens' => $item->IdDetalleOrdens, 'Cantidad' => 3]);
    }

    public function test_usuario_sin_permiso_no_entra_a_cocina(): void
    {
        $mesero = User::factory()->create();
        $mesero->assignRole('Mesero');

        $this->actingAs($mesero)->get('/cocina')->assertForbidden();
    }

    public function test_no_se_puede_tocar_platos_de_otra_mesa(): void
    {
        $this->pedir([['IdPlato' => 1, 'Cantidad' => 1]]);
        $item = detalle_orden::firstOrFail();
        $otra = mesa::where('IdMesa', '!=', $this->mesa->IdMesa)->firstOrFail();

        $this->deleteJson('/m/' . $otra->QrToken . '/pedido/item/' . $item->IdDetalleOrdens)->assertNotFound();
        $this->assertDatabaseHas('detalle_ordens', ['IdDetalleOrdens' => $item->IdDetalleOrdens]);
    }

    public function test_qr_regenerado_invalida_el_anterior(): void
    {
        $viejo = $this->mesa->QrToken;
        $this->mesa->regenerarQr();

        $this->get('/m/' . $viejo)->assertNotFound();
        $this->get('/m/' . $this->mesa->QrToken)->assertOk();
    }

    public function test_plan_basico_no_tiene_pedidos_qr(): void
    {
        config(['planes.actual' => 'basico']);

        $this->get($this->url())->assertForbidden();
        $this->actingAs($this->chef)->get('/cocina')->assertForbidden();
    }

    public function test_validaciones_del_pedido(): void
    {
        $this->pedir([])->assertStatus(422);
        $this->pedir([['IdPlato' => 1, 'Cantidad' => 0]])->assertStatus(422);
        $this->pedir([['IdPlato' => 1, 'Cantidad' => 999]])->assertStatus(422);
        $this->pedir([['IdPlato' => 99999, 'Cantidad' => 1]])->assertStatus(422);
        $this->assertSame(0, orden::count());
    }

    public function test_pedido_del_mozo_llega_a_cocina_con_correlativo_unico(): void
    {
        $admin = User::where('email', 'admin@ejemplo.test')->first();

        foreach ([1, 2] as $i) {
            $mesaId = mesa::orderBy('IdMesa')->skip($i)->first()->IdMesa;
            $this->actingAs($admin)->post('/ordens', [
                'IdMesa' => $mesaId,
                'IdEstadoOrdens' => orden::ABIERTA,
                'plato' => ["2 1 $mesaId", "1 3 $mesaId"],
            ])->assertRedirect('ordens')->assertSessionMissing('error');
        }

        $this->assertSame(['00000001', '00000002'], Venta::orderBy('IdVenta')->pluck('Correlativo')->all());
        $this->assertSame('mozo', orden::first()->Origen);

        $this->actingAs($this->chef)->getJson('/cocina/pedidos')->assertJsonCount(2, 'ordenes');
    }

    public function test_pagina_de_qr_imprimible(): void
    {
        $admin = User::where('email', 'admin@ejemplo.test')->first();

        $this->actingAs($admin)->get('/mesas-qr')->assertOk()->assertSee('<svg', false)->assertSee('MESA 1');
    }
}
