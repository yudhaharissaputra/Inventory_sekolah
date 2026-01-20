<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPeminjaman extends Model
{
    use HasFactory;
    protected $table = 'detail_peminjaman';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_peminjaman',
        'id_item',
        'jumlah',
        'tanggal_kembali',
        'kondisi_kembali',
        'tanggal_dikembalikan',
    ];

    protected $casts = [
        'tanggal_kembali' => 'date', // 🔥 INI WAJIB
        'tanggal_dikembalikan' => 'datetime', // real return
    ];

    public function item()
    {
        return $this->belongsTo(Item::class, 'id_item');
    }
    
    // 👇 TAMBAHKAN INI (RELASI KE PARENT)
    public function peminjaman()
    {
        // Parameter 2: Foreign Key di tabel detail (id_peminjaman)
        // Parameter 3: Primary Key di tabel peminjaman (id_peminjaman)
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }
}
