<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNormalAlturasRequest;
use App\Services\Distribuciones\NormalBoxMullerService;
use App\Services\Generadores\CongruencialAditivoService;

class NormalAlturasController extends Controller
{
    public function create()
    {
        return view('distribuciones.normal-alturas-form');
    }

    public function store(
        StoreNormalAlturasRequest $request,
        CongruencialAditivoService $generadorAditivo,
        NormalBoxMullerService $normalService
    ) {
        $datos = $request->validated();

        $semillas = array_map('trim', explode(',', $datos['semillas']));
        $semillas = array_map('intval', $semillas);

        $k = (int) $datos['k'];
        $modulo = (int) $datos['modulo'];
        $cantidadAlturas = (int) $datos['cantidad_alturas'];
        $media = (float) $datos['media'];
        $desvio = (float) $datos['desvio'];

        if (count($semillas) !== ($k + 1)) {
            return back()
                ->withErrors([
                    'semillas' => 'Debe ingresar exactamente ' . ($k + 1) . ' semillas iniciales porque el método requiere k + 1 valores.'
                ])
                ->withInput();
        }

        foreach ($semillas as $semilla) {
            if ($semilla < 0 || $semilla >= $modulo) {
                return back()
                    ->withErrors([
                        'semillas' => 'Cada semilla debe ser un entero no negativo y menor que el módulo.'
                    ])
                    ->withInput();
            }
        }

        /*
         * Box-Muller necesita dos valores uniformes por cada valor normal.
         */
        $cantidadRi = $cantidadAlturas * 2;

        /*
         * Se reutiliza el generador aditivo.
         * No se usa intervalo [A,B], porque necesitamos los Ri normalizados.
         */
        $resultadoGenerador = $generadorAditivo->generar(
            $semillas,
            $k,
            $modulo,
            $cantidadRi,
            null,
            null
        );

        $valoresNormalizados = array_map(function ($fila) {
            return (float) $fila['valor_normalizado'];
        }, $resultadoGenerador['generados']);

        $alturas = $normalService->generarAlturas(
            $valoresNormalizados,
            $media,
            $desvio,
            $cantidadAlturas
        );

        $estadisticas = $normalService->calcularEstadisticas(
            $alturas,
            $media,
            $desvio
        );

        $histograma = $normalService->prepararHistograma($alturas, 4);

        return view('distribuciones.normal-alturas-resultado', [
            'parametros' => [
                'semillas' => $semillas,
                'k' => $k,
                'modulo' => $modulo,
                'cantidad_alturas' => $cantidadAlturas,
                'cantidad_ri' => $cantidadRi,
                'media' => $media,
                'desvio' => $desvio,
                'varianza_teorica' => $desvio ** 2,
            ],
            'resultadoGenerador' => $resultadoGenerador,
            'alturas' => $alturas,
            'estadisticas' => $estadisticas,
            'histograma' => $histograma,
        ]);
    }
}
