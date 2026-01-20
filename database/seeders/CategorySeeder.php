<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('category')->insert([
            [
                'nama_category' => 'Elektronik',
                'deskripsi' => 'Peralatan elektronik laboratorium',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_category' => 'Alat Praktikum',
                'deskripsi' => 'Alat pendukung kegiatan praktikum',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_category' => 'Perlengkapan',
                'deskripsi' => 'Perlengkapan umum laboratorium',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}