<?php

namespace App\Livewire;

use App\Models\JamKerja;
use App\Models\Karyawan;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;

class KelolaJamKerja extends Component
{
    public $search = '';

    public function render()
    {
        $listJamKerja = $this->getFilteredJamKerja();
        return view('livewire.kelola-jam-kerja', compact('listJamKerja'));
    }

    protected function getFilteredJamKerja()
    {
        return JamKerja::query()
            ->when($this->search, function ($query, $search) {
                $query->where('nama_jam_kerja', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }

    public function addJamKerjaUtama()
    {
        return view('livewire.tambah-jam-kerja');
    }

    public function delete($id)
    {
        $jamKerja = JamKerja::findOrFail($id);

        // Cek apakah jam kerja ini terikat dengan data karyawan
        $karyawanTerikat = Karyawan::where('jam_kerja_id', $id)->exists();

        if ($karyawanTerikat) {
            Alert::error('Gagal', 'Data jam kerja ini terikat dengan beberapa data karyawan');
            return redirect()->back();
        }

        // Jika tidak terikat, lanjutkan penghapusan
        $jamKerja->delete();

        Alert::success('Berhasil', 'Jam Kerja Berhasil Dihapus');
        return redirect()->back();
    }

    // API untuk ambil semua jam kerja
    public function getJamKerja()
    {
        $jamKerja = JamKerja::query()
            ->when(request('search'), function ($query, $search) {
                $query->where('nama_jam_kerja', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            })
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Data Jam Kerja Berhasil Diambil',
            'data' => $jamKerja
        ]);
    }

    // API untuk ambil jam kerja berdasarkan karyawan
    public function getJamKerjaKaryawan($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $jamKerjaId = $karyawan->jam_kerja_id;

        $jamKerjaKaryawan = JamKerja::find($jamKerjaId);

        if (!$jamKerjaKaryawan) {
            return response()->json([
                'status' => false,
                'message' => 'Data Jam Kerja Karyawan Tidak Ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Data Jam Kerja Karyawan Berhasil Diambil',
            'data' => $jamKerjaKaryawan
        ], 200);
    }
}
