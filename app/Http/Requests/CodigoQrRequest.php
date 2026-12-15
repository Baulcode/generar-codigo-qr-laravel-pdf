<?php

namespace App\Http\Requests;

use App\Models\CodigoQr;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CodigoQrRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $color = ['required', 'regex:/^#[0-9a-fA-F]{6}$/'];

        return [
            // La vista previa no necesita título.
            'titulo' => [$this->routeIs('codigos.vista-previa') ? 'nullable' : 'required', 'string', 'max:120'],
            'tipo' => ['required', Rule::in(array_keys(CodigoQr::TIPOS))],

            'datos.texto' => ['required_if:tipo,texto', 'nullable', 'string', 'max:1000'],
            'datos.url' => ['required_if:tipo,url', 'nullable', 'url', 'max:1000'],
            'datos.telefono' => ['required_if:tipo,whatsapp', 'nullable', 'regex:/^\+?[0-9 ()-]{7,20}$/'],
            'datos.mensaje' => ['nullable', 'string', 'max:500'],
            'datos.email' => ['required_if:tipo,email', 'nullable', 'email', 'max:150'],
            'datos.asunto' => ['nullable', 'string', 'max:150'],
            'datos.cuerpo' => ['nullable', 'string', 'max:500'],
            'datos.ssid' => ['required_if:tipo,wifi', 'nullable', 'string', 'max:32'],
            'datos.cifrado' => ['required_if:tipo,wifi', 'nullable', Rule::in(['WPA', 'WEP', 'nopass'])],
            'datos.clave' => [Rule::requiredIf(fn () => $this->input('tipo') === 'wifi' && $this->input('datos.cifrado') !== 'nopass'), 'nullable', 'string', 'max:63'],
            'datos.oculta' => ['nullable', 'boolean'],

            'tamano' => ['required', 'integer', 'between:100,1000'],
            'color_qr' => $color,
            'color_fondo' => $color,
            'margen' => ['required', 'integer', 'between:0,50'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:1024'],
            'quitar_logo' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'titulo' => 'título',
            'datos.texto' => 'texto',
            'datos.url' => 'URL',
            'datos.telefono' => 'número de WhatsApp',
            'datos.mensaje' => 'mensaje',
            'datos.email' => 'email',
            'datos.asunto' => 'asunto',
            'datos.cuerpo' => 'mensaje del email',
            'datos.ssid' => 'nombre de la red (SSID)',
            'datos.cifrado' => 'cifrado',
            'datos.clave' => 'contraseña WiFi',
            'tamano' => 'tamaño',
            'color_qr' => 'color del QR',
            'color_fondo' => 'color de fondo',
            'margen' => 'margen',
        ];
    }

    public function messages(): array
    {
        return [
            'datos.clave.required' => 'La contraseña WiFi es obligatoria salvo que la red no tenga cifrado.',
        ];
    }

    /** Solo guarda los campos del tipo elegido. */
    public function datosDelTipo(): array
    {
        $campos = [
            'texto' => ['texto'],
            'url' => ['url'],
            'whatsapp' => ['telefono', 'mensaje'],
            'email' => ['email', 'asunto', 'cuerpo'],
            'wifi' => ['ssid', 'cifrado', 'clave', 'oculta'],
        ][$this->input('tipo')] ?? [];

        $datos = collect($this->validated('datos', []))->only($campos);

        if ($this->input('tipo') === 'wifi') {
            $datos['oculta'] = $this->boolean('datos.oculta');
            if (($datos['cifrado'] ?? null) === 'nopass') {
                unset($datos['clave']);
            }
        }

        return $datos->toArray();
    }
}
