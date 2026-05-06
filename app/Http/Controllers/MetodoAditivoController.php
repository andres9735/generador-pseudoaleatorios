<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMetodoAditivoRequest;
use App\Models\EjecucionGenerador;
use App\Models\FrecuenciaGenerada;
use App\Models\MetodoGeneracion;
use App\Models\NumeroGenerado;
use App\Services\Generadores\CongruencialAditivoService;
use Illuminate\Support\Facades\DB;

class MetodoAditivoController extends Controller
{
    public function create()
    {
        return view('generadores.metodo-aditivo-form');
    }

    public function store(StoreMetodoAditivoRequest $request, CongruencialAditivoService $service)
    {
        $datos = $request->validated();

        $semillas = array_map('trim', explode(',', $datos['semillas']));
        $semillas = array_map('intval', $semillas);

        $k = (int) $datos['k'];
        $modulo = (int) $datos['modulo'];
        $cantidad = (int) $datos['cantidad'];

        $rangoDesde = ($datos['rango_desde'] !== null && $datos['rango_desde'] !== '')
            ? (int) $datos['rango_desde']
            : null;

        $rangoHasta = ($datos['rango_hasta'] !== null && $datos['rango_hasta'] !== '')
            ? (int) $datos['rango_hasta']
            : null;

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

        if (($rangoDesde === null && $rangoHasta !== null) || ($rangoDesde !== null && $rangoHasta === null)) {
            return back()
                ->withErrors([
                    'general' => 'Si desea usar intervalo [A,B], debe completar ambos valores.'
                ])
                ->withInput();
        }

        $resultado = $service->generar($semillas, $k, $modulo, $cantidad, $rangoDesde, $rangoHasta);

        DB::beginTransaction();

        try {
            $metodo = MetodoGeneracion::where('nombre', 'Congruencial aditivo')->firstOrFail();

            $ejecucion = EjecucionGenerador::create([
                'metodo_generacion_id' => $metodo->id,
                'semilla_json' => $semillas,
                'modulo' => $modulo,
                'k' => $k,
                'cantidad_numeros' => $cantidad,
                'rango_desde' => $rangoDesde,
                'rango_hasta' => $rangoHasta,
                'observaciones' => 'Ejecución del método congruencial aditivo.',
            ]);

            foreach ($resultado['generados'] as $fila) {
                NumeroGenerado::create([
                    'ejecucion_generador_id' => $ejecucion->id,
                    'iteracion' => $fila['iteracion'],
                    'valor_entero' => $fila['valor_generado'],
                    'valor_normalizado' => $fila['valor_normalizado'],
                    'valor_rango' => $fila['valor_rango'],
                ]);
            }

            $frecuencias = [];

            foreach ($resultado['generados'] as $fila) {
                $numero = $fila['valor_generado'];

                if (!isset($frecuencias[$numero])) {
                    $frecuencias[$numero] = 0;
                }

                $frecuencias[$numero]++;
            }

            foreach ($frecuencias as $numero => $frecuenciaAbsoluta) {
                FrecuenciaGenerada::create([
                    'ejecucion_generador_id' => $ejecucion->id,
                    'numero' => $numero,
                    'frecuencia_absoluta' => $frecuenciaAbsoluta,
                    'frecuencia_relativa' => $frecuenciaAbsoluta / $cantidad,
                ]);
            }

            DB::commit();

            $analisisUniformidad = $this->calcularAnalisisUniformidad($frecuencias, $cantidad);
            $testChiCuadrado = $this->calcularChiCuadrado($frecuencias, $cantidad);
            $graficoChiCuadrado = $this->prepararGraficoChiCuadrado($frecuencias, $cantidad);

            return view('generadores.resultado-aditivo', [
                'resultado' => $resultado,
                'parametros' => [
                    'semillas' => $semillas,
                    'k' => $k,
                    'modulo' => $modulo,
                    'cantidad' => $cantidad,
                    'rango_desde' => $rangoDesde,
                    'rango_hasta' => $rangoHasta,
                ],
                'ejecucionId' => $ejecucion->id,
                'frecuencias' => $frecuencias,
                'analisisUniformidad' => $analisisUniformidad,
                'testChiCuadrado' => $testChiCuadrado,
                'graficoChiCuadrado' => $graficoChiCuadrado,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->withErrors([
                    'general' => 'Ocurrió un error al guardar la ejecución: ' . $e->getMessage()
                ])
                ->withInput();
        }
    }

    public function index()
    {
        $metodo = MetodoGeneracion::where('nombre', 'Congruencial aditivo')->first();

        $ejecuciones = EjecucionGenerador::with(['numerosGenerados', 'frecuenciasGeneradas'])
            ->where('metodo_generacion_id', $metodo->id)
            ->latest()
            ->get();

        return view('generadores.historial-aditivo', compact('ejecuciones'));
    }

    public function show(int $id)
    {
        $ejecucion = EjecucionGenerador::with(['numerosGenerados', 'frecuenciasGeneradas', 'metodo'])
            ->findOrFail($id);

        $frecuencias = $this->construirFrecuenciasDesdeModelo($ejecucion->frecuenciasGeneradas);

        $analisisUniformidad = $this->calcularAnalisisUniformidad($frecuencias, $ejecucion->cantidad_numeros);
        $testChiCuadrado = $this->calcularChiCuadrado($frecuencias, $ejecucion->cantidad_numeros);
        $graficoChiCuadrado = $this->prepararGraficoChiCuadrado($frecuencias, $ejecucion->cantidad_numeros);

        return view('generadores.detalle-aditivo', compact(
            'ejecucion',
            'analisisUniformidad',
            'testChiCuadrado',
            'graficoChiCuadrado'
        ));
    }

    private function calcularAnalisisUniformidad(array $frecuencias, int $cantidadTotal): array
    {
        if (empty($frecuencias) || $cantidadTotal <= 0) {
            return [
                'cantidad_total' => $cantidadTotal,
                'cantidad_valores_distintos' => 0,
                'frecuencia_minima' => 0,
                'frecuencia_maxima' => 0,
                'diferencia_frecuencias' => 0,
                'frecuencia_esperada' => 0,
                'interpretacion' => 'No hay datos suficientes para analizar la uniformidad.',
            ];
        }

        $cantidadValoresDistintos = count($frecuencias);
        $frecuenciaMinima = min($frecuencias);
        $frecuenciaMaxima = max($frecuencias);
        $diferenciaFrecuencias = $frecuenciaMaxima - $frecuenciaMinima;
        $frecuenciaEsperada = $cantidadTotal / $cantidadValoresDistintos;

        if ($diferenciaFrecuencias == 0) {
            $interpretacion = 'La distribución observada es perfectamente uniforme dentro de los valores generados.';
        } elseif ($diferenciaFrecuencias <= 1) {
            $interpretacion = 'La distribución observada es muy uniforme, con diferencias mínimas entre frecuencias.';
        } elseif ($diferenciaFrecuencias <= 3) {
            $interpretacion = 'La distribución observada es aceptable, aunque presenta pequeñas variaciones entre frecuencias.';
        } else {
            $interpretacion = 'La distribución observada muestra variaciones importantes entre frecuencias y conviene analizarla con más detalle.';
        }

        return [
            'cantidad_total' => $cantidadTotal,
            'cantidad_valores_distintos' => $cantidadValoresDistintos,
            'frecuencia_minima' => $frecuenciaMinima,
            'frecuencia_maxima' => $frecuenciaMaxima,
            'diferencia_frecuencias' => $diferenciaFrecuencias,
            'frecuencia_esperada' => $frecuenciaEsperada,
            'interpretacion' => $interpretacion,
        ];
    }

    private function calcularChiCuadrado(array $frecuencias, int $cantidadTotal): array
    {
        if (empty($frecuencias) || $cantidadTotal <= 0) {
            return [
                'cantidad_clases' => 0,
                'frecuencia_esperada' => 0,
                'chi_cuadrado_calculado' => 0,
                'grados_libertad' => 0,
                'chi_cuadrado_critico' => null,
                'puede_aplicarse' => false,
                'motivo' => 'No hay datos suficientes para aplicar el test.',
                'resultado' => 'No evaluado',
                'interpretacion' => 'No se puede aplicar el test de chi-cuadrado sin datos.',
            ];
        }

        $cantidadClases = count($frecuencias);
        $gradosLibertad = $cantidadClases - 1;
        $frecuenciaEsperada = $cantidadTotal / $cantidadClases;

        if ($frecuenciaEsperada < 5) {
            return [
                'cantidad_clases' => $cantidadClases,
                'frecuencia_esperada' => $frecuenciaEsperada,
                'chi_cuadrado_calculado' => null,
                'grados_libertad' => $gradosLibertad,
                'chi_cuadrado_critico' => null,
                'puede_aplicarse' => false,
                'motivo' => 'La frecuencia esperada es menor que 5. Conviene generar más datos o agrupar clases.',
                'resultado' => 'No evaluado',
                'interpretacion' => 'El test no es confiable con frecuencias esperadas tan bajas.',
            ];
        }

        $chiCuadradoCalculado = 0.0;

        foreach ($frecuencias as $frecuenciaObservada) {
            $chiCuadradoCalculado += (($frecuenciaObservada - $frecuenciaEsperada) ** 2) / $frecuenciaEsperada;
        }

        $tablaCritica = [
            1 => 3.841,
            2 => 5.991,
            3 => 7.815,
            4 => 9.488,
            5 => 11.070,
            6 => 12.592,
            7 => 14.067,
            8 => 15.507,
            9 => 16.919,
            10 => 18.307,
            11 => 19.675,
            12 => 21.026,
            13 => 22.362,
            14 => 23.685,
            15 => 24.996,
            16 => 26.296,
            17 => 27.587,
            18 => 28.869,
            19 => 30.144,
            20 => 31.410,
        ];

        $chiCuadradoCritico = $tablaCritica[$gradosLibertad] ?? null;

        if ($chiCuadradoCritico === null) {
            return [
                'cantidad_clases' => $cantidadClases,
                'frecuencia_esperada' => $frecuenciaEsperada,
                'chi_cuadrado_calculado' => $chiCuadradoCalculado,
                'grados_libertad' => $gradosLibertad,
                'chi_cuadrado_critico' => null,
                'puede_aplicarse' => false,
                'motivo' => 'No se definió un valor crítico para esa cantidad de grados de libertad.',
                'resultado' => 'No evaluado',
                'interpretacion' => 'El cálculo se hizo, pero falta comparar con una tabla más amplia.',
            ];
        }

        $aprueba = $chiCuadradoCalculado <= $chiCuadradoCritico;

        return [
            'cantidad_clases' => $cantidadClases,
            'frecuencia_esperada' => $frecuenciaEsperada,
            'chi_cuadrado_calculado' => $chiCuadradoCalculado,
            'grados_libertad' => $gradosLibertad,
            'chi_cuadrado_critico' => $chiCuadradoCritico,
            'puede_aplicarse' => true,
            'motivo' => null,
            'resultado' => $aprueba ? 'No se rechaza la uniformidad' : 'Se rechaza la uniformidad',
            'interpretacion' => $aprueba
                ? 'Como el valor calculado es menor o igual al valor crítico, la secuencia puede considerarse compatible con una distribución uniforme.'
                : 'Como el valor calculado es mayor que el valor crítico, la secuencia no presenta una uniformidad aceptable según este test.',
        ];
    }

    private function prepararGraficoChiCuadrado(array $frecuencias, int $cantidadTotal): array
    {
        if (empty($frecuencias) || $cantidadTotal <= 0) {
            return [
                'labels' => [],
                'observadas' => [],
                'esperadas' => [],
            ];
        }

        ksort($frecuencias);

        $cantidadClases = count($frecuencias);
        $frecuenciaEsperada = $cantidadTotal / $cantidadClases;

        $labels = [];
        $frecuenciasObservadas = [];
        $frecuenciasEsperadas = [];

        foreach ($frecuencias as $numero => $frecuenciaObservada) {
            $labels[] = (string) $numero;
            $frecuenciasObservadas[] = (int) $frecuenciaObservada;
            $frecuenciasEsperadas[] = round($frecuenciaEsperada, 4);
        }

        return [
            'labels' => $labels,
            'observadas' => $frecuenciasObservadas,
            'esperadas' => $frecuenciasEsperadas,
        ];
    }

    private function construirFrecuenciasDesdeModelo($frecuenciasGeneradas): array
    {
        $frecuencias = [];

        foreach ($frecuenciasGeneradas as $frecuencia) {
            $frecuencias[(int) $frecuencia->numero] = (int) $frecuencia->frecuencia_absoluta;
        }

        return $frecuencias;
    }
}
