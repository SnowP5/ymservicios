<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Logo extends Component
{
    use WithFileUploads;

    public $tempLogo;
    public $empresa;

    public function mount($empresa)
    {
        $this->empresa = $empresa;
    }

    public function updatedTempLogo()
    {
        $this->validate([
            'tempLogo' => 'image|max:1024', // 1MB Max
        ]);
    }

    public function deleteLogo()
    {
        $this->tempLogo = null;
    }
    
    public function render()
    {
        return view('livewire.logo');
    }
}
