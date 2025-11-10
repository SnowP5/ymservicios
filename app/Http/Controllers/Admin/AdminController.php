<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public $formaPago = [];
    public $montos = [];
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // chart ingresos por mes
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
        $datosMeses = array_map('floatval', array_values($totales));

        // chart formas de pago
        $pagos = DB::table('formularios')
            ->select(DB::raw('forma_pago, SUM(valor_servicio) as total'))
            ->whereNotNull('forma_pago')
            ->whereIn('forma_pago', ['EFECTIVO', 'CONSIGNACION CUENTA YM']) // Filtra solo efectivo y consignaciones
            ->groupBy('forma_pago')
            ->get();

        // Estructura para ApexCharts
        $this->formaPago = $pagos->pluck('forma_pago')->toArray();
        $this->montos = $pagos->pluck('total')->map(function($item){
            return floatval($item);
        })->toArray();

        // ingresos vs gastos
        $comisiones = DB::table('formularios')
            ->selectRaw("MONTH(fecha_servicio) as mes, SUM(valor_servicio * 0.2) as comision")
            ->whereYear('fecha_servicio', now()->year)
            ->groupBy(DB::raw('MONTH(fecha_servicio)'))
            ->orderBy('mes')
            ->get();

        $comisiones_por_mes = array_fill(1, 12, 0);
        foreach ($comisiones as $fila) {
            $comisiones_por_mes[$fila->mes] = $fila->comision;
        }
        $comisiones_por_mes = array_values($comisiones_por_mes);
        $gastos = DB::table('gastos')
            ->selectRaw("MONTH(created_at) as mes, SUM(valor) as gasto")
            ->whereYear('created_at', now()->year)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy('mes')
            ->get();

        $gastos_por_mes = array_fill(1, 12, 0);
        foreach ($gastos as $fila) {
            $gastos_por_mes[$fila->mes] = $fila->gasto;
        }
        $gastos_por_mes = array_values($gastos_por_mes);

        return view('admin.dashboard.index', [
            'labelsMeses'       => ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
            'datosMeses'        => array_map('floatval', array_values($totales)),
            'formaPago'         => $this->formaPago,
            'montosPago'        => $this->montos,
            'comisiones_por_mes'=> $comisiones_por_mes,
            'gastos_por_mes'    => $gastos_por_mes,
        ]);
    }
}
