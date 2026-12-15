<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table = 'configuracions';

    protected $fillable = [
        'banco_nombre',
        'banco_titular',
        'banco_rut',
        'banco_tipo_cuenta',
        'banco_numero_cuenta',
        'banco_correo',
        'banco_link_cobro',
        'porcentaje_ella',
        'porcentaje_papa',
        'inversion_inicial',
        'monto_reserva_defecto',
        'whatsapp_contacto',
    ];

    protected $casts = [
        'porcentaje_ella' => 'integer',
        'porcentaje_papa' => 'integer',
        'inversion_inicial' => 'integer',
        'monto_reserva_defecto' => 'integer',
    ];

    /**
     * Obtiene el registro único de configuración, creándolo con valores por defecto si no existe.
     */
    public static function actual(): self
    {
        return self::query()->firstOrCreate([], [
            'banco_nombre' => 'Banco de Chile',
            'banco_tipo_cuenta' => 'Cuenta Corriente',
            'porcentaje_ella' => 50,
            'porcentaje_papa' => 50,
            'inversion_inicial' => 1800000,
            'monto_reserva_defecto' => 10000,
        ]);
    }
}
