<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Distribución Normal - Alturas de estudiantes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            Modelos y Simulación
        </a>

        <div class="d-flex gap-2">
            <a href="{{ route('distribuciones.normal-alturas.index') }}" class="btn btn-outline-light btn-sm">
                Historial
            </a>

            <a href="{{ route('generadores.aditivo.create') }}" class="btn btn-outline-light btn-sm">
                Generador aditivo
            </a>
        </div>
    </div>
</nav>

<main class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-9">

            <div class="mb-4">
                <span class="badge text-bg-success mb-2">Distribución continua</span>

                <h1 class="fw-bold mb-3">
                    Distribución Normal - Alturas de estudiantes
                </h1>

                <p class="text-muted fs-5">
                    Esta funcionalidad utiliza el método congruencial aditivo para generar valores normalizados
                    <strong>Ri</strong>. Luego toma esos valores de a pares y aplica la transformación de
                    <strong>Box-Muller</strong> para simular alturas con distribución normal.
                </p>
            </div>

            <div class="alert alert-info border-0 shadow-sm">
                <strong>Importante:</strong> para generar una altura se necesitan dos valores uniformes.
                Por lo tanto, si se generan 100 alturas, el sistema utilizará internamente 200 valores Ri.
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h2 class="h5 mb-0">Parámetros de la simulación</h2>

                    <a href="{{ route('distribuciones.normal-alturas.index') }}" class="btn btn-outline-success btn-sm">
                        Ver historial
                    </a>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('distribuciones.normal-alturas.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">

                            <div class="col-md-12">
                                <label for="semillas" class="form-label fw-semibold">
                                    Semillas iniciales
                                </label>

                                <input
                                    type="text"
                                    id="semillas"
                                    name="semillas"
                                    class="form-control @error('semillas') is-invalid @enderror"
                                    value="{{ old('semillas', '17,43,29') }}"
                                    placeholder="Ejemplo: 17,43,29"
                                >

                                <div class="form-text">
                                    Ingresar las semillas separadas por coma. Para k = 2 se requieren 3 semillas.
                                </div>

                                @error('semillas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="k" class="form-label fw-semibold">Valor k</label>

                                <input
                                    type="number"
                                    id="k"
                                    name="k"
                                    class="form-control @error('k') is-invalid @enderror"
                                    value="{{ old('k', 2) }}"
                                >

                                @error('k')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="modulo" class="form-label fw-semibold">Módulo</label>

                                <input
                                    type="number"
                                    id="modulo"
                                    name="modulo"
                                    class="form-control @error('modulo') is-invalid @enderror"
                                    value="{{ old('modulo', 1000) }}"
                                >

                                @error('modulo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="cantidad_alturas" class="form-label fw-semibold">
                                    Cantidad de alturas
                                </label>

                                <input
                                    type="number"
                                    id="cantidad_alturas"
                                    name="cantidad_alturas"
                                    class="form-control @error('cantidad_alturas') is-invalid @enderror"
                                    value="{{ old('cantidad_alturas', 100) }}"
                                >

                                @error('cantidad_alturas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="media" class="form-label fw-semibold">
                                    Media teórica μ
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    id="media"
                                    name="media"
                                    class="form-control @error('media') is-invalid @enderror"
                                    value="{{ old('media', 170) }}"
                                >

                                @error('media')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="desvio" class="form-label fw-semibold">
                                    Desvío estándar σ
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    id="desvio"
                                    name="desvio"
                                    class="form-control @error('desvio') is-invalid @enderror"
                                    value="{{ old('desvio', 8) }}"
                                >

                                @error('desvio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <hr class="my-4">

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                Generar alturas
                            </button>

                            <a href="{{ route('distribuciones.normal-alturas.index') }}" class="btn btn-outline-success">
                                Ver historial
                            </a>

                            <a href="{{ url('/') }}" class="btn btn-outline-secondary">
                                Volver al inicio
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mt-4 border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="h6 fw-bold">Fórmulas utilizadas</h3>

                    <p class="mb-1">
                        Box-Muller:
                        <strong>z = √(-2 · ln(u₁)) · cos(2π · u₂)</strong>
                    </p>

                    <p class="mb-0">
                        Transformación:
                        <strong>x = μ + σ · z</strong>
                    </p>
                </div>
            </div>

        </div>
    </div>

</main>

<footer class="text-center text-muted py-4">
    <small>Proyecto de simulación - Distribuciones continuas</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
