<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Juego extends Model
{
    protected $table = 'juegos';

    protected $fillable = [
        'nombre',
        'tipo_equipo',
        'precio_base',
        'activo',
    ];

    protected $casts = [
        'precio_base' => 'integer',
        'activo' => 'boolean',
    ];
}
