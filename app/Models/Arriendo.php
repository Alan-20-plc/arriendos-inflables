<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arriendo extends Model
{
    protected $table = 'arriendos';

    protected $fillable = [
        'cliente_nombre',
        'cliente_telefono',
        'fecha_evento',
        'hora_inicio',
        'direccion',
        'equipo',
        'precio_total',
        'monto_abono',
        'monto_saldo',
        'abono_pagado',
        'saldo_pagado',
        'metodo_pago_abono',
        'metodo_pago_saldo',
        'mp_preference_abono_id',
        'mp_preference_saldo_id',
        'mp_init_point_abono',
        'mp_init_point_saldo',
        'mp_payment_abono_id',
        'mp_payment_saldo_id',
        'estado',
        'notas',
    ];

    protected $casts = [
        'fecha_evento' => 'date:Y-m-d',
        'precio_total' => 'integer',
        'monto_abono' => 'integer',
        'monto_saldo' => 'integer',
        'abono_pagado' => 'boolean',
        'saldo_pagado' => 'boolean',
    ];

    /**
     * Sincroniza el estado según los pagos confirmados.
     */
    public function recalcularEstado(): void
    {
        if ($this->abono_pagado && ($this->saldo_pagado || $this->monto_saldo <= 0)) {
            $this->estado = 'pagado';
        } elseif ($this->abono_pagado) {
            $this->estado = 'reservado';
        } else {
            $this->estado = 'pendiente';
        }
    }

    /**
     * Calcula el dinero efectivamente recibido de este arriendo.
     */
    public function getDineroRecibidoAttribute(): int
    {
        $recibido = 0;
        if ($this->abono_pagado) {
            $recibido += $this->monto_abono;
        }
        if ($this->saldo_pagado) {
            $recibido += $this->monto_saldo;
        }

        return $recibido;
    }

    /**
     * Calcula el monto pendiente por cobrar de este arriendo.
     */
    public function getPorCobrarAttribute(): int
    {
        return max(0, $this->precio_total - $this->dinero_recibido);
    }
}
