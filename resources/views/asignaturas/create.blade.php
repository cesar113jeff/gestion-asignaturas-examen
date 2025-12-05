<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Asignatura</title>
</head>
<body>
    <h1>Crear Nueva Asignatura</h1>
    
    <form action="{{ url('asignaturas') }}" method="POST">
        @csrf
        
        <label>Nombre:</label>
        <input type="text" name="nombre" required>
        <br><br>
        
        <label>Nivel:</label>
        <input type="text" name="nivel" required>
        <br><br>
        
        <button type="submit">Guardar</button>
        <a href="/asignaturas">Cancelar</a>
    </form>
</body>
</html>