<?php
// database/migrations/2024_01_01_000004_create_peminjaman_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id('id_pinjam');
            $table->unsignedBigInteger('id_siswa');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali'); // batas waktu
            $table->enum('status', ['dipinjam', 'dikembalikan', 'terlambat'])->default('dipinjam');
            $table->timestamps();

            $table->foreign('id_siswa')->references('id_siswa')->on('siswa')->onDelete('cascade');
        });

        Schema::create('detail_peminjaman', function (Blueprint $table) {
            $table->id('id_detail');
            $table->unsignedBigInteger('id_pinjam');
            $table->unsignedBigInteger('id_buku');
            $table->integer('jumlah')->default(1);
            $table->timestamps();

            $table->foreign('id_pinjam')->references('id_pinjam')->on('peminjaman')->onDelete('cascade');
            $table->foreign('id_buku')->references('id_buku')->on('buku')->onDelete('cascade');
        });

        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id('id_kembali');
            $table->unsignedBigInteger('id_pinjam')->unique();
            $table->date('tanggal_kembali_real');
            $table->integer('hari_terlambat')->default(0);
            $table->decimal('denda', 10, 2)->default(0);
            $table->enum('kondisi_buku', ['baik', 'rusak_ringan', 'rusak_berat', 'hilang'])->default('baik');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_pinjam')->references('id_pinjam')->on('peminjaman')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('pengembalian');
        Schema::dropIfExists('detail_peminjaman');
        Schema::dropIfExists('peminjaman');
    }
};