@if(Session::has('mensaje'))
    <div style="color: green; font-weight: bold;">{{ Session::get('mensaje') }}</div>
@endif

<a href="{{ url('superheroes/create') }}">Registrar nuevo héroe</a>

<table border="1" style="width: 100%; text-align: center; margin-top: 20px;">
    <thead>
        <tr>
            <th>#</th>
            <th>Foto</th>
            <th>Nombre Real</th>
            <th>Nombre de Héroe</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($superheroes as $heroe)
        <tr>
            <td>{{ $heroe->id }}</td>
            <td>
                <img src="{{ asset('storage').'/'.$heroe->Foto }}" width="100" alt="Foto de {{ $heroe->NombreHeroe }}">
            </td>
            <td>{{ $heroe->NombreReal }}</td>
            <td>{{ $heroe->NombreHeroe }}</td>
            <td>
                <a href="{{ url('/superheroes/'.$heroe->id.'/edit') }}">Editar</a> | 
                <form action="{{ url('/superheroes/'.$heroe->id) }}" method="post" style="display:inline">
                    @csrf
                    {{ method_field('DELETE') }}
                    <input type="submit" onclick="return confirm('¿Borrar a este héroe?')" value="Borrar">
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>