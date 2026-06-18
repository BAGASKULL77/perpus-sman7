<?php
// database/migrations/2024_01_01_000002_create_siswa_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id('id_siswa');
            $table->unsignedBigInteger('id_user')->nullable()->unique();
            $table->string('nama');
            $table->string('kelas');
            $table->string('no_hp')->nullable();
            $table->timestamps();

            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('set null');
        });
    }

    public function down(): void {
        Schema::dropIfExists('siswa');
    }
};