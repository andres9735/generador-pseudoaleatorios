<?php

namespace App\Services\Generadores;

class CongruencialAditivoService
{
    public function generar(
        array $semillas,
        int $k,
        int $modulo,
        int $cantidad,
        ?int $rangoDesde = null,
        ?int $rangoHasta = null
    ): array {
        $serie = $semillas;
        $resultado = [];

        for ($i = 0; $i < $cantidad; $i++) {
            $indiceActual = count($serie) - 1;
            $indiceAnterior = $indiceActual - $k;

            $valorActual = $serie[$indiceActual];
            $valorAnterior = $serie[$indiceAnterior];

            $nuevoValor = ($valorActual + $valorAnterior) % $modulo;
            $valorNormalizado = $nuevoValor / $modulo;

            $valorRango = null;
            if ($rangoDesde !== null && $rangoHasta !== null) {
                $valorRango = (int) floor($valorNormalizado * (($rangoHasta - $rangoDesde) + 1)) + $rangoDesde;

                if ($valorRango > $rangoHasta) {
                    $valorRango = $rangoHasta;
                }
            }

            $serie[] = $nuevoValor;

            $resultado[] = [
                'iteracion' => $i + 1,
                'indice_actual' => $indiceActual,
                'indice_anterior' => $indiceAnterior,
                'valor_actual' => $valorActual,
                'valor_anterior' => $valorAnterior,
                'calculo' => "($valorActual + $valorAnterior) mod $modulo",
                'valor_generado' => $nuevoValor,
                'valor_normalizado' => $valorNormalizado,
                'valor_rango' => $valorRango,
            ];
        }

        return [
            'semillas_iniciales' => $semillas,
            'serie_completa' => $serie,
            'generados' => $resultado,
        ];
    }
}
