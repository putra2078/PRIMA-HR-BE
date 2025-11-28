<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UploadFotoController extends Controller
{
    public function uploadFoto(Request $request)
{
    $request->validate([
        'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $file = $request->file('foto');
    
    // Generate filename dengan ekstensi webp
    $filename = uniqid() . '_' . time() . '.webp';
    
    // Path ke storage/public/images
    $destinationPath = storage_path('app/public/images/karyawan');
    
    // Buat folder jika belum ada
    if (!file_exists($destinationPath)) {
        mkdir($destinationPath, 0755, true);
    }
    
    // Path lengkap file tujuan
    $fullPath = $destinationPath . '/' . $filename;
    
    // Baca file gambar asli
    $imageData = file_get_contents($file->getPathname());
    $image = imagecreatefromstring($imageData);
    
    if ($image === false) {
        return response()->json([
            'status' => false,
            'message' => 'Gagal memproses gambar',
        ], 400);
    }
    
    // Konversi dan simpan sebagai WebP
    if (!imagewebp($image, $fullPath, 80)) { // Quality 80%
        imagedestroy($image);
        return response()->json([
            'status' => false,
            'message' => 'Gagal mengkonversi gambar ke WebP',
        ], 500);
    }
    
    // Bersihkan memory
    imagedestroy($image);
    
    // Path yang bisa diakses public (untuk symlink storage)
    $publicPath = url('storage/images/karyawan/' . $filename);

    // Path asset storage
    $storagePath = 'storage/images/karyawan/' . $filename;
    
    return response()->json([
        'status' => true,
        'message' => 'Foto berhasil diupload dan dikonversi ke WebP',
        'foto_path' => $storagePath,
        'url_path' => $publicPath
    ], 200);
}

    // public function uploadDocs(Request $request)
    // {

    // }
}
