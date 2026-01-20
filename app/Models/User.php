<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'data_peminjam';       // TABEL BARU
    protected $primaryKey = 'id_peminjam';    // PRIMARY KEY BARU

    public $timestamps = true;

    protected $fillable = [
        'nama',
        'no_induk',
        'kelas',
        'no_telp',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];
}
