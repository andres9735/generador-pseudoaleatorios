<?php

namespace App\Services\Modelos;

use InvalidArgumentException;

class RepresaVonNeumannSimulacionService
{
    public function simular(array $valoresGenerados, array $parametros): array
    {
        $diasSimulados = [];

        $caudalBase = (float) $parametros['caudal_inicial'];
        $aguaEscurridaAcumulada = 0.0;
        $cantidadDias = (int) $parametros['dias'];
        $valoresGenerados = array_values($valoresGenerados);

        if (count($valoresGenerados) < $cantidadDias * 2) {
            throw new InvalidArgumentException(
                'Se requieren dos valores generados por cada dia simulado.'
            );
        }

        for ($indice = 0; $indice < $cantidadDias; $indice++) {
            $dia = $indice + 1;

            $filaIncremento = $valoresGenerados[$indice * 2];
            $filaClima = $valoresGenerados[($indice * 2) + 1];

            $valorGeneradoIncremento = (int) $filaIncremento['numero_generado'];
            $riIncremento = (float) $filaIncremento['ri'];
            $valorGeneradoClima = (int) $filaClima['numero_generado'];
            $riClima = (float) $filaClima['ri'];

            $incremento = $this->obtenerIncremento($riIncremento);
            $condicionClimatica = $this->obtenerCondicionClimatica($riClima);
            $clima = $condicionClimatica['clima'];
            $caudalExtra = $condicionClimatica['caudal_extra'];

            $caudalTotal = min(
                (float) $parametros['capacidad_maxima'],
                $caudalBase + $incremento + $caudalExtra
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
            $aguaEscurridaAcumulada += $escurrimiento;

            $caudalFinal = max(0, $caudalTotal - $escurrimiento);

            $alertaRoja = $caudalTotal > (float) $parametros['alerta_roja'];

            $perdidaProduccion = max(
                0,
                $escurrimiento - (float) $parametros['capacidad_turbina']
            );

            $diasSimulados[] = [
                'dia' => $dia,
                'valor_generado_incremento' => $valorGeneradoIncremento,
                'ri_incremento' => $riIncremento,
                'incremento' => $incremento,
                'valor_generado_clima' => $valorGeneradoClima,
                'ri_clima' => $riClima,
                'clima' => $clima,
                'caudal_extra' => $caudalExtra,
                'caudal_base' => $caudalBase,
                'caudal_total' => $caudalTotal,
                'compuertas_activas' => $compuertasActivas,
                'escurrimiento' => $escurrimiento,
                'agua_escurrida_acumulada' => $aguaEscurridaAcumulada,
                'caudal_final' => $caudalFinal,
                'alerta_roja' => $alertaRoja,
                'perdida_produccion' => $perdidaProduccion,
            ];

        }

        return [
            'dias' => $diasSimulados,
            'resumen' => $this->prepararResumen($diasSimulados, $parametros),
            'frecuencias_incrementos' => $this->prepararFrecuenciasIncrementos($diasSimulados),
            'frecuencias_compuertas' => $this->prepararFrecuenciasCompuertas($diasSimulados),
            'tabla_marcas' => $this->tablaMarcasClase(),
            'tabla_climatica' => $this->tablaClimatica(),
        ];
    }

    public function obtenerCondicionClimatica(float $ri): array
    {
        if ($ri <= 0.40) {
            return ['clima' => 'Dia normal', 'caudal_extra' => 0];
        }

        if ($ri <= 0.65) {
            return ['clima' => 'Lluvia moderada', 'caudal_extra' => 5000];
        }

        if ($ri <= 0.95) {
            return ['clima' => 'Lluvia fuerte', 'caudal_extra' => 10000];
        }

        return [
            'clima' => 'Crecida extraordinaria',
            'caudal_extra' => 15000,
        ];
    }

    public function obtenerIncremento(float $ri): int
    {
        if ($ri <= 0.078) {
            return -1500;
        }

        if ($ri <= 0.252) {
            return -500;
        }

        if ($ri <= 0.500) {
            return 500;
        }

        if ($ri <= 0.748) {
            return 1000;
        }

        if ($ri <= 0.922) {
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
        if (empty($diasSimulados)) {
            return [
                'dias_simulados' => 0,
                'caudal_inicial' => (float) $parametros['caudal_inicial'],
                'caudal_maximo_total' => 0,
                'caudal_minimo_final' => 0,
                'caudal_maximo_final' => 0,
                'dias_alerta_roja' => 0,
                'agua_total_escurrida' => 0,
                'perdida_total_produccion' => 0,
            ];
        }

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
                'intervalo' => '0.000 <= Ri <= 0.078',
            ],
            [
                'incremento' => -500,
                'probabilidad' => 0.174,
                'acumulada' => 0.252,
                'intervalo' => '0.078 < Ri <= 0.252',
            ],
            [
                'incremento' => 500,
                'probabilidad' => 0.248,
                'acumulada' => 0.500,
                'intervalo' => '0.252 < Ri <= 0.500',
            ],
            [
                'incremento' => 1000,
                'probabilidad' => 0.248,
                'acumulada' => 0.748,
                'intervalo' => '0.500 < Ri <= 0.748',
            ],
            [
                'incremento' => 1500,
                'probabilidad' => 0.174,
                'acumulada' => 0.922,
                'intervalo' => '0.748 < Ri <= 0.922',
            ],
            [
                'incremento' => 2000,
                'probabilidad' => 0.078,
                'acumulada' => 1.000,
                'intervalo' => '0.922 < Ri <= 1.000',
            ],
        ];
    }

    public function tablaClimatica(): array
    {
        return [
            [
                'clima' => 'Dia normal',
                'caudal_extra' => 0,
                'intervalo' => '0.0000 <= Ri <= 0.4000',
            ],
            [
                'clima' => 'Lluvia moderada',
                'caudal_extra' => 5000,
                'intervalo' => '0.4000 < Ri <= 0.6500',
            ],
            [
                'clima' => 'Lluvia fuerte',
                'caudal_extra' => 10000,
                'intervalo' => '0.6500 < Ri <= 0.9500',
            ],
            [
                'clima' => 'Crecida extraordinaria',
                'caudal_extra' => 15000,
                'intervalo' => '0.9500 < Ri <= 1.0000',
            ],
        ];
    }
}
