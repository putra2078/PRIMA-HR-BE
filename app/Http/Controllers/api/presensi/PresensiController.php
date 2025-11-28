<?php

namespace App\Http\Controllers\api\presensi;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Models\RekapAbsen;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PresensiController extends Controller
{
    public function addAttendanceApi(Request $request)
    {
        // Validasi input biar aman
        $validatedData = $request->validate([
            // 'karyawan_id' => 'required|exists:karyawan,id',
            'tanggal' => 'required|date',
            'jam_masuk' => 'required|date_format:H:i',
            'jam_keluar' => 'nullable|date_format:H:i',
            'telat' => 'nullable',
            'keterangan_masuk' => 'nullable|string|max:255',
            'keterangan_keluar' => 'nullable|string|max:255',
            'rekap_absen_id' => 'nullable|exists:rekap_absen,id',
            'lat_masuk' => 'nullable|numeric',
            'long_masuk' => 'nullable|numeric',
            'lat_pulang' => 'nullable|numeric',
            'long_pulang' => 'nullable|numeric',
            'foto_masuk' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'pulang_cepat' => 'nullable',
            'durasi_kerja' => 'nullable|integer',
            'foto_keluar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $karyawanId = auth()->user()->karyawan->id;

        // Normalize boolean values
        $validatedData['telat'] = filter_var($request->input('telat'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        $validatedData['pulang_cepat'] = filter_var($request->input('pulang_cepat'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

        // Buat rekap absensi
        $rekapAbsensi = RekapAbsen::create([
            'karyawan_id' => $validatedData['karyawan_id'],
            'tanggal' => $validatedData['tanggal'],
            'kategori_absensi_id' => 1,
        ]);

        // Upload foto masuk
        $fotoMasukPath = null;
        if ($request->hasFile('foto_masuk')) {
            $image = $request->file('foto_masuk');
            $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
            $fotoMasukPath = 'images/' . $imageName;
        }

        // Upload foto keluar
        $fotoKeluarPath = null;
        if ($request->hasFile('foto_keluar')) {
            $image = $request->file('foto_keluar');
            $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
            $fotoKeluarPath = 'images/' . $imageName;
        }

        // Simpan data ke DB
        $presensi = Presensi::create([
            'karyawan_id' => $karyawanId,
            'tanggal' => $validatedData['tanggal'],
            'jam_masuk' => $validatedData['jam_masuk'],
            'jam_keluar' => $validatedData['jam_keluar'],
            'telat' => $validatedData['telat'],
            'keterangan_masuk' => $validatedData['keterangan_masuk'],
            'keterangan_keluar' => $validatedData['keterangan_keluar'],
            'rekap_absen_id' => $rekapAbsensi->id,
            'lat_masuk' => $validatedData['lat_masuk'],
            'long_masuk' => $validatedData['long_masuk'],
            'lat_pulang' => $validatedData['lat_pulang'],
            'long_pulang' => $validatedData['long_pulang'],
            'foto_masuk' => $fotoMasukPath,
            'pulang_cepat' => $validatedData['pulang_cepat'],
            'durasi_kerja' => $validatedData['durasi_kerja'],
            'foto_keluar' => $fotoKeluarPath
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Data presensi berhasil ditambahkan.',
            'data'    => $presensi
        ], 201);
    }


    /**
     * Ambil data kalender untuk bulan berjalan sampai hari ini
     */
    public function getMonthlyCalendar()
    {
        $today = Carbon::today();
        $startOfMonth = $today->copy()->startOfMonth();

        $dates = [];

        // loop dari awal bulan sampai hari ini
        for ($date = $startOfMonth; $date->lte($today); $date->addDay()) {
            $dates[] = [
                'tanggal' => $date->toDateString(),        // contoh: 2025-08-18
                'hari' => $date->translatedFormat('l'),    // contoh: Senin
                'is_weekend' => $date->isWeekend(),        // true/false
            ];
        }

        return response()->json([
            'status' => true,
            'message' => "Data kalender berhasil diambil.",
            'data' => $dates
        ]);
    }

    // Ambil data presensi
    public function getPresensiToday(Request $request)
    {
        $id = auth()->user()->karyawan->id;
        
        $tanggal = $request->input('tanggal');

        if (!$tanggal)
        {
            $tanggal = Carbon::today();
        }

        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $presensi = Presensi::where('karyawan_id', $id)
            ->whereDate('tanggal', $tanggal)
            ->first();

        $presensiThisWeek = Presensi::whereBetween('created_at', [$startOfWeek, $endOfWeek])->orderByDesc("tanggal")->get();

        if (!$presensi) {
            return response()->json([
                "status" => true,
                "message" => "Tidak ada data presensi hari ini.",
                "dataThisWeek" => $presensiThisWeek
            ], 404);
        }

        return response()->json([
            "status" => true,
            "message" => "Data berhasil diambil.",
            "karyawan_id" => $id,
            "data" => [
                $presensi,
                "presensi_this_week" => $presensiThisWeek
            ]
        ], 200);
    }

    public function getPresensiThisMonth()
    {
        $id = auth()->user()->karyawan->id;
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        $presensi = Presensi::where('karyawan_id', $id)
            ->whereMonth('tanggal', $currentMonth)
            ->whereYear('tanggal', $currentYear)
            ->get();

        if (!$presensi) {
            return response()->json([
                "status" => true,
                "message" => "Tidak ada data presensi di bulan ini."
            ], 404);
        }

        return response()->json([
            "status" => true,
            "messsage" => "Data presensi bulan ini berhasil diambil.",
            "data" => $presensi
        ], 200);
    }
}
