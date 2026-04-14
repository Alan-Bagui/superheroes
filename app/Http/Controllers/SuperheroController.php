<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SuperheroController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
{
    // Recuperamos los primeros 5 registros de la tabla
    $datos['superheroes'] = \App\Models\Superhero::paginate(5);
    
    return view('superheroes.index', $datos);
}

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
{
    return view('superheroes.create');
}

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
{
    // 1. Recolectar todos los datos excepto la foto por ahora
    $datosSuperhero = request()->except('_token');

    // 2. Validar y guardar la foto
    if ($request->hasFile('Foto')) {
        // Guarda la imagen en la carpeta storage/app/public/uploads
        $datosSuperhero['Foto'] = $request->file('Foto')->store('uploads', 'public');
    }

    // 3. Insertar en la base de datos
    \App\Models\Superhero::insert($datosSuperhero);

    // 4. Redireccionar (por ahora de vuelta al formulario)
    return redirect('superheroes/create')->with('mensaje', '¡Superhéroe agregado con éxito!');
}
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   public function edit($id)
{
    // Buscamos al héroe por su ID
    $heroe = \App\Models\Superhero::findOrFail($id);
    
    // Lo mandamos a una vista llamada 'edit'
    return view('superheroes.edit', compact('heroe'));
}

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
{
    // 1. Recolectamos todos los datos menos el token y el método PATCH
    $datosSuperhero = request()->except(['_token', '_method']);

    // 2. ¿El usuario seleccionó una foto nueva?
    if($request->hasFile('Foto')){
        
        // Buscamos la información del héroe actual para obtener la ruta de la foto vieja
        $heroe = \App\Models\Superhero::findOrFail($id);
        
        // Borramos la foto anterior de la carpeta storage
        \Storage::delete('public/'.$heroe->Foto);

        // Guardamos la NUEVA foto y actualizamos el nombre en nuestro arreglo de datos
        $datosSuperhero['Foto'] = $request->file('Foto')->store('uploads', 'public');
    }

    // 3. Buscamos el registro por ID y lo actualizamos con los nuevos datos
    \App\Models\Superhero::where('id', '=', $id)->update($datosSuperhero);

    // 4. Buscamos el registro actualizado para volverlo a mostrar o redirigimos
    return redirect('superheroes')->with('mensaje', '¡Superhéroe actualizado con éxito!');
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
{
    // 1. Buscamos el superhéroe por su ID
    $heroe = \App\Models\Superhero::findOrFail($id);

    // 2. Borramos la foto física de la carpeta storage si existe
    if (\Storage::delete('public/'.$heroe->Foto)) {
        // 3. Si la foto se borró, procedemos a borrar el registro de la DB
        \App\Models\Superhero::destroy($id);
    }

    // 4. Redireccionamos a la lista con un mensaje
    return redirect('superheroes')->with('mensaje', '¡Superhéroe eliminado con éxito!');
}
}
