<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNormalAlturasRequest;
use App\Models\AlturaGenerada;
use App\Models\EjecucionDistribucionNormal;
use App\Services\Distribuciones\NormalBoxMullerService;
use App\Services\Generadores\CongruencialAditivoService;
use Illuminate\Support\Facades\DB;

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

        $ejecucion = DB::transaction(function () use (
            $semillas,
            $k,
            $modulo,
            $cantidadAlturas,
            $cantidadRi,
            $media,
            $desvio,
            $estadisticas,
            $alturas
        ) {
            $ejecucion = EjecucionDistribucionNormal::create([
                'semillas_json' => $semillas,
                'k' => $k,
                'modulo' => $modulo,
                'cantidad_alturas' => $cantidadAlturas,
                'cantidad_ri' => $cantidadRi,
                'media_teorica' => $media,
                'desvio_teorico' => $desvio,
                'varianza_teorica' => $desvio ** 2,
                'media_simulada' => $estadisticas['media_simulada'],
                'varianza_simulada' => $estadisticas['varianza_simulada'],
                'desvio_simulado' => $estadisticas['desvio_simulado'],
                'minimo' => $estadisticas['minimo'],
                'maximo' => $estadisticas['maximo'],
            ]);

            $fechaActual = now();

            $alturasParaGuardar = array_map(function ($fila) use ($ejecucion, $fechaActual) {
                return [
                    'ejecucion_distribucion_normal_id' => $ejecucion->id,
                    'iteracion' => $fila['i'],
                    'u1' => $fila['u1'],
                    'u2' => $fila['u2'],
                    'z' => $fila['z'],
                    'altura' => $fila['altura'],
                    'created_at' => $fechaActual,
                    'updated_at' => $fechaActual,
                ];
            }, $alturas);

            AlturaGenerada::insert($alturasParaGuardar);

            return $ejecucion;
        });

        return redirect()
            ->route('distribuciones.normal-alturas.show', $ejecucion->id)
            ->with('success', 'La simulación fue generada y guardada correctamente.');
    }

    public function index()
    {
        $ejecuciones = EjecucionDistribucionNormal::latest()->paginate(10);

        return view('distribuciones.normal-alturas-historial', [
            'ejecuciones' => $ejecuciones,
        ]);
    }

    public function show(int $id, NormalBoxMullerService $normalService)
    {
        $ejecucion = EjecucionDistribucionNormal::with([
            'alturas' => function ($query) {
                $query->orderBy('iteracion');
            }
        ])->findOrFail($id);

        $alturas = $ejecucion->alturas
            ->map(function ($altura) {
                return [
                    'i' => $altura->iteracion,
                    'u1' => (float) $altura->u1,
                    'u2' => (float) $altura->u2,
                    'z' => (float) $altura->z,
                    'altura' => (float) $altura->altura,
                ];
            })
            ->toArray();

        $histograma = $normalService->prepararHistograma($alturas, 4);

        return view('distribuciones.normal-alturas-resultado', [
            'ejecucion' => $ejecucion,
            'resultadoGenerador' => null,
            'parametros' => [
                'semillas' => $ejecucion->semillas_json,
                'k' => $ejecucion->k,
                'modulo' => $ejecucion->modulo,
                'cantidad_alturas' => $ejecucion->cantidad_alturas,
                'cantidad_ri' => $ejecucion->cantidad_ri,
                'media' => (float) $ejecucion->media_teorica,
                'desvio' => (float) $ejecucion->desvio_teorico,
                'varianza_teorica' => (float) $ejecucion->varianza_teorica,
            ],
            'alturas' => $alturas,
            'estadisticas' => [
                'cantidad' => $ejecucion->cantidad_alturas,
                'media_simulada' => (float) $ejecucion->media_simulada,
                'varianza_simulada' => (float) $ejecucion->varianza_simulada,
                'desvio_simulado' => (float) $ejecucion->desvio_simulado,
                'minimo' => (float) $ejecucion->minimo,
                'maximo' => (float) $ejecucion->maximo,
                'media_teorica' => (float) $ejecucion->media_teorica,
                'varianza_teorica' => (float) $ejecucion->varianza_teorica,
                'desvio_teorico' => (float) $ejecucion->desvio_teorico,
            ],
            'histograma' => $histograma,
        ]);
    }
}
