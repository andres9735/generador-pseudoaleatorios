<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modelo de Represa - Von Neumann</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-info shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            Modelos y Simulación
        </a>

        <div class="d-flex gap-2">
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

    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="mb-4">
                <span class="badge text-bg-info mb-2">Modelo de simulación</span>

                <h1 class="fw-bold mb-3">
                    Simulación de represa con generador Von Neumann
                </h1>

                <p class="text-muted fs-5">
                    Esta funcionalidad utilizará el método de cuadrados medios de Von Neumann para generar
                    valores normalizados <strong>Ri</strong>. Luego esos valores se convertirán en incrementos
                    diarios de caudal para simular el comportamiento de una represa.
                </p>
            </div>

            <div class="alert alert-info border-0 shadow-sm">
                <strong>Importante:</strong> para este modelo se utilizará un número aleatorio Ri por cada día simulado.
                Por defecto se simulan 365 días, usando los mismos parámetros de represa que la versión aditiva.
            </div>

            @if (!empty($success))
                <div class="alert alert-success border-0 shadow-sm">
                    {{ $success }}
                </div>
            @endif

            @if (!empty($datosValidados))
                <div class="alert alert-secondary border-0 shadow-sm">
                    <strong>Datos validados:</strong>
                    semilla {{ $datosValidados['semilla_inicial'] }},
                    {{ $datosValidados['dias'] }} dias.
                </div>
            @endif

            <form action="{{ route('modelos.represa-von-neumann.store') }}" method="POST">
                @csrf

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Parámetros del generador Von Neumann</h2>
                    </div>

                    <div class="card-body p-4">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="semilla_inicial" class="form-label fw-semibold">
                                    Semilla inicial
                                </label>

                                <input
                                    type="text"
                                    id="semilla_inicial"
                                    name="semilla_inicial"
                                    inputmode="numeric"
                                    maxlength="4"
                                    class="form-control @error('semilla_inicial') is-invalid @enderror"
                                    value="{{ old('semilla_inicial', '3245') }}"
                                    placeholder="Ejemplo: 3245"
                                >

                                <div class="form-text">
                                    Ingresar una semilla de 4 dígitos para aplicar cuadrados medios.
                                </div>

                                @error('semilla_inicial')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="dias" class="form-label fw-semibold">Días a simular</label>

                                <input
                                    type="number"
                                    id="dias"
                                    name="dias"
                                    class="form-control @error('dias') is-invalid @enderror"
                                    value="{{ old('dias', 365) }}"
                                >

                                @error('dias')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Parámetros de la represa</h2>
                    </div>

                    <div class="card-body p-4">
                        <div class="row g-3">

                            <div class="col-md-4">
                                <label for="caudal_inicial" class="form-label fw-semibold">
                                    Caudal inicial
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    id="caudal_inicial"
                                    name="caudal_inicial"
                                    class="form-control @error('caudal_inicial') is-invalid @enderror"
                                    value="{{ old('caudal_inicial', 20000) }}"
                                >

                                @error('caudal_inicial')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="capacidad_maxima" class="form-label fw-semibold">
                                    Capacidad máxima
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    id="capacidad_maxima"
                                    name="capacidad_maxima"
                                    class="form-control @error('capacidad_maxima') is-invalid @enderror"
                                    value="{{ old('capacidad_maxima', 52000) }}"
                                >

                                @error('capacidad_maxima')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="alerta_roja" class="form-label fw-semibold">
                                    Alerta roja
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    id="alerta_roja"
                                    name="alerta_roja"
                                    class="form-control @error('alerta_roja') is-invalid @enderror"
                                    value="{{ old('alerta_roja', 45000) }}"
                                >

                                @error('alerta_roja')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="escurrimiento_por_compuerta" class="form-label fw-semibold">
                                    Escurrimiento por compuerta
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    id="escurrimiento_por_compuerta"
                                    name="escurrimiento_por_compuerta"
                                    class="form-control @error('escurrimiento_por_compuerta') is-invalid @enderror"
                                    value="{{ old('escurrimiento_por_compuerta', 3000) }}"
                                >

                                @error('escurrimiento_por_compuerta')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="capacidad_turbina" class="form-label fw-semibold">
                                    Capacidad aprovechable de turbina
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    id="capacidad_turbina"
                                    name="capacidad_turbina"
                                    class="form-control @error('capacidad_turbina') is-invalid @enderror"
                                    value="{{ old('capacidad_turbina', 8000) }}"
                                >

                                @error('capacidad_turbina')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-0">Umbrales de compuertas</h2>
                    </div>

                    <div class="card-body p-4">
                        <div class="row g-3">

                            <div class="col-md-3">
                                <label for="umbral_compuerta_1" class="form-label fw-semibold">
                                    Compuerta 1
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    id="umbral_compuerta_1"
                                    name="umbral_compuerta_1"
                                    class="form-control @error('umbral_compuerta_1') is-invalid @enderror"
                                    value="{{ old('umbral_compuerta_1', 15000) }}"
                                >

                                @error('umbral_compuerta_1')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="umbral_compuerta_2" class="form-label fw-semibold">
                                    Compuerta 2
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    id="umbral_compuerta_2"
                                    name="umbral_compuerta_2"
                                    class="form-control @error('umbral_compuerta_2') is-invalid @enderror"
                                    value="{{ old('umbral_compuerta_2', 25000) }}"
                                >

                                @error('umbral_compuerta_2')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="umbral_compuerta_3" class="form-label fw-semibold">
                                    Compuerta 3
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    id="umbral_compuerta_3"
                                    name="umbral_compuerta_3"
                                    class="form-control @error('umbral_compuerta_3') is-invalid @enderror"
                                    value="{{ old('umbral_compuerta_3', 32000) }}"
                                >

                                @error('umbral_compuerta_3')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="umbral_compuerta_4" class="form-label fw-semibold">
                                    Compuerta 4
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    id="umbral_compuerta_4"
                                    name="umbral_compuerta_4"
                                    class="form-control @error('umbral_compuerta_4') is-invalid @enderror"
                                    value="{{ old('umbral_compuerta_4', 40000) }}"
                                >

                                @error('umbral_compuerta_4')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="form-text mt-3">
                            El sistema abrirá 1, 2, 3 o 4 compuertas según el caudal total calculado antes del escurrimiento.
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
                                    <th>Probabilidad acumulada</th>
                                    <th>Intervalo Ri</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>-1500</td>
                                    <td>0.078</td>
                                    <td>0.078</td>
                                    <td>0.000 <= Ri &lt; 0.078</td>
                                </tr>
                                <tr>
                                    <td>-500</td>
                                    <td>0.174</td>
                                    <td>0.252</td>
                                    <td>0.078 <= Ri &lt; 0.252</td>
                                </tr>
                                <tr>
                                    <td>500</td>
                                    <td>0.248</td>
                                    <td>0.500</td>
                                    <td>0.252 <= Ri &lt; 0.500</td>
                                </tr>
                                <tr>
                                    <td>1000</td>
                                    <td>0.248</td>
                                    <td>0.748</td>
                                    <td>0.500 <= Ri &lt; 0.748</td>
                                </tr>
                                <tr>
                                    <td>1500</td>
                                    <td>0.174</td>
                                    <td>0.922</td>
                                    <td>0.748 <= Ri &lt; 0.922</td>
                                </tr>
                                <tr>
                                    <td>2000</td>
                                    <td>0.078</td>
                                    <td>1.000</td>
                                    <td>0.922 <= Ri <= 1.000</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-info text-white">
                        Ejecutar simulación
                    </button>

                    <a href="{{ url('/von-neumann') }}" class="btn btn-outline-info">
                        Ver generador Von Neumann
                    </a>

                    <a href="{{ url('/') }}" class="btn btn-outline-secondary">
                        Volver al inicio
                    </a>
                </div>

            </form>

        </div>
    </div>

</main>

<footer class="text-center text-muted py-4">
    <small>Proyecto de simulación - Modelo de represas</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
