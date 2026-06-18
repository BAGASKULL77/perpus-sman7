<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('kategori_buku', function (Blueprint $table) {
        $table->id('id_kategori'); // Sesuai ERD
        $table->string('nama_kategori'); // Contoh: 'Literasi' atau 'Pembelajaran'
        $table->text('deskripsi')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kategori_bukus');
    }
};
