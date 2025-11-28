<?php

namespace App\Livewire;

use App\Models\JamKerja;
use App\Models\Karyawan;
use App\Models\Users;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class DetailKaryawan extends Component
{
    public function render()
    {

        $dataKaryawan = Karyawan::with('jabatan.divisi', 'dokumen')->findOrFail(request()->route('id'));
        $namaDivisi = $dataKaryawan->jabatan->divisi->nama_divisi ?? 'Belum ditentukan';
        $jamKerja = JamKerja::find($dataKaryawan->jam_kerja_id);
        $manager = Karyawan::find($dataKaryawan->manager);

        $nama_karyawan = $dataKaryawan->nama_karyawan;
        $nama_parts = explode(' ', $nama_karyawan);

        $nama_depan = array_shift($nama_parts); // Ambil kata pertama
        $nama_belakang = implode(' ', $nama_parts); // Gabungkan sisanya

        $gender = '';

        if ($dataKaryawan->jk == "P")
        {
            $gender = "Perempuan";
        } else
        {
            $gender = "Laki - laki";
        }
    
        return view('livewire.detail-karyawan', compact('dataKaryawan', 'nama_depan', 'nama_belakang', 'jamKerja', 'gender', 'manager'));
    }

public function detailKaryawanApi()
{
    try {
        $id = auth()->user()->id;
        $karyawan = Karyawan::with('jabatan', 'jamKerjaKaryawan')
            ->where('user_id', $id)
            ->firstOrFail();

        // Ubah nilai jk menjadi Perempuan atau Laki-Laki
        $karyawan->jk = ($karyawan->jk == 'P') ? 'Perempuan' : 'Laki-laki';

        // Tambahin field foto_url agar bisa diakses langsung dari frontend
        if ($karyawan->foto) {
            // Kalau disimpan di public/foto
            // $karyawan->foto_url = asset('storage/images/' . $karyawan->foto);
            $karyawan->foto_url = asset($karyawan->foto);

            // Atau kalau di folder public/images
            // $karyawan->foto_url = asset('images/' . $karyawan->foto);
        } else {
            $karyawan->foto_url = null;
        }

        return response()->json([
            'status' => true,
            'message' => 'Data karyawan berhasil diambil.',
            'data' => $karyawan
        ], 200);
    } catch (\Exception $error) {
        Log::error('Gagal mengambil data karyawan: ' . $error->getMessage());

        return response()->json([
            'status' => false,
            'message' => 'Terjadi kesalahan saat mengambil data karyawan.',
            'error' => $error->getMessage(),
        ], 500);
    } 
}


}
