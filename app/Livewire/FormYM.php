<?php

namespace App\Livewire;
use App\Models\Client;
use Carbon\Carbon;
use Livewire\WithFileUploads;
use Livewire\Component;
use App\Models\Formulario;

class FormYM extends Component
{
    public $fecha_servicio; 
    public $correo; 
    public $tipo_servicio; 
    public $valor_servicio_confirmado;
    public $telefono_cliente; 
    public $nombre_cliente;
    public $comprobante_pago; 
    public $valor_servicio; 
    public $observaciones; 
    public $deuda_con_cliente; 
    public $valor_dc; 
    public $cliente_te_debe; 
    public $valor_cd;

    use WithFileUploads;

    // Campos condicionales
    public $forma_pago;

    // Campo para lista de clientes
    public $clientes;      // Lista de clientes
    public $cliente_id;    // Cliente seleccionado

    public $previewData = []; // Aquí guardaremos el array temporal

    public function mount()
    {
        $this->clientes = Client::all();
        $this->fecha_servicio = now(); // Aquí se guarda la fecha/hora del envío
    }

    // Se ejecuta cada vez que tipo_servicio cambia
    public function updatedTipoServicio($value)
    {
        if ($value === 'CREDITO') {
            // Limpia todos los campos de CONTADO
            $this->reset(['telefono_cliente','nombre_cliente','forma_pago','valor_servicio','observaciones','deuda_con_cliente','valor_dc','cliente_te_debe','valor_cd','comprobante_pago']);
            // Si hay campos SOLO de contado, agrégalos aquí
        } else if ($value === 'CONTADO') {
            // Limpia todos los campos de CREDITO
            $this->reset(['cliente_id','valor_servicio','observaciones']);
            // Si hay campos SOLO de crédito, agrégalos aquí
        }
    }

    public function save()
    {
        $rules = [
            'correo' => 'email|required',
            'tipo_servicio' => 'required|string',
        ];

        if ($this->tipo_servicio === 'CREDITO') {
            $rules = array_merge($rules, [
                'valor_servicio' => 'required|numeric|max:99999',
                'cliente_id' => 'required|exists:clients,id',
            ]);
        }

        if ($this->tipo_servicio === 'CONTADO') {
            $rules = array_merge($rules, [
                'telefono_cliente' => 'required|numeric',
                'nombre_cliente' => 'required|string',
                'forma_pago' => 'string',
                'valor_servicio' => 'nullable|numeric|max:99999',
                'deuda_con_cliente' => 'nullable|string',
                'valor_dc' => 'nullable|numeric',
                'cliente_te_debe' => 'nullable|string',
                'valor_cd' => 'nullable|numeric',
                'comprobante_pago' => 'nullable|image|max:2048', // 2MB Max
            ]);
        }

        // Campos opcionales
        $rules = array_merge($rules, [
            'observaciones' => 'nullable|string',
        ]);

        $this->validate($rules);

        $cPath = null;
        if ($this->comprobante_pago) {
            $cPath = $this->comprobante_pago->store('comprobantes', 'public');
        }

        Formulario::create([
            'fecha_servicio' => $this->fecha_servicio,
            'correo' => $this->correo,
            'tipo_servicio' => $this->tipo_servicio,
            'telefono_cliente' => $this->telefono_cliente,
            'nombre_cliente' => $this->nombre_cliente,
            'forma_pago' => $this->forma_pago,
            'valor_servicio' => $this->valor_servicio,
            'observaciones' => $this->observaciones,
            'deuda_con_cliente' => $this->deuda_con_cliente,
            'valor_dc' => $this->valor_dc,
            'cliente_te_debe' => $this->cliente_te_debe,
            'valor_cd' => $this->valor_cd,
            'cliente_id' => $this->cliente_id,
            'comprobante_pago' => $cPath,
        ]);

        $this->dispatch('swal', [
            'icon' => 'success',
            'title' => '¡Bien hecho!',
            'text' => 'Servicio creado correctamente!'
        ]);

        // Limpiar el formulario después de guardar
        $this->reset();
    }


    public function render()
    {
        return view('livewire.form-y-m');
    }
}
