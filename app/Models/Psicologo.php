<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Psicologo extends Model
{
    protected $table = 'psicologo';
    protected $fillable = ['nombre', 'correo', 'contrasena', 'telefono', 'disponible'];
    
    // DESACTIVAR TIMESTAMPS
    public $timestamps = false;
}