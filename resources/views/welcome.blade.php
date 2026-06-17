<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generador de Números Pseudoaleatorios</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            Modelos y Simulación
        </a>
    </div>
</nav>

<main class="container py-5">

    <section class="text-center mb-5">
        <h1 class="fw-bold text-primary mb-3">
            Generador de Números Pseudoaleatorios
        </h1>

        <p class="lead text-muted mx-auto" style="max-width: 760px;">
            Sistema desarrollado para la materia <strong>Modelos y Simulación</strong>.
            Desde esta pantalla se puede acceder al método congruencial aditivo y a la aplicación
            de una distribución normal para simular alturas de estudiantes.
        </p>
    </section>

    <section class="row g-4 justify-content-center">

        <div class="col-md-6 col-lg-5">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <span class="badge text-bg-primary">
                            Generador
                        </span>
                    </div>

                    <h2 class="card-title h4 fw-bold">
                        Método Congruencial Aditivo
                    </h2>

                    <p class="card-text text-muted">
                        Permite generar una sucesión de números pseudoaleatorios utilizando semillas,
                        un valor <strong>k</strong>, un módulo y una cantidad de valores a generar.
                    </p>

                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item px-0">
                            Generación de valores pseudoaleatorios
                        </li>
                        <li class="list-group-item px-0">
                            Valores normalizados Ri
                        </li>
                        <li class="list-group-item px-0">
                            Historial y análisis del método
                        </li>
                    </ul>

                    <a href="{{ route('generadores.aditivo.create') }}" class="btn btn-primary w-100">
                        Ir al generador aditivo
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-5">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <span class="badge text-bg-success">
                            Distribución continua
                        </span>
                    </div>

                    <h2 class="card-title h4 fw-bold">
                        Distribución Normal - Alturas de estudiantes
                    </h2>

                    <p class="card-text text-muted">
                        Utiliza los valores normalizados generados por el método congruencial aditivo
                        y aplica la transformación de <strong>Box-Muller</strong> para simular alturas.
                    </p>

                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item px-0">
                            Distribución Normal N(170, 8)
                        </li>
                        <li class="list-group-item px-0">
                            Transformación con Box-Muller
                        </li>
                        <li class="list-group-item px-0">
                            Media, varianza, desvío e histograma
                        </li>
                    </ul>

                    <a href="{{ route('distribuciones.normal-alturas.create') }}" class="btn btn-success w-100">
                        Ir a distribución normal
                    </a>
                </div>
            </div>
        </div>

    </section>

    <section class="mt-5">
        <div class="alert alert-info shadow-sm border-0" role="alert">
            <strong>Nota:</strong> La distribución normal reutiliza los valores Ri generados por el método
            congruencial aditivo. Por cada altura simulada se utilizan dos valores uniformes.
        </div>
    </section>

</main>

<footer class="text-center py-4 text-muted">
    <small>
        Proyecto de simulación - Generadores y distribuciones
    </small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
