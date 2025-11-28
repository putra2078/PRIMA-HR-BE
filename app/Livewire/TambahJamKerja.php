<?php

namespace App\Livewire;

use Illuminate\Http\Request;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;
use App\Models\JamKerja;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class TambahJamKerja extends Component
{
    public function render()
    {
        return view('livewire.tambah-jam-kerja');
    }

    public function createJamKerja(Request $request)
    {
        $request->validate([
            'nama_jam_kerja' => 'required|string|max:50',
            'jam_masuk' => 'required|date_format:H:i',
            'jam_pulang' => 'required|date_format:H:i',
        ]);

        $adminId = 1;

        JamKerja::create([
            'nama_jam_kerja' => $request->input('nama_jam_kerja'),
            'jam_masuk' => Carbon::createFromFormat('H:i', $request->input('jam_masuk'))->format('H:i:s'),
            'jam_pulang' => Carbon::createFromFormat('H:i', $request->input('jam_pulang'))->format('H:i:s'),
            'created_by' => $adminId
        ]);


        Alert::success('Berhasil', 'Jam Kerja Baru Berhasil Ditambahkan');
        return redirect()->route('kelola-jam-kerja');
    }

    public function tambahJamKerjaApi(Request $request)
{
    try {
        $request->validate([
            'nama_jam_kerja' => 'required|string|max:50',
            'jam_masuk' => 'required|date_format:H:i',
            'jam_pulang' => 'required|date_format:H:i',
        ]);

        $adminId = 1;

        $jamKerja = JamKerja::create([
            'nama_jam_kerja' => $request->input('nama_jam_kerja'),
            'jam_masuk' => Carbon::createFromFormat('H:i', $request->input('jam_masuk'))->format('H:i:s'),
            'jam_pulang' => Carbon::createFromFormat('H:i', $request->input('jam_pulang'))->format('H:i:s'),
            'created_by' => $adminId
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Jam Kerja Baru Berhasil Ditambahkan!',
            'data' => $jamKerja
        ], 201); // 201 Created

    } catch (ValidationException $error) {
        return response()->json([
            'status' => false,
            'message' => 'Validasi gagal.',
            'errors' => $error->errors()
        ], 422);

    } catch (\Exception $error) {
        Log::error('Gagal menambahkan jam kerja: ' . $error->getMessage());

        return response()->json([
            'status' => false,
            'message' => 'Terjadi kesalahan saat menambahkan jam kerja.',
            'error' => $error->getMessage(), // sembunyikan di production kalau perlu
        ], 500);
    }
}

}
