<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyectos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Opciones</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="/">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="/proyectos/create">Nuevo Proyecto</a></li>
            </ul>
        </div>
    </div>
</nav>

@if(session('exito'))
        <div class="alert alert-success">
            {{ session('exito') }}
        </div>
    @endif

    <h1>Proyectos</h1>
    <a href="/proyectos/create" class="btn btn-primary mb-3">Nuevo Proyecto</a>

    <table class="table table-bordered">
        <tbody>
            @foreach ($proyectos as $proyecto)
            <tr>
                <td>{{ $proyecto->id }}</td>
                <td>{{ $proyecto->nombre }}</td>
                <td>{{ $proyecto->descripcion }}</td>
                <td>{{ $proyecto->created_at }}</td>
                <td>
                    <a href="/proyectos/{{ $proyecto->id }}/edit" class="btn btn-warning btn-sm">Editar</a>
                    
                    <form action="/proyectos/{{ $proyecto->id }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que deseas eliminar este proyecto?')">Eliminar</button>
                    </form>
               </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>