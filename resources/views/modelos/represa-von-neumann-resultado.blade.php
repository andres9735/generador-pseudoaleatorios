<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - Modelo de Represa Von Neumann</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-info shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            Modelos y Simulacion
        </a>

        <div class="d-flex gap-2">
            <a href="{{ route('modelos.represa-von-neumann.create') }}" class="btn btn-outline-light btn-sm">
                Nueva simulacion
            </a>

            <a href="{{ url('/von-neumann') }}" class="btn btn-outline-light btn-sm">
                Generador Von Neumann
            </a>

            <a href="{{ url('/') }}" class="btn btn-outline-light btn-sm">
                Inicio
            </a>
        </div>
    </div>
</nav>

<main class="container py-5">

    <div class="mb-4">
        <span class="badge text-bg-info mb-2">Resultado de simulacion</span>

        <h1 class="fw-bold mb-3">
            Modelo de represa con generador Von Neumann
        </h1>

        <p class="text-muted fs-5">
            Se generaron dos valores normalizados Ri por cada dia simulado:
            uno para el incremento del caudal y otro para el factor climatico.
        </p>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Parametros utilizados</h2>
        </div>

        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Ejecucion Von Neumann</div>
                        <div class="fw-bold">#{{ $ejecucionVonNeumann->id }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Semilla inicial</div>
                        <div class="fw-bold">{{ $parametros['semilla_inicial'] }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Dias simulados</div>
                        <div class="fw-bold">{{ $parametros['dias'] }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Caudal inicial</div>
                        <div class="fw-bold">{{ number_format($parametros['caudal_inicial'], 2, ',', '.') }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Capacidad maxima</div>
                        <div class="fw-bold">{{ number_format($parametros['capacidad_maxima'], 2, ',', '.') }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Alerta roja</div>
                        <div class="fw-bold">{{ number_format($parametros['alerta_roja'], 2, ',', '.') }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Escurrimiento por compuerta</div>
                        <div class="fw-bold">{{ number_format($parametros['escurrimiento_por_compuerta'], 2, ',', '.') }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Capacidad turbina</div>
                        <div class="fw-bold">{{ number_format($parametros['capacidad_turbina'], 2, ',', '.') }}</div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Umbrales de compuertas</div>
                        <div class="fw-bold">
                            {{ number_format($parametros['umbral_compuerta_1'], 0, ',', '.') }},
                            {{ number_format($parametros['umbral_compuerta_2'], 0, ',', '.') }},
                            {{ number_format($parametros['umbral_compuerta_3'], 0, ',', '.') }},
                            {{ number_format($parametros['umbral_compuerta_4'], 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Resumen final</h2>
        </div>

        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Dias simulados</div>
                        <div class="fw-bold">{{ $resumen['dias_simulados'] }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Caudal maximo total</div>
                        <div class="fw-bold">{{ number_format($resumen['caudal_maximo_total'], 2, ',', '.') }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Caudal final minimo</div>
                        <div class="fw-bold">{{ number_format($resumen['caudal_minimo_final'], 2, ',', '.') }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Caudal final maximo</div>
                        <div class="fw-bold">{{ number_format($resumen['caudal_maximo_final'], 2, ',', '.') }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Dias en alerta roja</div>
                        <div class="fw-bold">{{ $resumen['dias_alerta_roja'] }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Agua total escurrida</div>
                        <div class="fw-bold">{{ number_format($resumen['agua_total_escurrida'], 2, ',', '.') }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Perdida total de produccion</div>
                        <div class="fw-bold">{{ number_format($resumen['perdida_total_produccion'], 2, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white">
                    <h2 class="h5 mb-0">Evolucion del caudal resultante</h2>
                </div>
                <div class="card-body">
                    <canvas id="graficoCaudalResultante" height="160"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white">
                    <h2 class="h5 mb-0">Caudal total vs caudal resultante</h2>
                </div>
                <div class="card-body">
                    <canvas id="graficoComparativoCaudal" height="160"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white">
                    <h2 class="h5 mb-0">Frecuencia de incrementos</h2>
                </div>
                <div class="card-body">
                    <canvas id="graficoIncrementos" height="170"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white">
                    <h2 class="h5 mb-0">Frecuencia de compuertas activas</h2>
                </div>
                <div class="card-body">
                    <canvas id="graficoCompuertas" height="170"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Tabla diaria de simulacion</h2>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 600px;">
                <table class="table table-striped table-hover table-sm mb-0 align-middle">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th>Dia</th>
                            <th>Numero para incremento</th>
                            <th>Ri de incremento</th>
                            <th>Incremento</th>
                            <th>Numero para clima</th>
                            <th>Ri de clima</th>
                            <th>Clima</th>
                            <th>Caudal extra</th>
                            <th>Caudal base</th>
                            <th>Caudal total</th>
                            <th>Compuertas activas</th>
                            <th>Escurrimiento</th>
                            <th>Agua escurrida acumulada</th>
                            <th>Caudal final</th>
                            <th>Alerta roja</th>
                            <th>Perdida produccion</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($dias as $fila)
                            <tr>
                                <td>{{ $fila['dia'] }}</td>
                                <td>{{ $fila['valor_generado_incremento'] }}</td>
                                <td>{{ number_format($fila['ri_incremento'], 4, ',', '.') }}</td>
                                <td>{{ number_format($fila['incremento'], 0, ',', '.') }}</td>
                                <td>{{ $fila['valor_generado_clima'] }}</td>
                                <td>{{ number_format($fila['ri_clima'], 4, ',', '.') }}</td>
                                <td>{{ $fila['clima'] }}</td>
                                <td>{{ number_format($fila['caudal_extra'], 0, ',', '.') }}</td>
                                <td>{{ number_format($fila['caudal_base'], 2, ',', '.') }}</td>
                                <td>{{ number_format($fila['caudal_total'], 2, ',', '.') }}</td>
                                <td>{{ $fila['compuertas_activas'] }}</td>
                                <td>{{ number_format($fila['escurrimiento'], 2, ',', '.') }}</td>
                                <td>{{ number_format($fila['agua_escurrida_acumulada'], 2, ',', '.') }}</td>
                                <td>{{ number_format($fila['caudal_final'], 2, ',', '.') }}</td>
                                <td>
                                    @if ($fila['alerta_roja'])
                                        <span class="badge text-bg-danger">Si</span>
                                    @else
                                        <span class="badge text-bg-success">No</span>
                                    @endif
                                </td>
                                <td>{{ number_format($fila['perdida_produccion'], 2, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Tabla de marcas de clase</h2>
        </div>

        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Incremento D</th>
                        <th>Probabilidad</th>
                        <th>Acumulada</th>
                        <th>Intervalo Ri</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($tablaMarcas as $fila)
                        <tr>
                            <td>{{ $fila['incremento'] }}</td>
                            <td>{{ number_format($fila['probabilidad'], 3, ',', '.') }}</td>
                            <td>{{ number_format($fila['acumulada'], 3, ',', '.') }}</td>
                            <td>{{ $fila['intervalo'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Tabla climatica</h2>
        </div>

        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Intervalo Ri</th>
                        <th>Condicion climatica</th>
                        <th>Caudal extra</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($tablaClimatica as $fila)
                        <tr>
                            <td>{{ $fila['intervalo'] }}</td>
                            <td>{{ $fila['clima'] }}</td>
                            <td>{{ number_format($fila['caudal_extra'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('modelos.represa-von-neumann.create') }}" class="btn btn-info text-white">
            Nueva simulacion
        </a>

        <a href="{{ url('/') }}" class="btn btn-outline-secondary">
            Volver al inicio
        </a>
    </div>

</main>

<footer class="text-center text-muted py-4">
    <small>Proyecto de simulacion - Modelo de represas</small>
</footer>

@php
    $labelsDias = array_column($dias, 'dia');
    $caudalesTotales = array_column($dias, 'caudal_total');
    $caudalesResultantes = array_column($dias, 'caudal_final');

    $labelsIncrementos = array_map(function ($fila) {
        return (string) $fila['incremento'];
    }, $frecuenciasIncrementos);
    $datosIncrementos = array_column($frecuenciasIncrementos, 'frecuencia_simulada');

    $labelsCompuertas = array_map(function ($fila) {
        return (string) $fila['compuertas'];
    }, $frecuenciasCompuertas);
    $datosCompuertas = array_column($frecuenciasCompuertas, 'frecuencia');
@endphp

<script>
    const labelsDias = @json($labelsDias);
    const caudalesTotales = @json($caudalesTotales);
    const caudalesResultantes = @json($caudalesResultantes);
    const labelsIncrementos = @json($labelsIncrementos);
    const datosIncrementos = @json($datosIncrementos);
    const labelsCompuertas = @json($labelsCompuertas);
    const datosCompuertas = @json($datosCompuertas);

    new Chart(document.getElementById('graficoCaudalResultante'), {
        type: 'line',
        data: {
            labels: labelsDias,
            datasets: [{
                label: 'Caudal resultante',
                data: caudalesResultantes,
                tension: 0.2
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: true } },
            scales: {
                x: { title: { display: true, text: 'Dia' } },
                y: { title: { display: true, text: 'Caudal' } }
            }
        }
    });

    new Chart(document.getElementById('graficoComparativoCaudal'), {
        type: 'line',
        data: {
            labels: labelsDias,
            datasets: [
                {
                    label: 'Caudal total antes de compuertas',
                    data: caudalesTotales,
                    tension: 0.2
                },
                {
                    label: 'Caudal resultante del dia',
                    data: caudalesResultantes,
                    tension: 0.2
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: true } },
            scales: {
                x: { title: { display: true, text: 'Dia' } },
                y: { title: { display: true, text: 'Caudal' } }
            }
        }
    });

    new Chart(document.getElementById('graficoIncrementos'), {
        type: 'bar',
        data: {
            labels: labelsIncrementos,
            datasets: [{
                label: 'Frecuencia simulada',
                data: datosIncrementos
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: true } },
            scales: {
                x: { title: { display: true, text: 'Incremento diario' } },
                y: {
                    title: { display: true, text: 'Frecuencia' },
                    beginAtZero: true
                }
            }
        }
    });

    new Chart(document.getElementById('graficoCompuertas'), {
        type: 'bar',
        data: {
            labels: labelsCompuertas,
            datasets: [{
                label: 'Frecuencia',
                data: datosCompuertas
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: true } },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Cantidad de compuertas activas'
                    }
                },
                y: {
                    title: { display: true, text: 'Frecuencia' },
                    beginAtZero: true
                }
            }
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
