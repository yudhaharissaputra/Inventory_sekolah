<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('data_peminjam')->insert([
            'nama' => 'Admin',
            'no_induk' => 'admin001@gmail.com',
            'kelas' => '-',
            'no_telp' => '08123456789',
            'password' => Hash::make('admin123'),
            'role' => 'admin', // 🔥 PENTING
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('data_peminjam')->insert([
            [
                'nama' => 'Budi Santoso',
                'no_induk' => '123456',
                'kelas' => 'XI RPL 1',
                'no_telp' => '0811111111',
                'password' => Hash::make('123456'),
                'role' => 'peminjam',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Siti Aminah',
                'no_induk' => '654321',
                'kelas' => 'XI RPL 2',
                'no_telp' => '0822222222',
                'password' => Hash::make('123456'),
                'role' => 'peminjam',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
