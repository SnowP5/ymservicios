<?php

namespace App\Livewire;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Dashboard extends Component
{
    public $formaPago = [];
    public $montos = [];

    public function mount() {
        
    }

    public function render()
    {   
        $resultados = DB::table('formularios')
            ->selectRaw("MONTH(fecha_servicio) as mes, SUM(valor_servicio) as total")
            ->whereYear('fecha_servicio', now()->year)
            ->groupBy(DB::raw('MONTH(fecha_servicio)'))
            ->orderBy('mes')
            ->get();

        $totales = array_fill(1, 12, 0); // Enero a diciembre
        foreach ($resultados as $fila) {
            $totales[$fila->mes] = $fila->total;
        }

        // Obtén los datos agrupados de la BD
        $pagos = DB::table('formularios')
            ->select(DB::raw('forma_pago, SUM(valor_servicio) as total'))
            ->whereNotNull('forma_pago')
            ->groupBy('forma_pago')
            ->get();
        // Estructura para ApexCharts
        $this->formaPago = $pagos->pluck('forma_pago')->toArray();
        $this->montos = $pagos->pluck('total')->map(function($item){
            return floatval($item);
        })->toArray();

        return view('livewire.dashboard', [
        'labelsMeses' => ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
        'datosMeses' => array_values($totales),
        // Agrega estos dos:
        'formaPago' => $this->formaPago,
        'montosPago' => $this->montos,
    ]);
    }
}
