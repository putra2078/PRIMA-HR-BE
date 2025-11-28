<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Traits\UuidForKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;


    protected $table = 'admin';
    // protected $keyType = 'string';
    protected $fillable = [
        'username',
        'nama',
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

    public function divisi()
    {
        return $this->hasMany(Divisi::class, 'created_by', 'id');
    }
}
