<?php

namespace App\Livewire\Modals;

use Livewire\Component;

class DeleteModals extends Component
{
    public $id;
    public function confirmDelete() {
        $this->dispatch('delete', id: $this->id);
    }
    public function mount($id) {
    
        $this->id = $id;
    }
    public function render()
    {
        return view('livewire.modals.delete-modals');
    }
}
