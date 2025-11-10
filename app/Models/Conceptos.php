<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conceptos extends Model
{
    protected $fillable = ['name'];

    public function gastos()
    {
        return $this->hasMany(Gastos::class, 'concepto_id');
    }
}
