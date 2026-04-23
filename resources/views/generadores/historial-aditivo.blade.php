<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Historial Método Aditivo</title>
</head>
<body>

<h1>Historial de ejecuciones - Método Congruencial Aditivo</h1>

<a href="{{ route('generadores.aditivo.create') }}">Nueva ejecución</a>

<br><br>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Semillas</th>
        <th>k</th>
        <th>Módulo</th>
        <th>Cantidad</th>
        <th>Fecha</th>
        <th>Acción</th>
    </tr>

    @forelse($ejecuciones as $ejecucion)
        <tr>
            <td>{{ $ejecucion->id }}</td>
            <td>{{ implode(', ', $ejecucion->semilla_json ?? []) }}</td>
            <td>{{ $ejecucion->k }}</td>
            <td>{{ $ejecucion->modulo }}</td>
            <td>{{ $ejecucion->cantidad_numeros }}</td>
            <td>{{ $ejecucion->created_at }}</td>
            <td>
                <a href="{{ route('generadores.aditivo.show', $ejecucion->id) }}">Ver detalle</a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7">No hay ejecuciones registradas.</td>
        </tr>
    @endforelse
</table>

</body>
</html>
