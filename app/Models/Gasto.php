<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gasto extends Model
{
    protected $table = 'gastos';

    protected $fillable = [
        'categoria',
        'monto',
        'fecha',
        'descripcion',
    ];

    protected $casts = [
        'fecha' => 'date:Y-m-d',
        'monto' => 'integer',
    ];
}
