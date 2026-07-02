<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSimulacionRepresaVonNeumannRequest;
use App\Services\Modelos\RepresaVonNeumannSimulacionService;
use App\Services\VonNeumannService;

class SimulacionRepresaVonNeumannController extends Controller
{
    public function create()
    {
        return view('modelos.represa-von-neumann-form');
    }

    public function store(
        StoreSimulacionRepresaVonNeumannRequest $request,
        VonNeumannService $vonNeumannService,
        RepresaVonNeumannSimulacionService $represaService
    )
    {
        $datos = $request->validated();

        $dias = (int) $datos['dias'];
        $semillaInicial = (string) $datos['semilla_inicial'];

        $resultadoVonNeumann = $vonNeumannService->generate(
            $semillaInicial,
            $dias * 2
        );

        $parametros = [
            'semilla_inicial' => $semillaInicial,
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
            $resultadoVonNeumann['resultados'],
            $parametros
        );

        return view('modelos.represa-von-neumann-resultado', [
            'parametros' => $parametros,
            'ejecucionVonNeumann' => $resultadoVonNeumann['ejecucion'],
            'valoresVonNeumann' => $resultadoVonNeumann['resultados'],
            'dias' => $resultadoRepresa['dias'],
            'resumen' => $resultadoRepresa['resumen'],
            'frecuenciasIncrementos' => $resultadoRepresa['frecuencias_incrementos'],
            'frecuenciasCompuertas' => $resultadoRepresa['frecuencias_compuertas'],
            'tablaMarcas' => $resultadoRepresa['tabla_marcas'],
            'tablaClimatica' => $resultadoRepresa['tabla_climatica'],
        ]);
    }
}
