<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Office extends Model
{
    use HasFactory;

    protected $table = 'office';

    protected $fillable = [
        'nama',
        'alamat',
        'lat',
        'long',
        'radius_absen', // Radius for attendance in meters
    ];

    public function karyawan()
{
    return $this->hasMany(Karyawan::class, 'office_id');
}
}
