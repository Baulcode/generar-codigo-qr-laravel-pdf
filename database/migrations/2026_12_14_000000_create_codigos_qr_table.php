<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('codigos_qr', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('tipo', 20);              // texto, url, whatsapp, email, wifi
            $table->json('datos');                   // campos propios de cada tipo
            $table->text('contenido');               // texto final codificado en el QR
            $table->unsignedSmallInteger('tamano')->default(300);
            $table->string('color_qr', 7)->default('#000000');
            $table->string('color_fondo', 7)->default('#ffffff');
            $table->unsignedTinyInteger('margen')->default(10);
            $table->string('logo')->nullable();      // ruta en el disco "local"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('codigos_qr');
    }
};
