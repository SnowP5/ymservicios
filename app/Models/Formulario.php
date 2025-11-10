<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Client;

class Formulario extends Model
{
    protected $fillable = [
        'fecha_servicio',
        'correo',
        'tipo_servicio',
        'telefono_cliente',
        'nombre_cliente',
        'forma_pago',
        'comprobante_pago',
        'valor_servicio',
        'observaciones',
        'deuda_con_cliente',
        'valor_dc',
        'cliente_te_debe',
        'valor_cd',
        'cliente_id',
        'multa',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'id'); 
        // 'client_id' es la FK en la tabla formularios que apunta a la tabla clients
    }
}
