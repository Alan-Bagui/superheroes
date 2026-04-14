<form action="{{ url('/superheroes/'.$heroe->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    {{ method_field('PATCH') }}

    <label>Nombre Real:</label>
    <input type="text" name="NombreReal" value="{{ $heroe->NombreReal }}">
    <br>

    <label>Nombre de Héroe:</label>
    <input type="text" name="NombreHeroe" value="{{ $heroe->NombreHeroe }}">
    <br>

    <label>Foto actual:</label>
    <img src="{{ asset('storage').'/'.$heroe->Foto }}" width="100" alt="">
    <input type="file" name="Foto">
    <br>

    <input type="submit" value="Guardar Cambios">
</form>