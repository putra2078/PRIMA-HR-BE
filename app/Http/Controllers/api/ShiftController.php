<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\JamKerja;
use App\Models\JamKerjaKaryawan;
use App\Models\Karyawan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ShiftController extends Controller
{

    public function getShift()
    {
        $id = auth()->user()->karyawan->id;
        $today = Carbon::today();
        $month = Carbon::now()->month;
        $year  = Carbon::now()->year;

        $jamKerjaDefault = JamKerja::where('id', function ($query) use ($id) {
            $query->select('jam_kerja_id')
                ->from('karyawan')
                ->where('id', $id)
                ->limit(1);
        })->first();

        // Cek jam kerja hari ini
        $jamKerjaHariIni = JamKerjaKaryawan::where('karyawan_id', $id)
            ->whereDate('tanggal', $today)
            ->first();

        // Ambil semua jam kerja bulan ini
        $jamKerjaBulanIni = JamKerjaKaryawan::where('karyawan_id', $id)
            ->whereMonth('tanggal', $month)
            ->whereYear('tanggal', $year)
            ->get();

        if ($jamKerjaHariIni) {
            return response()->json([
                'status' => true,
                'message' => 'Data jam kerja khusus hari ini + bulan ini ditemukan',
                'data' => [
                    'hari_ini' => $jamKerjaHariIni,
                    'bulan_ini' => $jamKerjaBulanIni
                ]
            ], 200);
        }

        // Kalau tidak ada jam kerja hari ini → fallback ke Karyawan
        $karyawan = Karyawan::find($id);

        if ($karyawan) {
            return response()->json([
                'status' => true,
                'message' => 'Data jam kerja default dari Karyawan + jam kerja bulan ini',
                'data' => [
                    'hari_ini' => [
                        'karyawan_id' => $id,
                        'jam_kerja_id' => $karyawan->jam_kerja_id,
                        'jam_masuk' => $jamKerjaDefault->jam_masuk,
                        'jam_pulang' => $jamKerjaDefault->jam_pulang,
                        'jam_kerja_default' => $jamKerjaDefault
                    ],
                    'bulan_ini' => $jamKerjaBulanIni
                ]
            ], 200);
        }

        // Kalau semua ga ada
        return response()->json([
            'status' => false,
            'message' => 'Karyawan tidak ditemukan',
            'data' => null
        ], 404);
    }
}
