<?php
// app/Models/Buku.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'id_buku';
    protected $fillable = ['judul', 'pengarang', 'penerbit', 'tahun_terbit', 'kategori', 'jenis', 'stok', 'isbn'];

    public function detailPeminjaman() {
        return $this->hasMany(DetailPeminjaman::class, 'id_buku', 'id_buku');
    }

    public function isAvailable(): bool {
        return $this->stok > 0;
    }
}