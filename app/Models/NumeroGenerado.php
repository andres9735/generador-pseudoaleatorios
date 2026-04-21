<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NumeroGenerado extends Model
{
    protected $table = 'numeros_generados';

    protected $fillable = [
        'ejecucion_generador_id',
        'iteracion',
        'valor_entero',
        'valor_normalizado',
        'valor_rango',
    ];

    protected $casts = [
        'ejecucion_generador_id' => 'integer',
        'iteracion' => 'integer',
        'valor_entero' => 'integer',
        'valor_normalizado' => 'decimal:8',
        'valor_rango' => 'integer',
    ];

    public function ejecucion(): BelongsTo
    {
        return $this->belongsTo(EjecucionGenerador::class, 'ejecucion_generador_id');
    }
}
