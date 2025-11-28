<?php

namespace App\Http\Controllers\api\presensi;

use App\Helpers\Haversine;
use App\Helpers\Konversi;
use App\Http\Controllers\Controller;
use App\Models\JamKerja;
use App\Models\JamKerjaKaryawan;
use App\Models\Karyawan;
use App\Models\Office;
use App\Models\Presensi;
use App\Models\RekapAbsen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckInController extends Controller
{
    public function addCheckInApi(Request $request)
    {
        // 1. Validasi Input
        $validated = $request->validate([
            // 'karyawan_id' => 'required|exists:karyawan,id',
            'tanggal'     => 'required|date',
            'jam_masuk'   => 'required|date_format:H:i',
            'selisih_jam_masuk' => 'nullable|date_format:H:1',
            'lat_masuk'   => 'nullable|numeric',
            'long_masuk'  => 'nullable|numeric',
            'foto_masuk'  => 'nullable|string', // Path foto dari UploadFotoController
        ]);

        // 2. Upload Foto Jika Ada
        $fotoMasukPath = $validated['foto_masuk'];

        $karyawan = Karyawan::where('user_id', auth()->user()->id)->first();

        $karyawanId = $karyawan->id;
        $officeId = $karyawan->office_id;

        // 3. Ambil Jam Kerja
        $jamKerjaKaryawan = $this->getJamKerja($karyawanId, $validated['tanggal']);

        // 4. Hitung Selisih Jam Masuk
        [$selisih, $keterangan, $telat] = $this->hitungSelisihCheckin(
            $validated['jam_masuk'],
            $jamKerjaKaryawan
        );

        // 5. Cek Radius Lokasi (Jika Ada Koordinat)
        $this->cekLokasiCheckin(
            $officeId,
            $validated['lat_masuk'] ?? null,
            $validated['long_masuk'] ?? null
        );

        // 6. Cek Presensi Ganda
        if ($this->sudahAdaPresensi($karyawanId, $validated['tanggal'])) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data presensi sudah ada untuk karyawan dan tanggal ini.',
            ], 422);
        }

        // 7. Simpan Rekap & Presensi
        $rekapAbsensi = RekapAbsen::create([
            'karyawan_id'       => $karyawanId,
            'tanggal'           => $validated['tanggal'],
            'kategori_absensi_id' => 1, // Asumsi 1 = Check-in
        ]);

        $dataCheckIn = Presensi::create([
            'karyawan_id'      => $karyawanId,
            'rekap_absen_id'   => $rekapAbsensi->id,
            'tanggal'          => $validated['tanggal'],
            'jam_masuk'        => $validated['jam_masuk'],
            'selisih_jam_masuk'=> $selisih,
            'lat_masuk'        => $validated['lat_masuk'],
            'long_masuk'       => $validated['long_masuk'],
            'foto_masuk'       => $fotoMasukPath,
            'keterangan_masuk' => $keterangan,
            'telat'            => $telat,
        ]);

        // 8. Response
        return response()->json([
            'status'  => 'success',
            'message' => 'Check-in berhasil',
            'data'    => $dataCheckIn
        ], 201);
    }

    private function handleFotoMasuk($request)
    {
        if (!$request->hasFile('foto_masuk')) return null;

        $image = $request->file('foto_masuk');
        $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('images'), $imageName);

        return 'images/' . $imageName;
    }

    private function getJamKerja($karyawanId, $tanggal)
    {
        $jamKerjaKaryawan = JamKerjaKaryawan::where('karyawan_id', $karyawanId)
            ->whereDate('tanggal', $tanggal)
            ->first();

        if ($jamKerjaKaryawan) return $jamKerjaKaryawan;

        $dataKaryawan = Karyawan::find($karyawanId);
        return JamKerja::find($dataKaryawan->jam_kerja_id);
    }

    private function hitungSelisihCheckin($jamMasukUser, $jamKerjaKaryawan)
    {
        if (!$jamKerjaKaryawan || !$jamKerjaKaryawan->jam_masuk) {
            return ['00:00:00', 'Jadwal jam kerja tidak ditemukan', null];
        }

        $timestampUser  = strtotime($jamMasukUser);
        $timestampKerja = strtotime($jamKerjaKaryawan->jam_masuk);

        $hitungSelisih = Konversi::hitung_selisih_waktu($timestampUser, $timestampKerja);
        $selisihJam    = str_pad($hitungSelisih['jam'], 2, '0', STR_PAD_LEFT);
        $selisihMenit  = str_pad($hitungSelisih['menit'], 2, '0', STR_PAD_LEFT);
        $selisih       = $selisihJam . ':' . $selisihMenit;

        // langsung bikin biner (1/0)
        $telat = $timestampUser > $timestampKerja ? 1 : 0;

        if ($telat === 1) {
            $ket = "Terlambat {$selisihJam} jam {$selisihMenit} menit dari jam masuk {$jamKerjaKaryawan->jam_masuk}";
        } else {
            $ket = "Checkin {$selisihJam} jam {$selisihMenit} menit lebih awal dari jam masuk {$jamKerjaKaryawan->jam_masuk}";
        }

        return [$selisih, $ket, $telat];
    }


    private function cekLokasiCheckin($officeId, $latMasuk, $longMasuk)
    {
        if (!$latMasuk || !$longMasuk) return;

        $office = Office::where('id', $officeId)->first();
        $radius = $office->radius_absen ?? 0;

        $jarak = Haversine::calculateDistance($latMasuk, $longMasuk, $office->lat ?? 0, $office->long ?? 0);

        if ($jarak > $radius) {
            abort(response()->json([
                'status'  => 'error',
                'message' => 'Lokasi check-in tidak sesuai dengan radius absensi.',
                'data'    => null,
            ], 400));
        }
    }

    private function sudahAdaPresensi($karyawanId, $tanggal)
    {
        return Presensi::where('karyawan_id', $karyawanId)
            ->where('tanggal', $tanggal)
            ->whereNotNull('jam_masuk')
            ->whereNotNull('lat_masuk')
            ->whereNotNull('long_masuk')
            ->exists();
    }
}
