<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('detail_peminjaman', function (Blueprint $table) {
            $table->id('id_detail');
            $table->unsignedBigInteger('id_peminjaman');
            $table->unsignedBigInteger('id_item');
            $table->dateTime('tanggal_kembali')->nullable();
            $table->string('kondisi_kembali')->nullable();
            $table->timestamps();

            $table->foreign('id_peminjaman')
                ->references('id_peminjaman')->on('peminjaman')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');

            $table->foreign('id_item')
                ->references('id_item')->on('item')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');
        });
    }

    public function down(): void
    {
        Schema::table('detail_peminjaman', function (Blueprint $table) {
            $table->dropForeign(['id_peminjaman']);
            $table->dropForeign(['id_item']);
        });
        Schema::dropIfExists('detail_peminjaman');
    }
};
