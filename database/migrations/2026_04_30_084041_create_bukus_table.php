<?php
// database/migrations/2024_01_01_000003_create_buku_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('buku', function (Blueprint $table) {
            $table->id('id_buku');
            $table->string('judul');
            $table->string('pengarang')->nullable();
            $table->string('penerbit')->nullable();
            $table->year('tahun_terbit')->nullable();
            $table->enum('kategori', ['pelajaran', 'fiksi', 'non-fiksi', 'referensi'])->default('fiksi');
            $table->enum('jenis', ['literasi', 'pelajaran'])->default('literasi');
            $table->integer('stok')->default(1);
            $table->string('isbn')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('buku');
    }
};