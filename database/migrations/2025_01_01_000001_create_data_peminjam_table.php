<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('data_peminjam', function (Blueprint $table) {
    $table->id('id_peminjam');
    $table->string('nama')->nullable();
    $table->string('no_induk')->unique();
    $table->string('kelas')->nullable();
    $table->string('no_telp')->nullable();
    $table->string('password');
    $table->rememberToken();
    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('data_peminjam');
    }
};
