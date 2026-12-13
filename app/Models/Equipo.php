<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    protected $fillable = [
        'Nombre',
        'logo',
        'Logo',
        'Puntos', 
        'Goles_Favor',
        'Goles_Contra',
        'Presupuesto',
        'Entrenador'   
    ];

    public function getLogoAttribute()
    {
        return $this->attributes['logo'] ?? null;
    }

    public function setLogoAttribute($value): void
    {
        $this->attributes['logo'] = $value;
    }

    public function partidosLocal(){
        return $this->hasMany(Partido::class, 'Equipo_Local');
    }

     public function partidosVisitante()
    {
        return $this->hasMany(Partido::class, 'equipo_visitante_id');
    }
}
