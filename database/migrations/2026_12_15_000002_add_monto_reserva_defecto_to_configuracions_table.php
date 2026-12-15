<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('configuracions', function (Blueprint $table) {
            $table->unsignedInteger('monto_reserva_defecto')->default(10000)->after('inversion_inicial');
        });
    }

    public function down(): void
    {
        Schema::table('configuracions', function (Blueprint $table) {
            $table->dropColumn('monto_reserva_defecto');
        });
    }
};
