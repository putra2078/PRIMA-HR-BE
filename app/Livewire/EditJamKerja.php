<?php

namespace App\Livewire;

use App\Models\JamKerja as JamKerjaUtama;
use Illuminate\Http\Request;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;
use Carbon\Carbon;

class EditJamKerja extends Component
{
    public function render()
    {
        $id = request()->route('id');
        $jamKerja = JamKerjaUtama::findOrFail($id);
        return view('livewire.edit-jam-kerja', compact('jamKerja'));
    }

    public function updateJamKerja(Request $request)
    {
        $jamKerjaUtama = JamKerjaUtama::findOrFail(request()->route('id'));
        $request->validate([
            'nama_jam_kerja' => 'required|string|max:50',
            'jam_masuk' => 'required|date_format:H:i',
            'jam_pulang' => 'required|date_format:H:i'
        ]);

        $jamKerjaUtama->update([
            'nama_jam_kerja' => $request->input('nama_jam_kerja'),
            'jam_masuk' => Carbon::createFromFormat('H:i', $request->input('jam_masuk'))->format('H:i:s'),
            'jam_pulang' => Carbon::createFromFormat('H:i', $request->input('jam_pulang'))->format('H:i:s'),
        ]);

        Alert::success('Berhasil', 'Jam Kerja Berhasil Diubah');
        return redirect()->route('kelola-jam-kerja');
    }

    public function updateJamKerjaApi(Request $request)
    {
        $jamKerjaUtama = JamKerjaUtama::findOrFail(request()->route('id'));
        if (!$jamKerjaUtama) {
            return response()->json([
                'status' => false,
                'message' => 'Jam Kerja Tidak Ditemukan!'
            ], 404);
        }
        $request->validate([
            'nama_jam_kerja' => 'required|string|max:50',
            'jam_masuk' => 'required|date_format:H:i',
            'jam_pulang' => 'required|date_format:H:i'
        ]);

        $jamKerjaUtama->update([
            'nama_jam_kerja' => $request->input('nama_jam_kerja'),
            'jam_masuk' => Carbon::createFromFormat('H:i', $request->input('jam_masuk'))->format('H:i:s'),
            'jam_pulang' => Carbon::createFromFormat('H:i', $request->input('jam_pulang'))->format('H:i:s'),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Jam Kerja Berhasil Diubah!',
            'data' => $jamKerjaUtama
        ]);
    }
}
