<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EjecucionGenerador extends Model
{
    protected $table = 'ejecuciones_generador';

    protected $fillable = [
        'metodo_generacion_id',
        'semilla_json',
        'modulo',
        'k',
        'cantidad_numeros',
        'rango_desde',
        'rango_hasta',
        'observaciones',
    ];

    protected $casts = [
        'semilla_json' => 'array',
        'modulo' => 'integer',
        'k' => 'integer',
        'cantidad_numeros' => 'integer',
        'rango_desde' => 'integer',
        'rango_hasta' => 'integer',
    ];

    public function metodo(): BelongsTo
    {
        return $this->belongsTo(MetodoGeneracion::class, 'metodo_generacion_id');
    }

    public function numerosGenerados(): HasMany
    {
        return $this->hasMany(NumeroGenerado::class, 'ejecucion_generador_id');
    }

    public function frecuenciasGeneradas(): HasMany
    {
        return $this->hasMany(FrecuenciaGenerada::class, 'ejecucion_generador_id');
    }
}
