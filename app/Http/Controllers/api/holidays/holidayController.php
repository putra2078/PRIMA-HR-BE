<?php

namespace App\Http\Controllers\api\holidays;

use App\Http\Controllers\Controller;
use App\Models\HariLibur;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\TryCatch;

class holidayController extends Controller
{
    //get all holidays
    public function index()
    {
        try {
            $holidays = HariLibur::orderBy('tanggal', 'ASC')->get()->map(function ($item) {
                // Tambahkan nama hari
                $item->hari = Carbon::parse($item->tanggal ?? null)
                    ->locale('id')
                    ->translatedFormat('l');

                // Format tanggal ke Indonesia: Tanggal-Bulan-Tahun
                $item->tanggal = Carbon::parse($item->tanggal ?? null)
                    ->locale('id')
                    ->translatedFormat('d F Y');
                return $item;
            });

            return response()->json([
                'message' => 'Data Hari Libur',
                'status_code' => 200,
                'data' => $holidays
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Gagal mengambil data Hari Libur',
                'status_code' => 500,
                'error' => $th->getMessage()
            ], 500);
        }
    }


    //get holidays by id
    public function show($id)
    {
        try {
            $holidays = HariLibur::findOrFail($id);

            $holidays->hari = Carbon::parse($holidays->tanggal ?? null)
                ->locale('id')
                ->translatedFormat('l');

            $holidays->tanggal = Carbon::parse($holidays->tanggal ?? null)
                ->locale('id')
                ->translatedFormat('d F Y');

            return response()->json([
                'message' => 'Data Hari Libur',
                'status_code' => 200,
                'data' => $holidays
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Data Hari Libur',
                'status_code' => 500,
                'data' => "data tidak ditemukan"
            ], 500);
        }
    }


    //create holiday
    public function store(Request $request)
    {
        try {
            $holiday = HariLibur::create($request->all());
            return response()->json(
                [
                    'message' => 'Hari libur berhasil ditambahkan',
                    'status_code' => 201,
                    'data' => $holiday
                ],
                201
            );
        } catch (\Throwable $th) {
            return response()->json(
                [
                    'message' => 'Hari libur gagal ditambahkan',
                    'status_code' => 500,
                    'data' => $th
                ],
                500
            );
        }
    }


    // update holidays
    public function update(Request $request, $id)
    {
        try {
            $holiday = HariLibur::findOrFail($id);
            $holiday->update($request->all());
            return response()->json([
                'message' => 'Data Hari Libur berhasil di update',
                'status_code' => 200,
                'data' => $holiday
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Data Hari Libur gagal di update',
                'status_code' => 500,
                'data' => $th
            ], 500,);
        }
    }

    // delete hlidays

    public function destroy($id)
    {
        try {
            $holidays = harilibur::findOrFail($id);
            $holidays->delete();
            return response()->json([
                'message' => 'Data hari libur berhasil di hapus',
                'status_code' => 200,
                'data' => $holidays
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Data hari libur gagal di hapus',
                'status_code' => 500,
                'data' => $th
            ], 500,);
        }
    }
}
