<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Nama tabel (karena bukan plural default Laravel)
    protected $table = 'category';

    // Primary key custom
    protected $primaryKey = 'id_category';

    // Jika PK auto increment (umumnya iya)
    public $incrementing = true;

    // Tipe PK
    protected $keyType = 'int';

    // Kolom yang boleh diisi mass assignment
    protected $fillable = [
        'nama_category',
        'deskripsi',
    ];

    /**
     * Relasi ke Item
     * 1 Category memiliki banyak Item
     */
    public function items()
    {
        return $this->hasMany(Item::class, 'id_category', 'id_category');
    }
}