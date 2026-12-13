<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sancion extends Model
{
    protected $fillable = [
        'equipo_id',
        'tipo',
        'motivo',
        'puntos_retenidos',
        'duracion_partido',
        'fecha',
    ];

    public function equipo()
    {
        return $this->belongsTo(Equipo::class);
    }
}
