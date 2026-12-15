<?php

namespace Database\Seeders;

use App\Models\CodigoQr;
use App\Services\GeneradorQr;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CodigoQrSeeder extends Seeder
{
    public function run(GeneradorQr $generador): void
    {
        $ejemplos = [
            [
                'titulo' => 'Visita BaulPHP',
                'tipo' => 'url',
                'datos' => ['url' => 'https://www.baulphp.com/'],
                'color_qr' => '#1d3557',
                'logo' => $this->logoDeEjemplo(),
            ],
            [
                'titulo' => 'Pedidos por WhatsApp',
                'tipo' => 'whatsapp',
                'datos' => ['telefono' => '+34 600 123 456', 'mensaje' => 'Hola, quiero hacer un pedido'],
                'color_qr' => '#128c7e',
            ],
            [
                'titulo' => 'WiFi para invitados',
                'tipo' => 'wifi',
                'datos' => ['ssid' => 'Cafeteria-Invitados', 'cifrado' => 'WPA', 'clave' => 'cafe2026', 'oculta' => false],
            ],
            [
                'titulo' => 'Soporte por email',
                'tipo' => 'email',
                'datos' => ['email' => 'soporte@example.com', 'asunto' => 'Consulta', 'cuerpo' => 'Hola, necesito ayuda con…'],
                'color_qr' => '#6a040f',
            ],
            [
                'titulo' => 'Etiqueta inventario A-001',
                'tipo' => 'texto',
                'datos' => ['texto' => 'SKU: A-001 | Producto: Teclado USB | Ubicación: Estante 3'],
                'margen' => 4,
            ],
        ];

        foreach ($ejemplos as $ejemplo) {
            CodigoQr::create([
                'tamano' => 300,
                'color_qr' => '#000000',
                'color_fondo' => '#ffffff',
                'margen' => 10,
                'logo' => null,
                ...$ejemplo,
                'contenido' => $generador->contenido($ejemplo['tipo'], $ejemplo['datos']),
            ]);
        }
    }

    /** Dibuja con GD un logo sencillo (círculo con "QR") para el ejemplo. */
    private function logoDeEjemplo(): string
    {
        $img = imagecreatetruecolor(120, 120);
        imagesavealpha($img, true);
        imagefill($img, 0, 0, imagecolorallocatealpha($img, 0, 0, 0, 127));
        imagefilledellipse($img, 60, 60, 118, 118, imagecolorallocate($img, 230, 57, 70));
        imagestring($img, 5, 50, 52, 'QR', imagecolorallocate($img, 255, 255, 255));

        ob_start();
        imagepng($img);
        $png = ob_get_clean();

        Storage::disk('local')->put('logos/logo-ejemplo.png', $png);

        return 'logos/logo-ejemplo.png';
    }
}
