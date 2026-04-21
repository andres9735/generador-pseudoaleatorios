<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MetodoGeneracion extends Model
{
    protected $table = 'metodos_generacion';

    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function ejecuciones(): HasMany
    {
        return $this->hasMany(EjecucionGenerador::class, 'metodo_generacion_id');
    }
}
