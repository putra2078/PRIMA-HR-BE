<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DivisiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $divisi = [
            [
                'nama_divisi' => 'Web Development',
                'slug'        => 'web-development',
                'created_by' => '1'
            ],
            [
                'nama_divisi' => 'Finance',
                'slug'        => 'finance',
                'created_by' => '1'
            ],
            [
                'nama_divisi' => 'Mobile Development',
                'slug'        => 'mobile-development',
                'created_by' => '1'
            ],
            [
                'nama_divisi' => 'UI/UX',
                'slug'        => 'ui-ux',
                'created_by' => '1'
            ],
            [
                'nama_divisi' => 'Human Resource',
                'slug'        => 'h-r',
                'created_by' => '1'
            ],
            
        ];

        foreach ($divisi as $d) {
            \App\Models\Divisi::create($d);
        }
    }
}
