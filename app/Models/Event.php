<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    // Campos que se pueden guardar con Event::create().
    protected $fillable = [
        'title',
        'description',
        'starts_at',
        'venue',
        'capacity',
        'status',
    ];

    // Convierte la fecha en objeto de fecha y la capacidad en entero.
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'capacity' => 'integer',
        ];
    }
}
