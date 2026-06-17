<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial - Distribución Normal</title>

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
        <span class="badge text-bg-success mb-2">Historial</span>

        <h1 class="fw-bold">
            Historial de simulaciones - Distribución Normal
        </h1>

        <p class="text-muted fs-5">
            Listado de ejecuciones guardadas de la simulación de alturas de estudiantes.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">Ejecuciones guardadas</h2>

            <a href="{{ route('distribuciones.normal-alturas.create') }}" class="btn btn-success btn-sm">
                Nueva simulación
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-success">
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Semillas</th>
                        <th>k</th>
                        <th>Módulo</th>
                        <th>Alturas</th>
                        <th>Media simulada</th>
                        <th>Desvío simulado</th>
                        <th>Acción</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($ejecuciones as $ejecucion)
                        <tr>
                            <td>{{ $ejecucion->id }}</td>
                            <td>{{ $ejecucion->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ implode(', ', $ejecucion->semillas_json ?? []) }}</td>
                            <td>{{ $ejecucion->k }}</td>
                            <td>{{ $ejecucion->modulo }}</td>
                            <td>{{ $ejecucion->cantidad_alturas }}</td>
                            <td>{{ number_format($ejecucion->media_simulada, 2) }} cm</td>
                            <td>{{ number_format($ejecucion->desvio_simulado, 2) }} cm</td>
                            <td>
                                <a
                                    href="{{ route('distribuciones.normal-alturas.show', $ejecucion->id) }}"
                                    class="btn btn-outline-success btn-sm"
                                >
                                    Ver detalle
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No hay simulaciones guardadas todavía.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($ejecuciones->hasPages())
            <div class="card-footer bg-white">
                {{ $ejecuciones->links() }}
            </div>
        @endif
    </div>

</main>

<footer class="text-center text-muted py-4">
    <small>Proyecto de simulación - Distribución Normal</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
