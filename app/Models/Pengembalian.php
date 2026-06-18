<?php
// app/Models/Pengembalian.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'id_kembali';
    protected $fillable = ['id_pinjam', 'tanggal_kembali_real', 'hari_terlambat', 'denda', 'kondisi_buku', 'keterangan'];
    protected $casts = ['tanggal_kembali_real' => 'date'];

    // Denda per hari: Rp 1.000, hilang: Rp 100.000, rusak berat: Rp 50.000
    const DENDA_PER_HARI    = 1000;
    const DENDA_HILANG      = 100000;
    const DENDA_RUSAK_BERAT = 50000;
    const DENDA_RUSAK_RINGAN= 10000;

    public function peminjaman() {
        return $this->belongsTo(Peminjaman::class, 'id_pinjam', 'id_pinjam');
    }

    public static function hitungDenda(int $hariTerlambat, string $kondisi): float {
        $denda = $hariTerlambat * self::DENDA_PER_HARI;
        if ($kondisi === 'hilang')       $denda += self::DENDA_HILANG;
        if ($kondisi === 'rusak_berat')  $denda += self::DENDA_RUSAK_BERAT;
        if ($kondisi === 'rusak_ringan') $denda += self::DENDA_RUSAK_RINGAN;
        return $denda;
    }
}