<?php

namespace App\Services\Distribuciones;

class NormalBoxMullerService
{
    public function generarAlturas(array $valoresNormalizados, float $media, float $desvio, int $cantidadAlturas): array
    {
        $resultados = [];

        for ($i = 0; $i < $cantidadAlturas; $i++) {
            $indiceU1 = $i * 2;
            $indiceU2 = $indiceU1 + 1;

            if (!isset($valoresNormalizados[$indiceU1], $valoresNormalizados[$indiceU2])) {
                break;
            }

            $u1Original = (float) $valoresNormalizados[$indiceU1];
            $u2 = (float) $valoresNormalizados[$indiceU2];

            // Box-Muller usa ln(u1). Como ln(0) no existe, se evita u1 = 0.
            $u1 = max($u1Original, 0.0001);

            $z = sqrt(-2 * log($u1)) * cos(2 * pi() * $u2);
            $altura = $media + ($desvio * $z);

            $resultados[] = [
                'i' => $i + 1,
                'u1' => $u1Original,
                'u1_usado' => $u1,
                'u2' => $u2,
                'z' => $z,
                'altura' => $altura,
            ];
        }

        return $resultados;
    }

    public function calcularEstadisticas(array $resultados, float $mediaTeorica, float $desvioTeorico): array
    {
        $alturas = array_column($resultados, 'altura');
        $cantidad = count($alturas);

        if ($cantidad === 0) {
            return [
                'cantidad' => 0,
                'media_simulada' => 0,
                'varianza_simulada' => 0,
                'desvio_simulado' => 0,
                'minimo' => 0,
                'maximo' => 0,
                'media_teorica' => $mediaTeorica,
                'varianza_teorica' => $desvioTeorico ** 2,
                'desvio_teorico' => $desvioTeorico,
            ];
        }

        $mediaSimulada = array_sum($alturas) / $cantidad;

        $sumaCuadrados = 0;

        foreach ($alturas as $altura) {
            $sumaCuadrados += ($altura - $mediaSimulada) ** 2;
        }

        $varianzaSimulada = $sumaCuadrados / $cantidad;
        $desvioSimulado = sqrt($varianzaSimulada);

        return [
            'cantidad' => $cantidad,
            'media_simulada' => $mediaSimulada,
            'varianza_simulada' => $varianzaSimulada,
            'desvio_simulado' => $desvioSimulado,
            'minimo' => min($alturas),
            'maximo' => max($alturas),
            'media_teorica' => $mediaTeorica,
            'varianza_teorica' => $desvioTeorico ** 2,
            'desvio_teorico' => $desvioTeorico,
        ];
    }

    public function prepararHistograma(array $resultados, float $amplitud = 4): array
    {
        $alturas = array_column($resultados, 'altura');

        if (empty($alturas)) {
            return [
                'intervalos' => [],
                'frecuencias' => [],
                'tabla' => [],
            ];
        }

        $minimo = floor(min($alturas) / $amplitud) * $amplitud;
        $maximo = ceil(max($alturas) / $amplitud) * $amplitud;

        $tabla = [];
        $intervalos = [];
        $frecuencias = [];

        for ($desde = $minimo; $desde < $maximo; $desde += $amplitud) {
            $hasta = $desde + $amplitud;

            $frecuencia = 0;

            foreach ($alturas as $altura) {
                if ($altura >= $desde && $altura < $hasta) {
                    $frecuencia++;
                }
            }

            $intervalo = number_format($desde, 0) . ' - ' . number_format($hasta, 0);

            $tabla[] = [
                'desde' => $desde,
                'hasta' => $hasta,
                'intervalo' => $intervalo,
                'frecuencia' => $frecuencia,
            ];

            $intervalos[] = $intervalo;
            $frecuencias[] = $frecuencia;
        }

        return [
            'intervalos' => $intervalos,
            'frecuencias' => $frecuencias,
            'tabla' => $tabla,
        ];
    }
}

