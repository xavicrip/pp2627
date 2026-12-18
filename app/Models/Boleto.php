<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Boleto extends Model
{
    //
    protected $fillable = [
        'codigo',
        'pasajero',
        'origen',
        'destino',
        'fecha_viaje',
        'precio',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha_viaje' => 'date',
            'precio' => 'decimal:2',
        ];
    }
}
