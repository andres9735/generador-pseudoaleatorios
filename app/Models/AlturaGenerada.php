<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlturaGenerada extends Model
{
    protected $table = 'alturas_generadas';

    protected $fillable = [
        'ejecucion_distribucion_normal_id',
        'iteracion',
        'u1',
        'u2',
        'z',
        'altura',
    ];

    protected $casts = [
        'ejecucion_distribucion_normal_id' => 'integer',
        'iteracion' => 'integer',
        'u1' => 'decimal:6',
        'u2' => 'decimal:6',
        'z' => 'decimal:6',
        'altura' => 'decimal:4',
    ];

    public function ejecucion(): BelongsTo
    {
        return $this->belongsTo(EjecucionDistribucionNormal::class, 'ejecucion_distribucion_normal_id');
    }
}
