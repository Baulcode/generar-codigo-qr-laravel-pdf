<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CodigoQr extends Model
{
    use HasFactory;

    protected $table = 'codigos_qr';

    public const TIPOS = [
        'texto' => 'Texto',
        'url' => 'URL',
        'whatsapp' => 'WhatsApp',
        'email' => 'Email',
        'wifi' => 'WiFi',
    ];

    protected $fillable = [
        'titulo', 'tipo', 'datos', 'contenido', 'tamano',
        'color_qr', 'color_fondo', 'margen', 'logo',
    ];

    protected function casts(): array
    {
        return [
            'datos' => 'array',
            'tamano' => 'integer',
            'margen' => 'integer',
        ];
    }

    public function scopeBuscar(Builder $query, ?string $termino): Builder
    {
        if (blank($termino)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($termino) {
            $q->where('titulo', 'like', "%{$termino}%")
                ->orWhere('contenido', 'like', "%{$termino}%")
                ->orWhere('tipo', 'like', "%{$termino}%");
        });
    }

    public function nombreTipo(): string
    {
        return self::TIPOS[$this->tipo] ?? $this->tipo;
    }

    /** Opciones de diseño que entiende el servicio GeneradorQr. */
    public function opciones(): array
    {
        return [
            'tamano' => $this->tamano,
            'color_qr' => $this->color_qr,
            'color_fondo' => $this->color_fondo,
            'margen' => $this->margen,
            'logo' => $this->logo,
        ];
    }

    /** Nombre de archivo para las descargas, p. ej. "qr-menu-del-restaurante". */
    public function nombreArchivo(): string
    {
        return 'qr-'.(Str::slug($this->titulo) ?: $this->id);
    }
}
