<?php

namespace App\Http\Controllers\api\presensi;

use App\Http\Controllers\Controller;
use App\Models\JamKerja;
use App\Models\JamKerjaKaryawan;
use App\Models\Karyawan;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CheckOutController extends Controller
{
    public function checkOutApi(Request $request)
    {
        Log::info('checkOutApi called', ['method' => $request->method()]);

        $karyawanId = auth()->user()->karyawan->id;

        // Validasi Input
        $validated = $request->validate([
            // 'karyawan_id' => 'required|exists:karyawan,id',
            'tanggal' => 'required|date',
            'jam_keluar' => 'required|date_format:H:i:s',
            'lat_pulang' => 'required|numeric',
            'long_pulang' => 'required|numeric',
            'foto_keluar' => 'nullable|string',
        ]);

        // Cek Apakah Sudah Check-In
        $presensiToday = Presensi::where('karyawan_id', $karyawanId)
            ->whereDate('tanggal', $validated['tanggal'])
            ->whereNotNull('lat_masuk')
            ->whereNotNull('long_masuk')
            ->first();

        if (!$presensiToday) {
            return response()->json([
                'status'  => false,
                'message' => 'Anda belum check-in hari ini.',
            ], 404);
        }

        // Cegah Double Checkout
        if ($presensiToday->lat_pulang !== null && $presensiToday->long_pulang !== null) {
            return response()->json([
                'status'  => false,
                'message' => 'Anda sudah checkout hari ini.',
            ], 400);
        }

        // Upload Foto Jika Ada
        $fotoKeluarPath = $validated['foto_keluar'];

        // Ambil Data Jam Kerja
        $jamPulang = $this->getJamPulang($karyawanId, $validated['tanggal']);

        // Tentukan Keterangan Pulang
        [$hasilSelisih, $keteranganPulang] = $this->hitungSelisihPulang(
            $jamPulang,
            $validated['jam_keluar']
        );

        // Hitung Durasi Kerja
        $durasiKerja = $this->hitungDurasiKerja(
            $presensiToday->jam_masuk,
            $validated['jam_keluar']
        );

        // Update Data Presensi
        Presensi::where('karyawan_id', $karyawanId)
            ->whereDate('tanggal', $validated['tanggal'])
            ->update([
                'jam_keluar'       => $validated['jam_keluar'],
                'lat_pulang'       => $validated['lat_pulang'],
                'long_pulang'      => $validated['long_pulang'],
                'foto_keluar'      => $fotoKeluarPath,
                'pulang_cepat'     => $hasilSelisih,
                'durasi_kerja'     => $durasiKerja,
                'keterangan_keluar' => $keteranganPulang,
            ]);

        // Return Response
        $updatedPresensi = Presensi::where('karyawan_id', $karyawanId)
            ->whereDate('tanggal', $validated['tanggal'])
            ->first();

        return response()->json([
            'status' => true,
            'message' => 'Checkout berhasil.',
            'data'    => $updatedPresensi,
        ], 200);
    }

    private function handleFotoKeluar($request)
    {
        if (!$request->hasFile('foto_keluar')) return null;

        $image = $request->file('foto_keluar');
        $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('images'), $imageName);

        return "images/{$imageName}";
    }

    private function getJamPulang($karyawanId, $tanggal)
    {
        $jamKerjaKaryawan = JamKerjaKaryawan::where('karyawan_id', $karyawanId)
            ->whereDate('tanggal', $tanggal)
            ->first();

        if ($jamKerjaKaryawan) return $jamKerjaKaryawan->jam_pulang;

        $dataKaryawan = Karyawan::find($karyawanId);
        $jamKerja = JamKerja::find($dataKaryawan->jam_kerja_id);

        return $jamKerja->jam_pulang ?? null;
    }

    private function hitungSelisihPulang($jamPulang, $jamKeluar)
    {
        if (!$jamPulang) return [null, null];

        $jamKeluarCarbon = Carbon::createFromFormat('H:i:s', $jamKeluar);
        $jamPulangCarbon = Carbon::createFromFormat('H:i:s', $jamPulang);

        if ($jamKeluarCarbon->gt($jamPulangCarbon)) {
            $selisih = $jamKeluarCarbon->diff($jamPulangCarbon)->format('%H:%I');
            return [$selisih, "Pulang lebih lambat $selisih dari jam pulang"];
        }

        if ($jamKeluarCarbon->lt($jamPulangCarbon)) {
            $selisih = $jamPulangCarbon->diff($jamKeluarCarbon)->format('%H:%I');
            return [$selisih, "Pulang lebih cepat $selisih dari jam_pulang"];
        }

        return [null, "Pulang tepat waktu"];
    }

    private function hitungDurasiKerja($jamMasuk, $jamKeluar)
    {
        $start = Carbon::createFromFormat('H:i:s', $jamMasuk);
        $end   = Carbon::createFromFormat('H:i:s', $jamKeluar);

        // Jika jam keluar lebih kecil dari jam masuk, berarti shift melewati tengah malam
        if ($end->lessThan($start)) $end->addDay();

        return $end->diff($start)->format('%H:%I:%S');
    }
}
