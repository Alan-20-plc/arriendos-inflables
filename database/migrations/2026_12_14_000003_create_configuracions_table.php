<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuracions', function (Blueprint $table) {
            $table->id();
            $table->string('banco_nombre', 100)->default('Banco de Chile');
            $table->string('banco_titular', 150)->nullable();
            $table->string('banco_rut', 30)->nullable();
            $table->string('banco_tipo_cuenta', 50)->default('Cuenta Corriente');
            $table->string('banco_numero_cuenta', 60)->nullable();
            $table->string('banco_correo', 150)->nullable();
            $table->text('banco_link_cobro')->nullable();
            $table->unsignedTinyInteger('porcentaje_ella')->default(50);
            $table->unsignedTinyInteger('porcentaje_papa')->default(50);
            $table->unsignedInteger('inversion_inicial')->default(1800000);
            $table->string('whatsapp_contacto', 30)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracions');
    }
};
