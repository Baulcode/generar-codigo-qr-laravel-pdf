<?php

namespace Tests\Feature;

use App\Models\CodigoQr;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CodigoQrTest extends TestCase
{
    use RefreshDatabase;

    private function datosBase(array $extra = []): array
    {
        return array_merge([
            'titulo' => 'Mi web',
            'tipo' => 'url',
            'datos' => ['url' => 'https://www.baulphp.com/'],
            'tamano' => 300,
            'color_qr' => '#000000',
            'color_fondo' => '#ffffff',
            'margen' => 10,
        ], $extra);
    }

    public function test_el_listado_carga_y_busca(): void
    {
        CodigoQr::factory()->create(['titulo' => 'Menú del restaurante']);
        CodigoQr::factory()->create(['titulo' => 'Etiqueta almacén']);

        $this->get('/codigos?q=Menú')
            ->assertOk()
            ->assertSee('Menú del restaurante')
            ->assertDontSee('Etiqueta almacén');
    }

    public function test_crea_un_qr_de_url(): void
    {
        $respuesta = $this->post('/codigos', $this->datosBase());

        $codigo = CodigoQr::firstOrFail();
        $respuesta->assertRedirect(route('codigos.show', $codigo));
        $this->assertSame('https://www.baulphp.com/', $codigo->contenido);
        $this->get(route('codigos.show', $codigo))->assertOk()->assertSee('data:image/png;base64', false);
    }

    public function test_crea_un_qr_wifi_con_logo(): void
    {
        Storage::fake('local');

        $this->post('/codigos', $this->datosBase([
            'tipo' => 'wifi',
            'datos' => ['ssid' => 'Casa;1', 'cifrado' => 'WPA', 'clave' => 'secreta'],
            'logo' => UploadedFile::fake()->image('logo.png', 100, 100),
        ]))->assertRedirect();

        $codigo = CodigoQr::firstOrFail();
        $this->assertSame('WIFI:T:WPA;S:Casa\;1;P:secreta;;', $codigo->contenido);
        Storage::disk('local')->assertExists($codigo->logo);
        $this->get(route('codigos.png', $codigo))->assertOk();
        $this->get(route('codigos.svg', $codigo))->assertOk();
        $this->get(route('codigos.pdf', $codigo))->assertOk();
    }

    public function test_crea_un_qr_de_whatsapp(): void
    {
        $this->post('/codigos', $this->datosBase([
            'tipo' => 'whatsapp',
            'datos' => ['telefono' => '+34 600 123 456', 'mensaje' => 'Hola mundo'],
        ]))->assertRedirect();

        $this->assertSame('https://wa.me/34600123456?text=Hola%20mundo', CodigoQr::firstOrFail()->contenido);
    }

    public function test_valida_los_campos_del_tipo(): void
    {
        $this->post('/codigos', $this->datosBase(['datos' => ['url' => '']]))
            ->assertSessionHasErrors('datos.url');

        $this->post('/codigos', $this->datosBase(['tipo' => 'wifi', 'datos' => ['ssid' => 'Casa', 'cifrado' => 'WPA']]))
            ->assertSessionHasErrors('datos.clave');

        $this->assertDatabaseCount('codigos_qr', 0);
    }

    public function test_vista_previa_devuelve_la_imagen(): void
    {
        $this->postJson('/codigos/vista-previa', $this->datosBase(['titulo' => '']))
            ->assertOk()
            ->assertJsonPath('contenido', 'https://www.baulphp.com/')
            ->assertJson(fn ($json) => $json->where('imagen', fn ($img) => str_starts_with($img, 'data:image/png;base64,'))->etc());
    }

    public function test_edita_y_elimina(): void
    {
        $codigo = CodigoQr::factory()->create();

        $this->put(route('codigos.update', $codigo), $this->datosBase(['titulo' => 'Nuevo título']))->assertRedirect();
        $this->assertSame('Nuevo título', $codigo->fresh()->titulo);

        $this->delete(route('codigos.destroy', $codigo))->assertRedirect(route('codigos.index'));
        $this->assertModelMissing($codigo);
    }

    public function test_descarga_png(): void
    {
        $codigo = CodigoQr::factory()->create(['titulo' => 'Mi QR']);

        $respuesta = $this->get(route('codigos.png', $codigo));

        $respuesta->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertDownload('qr-mi-qr.png');
        $this->assertStringStartsWith("\x89PNG", $respuesta->getContent());
    }

    public function test_descarga_svg(): void
    {
        $codigo = CodigoQr::factory()->create(['titulo' => 'Mi QR']);

        $respuesta = $this->get(route('codigos.svg', $codigo));

        $respuesta->assertOk()->assertDownload('qr-mi-qr.svg');
        $this->assertStringContainsString('<svg', $respuesta->getContent());
    }

    public function test_descarga_pdf_individual(): void
    {
        $codigo = CodigoQr::factory()->create(['titulo' => 'Mi QR']);

        $respuesta = $this->get(route('codigos.pdf', $codigo));

        $respuesta->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertDownload('qr-mi-qr.pdf');
        $this->assertStringStartsWith('%PDF', $respuesta->getContent());
    }

    public function test_descarga_pdf_multiple(): void
    {
        $codigos = CodigoQr::factory()->count(7)->create();

        $respuesta = $this->post(route('codigos.pdf-multiple'), [
            'ids' => $codigos->pluck('id')->all(),
            'columnas' => 3,
        ]);

        $respuesta->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertDownload('hoja-codigos-qr.pdf');
        $this->assertStringStartsWith('%PDF', $respuesta->getContent());
    }

    public function test_pdf_multiple_exige_seleccion(): void
    {
        $this->post(route('codigos.pdf-multiple'), ['ids' => []])
            ->assertSessionHasErrors('ids');
    }
}
