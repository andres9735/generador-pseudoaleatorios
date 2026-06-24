<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSimulacionRepresaAditivoRequest;
use App\Services\Generadores\CongruencialAditivoService;
use App\Services\Modelos\RepresaAditivoSimulacionService;

class SimulacionRepresaAditivoController extends Controller
{
    public function create()
    {
        return view('modelos.represa-aditivo-form');
    }

    public function store(
        StoreSimulacionRepresaAditivoRequest $request,
        CongruencialAditivoService $generadorAditivo,
        RepresaAditivoSimulacionService $represaService
    ) {
        $datos = $request->validated();

        $semillas = array_map('trim', explode(',', $datos['semillas']));
        $semillas = array_map('intval', $semillas);

        $k = (int) $datos['k'];
        $modulo = (int) $datos['modulo'];
        $dias = (int) $datos['dias'];

        /*
         * Para el modelo de represas se necesita un número aleatorio Ri
         * por cada día simulado. No usamos intervalo [A,B], por eso
         * se envían null, null en los últimos parámetros.
         */
        $resultadoGenerador = $generadorAditivo->generar(
            $semillas,
            $k,
            $modulo,
            $dias,
            null,
            null
        );

        $parametros = [
            'semillas' => $semillas,
            'k' => $k,
            'modulo' => $modulo,
            'dias' => $dias,

            'caudal_inicial' => (float) $datos['caudal_inicial'],
            'capacidad_maxima' => (float) $datos['capacidad_maxima'],
            'alerta_roja' => (float) $datos['alerta_roja'],

            'escurrimiento_por_compuerta' => (float) $datos['escurrimiento_por_compuerta'],
            'capacidad_turbina' => (float) $datos['capacidad_turbina'],

            'umbral_compuerta_1' => (float) $datos['umbral_compuerta_1'],
            'umbral_compuerta_2' => (float) $datos['umbral_compuerta_2'],
            'umbral_compuerta_3' => (float) $datos['umbral_compuerta_3'],
            'umbral_compuerta_4' => (float) $datos['umbral_compuerta_4'],
        ];

        $resultadoRepresa = $represaService->simular(
            $resultadoGenerador['generados'],
            $parametros
        );

        return view('modelos.represa-aditivo-resultado', [
            'parametros' => $parametros,
            'resultadoGenerador' => $resultadoGenerador,
            'dias' => $resultadoRepresa['dias'],
            'resumen' => $resultadoRepresa['resumen'],
            'frecuenciasIncrementos' => $resultadoRepresa['frecuencias_incrementos'],
            'frecuenciasCompuertas' => $resultadoRepresa['frecuencias_compuertas'],
            'tablaMarcas' => $resultadoRepresa['tabla_marcas'],
        ]);
    }
}
