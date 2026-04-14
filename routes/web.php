<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperheroController;

Route::get('/', function () {
    return view('welcome');
});

// Esta línea crea automáticamente las 7 rutas del CRUD (index, create, store, etc.)
Route::resource('superheroes', SuperheroController::class);
