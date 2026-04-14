<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Superhero extends Model
{
    use HasFactory;

    // Esto permite que Laravel guarde los campos automáticamente
    protected $fillable = ['NombreReal', 'NombreHeroe', 'Foto', 'InformacionAdicional'];
}
