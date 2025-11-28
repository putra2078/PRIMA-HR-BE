<?php

namespace App\Livewire;

use App\Models\Jabatan;
use App\Models\JamKerja;
use App\Models\Karyawan;
use App\Models\Office;
use Livewire\Component;

class EditKaryawan extends Component
{
    public const PENDIDIKAN_TERAKHIR_OPTIONS = [
        'SD/MI',
        'SMP/MTs',
        'SMA/SMK/MA',
        'D1/Diploma 1',
        'D2/Diploma 2',
        'D3/Diploma 3',
        'S1/Sarjana',
        'S2/Magister',
        'S3/Doktor',
    ];

    public $karyawan;
    public $karyawanId;

    public function mount($id)
    {
        $this->karyawan = Karyawan::with('ktp', 'skck', 'ijazah', 'cv')->findOrFail($id);
        $this->karyawanId = $id;
    }

    public function render()
{
    $listJamKerja = JamKerja::all();
    $listJabatan = Jabatan::all();
    $listOffice = Office::all();

    $listManager = Karyawan::query()
        ->where('id', '!=', $this->karyawanId)
        ->where(function ($q) {
            $q->where('manager', '!=', $this->karyawanId)
              ->orWhereNull('manager'); // kalau kolom manager bisa null
        })
        ->get();

    return view('livewire.edit-karyawan', compact(
        'listJamKerja',
        'listJabatan',
        'listOffice',
        'listManager'
    ));
}

}

