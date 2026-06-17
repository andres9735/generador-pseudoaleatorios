<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EjecucionDistribucionNormal extends Model
{
    protected $table = 'ejecuciones_distribucion_normal';

    protected $fillable = [
        'semillas_json',
        'k',
        'modulo',
        'cantidad_alturas',
        'cantidad_ri',
        'media_teorica',
        'desvio_teorico',
        'varianza_teorica',
        'media_simulada',
        'varianza_simulada',
        'desvio_simulado',
        'minimo',
        'maximo',
    ];

    protected $casts = [
        'semillas_json' => 'array',
        'k' => 'integer',
        'modulo' => 'integer',
        'cantidad_alturas' => 'integer',
        'cantidad_ri' => 'integer',
        'media_teorica' => 'decimal:4',
        'desvio_teorico' => 'decimal:4',
        'varianza_teorica' => 'decimal:4',
        'media_simulada' => 'decimal:4',
        'varianza_simulada' => 'decimal:4',
        'desvio_simulado' => 'decimal:4',
        'minimo' => 'decimal:4',
        'maximo' => 'decimal:4',
    ];

    public function alturas(): HasMany
    {
        return $this->hasMany(AlturaGenerada::class, 'ejecucion_distribucion_normal_id');
    }
}
