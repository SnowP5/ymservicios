<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = ['name'];

    //Relación uno a muchos con Domiciliarios
    public function formularios()
    {
        return $this->hasMany(Formulario::class, 'cliente_id');
    }

    protected $casts = [
        'estado' => 'boolean'
    ];
    
}
