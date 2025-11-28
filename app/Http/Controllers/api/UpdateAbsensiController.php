<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\RekapAbsen;
use Illuminate\Http\Request;

class UpdateAbsensiController extends Controller
{
    public function updateAbsensi(Request $request, $id)
    {
        $validated = $request->validate([
            "tanggal" => "required|date",
            "karyawan_id" => "required|exists:karyawan,id",
            "status" => "required|in:Disetujui,Ditolak,Pending",
            "alasan_ditolak" => "nullable|string"
        ]);

        $absensi = Absensi::where('id', $id)
            ->whereHas('karyawan')
            ->get();

        if (!$absensi) {
            return response()->json([
                "status" => false,
                "message" => "Data pengajuan absen tidak ditemukan."
            ], 404);
        }

        // $absensi->status = $validated['status'];
        // $absensi->alasan_ditolak = $validated['alasan_ditolak'];

        Absensi::whereDate('tanggal', $validated['tanggal'])
            ->where('id', $id)
            ->whereHas('karyawan')
            ->update([
                "status" => $validated['status'],
                "alasan_ditolak" => $validated['alasan_ditolak'],
            ]);

        return response()->json([
            "status" => true,
            "message" => "Data berhasil diupdate.",
            "data" => $absensi
        ], 200);
    }
}
