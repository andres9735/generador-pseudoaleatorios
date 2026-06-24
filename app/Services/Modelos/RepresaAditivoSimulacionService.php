<?php

namespace App\Services\Modelos;

class RepresaAditivoSimulacionService
{
    public function simular(array $valoresGenerados, array $parametros): array
    {
        $diasSimulados = [];

        $caudalAnterior = (float) $parametros['caudal_inicial'];

        foreach ($valoresGenerados as $indice => $filaGenerada) {
            $dia = $indice + 1;

            $valorGenerado = (int) $filaGenerada['valor_generado'];
            $ri = (float) $filaGenerada['valor_normalizado'];

            $incremento = $this->obtenerIncremento($ri);

            $caudalTotal = min(
                (float) $parametros['capacidad_maxima'],
                $caudalAnterior + $incremento
            );

            $compuertasActivas = $this->calcularCompuertas(
                $caudalTotal,
                [
                    'compuerta_1' => (float) $parametros['umbral_compuerta_1'],
                    'compuerta_2' => (float) $parametros['umbral_compuerta_2'],
                    'compuerta_3' => (float) $parametros['umbral_compuerta_3'],
                    'compuerta_4' => (float) $parametros['umbral_compuerta_4'],
                ]
            );

            $escurrimiento = $compuertasActivas * (float) $parametros['escurrimiento_por_compuerta'];

            $caudalFinal = max(0, $caudalTotal - $escurrimiento);

            $alertaRoja = $caudalTotal > (float) $parametros['alerta_roja'];

            $perdidaProduccion = max(
                0,
                $escurrimiento - (float) $parametros['capacidad_turbina']
            );

            $diasSimulados[] = [
                'dia' => $dia,
                'valor_generado' => $valorGenerado,
                'ri' => $ri,
                'incremento' => $incremento,
                'caudal_anterior' => $caudalAnterior,
                'caudal_total' => $caudalTotal,
                'compuertas_activas' => $compuertasActivas,
                'escurrimiento' => $escurrimiento,
                'caudal_final' => $caudalFinal,
                'alerta_roja' => $alertaRoja,
                'perdida_produccion' => $perdidaProduccion,
            ];

            $caudalAnterior = $caudalFinal;
        }

        return [
            'dias' => $diasSimulados,
            'resumen' => $this->prepararResumen($diasSimulados, $parametros),
            'frecuencias_incrementos' => $this->prepararFrecuenciasIncrementos($diasSimulados),
            'frecuencias_compuertas' => $this->prepararFrecuenciasCompuertas($diasSimulados),
            'tabla_marcas' => $this->tablaMarcasClase(),
        ];
    }

    public function obtenerIncremento(float $ri): int
    {
        if ($ri < 0.078) {
            return -1500;
        }

        if ($ri < 0.252) {
            return -500;
        }

        if ($ri < 0.500) {
            return 500;
        }

        if ($ri < 0.748) {
            return 1000;
        }

        if ($ri < 0.922) {
            return 1500;
        }

        return 2000;
    }

    public function calcularCompuertas(float $caudalTotal, array $umbrales): int
    {
        if ($caudalTotal > $umbrales['compuerta_4']) {
            return 4;
        }

        if ($caudalTotal > $umbrales['compuerta_3']) {
            return 3;
        }

        if ($caudalTotal > $umbrales['compuerta_2']) {
            return 2;
        }

        if ($caudalTotal > $umbrales['compuerta_1']) {
            return 1;
        }

        return 0;
    }

    public function prepararResumen(array $diasSimulados, array $parametros): array
    {
        $caudalesTotales = array_column($diasSimulados, 'caudal_total');
        $caudalesFinales = array_column($diasSimulados, 'caudal_final');

        return [
            'dias_simulados' => count($diasSimulados),
            'caudal_inicial' => (float) $parametros['caudal_inicial'],
            'caudal_maximo_total' => max($caudalesTotales),
            'caudal_minimo_final' => min($caudalesFinales),
            'caudal_maximo_final' => max($caudalesFinales),
            'dias_alerta_roja' => count(array_filter($diasSimulados, function ($fila) {
                return $fila['alerta_roja'] === true;
            })),
            'agua_total_escurrida' => array_sum(array_column($diasSimulados, 'escurrimiento')),
            'perdida_total_produccion' => array_sum(array_column($diasSimulados, 'perdida_produccion')),
        ];
    }

    public function prepararFrecuenciasIncrementos(array $diasSimulados): array
    {
        $tabla = $this->tablaMarcasClase();

        return array_map(function ($fila) use ($diasSimulados) {
            $frecuencia = count(array_filter($diasSimulados, function ($dia) use ($fila) {
                return $dia['incremento'] === $fila['incremento'];
            }));

            return [
                'incremento' => $fila['incremento'],
                'probabilidad_teorica' => $fila['probabilidad'],
                'frecuencia_simulada' => $frecuencia,
            ];
        }, $tabla);
    }

    public function prepararFrecuenciasCompuertas(array $diasSimulados): array
    {
        $frecuencias = [];

        for ($i = 0; $i <= 4; $i++) {
            $frecuencias[] = [
                'compuertas' => $i,
                'frecuencia' => count(array_filter($diasSimulados, function ($dia) use ($i) {
                    return $dia['compuertas_activas'] === $i;
                })),
            ];
        }

        return $frecuencias;
    }

    public function tablaMarcasClase(): array
    {
        return [
            [
                'incremento' => -1500,
                'probabilidad' => 0.078,
                'acumulada' => 0.078,
                'intervalo' => '0.000 ≤ Ri < 0.078',
            ],
            [
                'incremento' => -500,
                'probabilidad' => 0.174,
                'acumulada' => 0.252,
                'intervalo' => '0.078 ≤ Ri < 0.252',
            ],
            [
                'incremento' => 500,
                'probabilidad' => 0.248,
                'acumulada' => 0.500,
                'intervalo' => '0.252 ≤ Ri < 0.500',
            ],
            [
                'incremento' => 1000,
                'probabilidad' => 0.248,
                'acumulada' => 0.748,
                'intervalo' => '0.500 ≤ Ri < 0.748',
            ],
            [
                'incremento' => 1500,
                'probabilidad' => 0.174,
                'acumulada' => 0.922,
                'intervalo' => '0.748 ≤ Ri < 0.922',
            ],
            [
                'incremento' => 2000,
                'probabilidad' => 0.078,
                'acumulada' => 1.000,
                'intervalo' => '0.922 ≤ Ri ≤ 1.000',
            ],
        ];
    }
}
