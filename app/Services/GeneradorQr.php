<?php

namespace App\Services;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\Result\ResultInterface;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Support\Facades\Storage;

/**
 * Convierte los datos del formulario en el texto del QR y genera
 * la imagen PNG (con GD) o SVG usando endroid/qr-code.
 */
class GeneradorQr
{
    /** Arma el contenido que se codifica según el tipo de QR. */
    public function contenido(string $tipo, array $datos): string
    {
        return match ($tipo) {
            'url' => trim($datos['url'] ?? ''),
            'whatsapp' => $this->whatsapp($datos),
            'email' => $this->email($datos),
            'wifi' => $this->wifi($datos),
            default => (string) ($datos['texto'] ?? ''),
        };
    }

    /**
     * Genera el QR. $opciones: tamano, color_qr, color_fondo, margen y
     * logo (ruta en el disco local) o logo_absoluto (ruta de un archivo temporal).
     */
    public function generar(string $contenido, array $opciones = [], string $formato = 'png'): ResultInterface
    {
        $logo = $opciones['logo_absoluto'] ?? null;
        if (! $logo && ! empty($opciones['logo']) && Storage::disk('local')->exists($opciones['logo'])) {
            $logo = Storage::disk('local')->path($opciones['logo']);
        }

        $tamano = (int) ($opciones['tamano'] ?? 300);
        $fondo = $opciones['color_fondo'] ?? '#ffffff';
        $logoTemporal = $logo ? $this->prepararLogo($logo, $fondo, (int) round($tamano * 0.24)) : null;

        try {
            return $this->construir($contenido, $opciones, $formato, $tamano, $logoTemporal);
        } finally {
            if ($logoTemporal) {
                @unlink($logoTemporal);
            }
        }
    }

    private function construir(string $contenido, array $opciones, string $formato, int $tamano, ?string $logo): ResultInterface
    {
        $builder = new Builder(
            writer: $formato === 'svg' ? new SvgWriter : new PngWriter,
            data: $contenido,
            // Con logo usamos corrección alta para que el QR se siga leyendo.
            errorCorrectionLevel: $logo ? ErrorCorrectionLevel::High : ErrorCorrectionLevel::Medium,
            size: $tamano,
            margin: (int) ($opciones['margen'] ?? 10),
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
            foregroundColor: $this->color($opciones['color_qr'] ?? '#000000'),
            backgroundColor: $this->color($opciones['color_fondo'] ?? '#ffffff'),
            logoPath: $logo ?? '',
        );

        return $builder->build();
    }

    /**
     * Coloca el logo sobre un cuadrado opaco del color de fondo, con un
     * pequeño borde, para que tape los módulos del QR y se vea igual en
     * PNG, SVG y PDF (dompdf pinta de negro las zonas transparentes).
     */
    private function prepararLogo(string $ruta, string $fondo, int $lado): ?string
    {
        $original = @imagecreatefromstring((string) file_get_contents($ruta));
        if (! $original) {
            return null;
        }

        $lienzo = imagecreatetruecolor($lado, $lado);
        $c = $this->color($fondo);
        imagefill($lienzo, 0, 0, imagecolorallocate($lienzo, $c->getRed(), $c->getGreen(), $c->getBlue()));

        // Encaja el logo dentro del cuadrado manteniendo su proporción.
        $borde = (int) round($lado * 0.08);
        $max = $lado - 2 * $borde;
        $escala = min($max / imagesx($original), $max / imagesy($original));
        $ancho = (int) round(imagesx($original) * $escala);
        $alto = (int) round(imagesy($original) * $escala);

        imagealphablending($lienzo, true);
        imagecopyresampled($lienzo, $original, intdiv($lado - $ancho, 2), intdiv($lado - $alto, 2), 0, 0, $ancho, $alto, imagesx($original), imagesy($original));

        $base = tempnam(sys_get_temp_dir(), 'logo');
        @unlink($base);
        $temporal = $base.'.png';
        imagepng($lienzo, $temporal);

        return $temporal;
    }

    private function whatsapp(array $datos): string
    {
        $numero = preg_replace('/\D+/', '', $datos['telefono'] ?? '');
        $mensaje = trim($datos['mensaje'] ?? '');

        return 'https://wa.me/'.$numero.($mensaje !== '' ? '?text='.rawurlencode($mensaje) : '');
    }

    private function email(array $datos): string
    {
        $query = array_filter([
            'subject' => $datos['asunto'] ?? null,
            'body' => $datos['cuerpo'] ?? null,
        ], fn ($valor) => filled($valor));

        return 'mailto:'.trim($datos['email'] ?? '')
            .($query ? '?'.http_build_query($query, '', '&', PHP_QUERY_RFC3986) : '');
    }

    /** Formato estándar que leen Android e iOS: WIFI:T:WPA;S:red;P:clave;; */
    private function wifi(array $datos): string
    {
        $cifrado = $datos['cifrado'] ?? 'WPA';
        $escapar = fn (string $valor) => preg_replace('/([\\\;,:"])/', '\\\\$1', $valor);

        $partes = 'WIFI:T:'.($cifrado === 'nopass' ? 'nopass' : $cifrado).';S:'.$escapar($datos['ssid'] ?? '').';';
        if ($cifrado !== 'nopass') {
            $partes .= 'P:'.$escapar($datos['clave'] ?? '').';';
        }
        if (! empty($datos['oculta'])) {
            $partes .= 'H:true;';
        }

        return $partes.';';
    }

    private function color(string $hex): Color
    {
        [$r, $g, $b] = sscanf(ltrim($hex, '#'), '%02x%02x%02x');

        return new Color($r ?? 0, $g ?? 0, $b ?? 0);
    }
}
