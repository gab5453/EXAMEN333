<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class disfrazes extends Model
{

    protected $fillable = [
        'nombre_disfraz', 
        'talla', 
        'cliente', 
        'telefono', 
        'fecha_devolucion', 
        'estado'
    ];
}