<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';
    public $timestamps = false; // no tienes created_at ni updated_at

    protected $fillable = [
        'email',
        'nombre',
        'fecha_registro',
        'pais',
        'suscripcion_tipo',
    ];

    // Relaciones
    public function visualizaciones()
    {
        return $this->hasMany(Visualizacion::class, 'usuario_id');
    }
}

