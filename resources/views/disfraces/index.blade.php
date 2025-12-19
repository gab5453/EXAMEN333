<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fantasía - Alquileres</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4">Alquileres "Fantasía"</h2>
            <a href="{{ route('disfrazes.create') }}" class="btn btn-primary">+ Nuevo</a>
        </div>

        @if(session('status'))
            <div class="alert alert-success p-2">{{ session('status') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Disfraz</th>
                                <th>Cliente</th>
                                <th>Devolución</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($registros as $reg)
                            <tr>
                                <td><strong>{{ $reg->nombre_disfraz }}</strong><br><small class="text-muted">Talla: {{ $reg->talla }}</small></td>
                                <td>{{ $reg->cliente }}<br><small>{{ $reg->telefono }}</small></td>
                                <td>{{ $reg->fecha_devolucion }}</td>
                                <td>
                                    <span class="badge @if($reg->estado == 'Alquilado') bg-primary @elseif($reg->estado == 'Devuelto') bg-success @else bg-danger @endif">
                                        {{ $reg->estado }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('disfrazes.edit', $reg->id) }}" class="btn btn-sm btn-warning">📝</a>
                                        <form action="{{ route('disfrazes.destroy', $reg->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger" onclick="return confirm('¿Borrar registro?')">🗑️</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>