<?php

namespace App\Livewire;

use App\Models\Conceptos;
use Livewire\Component;
use Livewire\WithPagination;

class ConceptosTable extends Component
{
    use WithPagination;

    public $search = '';
    public $sortField = 'id';
    public $sortDirection = 'asc';
    public $fecha_inicio;
    public $fecha_fin;
    public $perPage = 10;

    // Opciones para el dropdown
    public $perPageOptions = [5, 10, 15, 25, 50];

    protected $updatesQueryString = [
        'search' => ['except' => ''],
        'sortField' => ['except' => 'id'],
        'sortDirection' => ['except' => 'asc'],
        'fecha_inicio' => ['except' => ''],
        'fecha_fin' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFechaInicio()
    {
        $this->resetPage();
    }

    public function updatingFechaFin()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function render()
    {
        $query = Conceptos::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            });
        }

        $conceptos = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.conceptos-table', [
            'conceptos' => $conceptos,
        ]);
    }
}
