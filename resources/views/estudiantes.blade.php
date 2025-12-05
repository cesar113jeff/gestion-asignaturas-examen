<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Estudiantes</title>
</head>
<body>
    <h1>Listado de Estudiantes</h1>
    <ul>
    @foreach($estudiantes as $e)
    <li>{{ $e->nombre }} - {{ $e->edad }} años</li>
    @endforeach
    </ul>
</body>
</html>