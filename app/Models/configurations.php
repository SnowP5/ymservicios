<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class configurations extends Model
{
    protected $fillable = [
        'nombre',
        'nit',
        'direccion',
        'telefono',
        'correo',
        'logo'
    ];
}
