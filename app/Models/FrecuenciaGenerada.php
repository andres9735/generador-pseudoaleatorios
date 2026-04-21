<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FrecuenciaGenerada extends Model
{
    protected $table = 'frecuencias_generadas';

    protected $fillable = [
        'ejecucion_generador_id',
        'numero',
        'frecuencia_absoluta',
        'frecuencia_relativa',
    ];

    protected $casts = [
        'ejecucion_generador_id' => 'integer',
        'numero' => 'integer',
        'frecuencia_absoluta' => 'integer',
        'frecuencia_relativa' => 'decimal:6',
    ];

    public function ejecucion(): BelongsTo
    {
        return $this->belongsTo(EjecucionGenerador::class, 'ejecucion_generador_id');
    }
}
