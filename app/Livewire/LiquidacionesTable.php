<?php

namespace App\Livewire;

use App\Models\Formulario;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class LiquidacionesTable extends Component
{   
    use WithPagination;

    public $search = '';
    public $sortField = 'id';
    public $sortDirection = 'asc';
    public $fecha_inicio;
    public $fecha_fin;
    public $perPage = 10;
    public $showFilters = false;
    public $filter_verified = '';
    public $filter_from = '';
    public $filter_to = '';
    public $activeFilters = 0;
    public $filter_concepto = '';

    // Opciones para el dropdown
    public $perPageOptions = [5, 10, 15, 25, 50];

    protected $queryString = [
        'search' => ['except' => ''],
        'sortField' => ['except' => 'id'],
        'sortDirection' => ['except' => 'asc'],
        'fecha_inicio' => ['except' => ''],
        'fecha_fin' => ['except' => ''],
        'page' => ['except' => 1],
        'perPage' => ['except' => 10],  // Agregamos perPage al queryString
    ];

    public function updatedPerPage($value)
    {
        session()->put('perPage', $value);
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function filtrarPorFechas()
    {
        $this->resetPage();
    }

    // Esta propiedad sería para contar los filtros activos
    public function getActiveFiltersProperty()
    {
        $count = 0;
        if ($this->filter_verified) $count++;
        if ($this->filter_from) $count++;
        if ($this->filter_to) $count++;
        // agrega aquí todos los demás filtros que tengas
        return $count;
    }

    public function resetFilters()
    {
        $this->filter_verified = '';
        $this->fecha_inicio = '';
        $this->fecha_fin = '';
        $this->filter_concepto = '';
        $this->showFilters = false; // Opcional, también cierra el panel
        // Si tienes otros filtros, los reinicias aquí
    }

    public function mount()
    {
        Carbon::setLocale('es');
        $this->perPage = session()->get('perPage', 10);
    }

    public function render()
    {

        $servicios = DB::table('formularios')
        ->selectRaw("DATE_FORMAT(fecha_servicio, '%M') as periodo, correo,
            SUM(CASE WHEN forma_pago = 'EFECTIVO' THEN valor_servicio ELSE 0 END) as total_efectivo,
            SUM(CASE WHEN forma_pago = 'CONSIGNACION' THEN valor_servicio ELSE 0 END) as total_consignacion,
            SUM(CASE WHEN tipo_servicio = 'CREDITO' THEN valor_servicio ELSE 0 END) as servicio_credito,
            SUM(valor_dc) as deuda_cliente,
            SUM(valor_cd) as cliente_deuda,
            SUM(multa) as multa_total,
            COUNT(id) as total_pedidos
        ");

        if ($this->fecha_inicio) {
            $servicios->whereDate('fecha_servicio', '>=', $this->fecha_inicio);
        }

        if ($this->fecha_fin) {
            $servicios->whereDate('fecha_servicio', '<=', $this->fecha_fin);
        }

        if ($this->search) {
            $servicios->where(function ($q) {
                $q->where('correo', 'like', '%' . $this->search . '%');
            });
        }

        $servicios = $servicios
        ->groupBy(DB::raw("DATE_FORMAT(fecha_servicio, '%M')"), 'correo')
        ->paginate($this->perPage);
        
        return view('livewire.liquidaciones-table', [
            'servicios' => $servicios
        ]);
    }
}
