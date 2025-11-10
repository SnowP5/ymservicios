<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UsuariosTable extends Component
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

    public function toggleStatus(int $userId): void
    {
        $user = User::findOrFail($userId);
        $user->is_active = ! $user->is_active;
        $user->save();
    }

    
    public function render()
    {
        $query = User::query()->with('roles'); // evita N+1

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        $usuarios = $query->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.usuarios-table', [
            'usuarios' => $usuarios,
        ]);
    }
}
