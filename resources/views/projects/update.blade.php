<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Proyecto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Opciones</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="/">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="/proyectos">Gestión de Proyectos</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">

        @if(session('exito'))
            <div class="alert alert-success">
                {{ session('exito') }}
            </div>
        @endif

        <h2 class="text-center mb-4">Editar Proyecto</h2>

        <form method="POST" action="/proyectos/{{ $proyecto->id }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <input type="text" name="nombre" class="form-control"
                    placeholder="Título" value="{{ $proyecto->nombre }}" required>
            </div>

            <div class="mb-3">
                <textarea name="descripcion" class="form-control"
                    placeholder="Descripción" rows="4" required>{{ $proyecto->descripcion }}</textarea>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>

    </div>
</body>
</html>