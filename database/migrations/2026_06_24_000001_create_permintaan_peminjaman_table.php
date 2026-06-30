<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permintaan_peminjaman', function (Blueprint $table) {
            $table->id('id_permintaan');
            $table->unsignedBigInteger('id_siswa');
            $table->text('buku_ids'); // JSON array of id_buku
            $table->text('catatan')->nullable();
            $table->enum('status', ['menunggu', 'diproses', 'ditolak'])->default('menunggu');
            $table->timestamps();

            $table->foreign('id_siswa')->references('id_siswa')->on('siswa')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaan_peminjaman');
    }
};
