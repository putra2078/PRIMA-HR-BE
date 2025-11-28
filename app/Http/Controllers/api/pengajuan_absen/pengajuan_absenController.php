<?php

namespace App\Http\Controllers\api\pengajuan_absen;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\KategoriAbsensi;
use App\Models\RekapAbsen;
use Illuminate\Http\Request;
use Throwable;

class pengajuan_absenController extends Controller
{
    public function index()
    {
        try {
            $data = Absensi::all();
            return response()->json([
                'message' => 'Data Pengajuan Absen',
                'status_code' => 200,
                'data' => $data
            ], 200);
        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Data Pengajuan Absen Gagal',
                'status_code' => 500,
                'data' => $th
            ], 500);
        }
    }

    // get by id
    public function show($id)
    {
        try {
            $data = Absensi::findOrFail($id);
            return response()->json([
                'message' => 'Data Pengajuan Absen',
                'status_code' => 200,
                'data' => $data
            ], 200);
        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Data Pengajuan Absen Gagal',
                'status_code' => 500,
                'data' => $th
            ], 500);
        }
    }

    // tambah pengajuan
    public function store(Request $request)
{
    try {
        $karyawanId = auth()->user()->karyawan->id;
        $data = Absensi::create([
            'karyawan_id' => $karyawanId,
            'tanggal'     => $request->tanggal,   // contoh field lain
            'kategori_absensi_id' => $request->kategori_absensi_id,
            'keterangan' => $request->keterangan
            // tambahkan field lain sesuai table Absensi kamu
        ]);

        return response()->json([
            'message' => 'Data Pengajuan Absen Berhasil',
            'status_code' => 200,
            'data' => $data
        ], 200);
    } catch (\Throwable $th) {
        return response()->json([
            'message' => 'Data Pengajuan Absen Gagal',
            'status_code' => 500,
            'error' => $th->getMessage(),
        ], 500);
    }
}


    // get by status
    public function getByStatus($status)
    {
        try {
            $data = Absensi::where('status', $status)
                ->where('karyawan_id', auth()->user()->karyawan->id)
                ->orderBy('created_at', 'desc') // urut dari terbaru
                ->get();

            return response()->json([
                'message' => 'Data Pengajuan Absen',
                'status_code' => 200,
                'data' => $data
            ], 200);
        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Data Pengajuan Absen Gagal',
                'status_code' => 500,
                'data' => $th->getMessage()
            ], 500);
        }
    }


    // count by status
    public function countByStatus($status)
    {
        try {
            $count = Absensi::where('status', $status)
            ->where('karyawan_id', auth()->user()->karyawan->id)
            ->count();
            return response()->json([
                'message' => 'Count Pengajuan Absen by Status',
                'status_code' => 200,
                'data' => $count
            ], 200);
        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Count Pengajuan Absen by Status Gagal',
                'status_code' => 500,
                'data' => $th
            ], 500);
        }
    }

    public function getKategoriAbsensi()
    {
        try {
            $kategori = KategoriAbsensi::all();
            return response()->json([
                'message' => 'Kategori Absensi',
                'status_code' => 200,
                'data' => $kategori
            ], 200);
        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Gagal mengambil kategori absensi',
                'status_code' => 500,

                'data' => $th->getMessage()
            ], 500);
        }
    }
}
