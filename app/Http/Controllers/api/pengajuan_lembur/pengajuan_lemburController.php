<?php

namespace App\Http\Controllers\api\pengajuan_lembur;

use App\Http\Controllers\Controller;
use App\Models\Lembur;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class pengajuan_lemburController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
            'tanggal' => 'required|date',
            'tanggal_keluar' => 'nullable|date',
            'jam_masuk' => 'required|date_format:H:i',
            'jam_keluar' => 'required|date_format:H:i',
            'status' => 'required|string|in:pending,approved,rejected',
            'verified_by' => 'nullable|exists:admin,id',
            'alasan_ditolak' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:255',
        ]);

        // Hitung durasi setelah validasi jam_mulai & jam_keluar
        $durasi = $request->input('jam_keluar') - $request->input('jam_mulai');

        $lembur = Lembur::create([
            'karyawan_id' => $request->input('karyawan_id'),
            'tanggal' => $request->input('tanggal'),
            'tanggal_keluar' => $request->input('tanggal_keluar'),
            'jam_masuk' => $request->input('jam_mulai'),
            'jam_keluar' => $request->input('jam_keluar'),
            'durasi' => $request->input('durasi'),
            'status' => $request->input('status'),
            'verified_by' => $request->input('verified_by'),
            'alasan_ditolak' => $request->input('alasan_ditolak'),
            'keterangan' => $request->input('keterangan'),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Lembur berhasil ditambahkan.',
            'data' => $lembur,
        ], 201);
    }

public function createLembur(Request $request)
{
    $validated = $request->validate([
        'tanggal'        => 'required|date',
        'tanggal_keluar' => 'nullable|date',
        'jam_masuk'      => 'required|date_format:H:i',
        'jam_keluar'     => 'required|date_format:H:i',
        'durasi'         => 'nullable|string|max:50',
        'keterangan'     => 'nullable|string|max:255',
        'alasan_ditolak' => 'nullable|string|max:255',
        'verified_by'    => 'nullable|exists:admin,id',
    ]);

    // fallback kalau tanggal_keluar tidak dikirim
    $tanggal_keluar = $validated['tanggal_keluar'] ?? $validated['tanggal'];

    // gabungkan tanggal + jam
    $jamMasuk  = Carbon::parse($validated['tanggal'] . ' ' . $validated['jam_masuk']);
    $jamKeluar = Carbon::parse($tanggal_keluar . ' ' . $validated['jam_keluar']);

    // kalau jam_keluar lebih kecil dari jam_masuk di tanggal sama → otomatis tambahkan 1 hari
    if ($jamKeluar->lessThan($jamMasuk)) {
        $jamKeluar->addDay();
    }

    // hitung durasi
    $diff   = $jamMasuk->diff($jamKeluar);
    $durasi = sprintf('%02d:%02d', $diff->h + ($diff->d * 24), $diff->i);

    $lembur = Lembur::create([
        'karyawan_id'    => auth()->user()->karyawan->id,
        'tanggal'        => $validated['tanggal'],
        'tanggal_keluar' => $tanggal_keluar,
        'jam_masuk'      => $validated['jam_masuk'],
        'jam_keluar'     => $validated['jam_keluar'],
        'durasi'         => $durasi,
        'status'         => "Pending",
        'keterangan'     => $validated['keterangan'] ?? null,
        'alasan_ditolak' => $validated['alasan_ditolak'] ?? null,
        'verified_by'    => $validated['verified_by'] ?? null,
    ]);

    return response()->json([
        'status'  => true,
        'message' => 'Lembur berhasil dibuat.',
        'data'    => $lembur
    ]);
}


    public function getByStatus($status)
{
    try {
        $data = Lembur::where('status', $status)
            ->where('karyawan_id', auth()->user()->karyawan->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Format tanggal
        $data->transform(function ($item) {
            $item->tanggal = Carbon::parse($item->tanggal)->translatedFormat('d M Y');
            $item->tanggal_keluar = Carbon::parse($item->tanggal_keluar)->translatedFormat('d M Y');
            return $item;
        });

        return response()->json([
            'message' => 'Data Pengajuan Lembur dengan status ' . $status,
            'status_code' => 200,
            'data' => $data
        ], 200);
    } catch (Throwable $th) {
        return response()->json([
            'message' => 'Data Pengajuan Lembur Gagal',
            'status_code' => 500,
            'data' => $th
        ], 500);
    }
}

public function countTotalHour()
{
    $currentMonth = Carbon::now()->month;
    $currentYear = Carbon::now()->year;
    try {
        $totalDurasi = Lembur::select(
                DB::raw("SEC_TO_TIME(SUM(TIME_TO_SEC(durasi))) as total_durasi")
            )
            ->where('karyawan_id', auth()->user()->karyawan->id)
            ->where('status', 'Disetujui')
            ->whereMonth('tanggal', $currentMonth)
            ->whereYear('tanggal', $currentYear)
            ->value('total_durasi');

        // pastikan hasil tetap format HH:mm
        $formatted = $totalDurasi ? date('H:i', strtotime($totalDurasi)) : '00:00';

        return response()->json([
            'message' => 'Total Jam Lembur',
            'status_code' => 200,
            'data' => $formatted
        ], 200);

    } catch (\Throwable $th) {
        return response()->json([
            'message' => 'Total Jam Lembur Gagal',
            'status_code' => 500,
            'data' => $th->getMessage()
        ], 500);
    }
}

    public function getDetailLembur($id)
    {
        $lembur = Lembur::with('karyawan')->find($id);
        if (!$lembur) {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Data lembur tidak ditemukan.',
                ],
                404
            );
        }
        return response()->json([
            'status' => true,
            'message' => 'Data lembur ditemukan.',
            'data' => $lembur
        ], 200);
    }

    public function getLemburByManager()
    {
        $managerId = auth()->user()->karyawan->id;
        $lembur = Lembur::where('status', 'Pending')->with('karyawan')
            ->whereHas('karyawan', function ($query) use ($managerId) {
                $query->where('manager', $managerId);
            })
            ->orderBy('tanggal', 'desc') // urutkan berdasarkan tanggal terbaru
            ->get();

        if (!$lembur) {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Tidak ada data lembur untuk karyawan di bawah manajer ini.',
                ],
                404
            );
        }

        return response()->json([
            'status' => true,
            'message' => 'Data lembur untuk karyawan di bawah manajer ini ditemukan.',
            'data' => $lembur
        ], 200);
    }
}
