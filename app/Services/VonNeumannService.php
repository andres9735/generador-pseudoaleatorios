<?php

namespace App\Services;

use App\Models\EjecucionGenerador;
use App\Models\MetodoGeneracion;
use App\Models\NumeroGenerado;
use Illuminate\Support\Facades\DB;

class VonNeumannService
{
    /**
     * @return array{ejecucion: EjecucionGenerador, resultados: array<int, array<string, mixed>>}
     */
    public function generate(string $semillaInicial, int $iteraciones): array
    {
        return DB::transaction(function () use ($semillaInicial, $iteraciones): array {
            $metodo = MetodoGeneracion::query()
                ->where('nombre', 'Von Neumann')
                ->firstOrFail();

            $ejecucion = EjecucionGenerador::query()->create([
                'metodo_generacion_id' => $metodo->id,
                'semilla_json' => [
                    'semilla_inicial' => $semillaInicial,
                ],
                'modulo' => 10000,
                'k' => null,
                'cantidad_numeros' => $iteraciones,
                'rango_desde' => null,
                'rango_hasta' => null,
                'observaciones' => 'Metodo de Von Neumann (cuadrados medios).',
            ]);

            $resultados = [];
            $semillaActual = $semillaInicial;

            for ($iteracion = 1; $iteracion <= $iteraciones; $iteracion++) {
                $cuadrado = (int) $semillaActual * (int) $semillaActual;
                $cuadradoOchoCifras = str_pad((string) $cuadrado, 8, '0', STR_PAD_LEFT);
                $digitosCentrales = substr($cuadradoOchoCifras, 2, 4);
                $numeroGenerado = $digitosCentrales;
                $ri = number_format(((int) $numeroGenerado) / 10000, 4, '.', '');
                $aplicoAjuste = str_ends_with($numeroGenerado, '00');
                $proximaSemilla = $aplicoAjuste
                    ? str_pad((string) (((int) $numeroGenerado) + 13), 4, '0', STR_PAD_LEFT)
                    : $numeroGenerado;

                NumeroGenerado::query()->create([
                    'ejecucion_generador_id' => $ejecucion->id,
                    'iteracion' => $iteracion,
                    'valor_entero' => (int) $numeroGenerado,
                    'valor_normalizado' => $ri,
                    'valor_rango' => null,
                ]);

                $resultados[] = [
                    'iteracion' => $iteracion,
                    'semilla_usada' => $semillaActual,
                    'cuadrado' => (string) $cuadrado,
                    'cuadrado_ocho_cifras' => $cuadradoOchoCifras,
                    'digitos_centrales' => $digitosCentrales,
                    'numero_generado' => $numeroGenerado,
                    'ri' => $ri,
                    'aplico_ajuste' => $aplicoAjuste,
                    'proxima_semilla' => $proximaSemilla,
                ];

                $semillaActual = $proximaSemilla;
            }

            return [
                'ejecucion' => $ejecucion,
                'resultados' => $resultados,
            ];
        });
    }
}
