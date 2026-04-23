<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Método Aditivo</title>
</head>
<body>

<h1>Método Congruencial Aditivo</h1>

<p>
    <a href="{{ route('generadores.aditivo.index') }}">Ver historial de ejecuciones</a>
</p>

<form action="{{ route('generadores.aditivo.store') }}" method="POST">
    @csrf

    @error('general')
        <div style="color:red">{{ $message }}</div>
        <br>
    @enderror

    <div>
        <label>Semillas (separadas por coma):</label><br>
        <input type="text" name="semillas" placeholder="Ej: 17,43,29" value="{{ old('semillas') }}">
        @error('semillas') <div style="color:red">{{ $message }}</div> @enderror
    </div>

    <br>

    <div>
        <label>k:</label><br>
        <input type="number" name="k" value="{{ old('k') }}">
        @error('k') <div style="color:red">{{ $message }}</div> @enderror
    </div>

    <br>

    <div>
        <label>Módulo:</label><br>
        <input type="number" name="modulo" value="{{ old('modulo') }}">
        @error('modulo') <div style="color:red">{{ $message }}</div> @enderror
    </div>

    <br>

    <div>
        <label>Cantidad:</label><br>
        <input type="number" name="cantidad" value="{{ old('cantidad') }}">
        @error('cantidad') <div style="color:red">{{ $message }}</div> @enderror
    </div>

    <br>

    <fieldset>
        <legend>Intervalo [A,B] (opcional)</legend>

        <div>
            <label>Desde (A):</label><br>
            <input type="number" name="rango_desde" value="{{ old('rango_desde') }}">
            @error('rango_desde') <div style="color:red">{{ $message }}</div> @enderror
        </div>

        <br>

        <div>
            <label>Hasta (B):</label><br>
            <input type="number" name="rango_hasta" value="{{ old('rango_hasta') }}">
            @error('rango_hasta') <div style="color:red">{{ $message }}</div> @enderror
        </div>
    </fieldset>

    <br>

    <button type="submit">Generar</button>
</form>

</body>
</html>
