<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arriendos', function (Blueprint $table) {
            $table->id();
            $table->string('cliente_nombre');
            $table->string('cliente_telefono');
            $table->date('fecha_evento')->index();
            $table->string('hora_inicio', 10);
            $table->string('direccion');
            $table->unsignedInteger('precio_total');
            $table->unsignedInteger('monto_abono');
            $table->unsignedInteger('monto_saldo');
            $table->boolean('abono_pagado')->default(false);
            $table->boolean('saldo_pagado')->default(false);
            $table->string('metodo_pago_abono', 30)->nullable();
            $table->string('metodo_pago_saldo', 30)->nullable();
            $table->string('mp_preference_abono_id', 120)->nullable();
            $table->string('mp_preference_saldo_id', 120)->nullable();
            $table->text('mp_init_point_abono')->nullable();
            $table->text('mp_init_point_saldo')->nullable();
            $table->string('mp_payment_abono_id', 120)->nullable();
            $table->string('mp_payment_saldo_id', 120)->nullable();
            $table->string('estado', 20)->default('pendiente')->index();
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arriendos');
    }
};
