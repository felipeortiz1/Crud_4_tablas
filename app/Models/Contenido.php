<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contenido extends Model
{
    protected $table = 'contenido';
    public $timestamps = false;

    protected $fillable = [
        'titulo',
        'tipo',
        'genero',
        'año_lanzamiento',
        'duracion_minutos',
        'clasificacion_id',
        'fecha_agregado',
    ];

    // Relaciones
    public function clasificacion()
    {
        return $this->belongsTo(Clasificacion::class, 'clasificacion_id');
    }

    public function visualizaciones()
    {
        return $this->hasMany(Visualizacion::class, 'contenido_id');
    }
}

