<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Alquiler</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-3">
    <div class="container card shadow-sm p-4" style="max-width: 500px;">
        <h3 class="mb-3">Registrar Alquiler</h3>
        <form action="{{ route('disfrazes.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nombre del Disfraz</label>
                <input type="text" name="nombre_disfraz" class="form-control" required>
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label">Talla</label>
                    <input type="text" name="talla" class="form-control" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label">Fecha Devolución</label>
                    <input type="date" name="fecha_devolucion" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Nombre del Cliente</label>
                <input type="text" name="cliente" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Teléfono</label>
                <input type="tel" name="telefono" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Guardar Alquiler</button>
            <a href="{{ route('disfrazes.index') }}" class="btn btn-link w-100 mt-2">Cancelar</a>
        </form>
    </div>
</body>
</html>