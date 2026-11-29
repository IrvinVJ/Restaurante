<?php

namespace Tests\Feature;

use App\Models\mesa;
use App\Models\orden;
use App\Models\plato;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PlatosAgotadosYFotosTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $chef;
    private mesa $mesa;

    protected function setUp(): void
    {
        parent::setUp();
        config(['planes.actual' => 'premium', 'planes.vence' => null]);
        Storage::fake('public');

        $this->artisan('restaurante:instalar', [
            '--email' => 'admin@ejemplo.test', '--password' => 'clave-segura-123', '--no-interaction' => true,
        ])->assertSuccessful();

        $this->admin = User::where('email', 'admin@ejemplo.test')->firstOrFail();
        $this->chef = User::factory()->create();
        $this->chef->assignRole('Chef');
        $this->mesa = mesa::orderBy('IdMesa')->firstOrFail();
    }

    private function datosPlato(array $extra = []): array
    {
        return array_merge(['NombrePlato' => 'Lomo saltado', 'PrecioPlato' => 28, 'IdCategoriaPlatos' => 2, 'Disponible' => 1], $extra);
    }

    public function test_chef_marca_y_desmarca_agotado(): void
    {
        $plato = plato::findOrFail(1);
        $this->assertTrue($plato->Disponible);

        $this->actingAs($this->chef)->post('/platos/1/disponibilidad')->assertRedirect();
        $this->assertFalse($plato->fresh()->Disponible);

        $this->actingAs($this->chef)->post('/platos/1/disponibilidad');
        $this->assertTrue($plato->fresh()->Disponible);
    }

    public function test_mesero_no_puede_cambiar_disponibilidad(): void
    {
        $mesero = User::factory()->create();
        $mesero->assignRole('Mesero');

        $this->actingAs($mesero)->post('/platos/1/disponibilidad')->assertForbidden();
    }

    public function test_carta_muestra_agotado_y_no_deja_pedirlo(): void
    {
        plato::whereKey(1)->update(['Disponible' => false]);
        $nombre = plato::find(1)->NombrePlato;

        $this->get('/m/' . $this->mesa->QrToken)->assertOk()->assertSee('Agotado por hoy')
            ->assertDontSee('data-agregar="1"', false);

        $this->postJson('/m/' . $this->mesa->QrToken . '/pedido', ['items' => [['IdPlato' => 1, 'Cantidad' => 1]]])
            ->assertStatus(422)->assertJsonFragment(['message' => $nombre . ' se acaba de agotar. Quítalo del carrito para continuar.']);

        $this->assertSame(0, orden::count());
    }

    public function test_mozo_tampoco_puede_pedir_agotados(): void
    {
        plato::whereKey(1)->update(['Disponible' => false]);

        $this->actingAs($this->admin)->post('/ordens', [
            'IdMesa' => $this->mesa->IdMesa, 'IdEstadoOrdens' => 1, 'plato' => ['1 1 ' . $this->mesa->IdMesa],
        ])->assertSessionHas('error');

        $this->assertSame(0, orden::count());
    }

    public function test_foto_se_optimiza_y_se_guarda_con_nombre_aleatorio(): void
    {
        $foto = UploadedFile::fake()->image('mi foto original.jpg', 3000, 2000);

        $this->actingAs($this->admin)->post('/platos', $this->datosPlato(['FotoPlato' => $foto]))->assertRedirect('platos');

        $plato = plato::where('NombrePlato', 'Lomo saltado')->firstOrFail();
        $this->assertNotNull($plato->FotoPlato);
        $this->assertStringStartsWith('platos/', $plato->FotoPlato);
        $this->assertStringNotContainsString('original', $plato->FotoPlato);
        Storage::disk('public')->assertExists($plato->FotoPlato);

        [$ancho, $alto] = getimagesizefromstring(Storage::disk('public')->get($plato->FotoPlato));
        $this->assertLessThanOrEqual(900, max($ancho, $alto));

        // Se ve en la carta
        $this->get('/m/' . $this->mesa->QrToken)->assertSee($plato->FotoPlato);
    }

    public function test_archivo_falso_disfrazado_de_imagen_es_rechazado(): void
    {
        $falso = UploadedFile::fake()->createWithContent('foto.jpg', '<?php echo "hack"; ?>');

        $this->actingAs($this->admin)->post('/platos', $this->datosPlato(['FotoPlato' => $falso]))->assertSessionHasErrors('FotoPlato');

        $this->assertNull(plato::where('NombrePlato', 'Lomo saltado')->first());
        $this->assertEmpty(Storage::disk('public')->allFiles('platos'));
    }

    public function test_reemplazar_y_quitar_foto_borra_el_archivo_anterior(): void
    {
        $this->actingAs($this->admin)->put('/platos/1', $this->datosPlato(['FotoPlato' => UploadedFile::fake()->image('a.png', 400, 400)]));
        $primera = plato::find(1)->FotoPlato;

        $this->actingAs($this->admin)->put('/platos/1', $this->datosPlato(['FotoPlato' => UploadedFile::fake()->image('b.png', 400, 400)]));
        $segunda = plato::find(1)->FotoPlato;

        Storage::disk('public')->assertMissing($primera);
        Storage::disk('public')->assertExists($segunda);

        $this->actingAs($this->admin)->put('/platos/1', $this->datosPlato(['QuitarFoto' => 1]));
        $this->assertNull(plato::find(1)->FotoPlato);
        Storage::disk('public')->assertMissing($segunda);
    }

    public function test_plan_pro_no_tiene_fotos_pero_si_agotados(): void
    {
        config(['planes.actual' => 'pro']);

        $this->actingAs($this->admin)->get('/platos')->assertOk()->assertDontSee('name="FotoPlato"', false)->assertSee('Agotado');

        $this->actingAs($this->admin)->post('/platos', $this->datosPlato(['FotoPlato' => UploadedFile::fake()->image('x.jpg', 300, 300)]));
        $this->assertNull(plato::where('NombrePlato', 'Lomo saltado')->firstOrFail()->FotoPlato);
    }

    public function test_editar_sin_checkbox_marca_agotado(): void
    {
        // El formulario envía Disponible=0 (campo oculto) cuando el switch está apagado
        $this->actingAs($this->admin)->put('/platos/1', $this->datosPlato(['Disponible' => 0]));
        $this->assertFalse(plato::find(1)->Disponible);
    }
}
