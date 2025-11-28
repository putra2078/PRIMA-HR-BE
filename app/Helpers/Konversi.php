<?php

namespace App\Helpers;

use Carbon\Carbon;

class Konversi
{
    // public static function konversiKeJam($nilai)
    // {
    //     $jam = floor($nilai);
    //     $menit_desimal = $nilai - $jam;
    //     $menit = floor($menit_desimal * 60);
    //     $detik_desimal = ($menit_desimal * 60) - $menit;
    //     $detik = floor($detik_desimal * 60);

    //     return sprintf("%02d:%02d:%02d", $jam, $menit, $detik);
    // }

    public static function hitung_selisih_waktu($waktu_awal, $waktu_akhir)
    {
        if (is_null($waktu_awal) || is_null($waktu_akhir)) {
            return [
                'jam' => 0,
                'menit' => 0,
                'detik' => 0
            ];
        }

        $waktu_awal = Carbon::createFromTimestamp($waktu_awal);
        $waktu_akhir = Carbon::createFromTimestamp($waktu_akhir);

        $selisih = $waktu_akhir->diff($waktu_awal);

        return [
            'jam' => $selisih->h,
            'menit' => $selisih->i,
            'detik' => $selisih->s
        ];
    }
}
