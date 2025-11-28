<?php

namespace App\Livewire;

use App\Models\JamKerja as JamKerjaModel;
use Livewire\Component;

class JamKerja extends Component
{
    public function render()
    {
        $jamKerja = JamKerjaModel::with('createdBy')
            ->orderBy('created_at', 'desc')
            ->paginate(6);
        return view('livewire.jam-kerja', compact('jamKerja'));
    }
}
