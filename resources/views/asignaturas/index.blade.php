<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Asignaturas</title>
</head>
<body>
    <h1>Lista de Asignaturas</h1>
    
    <div>
        <a href="{{ url('asignaturas/crear') }}">Crear nueva asignatura</a>
    </div>
    <table border="1">
        <br>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Nivel</th>
            <th>Acciones</th>
        </tr>
        @foreach($asignaturas as $asignatura)
        <tr>
            <td>{{ $asignatura->id }}</td>
            <td>{{ $asignatura->nombre }}</td>
            <td>{{ $asignatura->nivel }}</td>
            <td>
                <a href="{{ url('asignaturas/' . $asignatura->id . '/editar') }}">Editar</a>
                
                <form action="{{ url('asignaturas/' . $asignatura->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>