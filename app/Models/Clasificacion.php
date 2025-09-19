<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clasificacion extends Model
{
    protected $table = 'clasificacion';
    public $timestamps = false;

    protected $fillable = [
        'clasificacion',
        'descripcion',
    ];

    // Relaciones
    public function contenidos()
    {
        return $this->hasMany(Contenido::class, 'clasificacion_id');
    }
}

