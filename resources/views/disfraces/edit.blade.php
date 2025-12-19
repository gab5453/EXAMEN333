<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-3">
    <div class="container card shadow-sm p-4" style="max-width: 500px;">
        <h3 class="mb-3">Actualizar Registro</h3>
        <form action="{{ route('disfrazes.update', $registro->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Estado del Alquiler</label>
                <select name="estado" class="form-select bg-warning-subtle">
                    <option value="Alquilado" {{ $registro->estado == 'Alquilado' ? 'selected' : '' }}>Alquilado</option>
                    <option value="Devuelto" {{ $registro->estado == 'Devuelto' ? 'selected' : '' }}>Devuelto</option>
                    <option value="Atrasado" {{ $registro->estado == 'Atrasado' ? 'selected' : '' }}>Atrasado</option>
                </select>
            </div>
            <hr>
            <div class="mb-3 text-muted">
                <small>Puedes corregir datos si hubo un error:</small>
            </div>
            <div class="mb-3">
                <label class="form-label">Disfraz</label>
                <input type="text" name="nombre_disfraz" class="form-control" value="{{ $registro->nombre_disfraz }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Cliente</label>
                <input type="text" name="cliente" class="form-control" value="{{ $registro->cliente }}">
            </div>
            <button type="submit" class="btn btn-success w-100">Actualizar Datos</button>
            <a href="{{ route('disfrazes.index') }}" class="btn btn-link w-100 mt-2">Volver</a>
        </form>
    </div>
</body>
</html>