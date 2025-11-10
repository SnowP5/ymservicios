<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gastos extends Model
{
    protected $fillable = [
        'n_factura',
        'empresa',
        'concepto_id',
        'descripcion',
        'valor',
    ];
    
    public function concepto()
    {
        return $this->belongsTo(Conceptos::class, 'concepto_id');
    }
}
