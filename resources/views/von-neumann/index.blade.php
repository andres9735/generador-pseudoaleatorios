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

        @media (max-width: 720px) {
            .form-grid,
            .meta {
                grid-template-columns: 1fr;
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
                </section>
            @endif
        </div>
    </div>
</body>
</html>
