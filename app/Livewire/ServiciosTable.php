<?php

namespace App\Livewire;

use App\Models\Formulario;
use Livewire\Component;
use Livewire\WithPagination;

class ServiciosTable extends Component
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

    public function mount()
    {
        $this->perPage = session()->get('perPage', 10);
    }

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

    public function resetFilters()
    {
        $this->filter_verified = '';
        $this->fecha_inicio = '';
        $this->fecha_fin = '';
        $this->filter_concepto = '';
        $this->showFilters = false; // Opcional, también cierra el panel
    }
    
    public function render()
    {
        $query = Formulario::query();

        if ($this->fecha_inicio) {
            $query->whereDate('created_at', '>=', $this->fecha_inicio);
        }

        if ($this->fecha_fin) {
            $query->whereDate('created_at', '<=', $this->fecha_fin);
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('correo', 'like', '%' . $this->search . '%');
            });
        }

        $servicios = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.servicios-table', [
            'servicios' => $servicios,
        ]);
    }
}
