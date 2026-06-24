<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - Modelo de Represa Aditivo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            Modelos y Simulación
        </a>

        <div class="d-flex gap-2">
            <a href="{{ route('modelos.represa-aditivo.create') }}" class="btn btn-outline-light btn-sm">
                Nueva simulación
            </a>

            <a href="{{ route('generadores.aditivo.create') }}" class="btn btn-outline-light btn-sm">
                Generador aditivo
            </a>

            <a href="{{ url('/') }}" class="btn btn-outline-light btn-sm">
                Inicio
            </a>
        </div>
    </div>
</nav>

<main class="container py-5">

    <div class="mb-4">
        <span class="badge text-bg-primary mb-2">Resultado de simulación</span>

        <h1 class="fw-bold mb-3">
            Modelo de represa con generador congruencial aditivo
        </h1>

        <p class="text-muted fs-5">
            Se generó un valor normalizado <strong>Ri</strong> por cada día simulado. Cada Ri se transformó
            en un incremento diario de caudal según la distribución dada.
        </p>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Parámetros utilizados</h2>
        </div>

        <div class="card-body p-4">
            <div class="row g-3">

                <div class="col-md-3">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Semillas</div>
                        <div class="fw-bold">{{ implode(', ', $parametros['semillas']) }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">k</div>
                        <div class="fw-bold">{{ $parametros['k'] }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Módulo</div>
                        <div class="fw-bold">{{ $parametros['modulo'] }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Días simulados</div>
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
                        <div class="text-muted small">Capacidad máxima</div>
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
                        <div class="text-muted small">Días simulados</div>
                        <div class="fw-bold">{{ $resumen['dias_simulados'] }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Caudal máximo antes de compuertas</div>
                        <div class="fw-bold">{{ number_format($resumen['caudal_maximo_total'], 2, ',', '.') }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Caudal final mínimo</div>
                        <div class="fw-bold">{{ number_format($resumen['caudal_minimo_final'], 2, ',', '.') }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Caudal final máximo</div>
                        <div class="fw-bold">{{ number_format($resumen['caudal_maximo_final'], 2, ',', '.') }}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="border rounded p-3 bg-light h-100">
                        <div class="text-muted small">Días en alerta roja</div>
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
                        <div class="text-muted small">Pérdida total de producción</div>
                        <div class="fw-bold">{{ number_format($resumen['perdida_total_produccion'], 2, ',', '.') }}</div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="alert alert-secondary border-0 shadow-sm">
        <strong>Interpretación:</strong>
        el modelo calcula primero el caudal total del día, luego determina cuántas compuertas deben abrirse,
        descuenta el escurrimiento y finalmente obtiene el caudal final. La alerta roja se evalúa sobre el
        caudal total antes del escurrimiento.
    </div>

    <div class="row g-4 mb-4">

        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white">
                    <h2 class="h5 mb-0">Evolución del caudal final</h2>
                </div>

                <div class="card-body">
                    <canvas id="graficoCaudalFinal" height="160"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white">
                    <h2 class="h5 mb-0">Caudal total vs caudal final</h2>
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
            <h2 class="h5 mb-0">Distribución de incrementos diarios</h2>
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

    <div class="row g-4 mb-4">

        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white">
                    <h2 class="h5 mb-0">Frecuencias de incrementos simulados</h2>
                </div>

                <div class="card-body p-0">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Incremento</th>
                                <th>Probabilidad teórica</th>
                                <th>Frecuencia simulada</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($frecuenciasIncrementos as $fila)
                                <tr>
                                    <td>{{ $fila['incremento'] }}</td>
                                    <td>{{ number_format($fila['probabilidad_teorica'], 3, ',', '.') }}</td>
                                    <td>{{ $fila['frecuencia_simulada'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white">
                    <h2 class="h5 mb-0">Frecuencias de compuertas</h2>
                </div>

                <div class="card-body p-0">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Compuertas activas</th>
                                <th>Frecuencia</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($frecuenciasCompuertas as $fila)
                                <tr>
                                    <td>{{ $fila['compuertas'] }}</td>
                                    <td>{{ $fila['frecuencia'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">Tabla diaria de simulación</h2>
            <span class="badge text-bg-primary">{{ count($dias) }} días</span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 600px;">
                <table class="table table-striped table-hover table-sm mb-0 align-middle">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th>Día</th>
                            <th>Valor generado</th>
                            <th>Ri</th>
                            <th>Δ Caudal</th>
                            <th>Caudal anterior</th>
                            <th>Caudal total</th>
                            <th>Compuertas</th>
                            <th>Escurrimiento</th>
                            <th>Caudal final</th>
                            <th>Alerta roja</th>
                            <th>Pérdida producción</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($dias as $fila)
                            <tr>
                                <td>{{ $fila['dia'] }}</td>
                                <td>{{ $fila['valor_generado'] }}</td>
                                <td>{{ number_format($fila['ri'], 4, ',', '.') }}</td>
                                <td>{{ number_format($fila['incremento'], 0, ',', '.') }}</td>
                                <td>{{ number_format($fila['caudal_anterior'], 2, ',', '.') }}</td>
                                <td>{{ number_format($fila['caudal_total'], 2, ',', '.') }}</td>
                                <td>{{ $fila['compuertas_activas'] }}</td>
                                <td>{{ number_format($fila['escurrimiento'], 2, ',', '.') }}</td>
                                <td>{{ number_format($fila['caudal_final'], 2, ',', '.') }}</td>
                                <td>
                                    @if ($fila['alerta_roja'])
                                        <span class="badge text-bg-danger">Sí</span>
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

    <div class="d-flex gap-2">
        <a href="{{ route('modelos.represa-aditivo.create') }}" class="btn btn-primary">
            Nueva simulación
        </a>

        <a href="{{ route('generadores.aditivo.create') }}" class="btn btn-outline-primary">
            Ver generador aditivo
        </a>

        <a href="{{ url('/') }}" class="btn btn-outline-secondary">
            Volver al inicio
        </a>
    </div>

</main>

<footer class="text-center text-muted py-4">
    <small>Proyecto de simulación - Modelo de represas</small>
</footer>

@php
    $labelsDias = array_column($dias, 'dia');
    $caudalesTotales = array_column($dias, 'caudal_total');
    $caudalesFinales = array_column($dias, 'caudal_final');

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
    const caudalesFinales = @json($caudalesFinales);

    const labelsIncrementos = @json($labelsIncrementos);
    const datosIncrementos = @json($datosIncrementos);

    const labelsCompuertas = @json($labelsCompuertas);
    const datosCompuertas = @json($datosCompuertas);

    new Chart(document.getElementById('graficoCaudalFinal'), {
        type: 'line',
        data: {
            labels: labelsDias,
            datasets: [
                {
                    label: 'Caudal final',
                    data: caudalesFinales,
                    tension: 0.2
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Día'
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Caudal'
                    }
                }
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
                    label: 'Caudal final del día',
                    data: caudalesFinales,
                    tension: 0.2
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Día'
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Caudal'
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('graficoIncrementos'), {
        type: 'bar',
        data: {
            labels: labelsIncrementos,
            datasets: [
                {
                    label: 'Frecuencia simulada',
                    data: datosIncrementos
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Incremento diario'
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Frecuencia'
                    },
                    beginAtZero: true
                }
            }
        }
    });

    new Chart(document.getElementById('graficoCompuertas'), {
        type: 'bar',
        data: {
            labels: labelsCompuertas,
            datasets: [
                {
                    label: 'Frecuencia',
                    data: datosCompuertas
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Cantidad de compuertas activas'
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Frecuencia'
                    },
                    beginAtZero: true
                }
            }
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
