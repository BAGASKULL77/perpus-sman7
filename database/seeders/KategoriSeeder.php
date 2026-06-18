<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run()
{
    \DB::table('kategori_buku')->insert([
        ['nama_kategori' => 'Literasi', 'deskripsi' => 'Buku fiksi/non-fiksi untuk minat baca siswa'],
        ['nama_kategori' => 'Pembelajaran', 'deskripsi' => 'Buku teks pelajaran kurikulum sekolah'],
    ]);
}
}
