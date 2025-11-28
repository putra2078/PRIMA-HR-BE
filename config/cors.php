<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Berikut pengaturan CORS. Sesuaikan 'allowed_origins' dengan domain frontend Anda.
    | Gunakan '*' untuk mengizinkan semua origin (tidak direkomendasikan di produksi).
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie', 'kategori-absensi', 'absensi-manager/*', 'tambah-lembur', 'images/*', 'storage/images/karyawan/*', 'storage/dokumen_karyawan/*', 'upload-foto-karyawan'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['http://localhost:5173',  'https://app.putratek.my.id', "https://hris.theprime.id", "http://localhost:8000"], // Ganti dengan ['https://frontend.domain.com'] untuk keamanan

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,

];
