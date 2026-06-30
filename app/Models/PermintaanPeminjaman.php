<?php
// app/Models/PermintaanPeminjaman.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanPeminjaman extends Model
{
    protected $table = 'permintaan_peminjaman';
    protected $primaryKey = 'id_permintaan';
    protected $fillable = ['id_siswa', 'buku_ids', 'catatan', 'status'];

    protected $casts = [
        'buku_ids' => 'array',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function buku()
    {
        return Buku::whereIn('id_buku', $this->buku_ids ?? [])->get();
    }
}
