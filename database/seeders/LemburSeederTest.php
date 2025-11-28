<?php

namespace Database\Seeders;

use App\Models\Lembur;
use Faker\Factory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LemburSeederTest extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {   
        $faker = Factory::create('id_ID');

        for ($i = 0; $i < 20; $i++) {
            // bikin tanggal random antara 2024 - 2025
            $tanggal = $faker->dateTimeBetween('2024-01-01', '2025-12-31');

            // jam masuk random antara 17:00 - 20:00
            $jamMasuk = $faker->dateTimeBetween($tanggal->format('Y-m-d') . ' 17:00:00', $tanggal->format('Y-m-d') . ' 20:00:00');
            // durasi random 2-4 jam
            $durasi = $faker->randomFloat(1, 2, 4);
            // jam masuk + durasi
            $jamKeluar = (clone $jamMasuk)->modify("+{$durasi} hours");

            Lembur::create([
                'karyawan_id'   => $faker->numberBetween(6, 7),
                'tanggal'       => $tanggal->format('Y-m-d'),
                'tanggal_keluar'=> $tanggal->format('Y-m-d'),
                'jam_masuk'     => $jamMasuk->format('H:i'),
                'jam_keluar'    => $jamKeluar->format('H:i'),
                'durasi'        => $durasi,
                'keterangan'    => $faker->randomElement([
                    'Lembur laporan keuangan',
                    'Lembur pengembangan aplikasi',
                    'Lembur maintenance server',
                    'Lembur testing modul baru',
                    'Lembur migrasi database',
                    'Lembur optimasi sistem',
                ]),
                'alasan_ditolak'=> null,
                'status'        => $faker->randomElement([
                    'Pending',
                    'Ditolak',
                    'Disetujui',
                ]),
                'verified_by'   => 1,
            ]);
        }
    }
}
