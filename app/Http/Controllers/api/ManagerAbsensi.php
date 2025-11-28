<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Karyawan;
use Illuminate\Http\Request;

class ManagerAbsensi extends Controller
{
    public function getAbsensiByManager()
    {
        $managerId = auth()->user()->karyawan->id;
        $absensi = Absensi::where('status', 'Pending')->with('karyawan')
            ->whereHas('karyawan', function ($query) use ($managerId) {
                $query->where('manager', $managerId);
            })
            ->orderBy('tanggal', 'desc') // urutkan berdasarkan tanggal terbaru
            ->get();

        if (!$absensi) {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Tidak ada data absensi untuk karyawan di bawah manajer ini.',
                ],
                404
            );
        }

        return response()->json([
            'status' => true,
            'message' => 'Data absensi untuk karyawan di bawah manajer ini ditemukan.',
            'data' => $absensi
        ], 200);
    }

    public function getDetailAbsensi($id)
    {
        $absensi = Absensi::with('karyawan', 'kategoriAbsensi')->find($id);
        if (!$absensi) {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Data absensi tidak ditemukan.',
                ],
                404
            );
        }
        return response()->json([
            'status' => true,
            'message' => 'Data absensi ditemukan.',
            'data' => $absensi
        ], 200);
    }

    public function filterStatusAbsensi($status)
    {
        $managerId = auth()->user()->karyawan->id;
        $validStatuses = ['Disetujui', 'Ditolak', 'Pending'];
        if (!in_array($status, $validStatuses)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Status tidak valid. Gunakan salah satu dari: ' . implode(', ', $validStatuses),
            ], 400);
        }

        $absensi = Absensi::where('status', $status)->with('karyawan')
            ->whereHas('karyawan', function ($query) use ($managerId) {
                $query->where('manager', $managerId);
            })
            ->orderBy('tanggal', 'desc')
            ->get();

        if (!$absensi) {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Tidak ada data absensi dengan status tersebut untuk karyawan di bawah manajer ini.',
                ],
                404
            );
        }
        return response()->json([
            'status' => true,
            'message' => 'Data absensi dengan status ' . $status . ' ditemukan.',
            'data' => $absensi
        ], 200);
    }
}
