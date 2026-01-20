<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('item', function (Blueprint $table) {
            $table->id('id_item');
            $table->unsignedBigInteger('id_category')->nullable();
            $table->string('kode_item')->nullable();
            $table->string('nama_item')->nullable();
            $table->string('deskripsi')->nullable();
            $table->string('stok')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();

            $table->foreign('id_category')
                ->references('id_category')->on('category')
                ->onUpdate('CASCADE')
                ->onDelete('SET NULL');
        });
    }

    public function down(): void
    {
        Schema::table('item', function (Blueprint $table) {
            $table->dropForeign(['id_category']);
        });
        Schema::dropIfExists('item');
    }
};
