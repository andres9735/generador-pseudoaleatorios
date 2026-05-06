<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>

<h1>Resultado del Método Aditivo</h1>

<p><strong>ID de ejecución:</strong> {{ $ejecucionId }}</p>
<p><strong>Semillas:</strong> {{ implode(', ', $parametros['semillas']) }}</p>
<p><strong>k:</strong> {{ $parametros['k'] }}</p>
<p><strong>Módulo:</strong> {{ $parametros['modulo'] }}</p>
<p><strong>Cantidad:</strong> {{ $parametros['cantidad'] }}</p>

@if($parametros['rango_desde'] !== null && $parametros['rango_hasta'] !== null)
    <p><strong>Intervalo aplicado:</strong> [{{ $parametros['rango_desde'] }}, {{ $parametros['rango_hasta'] }}]</p>
@endif

<p>
    <a href="{{ route('generadores.aditivo.index') }}">Ver historial</a>
</p>

<h2>Números generados</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>Iteración</th>
        <th>Valor generado</th>
        <th>Valor normalizado</th>
        <th>Valor en intervalo [A,B]</th>
        <th>Cálculo</th>
    </tr>

    @foreach($resultado['generados'] as $fila)
    <tr>
        <td>{{ $fila['iteracion'] }}</td>
        <td>{{ $fila['valor_generado'] }}</td>
        <td>{{ number_format($fila['valor_normalizado'], 4) }}</td>
        <td>{{ $fila['valor_rango'] ?? '-' }}</td>
        <td>{{ $fila['calculo'] }}</td>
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

    @foreach($frecuencias as $numero => $frecuencia)
    <tr>
        <td>{{ $numero }}</td>
        <td>{{ $frecuencia }}</td>
        <td>{{ number_format($frecuencia / $parametros['cantidad'], 4) }}</td>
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

<a href="{{ route('generadores.aditivo.create') }}">Volver</a>

</body>
</html>
