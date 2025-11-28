<?php

namespace App\Livewire;

use App\Models\JamKerja;
use App\Models\JamKerjaKaryawan;
use Illuminate\Http\Request;
use Livewire\Component;

class EditJamKerjaKaryawan extends Component
{
    public function render()
    {
        // Ambil data jam kerja karyawan yang akan di edit
        $id = request()->route('id');
        $jamKerjaKaryawan = JamKerjaKaryawan::findOrFail($id);

        $listJamKerja = JamKerja::all();

        return view('livewire.edit-jam-kerja-karyawan', compact('jamKerjaKaryawan', 'listJamKerja'));
    }

    public function update(Request $request, JamKerjaKaryawan $jamKerjaKaryawan)
    {
        $request->validate([
            'jam_kerja_id' => 'required|string',
            'tanggal' => 'required|date'
        ]);

        $jamKerjaKaryawan->update([
            'jam_kerja_id' => $request->input('jam_kerja_id'),
            'tanggal' => $request->input('tanggal')
        ]);

        return redirect()->route('input-jam-kerja', $jamKerjaKaryawan->karyawan_id);
    }

}
