<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlanYSeguridadTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('restaurante:instalar', [
            '--email' => 'admin@ejemplo.test',
            '--password' => 'clave-segura-123',
            '--no-interaction' => true,
        ])->assertSuccessful();

        $this->admin = User::where('email', 'admin@ejemplo.test')->firstOrFail();
    }

    private function plan(string $plan, ?string $vence = null): void
    {
        config(['planes.actual' => $plan, 'planes.vence' => $vence, 'planes.dias_gracia' => 0]);
    }

    public function test_plan_basico_bloquea_compras_y_reportes(): void
    {
        $this->plan('basico');

        $this->actingAs($this->admin)->get('/productos')->assertStatus(403)->assertSee('no incluido en tu plan');
        $this->actingAs($this->admin)->get('/graficos')->assertStatus(403);
        $this->actingAs($this->admin)->get('/presupuesto')->assertStatus(403);
    }

    public function test_plan_pro_permite_compras(): void
    {
        $this->plan('pro');

        $this->actingAs($this->admin)->get('/productos')->assertStatus(200);
    }

    public function test_suscripcion_vencida_bloquea_el_sistema(): void
    {
        $this->plan('premium', now()->subDays(3)->toDateString());

        $this->actingAs($this->admin)->get('/mesas')->assertStatus(402)->assertSee('Suscripción vencida');
    }

    public function test_limite_de_usuarios_del_plan(): void
    {
        $this->plan('basico'); // máximo 3
        User::factory()->count(2)->create(); // admin + 2 = 3

        $this->actingAs($this->admin)->post('/usuarios', [
            'name' => 'Cuarto',
            'email' => 'cuarto@ejemplo.test',
            'password' => 'otra-clave-123',
        ])->assertRedirect(route('usuarios.index'));

        $this->assertDatabaseMissing('users', ['email' => 'cuarto@ejemplo.test']);
    }

    public function test_api_sin_token_es_rechazada(): void
    {
        $this->plan('pro');

        $this->getJson('/api/dashboard')->assertStatus(401);
    }

    public function test_api_no_disponible_en_plan_basico(): void
    {
        $this->plan('basico');

        $this->postJson('/api/login', ['email' => 'admin@ejemplo.test', 'password' => 'clave-segura-123'])
            ->assertStatus(403);
    }

    public function test_api_login_devuelve_token_sin_datos_sensibles(): void
    {
        $this->plan('pro');

        $this->postJson('/api/login', ['email' => 'admin@ejemplo.test', 'password' => 'clave-segura-123'])
            ->assertOk()
            ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email']])
            ->assertJsonMissingPath('user.password');
    }

    public function test_registro_publico_desactivado(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_usuario_no_puede_cambiar_sus_propios_roles(): void
    {
        $this->plan('premium');
        $mesero = User::factory()->create();
        $mesero->assignRole('Mesero');
        $mesero->givePermissionTo('editar-usuario');

        $this->actingAs($mesero)->put('/usuarios/' . $mesero->id, [
            'name' => $mesero->name,
            'roles' => ['Gerente General'],
        ]);

        $this->assertFalse($mesero->fresh()->hasRole('Gerente General'));
    }
}
