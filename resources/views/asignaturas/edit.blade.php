<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Asignatura</title>
</head>
<body>
    <h1>Editar Asignatura</h1>
    
    <form action="{{ url('asignaturas/' . $asignatura->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <label>Nombre:</label>
        <input type="text" name="nombre" value="{{ $asignatura->nombre }}" required>
        <br><br>
        
        <label>Nivel:</label>
        <input type="text" name="nivel" value="{{ $asignatura->nivel }}" required>
        <br><br>
        
        <button type="submit">Actualizar</button>
        <a href="/asignaturas">Cancelar</a>
    </form>
</body>
</html>