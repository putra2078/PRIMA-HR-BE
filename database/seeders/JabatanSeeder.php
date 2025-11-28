<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;

class JabatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $divisi = [
            [
                'id' => 1,
                'nama_divisi' => 'Web Development',
                'slug'        => 'web-development',
                'created_by' => '1'
            ],
            ['id' => 2,
                'nama_divisi' => 'Finance',
                'slug'        => 'finance',
                'created_by' => '1'
            ],
            [
                'id' => 3,
                'nama_divisi' => 'Mobile Development',
                'slug'        => 'mobile-development',
                'created_by' => '1'
            ],
            ['id' => 4,
                'nama_divisi' => 'UI/UX',
                'slug'        => 'ui-ux',
                'created_by' => '1'
            ],
            [
                'id' => 5,
                'nama_divisi' => 'Human Resource',
                'slug'        => 'h-r',
                'created_by' => '1'
            ],
            
        ];
        foreach ($divisi as $d) {
            \App\Models\Divisi::create($d);
        }

        $admin = Admin::where('username', 'admin')->first();
        $data = ['Web Developer', 'Android Developer', 'Desain Grafis', 'Finance'];
        $divisi_id = [1, 2, 3, 4];
        $temp = [];
        foreach ($data as $key => $item) {
            $temp[] = [
                // 'id' => Uuid::uuid4()->toString(),
                'created_by' => $admin->id,
                'nama_jabatan' => $item,
                'divisi_id' => 1,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('jabatan')->insert($temp);
    }
}
