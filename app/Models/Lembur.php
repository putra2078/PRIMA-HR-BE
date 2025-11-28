<?php

namespace App\Models;

use App\Traits\UuidForKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lembur extends Model
{
    use HasFactory;

    protected $table = 'lembur';
    // protected $keyType = 'string';
    protected $fillable = [
        'id',
        'karyawan_id',
        'tanggal',
        'tanggal_keluar',
        'durasi',
        'status',
        'jam_masuk',
        'jam_keluar',
        'keterangan',
        'alasan_ditolak',
        'verified_by',
    ];
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id', 'id');
    }
}

