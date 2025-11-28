<?php

namespace App\Models;

use App\Traits\UuidForKey;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Karyawan extends Authenticatable
{
    use HasFactory;

    protected $guard = 'karyawan';

    protected $table = 'karyawan';

    // protected $keyType = 'string';

    protected $fillable = [
        'office_id',
        'jabatan_id',
        'nip',
        'user_id',
        'jam_kerja_id',
        'nama_karyawan',
        'tmp_lahir',
        'tgl_lahir',
        'jk',
        'tgl_masuk',
        'email',
        'foto',
        'manager',
        'no_hp',
        'created_by',
        'status',
        'created_by',
        'pendidikan_terkhir',
        'alamat',
        'created_at',
        'updated_at'
    ];

    public function dokumen()
    {
        return $this->hasMany(DokumenKaryawan::class, 'karyawan_id', 'id');
    }

    public function ktp()
    {
        return $this->hasOne(DokumenKaryawan::class, 'karyawan_id')
            ->where('nama_dokumen', 'Ktp');
    }

    public function skck()
    {
        return $this->hasOne(DokumenKaryawan::class, 'karyawan_id')
            ->where('nama_dokumen', 'Skck');
    }

    public function ijazah()
    {
        return $this->hasOne(DokumenKaryawan::class, 'karyawan_id')
            ->where('nama_dokumen', 'Ijazah');
    }

    public function cv()
    {
        return $this->hasOne(DokumenKaryawan::class, 'karyawan_id')
            ->where('nama_dokumen', 'Cv');
    }

    public function setFormatTanggalLahir($value)
    {
        $this->attributes['tgl_lahir'] = $value ? Carbon::parse($value)->format('d M Y') : null;
    }

    public function setFormatTanggalMasuk($value)
    {
        $this->attributes['tgl_masuk'] = $value ? Carbon::parse($value)->format('d M Y') : null;
    }

    public function rekapAbsens()
    {
        return $this->hasMany(RekapAbsen::class, 'karyawan_id', 'id');
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'karyawan_id', 'id');
    }

    public function totalLembur()
    {
        return $this->hasMany(Lembur::class, 'karyawan_id', 'id')->where('status', 'Disetujui');
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id', 'id');
    }
    public function jamKerja()
    {
        return $this->belongsTo(JamKerja::class, 'jam_kerja_id', 'id');
    }
    public function jamKerjaKaryawan()
    {
        return $this->hasMany(JamKerjaKaryawan::class, 'karyawan_id', 'id');
    }
    public function user()
    {
        return $this->belongsTo(Users::class, 'user_id', 'id');
    }

    public function office()
    {
        return $this->belongsTo(Office::class, 'office_id', 'id');
    }
}
