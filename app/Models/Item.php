<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $table = 'item';
    protected $primaryKey = 'id_item';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_category',
        'kode_item',
        'nama_item',
        'deskripsi',
        'stok',
        'status'
    ];

    /**
     * Relasi ke Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'id_category', 'id_category');
    }
    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class, 'id_item', 'id_item');
    }
}
