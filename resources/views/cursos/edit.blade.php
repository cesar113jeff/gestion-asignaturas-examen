<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Curso</title>
</head>
<body>
    <h1>Editar Curso</h1>
    
    <form action="{{ url('cursos/' . $curso->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <label>Nombre:</label>
        <input type="text" name="nombre" value="{{ $curso->nombre }}" required>
        <br><br>
        
        <label>Descripción:</label>
        <textarea name="descripcion" required>{{ $curso->descripcion }}</textarea>
        <br><br>
        
        <button type="submit">Actualizar</button>
        <a href="/cursos">Cancelar</a>
    </form>
</body>
</html>