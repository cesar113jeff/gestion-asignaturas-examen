<form action="/cursos" method="POST">
    @csrf
    <label>Nombre:</label>
    <input type="text" name="nombre">
    
    <label>Descripción:</label>
    <input type="text" name="descripcion">

    <button type="submit">Enviar POST</button>
</form>
