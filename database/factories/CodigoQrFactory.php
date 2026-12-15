<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CodigoQrFactory extends Factory
{
    public function definition(): array
    {
        $url = $this->faker->url();

        return [
            'titulo' => $this->faker->sentence(3),
            'tipo' => 'url',
            'datos' => ['url' => $url],
            'contenido' => $url,
            'tamano' => 300,
            'color_qr' => '#000000',
            'color_fondo' => '#ffffff',
            'margen' => 10,
            'logo' => null,
        ];
    }
}
