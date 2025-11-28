<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Traits\UuidForKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Users extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;


    protected $table = 'users';
    // protected $keyType = 'string';
    protected $fillable = [
        'username',
        'name',
        'password',
    ];

    protected $hidden = [
        'passwowrd',
        'remember_token',
    ];
    protected $casts = [
        'email_verified_at' => 'datetime',
        'passwowrd' => 'hashed',
    ];

    public function workHours()
    {
        return $this->hasMany(JamKerja::class, 'created_by', 'id');
    }

    public function karyawan()
    {
        return $this->hasOne(Karyawan::class, 'user_id', 'id');
    }
}
