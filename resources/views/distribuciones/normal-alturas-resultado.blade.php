<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - Distribución Normal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            Modelos y Simulación
        </a>

        <div class="d-flex gap-2">
            <a href="{{ route('distribuciones.normal-alturas.create') }}" class="btn btn-outline-light btn-sm">
                Nueva simulación
            </a>

            <a href="{{ route('generadores.aditivo.create') }}" class="btn btn-outline-light btn-sm">
                Generador aditivo
            </a>
        </div>
    </div>
</nav>

<main class="container py-5">

    <div class="mb-4">
        <span class="badge text-bg-success mb-2">Resultado de simulación</span>

        <h1 class="fw-bold">
            Distribución Normal - Alturas de estudiantes
        </h1>

        <p class="text-muted fs-5">
            Aplicación de Box-Muller sobre los valores normalizados generados por el método congruencial aditivo.
        </p>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Media simulada</p>
                    <h2 class="fw-bold mb-0">
                        {{ number_format($estadisticas['media_simulada'], 2) }} cm
                    </h2>
                    <small class="text-muted">
                        Teórica: {{ number_format($estadisticas['media_teorica'], 2) }} cm
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Varianza simulada</p>
                    <h2 class="fw-bold mb-0">
                        {{ number_format($estadisticas['varianza_simulada'], 2) }}
                    </h2>
                    <small class="text-muted">
                        Teórica: {{ number_format($estadisticas['varianza_teorica'], 2) }}
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Desvío simulado</p>
                    <h2 class="fw-bold mb-0">
                        {{ number_format($estadisticas['desvio_simulado'], 2) }} cm
                    </h2>
                    <small class="text-muted">
                        Teórico: {{ number_format($estadisticas['desvio_teorico'], 2) }} cm
                    </small>
                </div>
            </div>
        </div>

    </div>

    <div class="row g-4">

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h2 class="h5 mb-0">Parámetros utilizados</h2>
                </div>

                <div class="card-body p-0">
                    <table class="table table-striped table-hover mb-0">
                        <tbody>
                            <tr>
                                <th>Semillas</th>
                                <td>{{ implode(', ', $parametros['semillas']) }}</td>
                            </tr>
                            <tr>
                                <th>k</th>
                                <td>{{ $parametros['k'] }}</td>
                            </tr>
                            <tr>
                                <th>Módulo</th>
                                <td>{{ $parametros['modulo'] }}</td>
                            </tr>
                            <tr>
                                <th>Alturas</th>
                                <td>{{ $parametros['cantidad_alturas'] }}</td>
                            </tr>
                            <tr>
                                <th>Ri generados</th>
                                <td>{{ $parametros['cantidad_ri'] }}</td>
                            </tr>
                            <tr>
                                <th>μ</th>
                                <td>{{ number_format($parametros['media'], 2) }}</td>
                            </tr>
                            <tr>
                                <th>σ</th>
                                <td>{{ number_format($parametros['desvio'], 2) }}</td>
                            </tr>
                            <tr>
                                <th>σ²</th>
                                <td>{{ number_format($parametros['varianza_teorica'], 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h2 class="h5 mb-0">Fórmulas utilizadas</h2>
                </div>

                <div class="card-body">
                    <p>
                        Para transformar los valores uniformes generados por el método congruencial aditivo en valores
                        con distribución normal, se aplica la transformación de Box-Muller.
                    </p>

                    <div class="alert alert-light border">
                        <p class="mb-2">
                            <strong>Box-Muller:</strong>
                            z = √(-2 · ln(u₁)) · cos(2π · u₂)
                        </p>

                        <p class="mb-2">
                            <strong>Transformación:</strong>
                            x = μ + σ · z
                        </p>

                        <p class="mb-0">
                            <strong>Para este caso:</strong>
                            x = {{ number_format($parametros['media'], 0) }}
                            + {{ number_format($parametros['desvio'], 0) }} · z
                        </p>
                    </div>

                    <ul class="mb-0">
                        <li><strong>u₁</strong> y <strong>u₂</strong> son valores normalizados Ri.</li>
                        <li><strong>z</strong> representa un valor normal estándar.</li>
                        <li><strong>x</strong> representa la altura simulada en centímetros.</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">Primeros 15 valores transformados</h2>
            <span class="badge text-bg-secondary">Tabla parcial</span>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-success">
                    <tr>
                        <th>i</th>
                        <th>u₁</th>
                        <th>u₂</th>
                        <th>z generado</th>
                        <th>Altura x (cm)</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach(array_slice($alturas, 0, 15) as $fila)
                        <tr>
                            <td>{{ $fila['i'] }}</td>
                            <td>{{ number_format($fila['u1'], 4) }}</td>
                            <td>{{ number_format($fila['u2'], 4) }}</td>
                            <td>{{ number_format($fila['z'], 4) }}</td>
                            <td>{{ number_format($fila['altura'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Resumen estadístico</h2>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-success">
                    <tr>
                        <th>Medida</th>
                        <th>Valor simulado</th>
                        <th>Valor teórico esperado</th>
                        <th>Observación</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Media</td>
                        <td>{{ number_format($estadisticas['media_simulada'], 2) }}</td>
                        <td>{{ number_format($estadisticas['media_teorica'], 2) }}</td>
                        <td>Debe acercarse a μ</td>
                    </tr>
                    <tr>
                        <td>Varianza poblacional</td>
                        <td>{{ number_format($estadisticas['varianza_simulada'], 2) }}</td>
                        <td>{{ number_format($estadisticas['varianza_teorica'], 2) }}</td>
                        <td>Debe acercarse a σ²</td>
                    </tr>
                    <tr>
                        <td>Desvío estándar poblacional</td>
                        <td>{{ number_format($estadisticas['desvio_simulado'], 2) }}</td>
                        <td>{{ number_format($estadisticas['desvio_teorico'], 2) }}</td>
                        <td>Debe acercarse a σ</td>
                    </tr>
                    <tr>
                        <td>Mínimo</td>
                        <td>{{ number_format($estadisticas['minimo'], 2) }}</td>
                        <td>-</td>
                        <td>Valor extremo inferior observado</td>
                    </tr>
                    <tr>
                        <td>Máximo</td>
                        <td>{{ number_format($estadisticas['maximo'], 2) }}</td>
                        <td>-</td>
                        <td>Valor extremo superior observado</td>
                    </tr>
                    <tr>
                        <td>Cantidad de alturas</td>
                        <td>{{ $estadisticas['cantidad'] }}</td>
                        <td>{{ $parametros['cantidad_alturas'] }}</td>
                        <td>Muestra simulada</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="row g-4 mt-1">

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h2 class="h5 mb-0">Tabla de frecuencias</h2>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-success">
                            <tr>
                                <th>Intervalo</th>
                                <th>Frecuencia</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($histograma['tabla'] as $fila)
                                <tr>
                                    <td>{{ $fila['intervalo'] }}</td>
                                    <td>{{ $fila['frecuencia'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h2 class="h5 mb-0">Histograma de alturas</h2>
                </div>

                <div class="card-body">
                    <canvas id="histogramaAlturas" height="180"></canvas>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm mt-4 mb-4">
        <div class="card-header bg-white">
            <h2 class="h5 mb-0">Interpretación</h2>
        </div>

        <div class="card-body">
            <p>
                La media simulada fue de
                <strong>{{ number_format($estadisticas['media_simulada'], 2) }} cm</strong>,
                valor muy cercano a la media teórica
                <strong>μ = {{ number_format($parametros['media'], 2) }} cm</strong>.
            </p>

            <p>
                La varianza simulada fue de
                <strong>{{ number_format($estadisticas['varianza_simulada'], 2) }}</strong>
                y el desvío estándar simulado fue de
                <strong>{{ number_format($estadisticas['desvio_simulado'], 2) }} cm</strong>.
                Estos valores se aproximan a los valores teóricos esperados:
                <strong>σ² = {{ number_format($parametros['varianza_teorica'], 2) }}</strong>
                y
                <strong>σ = {{ number_format($parametros['desvio'], 2) }} cm</strong>.
            </p>

            <p>
                Las diferencias observadas son esperables porque se trabaja con una muestra simulada finita de
                <strong>{{ $estadisticas['cantidad'] }} alturas</strong>. A medida que aumenta la cantidad de
                valores generados, los resultados simulados tienden a acercarse a los valores teóricos de la
                distribución normal.
            </p>

            <p class="mb-0">
                El histograma muestra que la mayor concentración de alturas se encuentra alrededor de la media,
                mientras que las frecuencias disminuyen hacia los valores extremos, comportamiento esperado en
                una distribución normal.
            </p>
        </div>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('distribuciones.normal-alturas.create') }}" class="btn btn-success">
            Realizar nueva simulación
        </a>

        <a href="{{ url('/') }}" class="btn btn-outline-secondary">
            Volver al inicio
        </a>
    </div>

</main>

<footer class="text-center text-muted py-4">
    <small>Proyecto de simulación - Distribución Normal</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const intervalos = @json($histograma['intervalos']);
    const frecuencias = @json($histograma['frecuencias']);

    new Chart(document.getElementById('histogramaAlturas'), {
        type: 'bar',
        data: {
            labels: intervalos,
            datasets: [
                {
                    label: 'Frecuencia',
                    data: frecuencias,
                    borderWidth: 1,
                    backgroundColor: 'rgba(25, 135, 84, 0.35)',
                    borderColor: 'rgba(25, 135, 84, 1)'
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
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>

</body>
</html>
