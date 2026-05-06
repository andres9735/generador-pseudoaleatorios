<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Detalle de ejecución</title>
</head>
<body>

<h1>Detalle de ejecución #{{ $ejecucion->id }}</h1>

<p><strong>Método:</strong> {{ $ejecucion->metodo->nombre }}</p>
<p><strong>Semillas:</strong> {{ implode(', ', $ejecucion->semilla_json ?? []) }}</p>
<p><strong>k:</strong> {{ $ejecucion->k }}</p>
<p><strong>Módulo:</strong> {{ $ejecucion->modulo }}</p>
<p><strong>Cantidad:</strong> {{ $ejecucion->cantidad_numeros }}</p>

@if($ejecucion->rango_desde !== null && $ejecucion->rango_hasta !== null)
    <p><strong>Intervalo aplicado:</strong> [{{ $ejecucion->rango_desde }}, {{ $ejecucion->rango_hasta }}]</p>
@endif

<p><strong>Fecha:</strong> {{ $ejecucion->created_at }}</p>

<h2>Números generados</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>Iteración</th>
        <th>Valor entero</th>
        <th>Valor normalizado</th>
        <th>Valor en intervalo [A,B]</th>
    </tr>

    @foreach($ejecucion->numerosGenerados as $numero)
        <tr>
            <td>{{ $numero->iteracion }}</td>
            <td>{{ $numero->valor_entero }}</td>
            <td>{{ number_format((float)$numero->valor_normalizado, 4) }}</td>
            <td>{{ $numero->valor_rango ?? '-' }}</td>
        </tr>
    @endforeach
</table>

<br>

<h2>Frecuencias</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>Número</th>
        <th>Frecuencia absoluta</th>
        <th>Frecuencia relativa</th>
    </tr>

    @foreach($ejecucion->frecuenciasGeneradas as $frecuencia)
        <tr>
            <td>{{ $frecuencia->numero }}</td>
            <td>{{ $frecuencia->frecuencia_absoluta }}</td>
            <td>{{ number_format((float)$frecuencia->frecuencia_relativa, 4) }}</td>
        </tr>
    @endforeach
</table>

<br>

<h2>Análisis básico de uniformidad</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>Medida</th>
        <th>Valor</th>
    </tr>
    <tr>
        <td>Cantidad total de números</td>
        <td>{{ $analisisUniformidad['cantidad_total'] }}</td>
    </tr>
    <tr>
        <td>Cantidad de valores distintos</td>
        <td>{{ $analisisUniformidad['cantidad_valores_distintos'] }}</td>
    </tr>
    <tr>
        <td>Frecuencia mínima</td>
        <td>{{ $analisisUniformidad['frecuencia_minima'] }}</td>
    </tr>
    <tr>
        <td>Frecuencia máxima</td>
        <td>{{ $analisisUniformidad['frecuencia_maxima'] }}</td>
    </tr>
    <tr>
        <td>Diferencia entre frecuencias</td>
        <td>{{ $analisisUniformidad['diferencia_frecuencias'] }}</td>
    </tr>
    <tr>
        <td>Frecuencia esperada</td>
        <td>{{ number_format($analisisUniformidad['frecuencia_esperada'], 4) }}</td>
    </tr>
    <tr>
        <td>Interpretación</td>
        <td>{{ $analisisUniformidad['interpretacion'] }}</td>
    </tr>
</table>

<br>

<h2>Test de chi-cuadrado</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>Medida</th>
        <th>Valor</th>
    </tr>
    <tr>
        <td>Cantidad de clases</td>
        <td>{{ $testChiCuadrado['cantidad_clases'] }}</td>
    </tr>
    <tr>
        <td>Frecuencia esperada</td>
        <td>{{ number_format($testChiCuadrado['frecuencia_esperada'], 4) }}</td>
    </tr>
    <tr>
        <td>Chi-cuadrado calculado</td>
        <td>
            {{ $testChiCuadrado['chi_cuadrado_calculado'] !== null ? number_format($testChiCuadrado['chi_cuadrado_calculado'], 4) : '-' }}
        </td>
    </tr>
    <tr>
        <td>Grados de libertad</td>
        <td>{{ $testChiCuadrado['grados_libertad'] }}</td>
    </tr>
    <tr>
        <td>Chi-cuadrado crítico (α = 0.05)</td>
        <td>
            {{ $testChiCuadrado['chi_cuadrado_critico'] !== null ? number_format($testChiCuadrado['chi_cuadrado_critico'], 4) : '-' }}
        </td>
    </tr>
    <tr>
        <td>Resultado</td>
        <td>{{ $testChiCuadrado['resultado'] }}</td>
    </tr>
    <tr>
        <td>Interpretación</td>
        <td>{{ $testChiCuadrado['interpretacion'] }}</td>
    </tr>
</table>

@if(!$testChiCuadrado['puede_aplicarse'] && $testChiCuadrado['motivo'])
    <p style="color: darkred;">
        <strong>Observación:</strong> {{ $testChiCuadrado['motivo'] }}
    </p>
@endif

<br>

<a href="{{ route('generadores.aditivo.index') }}">Volver al historial</a>

</body>
</html>
