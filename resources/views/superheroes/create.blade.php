@if(Session::has('mensaje'))
    <div style="color: green;">
        {{ Session::get('mensaje') }}
    </div>
@endif

<form action="{{ url('/superheroes') }}" method="post" enctype="multipart/form-data">
    @csrf
    <label for="NombreReal">Nombre Real:</label>
    <input type="text" name="NombreReal" id="NombreReal">
    <br>

    <label for="NombreHeroe">Nombre de Héroe:</label>
    <input type="text" name="NombreHeroe" id="NombreHeroe">
    <br>

    <label for="Foto">Foto:</label>
    <input type="file" name="Foto" id="Foto">
    <br>

    <label for="InformacionAdicional">Información Adicional:</label>
    <textarea name="InformacionAdicional" id="InformacionAdicional"></textarea>
    <br>

    <input type="submit" value="Guardar Superhéroe">
</form>