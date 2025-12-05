<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Cursos</title>
</head>
<body>
    <h1>Lista de Cursos</h1>
    
    <div>
        <a href="{{ url('cursos/crear') }}">Crear nuevo curso</a>
    </div>
    <table border="1">
        <br>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>
        @foreach($cursos as $curso)
        <tr>
            <td>{{ $curso->id }}</td>
            <td>{{ $curso->nombre }}</td>
            <td>{{ $curso->descripcion }}</td>
            <td>
                <a href="{{ url('cursos/' . $curso->id . '/editar') }}">Editar</a>
                
                <form action="{{ url('cursos/' . $curso->id) }}" method="POST" style="display:inline;">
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