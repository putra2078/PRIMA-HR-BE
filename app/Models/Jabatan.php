<?php

namespace App\Models;

use App\Traits\UuidForKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    use HasFactory;

    protected $table = 'jabatan';
    // protected $keyType = 'string';
    protected $fillable = [
        // 'divisi_id',
        'nama_jabatan',
        'divisi_id',
        'status',
        'created_by',
        'created_at',
        'updated_at'
    ];

    public function karyawan()
    {
        return $this->hasMany(Karyawan::class, 'jabatan_id', 'id');
    }
    public function user(){
        return $this->belongsTo(Admin::class, 'created_by', 'id');
    }

    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'divisi_id', 'id');
    }
}
