<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Metodo Von Neumann</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f5efe6;
            --panel: #fffdf8;
            --ink: #2d1d12;
            --muted: #72594a;
            --line: #dbc7b5;
            --accent: #9f4f24;
            --accent-dark: #7d3913;
            --error-bg: #fdecec;
            --error-line: #e8b4b4;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            background:
                radial-gradient(circle at top left, #fff6df 0, transparent 30%),
                linear-gradient(180deg, #f8f1e7 0%, var(--bg) 100%);
            color: var(--ink);
        }

        .page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 32px 20px 48px;
        }

        .hero {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 20px 45px rgba(72, 38, 19, 0.08);
            margin-bottom: 24px;
        }

        h1, h2 {
            margin: 0 0 12px;
        }

        p {
            margin: 0;
            line-height: 1.6;
            color: var(--muted);
        }

        .card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 16px 34px rgba(72, 38, 19, 0.06);
        }

        .stack {
            display: grid;
            gap: 24px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-top: 18px;
        }

        label {
            display: block;
            font-weight: 700;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 1rem;
            color: var(--ink);
            background: #fff;
        }

        button {
            margin-top: 18px;
            border: 0;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
            color: #fff;
            padding: 12px 18px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
        }

        .errors {
            margin-top: 18px;
            padding: 14px 16px;
            border: 1px solid var(--error-line);
            border-radius: 14px;
            background: var(--error-bg);
        }

        .errors ul {
            margin: 0;
            padding-left: 18px;
        }

        .meta {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-top: 18px;
        }

        .meta-item {
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 14px;
            background: #fff;
        }

        .meta-label {
            display: block;
            font-size: 0.9rem;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .table-wrap {
            margin-top: 20px;
            overflow-x: auto;
            border: 1px solid var(--line);
            border-radius: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 980px;
            background: #fff;
        }

        th, td {
            padding: 12px 14px;
            border-bottom: 1px solid #eee1d3;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f4e7d7;
            font-size: 0.95rem;
        }

        tbody tr:nth-child(even) {
            background: #fffaf4;
        }

        .code {
            font-family: "Courier New", monospace;
            white-space: nowrap;
        }

        .badge {
            display: inline-block;
            border-radius: 999px;
            padding: 5px 10px;
            font-size: 0.85rem;
            font-weight: 700;
        }

        .badge-yes {
            background: #f7d9c4;
            color: #7d3913;
        }

        .badge-no {
            background: #ece6de;
            color: #5d4e42;
        }

        .section-divider {
            border: 0;
            border-top: 1px solid var(--line);
            margin: 28px 0;
        }

        .subsection {
            margin-top: 22px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-top: 16px;
        }

        .badge-pass {
            background: #dff1df;
            color: #27612b;
        }

        .badge-fail {
            background: #fde0d6;
            color: #8c2d10;
        }

        .badge-info {
            background: #e7eef8;
            color: #284f7d;
        }

        .chart {
            display: grid;
            gap: 10px;
            margin-top: 18px;
            padding: 16px;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: #fff;
        }

        .chart-row {
            display: grid;
            grid-template-columns: 90px minmax(180px, 1fr) 72px;
            align-items: center;
            gap: 12px;
        }

        .chart-track {
            height: 22px;
            border-radius: 999px;
            background: #f1e3d4;
            overflow: hidden;
        }

        .chart-bar {
            height: 100%;
            min-width: 2px;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--accent) 0%, #d9965d 100%);
        }

        .chart-note {
            margin-top: 8px;
            font-size: 0.95rem;
        }

        .stats-table {
            min-width: 760px;
        }

        .runs-table {
            min-width: 720px;
        }

        @media (max-width: 720px) {
            .form-grid,
            .meta,
            .summary-grid {
                grid-template-columns: 1fr;
            }

            .chart-row {
                grid-template-columns: 76px minmax(120px, 1fr) 56px;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <section class="hero">
            <h1>Metodo de Von Neumann</h1>
            <p>
                Generador de cuadrados medios con persistencia en base de datos.
                La semilla se maneja como cadena de 4 digitos para conservar ceros a la izquierda.
            </p>
        </section>

        <div class="stack">
            <section class="card">
                <h2>Parametros</h2>

                @if ($errors->any())
                    <div class="errors">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ url('/von-neumann') }}">
                    @csrf

                    <div class="form-grid">
                        <div>
                            <label for="semilla_inicial">Semilla inicial</label>
                            <input
                                id="semilla_inicial"
                                name="semilla_inicial"
                                type="text"
                                inputmode="numeric"
                                maxlength="4"
                                placeholder="Ej: 1234"
                                value="{{ old('semilla_inicial', $formData['semilla_inicial'] ?? '') }}"
                            >
                        </div>

                        <div>
                            <label for="iteraciones">Cantidad de iteraciones</label>
                            <input
                                id="iteraciones"
                                name="iteraciones"
                                type="number"
                                min="1"
                                step="1"
                                placeholder="Ej: 10"
                                value="{{ old('iteraciones', $formData['iteraciones'] ?? '') }}"
                            >
                        </div>
                    </div>

                    <button type="submit">Generar secuencia</button>
                </form>
            </section>

            @if (!empty($resultados))
                <section class="card">
                    <h2>Resultados</h2>

                    <div class="meta">
                        <div class="meta-item">
                            <span class="meta-label">Ejecucion</span>
                            <strong>#{{ $ejecucion->id }}</strong>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Semilla inicial</span>
                            <strong class="code">{{ $formData['semilla_inicial'] }}</strong>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Iteraciones</span>
                            <strong>{{ $formData['iteraciones'] }}</strong>
                        </div>
                    </div>

                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Iteracion</th>
                                    <th>Semilla usada</th>
                                    <th>Cuadrado</th>
                                    <th>Cuadrado a 8 cifras</th>
                                    <th>Digitos centrales</th>
                                    <th>Numero generado</th>
                                    <th>Ri</th>
                                    <th>Aplico ajuste</th>
                                    <th>Proxima semilla</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($resultados as $fila)
                                    <tr>
                                        <td>{{ $fila['iteracion'] }}</td>
                                        <td class="code">{{ $fila['semilla_usada'] }}</td>
                                        <td class="code">{{ $fila['cuadrado'] }}</td>
                                        <td class="code">{{ $fila['cuadrado_ocho_cifras'] }}</td>
                                        <td class="code">{{ $fila['digitos_centrales'] }}</td>
                                        <td class="code">{{ $fila['numero_generado'] }}</td>
                                        <td class="code">{{ $fila['ri'] }}</td>
                                        <td>
                                            <span class="badge {{ $fila['aplico_ajuste'] ? 'badge-yes' : 'badge-no' }}">
                                                {{ $fila['aplico_ajuste'] ? 'Si' : 'No' }}
                                            </span>
                                        </td>
                                        <td class="code">{{ $fila['proxima_semilla'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if (!empty($testsAleatoriedad))
                        @php
                            $chi = $testsAleatoriedad['chi_cuadrado'];
                            $rachas = $testsAleatoriedad['rachas'];
                        @endphp

                        <hr class="section-divider">

                        <h2>Tests de aleatoriedad</h2>

                        <div class="subsection">
                            <h3>Test Chi-cuadrado</h3>
                            <p>
                                Uniformidad de Ri en 10 intervalos iguales, con alpha {{ number_format($chi['alpha'], 2) }},
                                gl {{ $chi['degrees_of_freedom'] }} y valor critico {{ number_format($chi['critical_value'], 3) }}.
                            </p>

                            <div class="summary-grid">
                                <div class="meta-item">
                                    <span class="meta-label">Cantidad evaluada</span>
                                    <strong>{{ $chi['n'] }}</strong>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Frecuencia esperada</span>
                                    <strong>{{ number_format($chi['expected'], 2) }}</strong>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">X^2 calculado</span>
                                    <strong>{{ number_format($chi['statistic'], 4) }}</strong>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Decision</span>
                                    <span class="badge {{ $chi['passed'] ? 'badge-pass' : 'badge-fail' }}">
                                        {{ $chi['passed'] ? 'No se rechaza H0' : 'Se rechaza H0' }}
                                    </span>
                                </div>
                            </div>

                            <div class="chart" aria-label="Grafico de frecuencias observadas por intervalo">
                                @foreach ($chi['intervals'] as $interval)
                                    <div class="chart-row">
                                        <span class="code">{{ $interval['label'] }}</span>
                                        <div class="chart-track">
                                            <div
                                                class="chart-bar"
                                                style="width: {{ number_format($interval['bar_percentage'], 2, '.', '') }}%;"
                                            ></div>
                                        </div>
                                        <strong>{{ $interval['observed'] }}</strong>
                                    </div>
                                @endforeach

                                <p class="chart-note">
                                    Ei = {{ number_format($chi['expected'], 2) }} para cada intervalo.
                                </p>
                            </div>

                            <div class="table-wrap">
                                <table class="stats-table">
                                    <thead>
                                        <tr>
                                            <th>Intervalo</th>
                                            <th>Oi</th>
                                            <th>Ei</th>
                                            <th>(Oi - Ei)^2 / Ei</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($chi['intervals'] as $interval)
                                            <tr>
                                                <td class="code">{{ $interval['label'] }}</td>
                                                <td>{{ $interval['observed'] }}</td>
                                                <td>{{ number_format($interval['expected'], 2) }}</td>
                                                <td>{{ number_format($interval['contribution'], 4) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="subsection">
                            <h3>Test de Rachas</h3>
                            <p>
                                Cada Xi se convierte a binario fijo de 16 bits y se concatenan los bits.
                                El test teorico completo usa los primeros {{ $rachas['required_bits'] }} bits.
                            </p>

                            <div class="summary-grid">
                                <div class="meta-item">
                                    <span class="meta-label">Bits disponibles</span>
                                    <strong>{{ $rachas['available_bits'] }}</strong>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Bits evaluados</span>
                                    <strong>{{ $rachas['tested_bits'] }}</strong>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Racha mas larga</span>
                                    <strong>{{ $rachas['longest_run'] }}</strong>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Decision</span>
                                    @if (! $rachas['is_conclusive'])
                                        <span class="badge badge-info">No concluyente: muestra insuficiente</span>
                                    @else
                                        <span class="badge {{ $rachas['passed'] ? 'badge-pass' : 'badge-fail' }}">
                                            {{ $rachas['passed'] ? 'Aceptado' : 'Rechazado' }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @if (! $rachas['is_conclusive'])
                                <p class="chart-note">
                                    El test teorico completo de rachas requiere {{ $rachas['required_bits'] }} bits.
                                    Con esta corrida solo se muestran los conteos obtenidos, pero no corresponde emitir
                                    una conclusion definitiva.
                                </p>
                            @else
                                <p class="chart-note">
                                    Las rachas de longitud mayor a 6 se agrupan en 6.
                                    El test de rachas largas {{ $rachas['long_run_passed'] ? 'no detecto' : 'detecto' }}
                                    una racha de longitud {{ $rachas['long_run_limit'] }} o mas.
                                </p>
                            @endif

                            <div class="table-wrap">
                                <table class="runs-table">
                                    <thead>
                                        <tr>
                                            <th>Longitud</th>
                                            <th>Rachas de 0</th>
                                            <th>Rachas de 1</th>
                                            <th>Intervalo de aceptacion</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($rachas['acceptance_intervals'] as $length => $interval)
                                            <tr>
                                                <td>{{ $length }}</td>
                                                <td>{{ $rachas['counts']['0'][$length] }}</td>
                                                <td>{{ $rachas['counts']['1'][$length] }}</td>
                                                <td class="code">({{ $interval['min'] }}, {{ $interval['max'] }})</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </section>
            @endif
        </div>
    </div>
</body>
</html>
