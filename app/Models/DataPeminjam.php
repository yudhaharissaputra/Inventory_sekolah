<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataPeminjam extends Model
{
    protected $table = 'data_peminjam';
     protected $primaryKey = 'id_peminjam';

    protected $fillable = [
        'nama',
        'no_induk',
        'kelas',
        'no_telp',
        'password',
        'role',
    ];
}