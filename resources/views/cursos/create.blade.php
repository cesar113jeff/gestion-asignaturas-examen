<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Curso</title>
</head>
<body>
    <h1>Crear Nuevo Curso</h1>
    
    <form action="{{ url('cursos') }}" method="POST">
        @csrf
        
        <label>Nombre:</label>
        <input type="text" name="nombre" required>
        <br><br>
        
        <label>Descripción:</label>
        <textarea name="descripcion" required></textarea>
        <br><br>
        
        <button type="submit">Guardar</button>
        <a href="/cursos">Cancelar</a>
    </form>
</body>
</html>