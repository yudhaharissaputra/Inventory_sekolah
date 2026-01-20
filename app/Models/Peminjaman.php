<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';

    protected $fillable = [
        'id_peminjam',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status_peminjaman',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'datetime',
        'tanggal_kembali' => 'date', // DATE itu OK
    ];

    public function peminjam()
    {
        return $this->belongsTo(DataPeminjam::class, 'id_peminjam');
    }

    public function detail()
    {
        return $this->hasMany(DetailPeminjaman::class, 'id_peminjaman');
    }

    public function getStatusLabelAttribute()
    {
        // 1. Jika status di DB sudah 'Dikembalikan', langsung tampilkan Dikembalikan
        if ($this->status_peminjaman === 'Dikembalikan') {
            return 'Dikembalikan';
        }

        // 2. Ambil tanggal kembali dari detail (asumsi 1 peminjaman 1 barang sesuai controller Anda)
        $detail = $this->detail->first();
        $tanggalKembali = \Carbon\Carbon::parse($detail->tanggal_kembali);
        $hariIni = \Carbon\Carbon::today();

        // 3. LOGIKA BARU: Terlambat jika hari ini > tanggal kembali
        // (Jika hari ini == tanggal kembali, masih dianggap 'Dipinjam')
        if ($hariIni->greaterThan($tanggalKembali)) {
            return 'Terlambat';
        }

        return 'Dipinjam';
    }
}
