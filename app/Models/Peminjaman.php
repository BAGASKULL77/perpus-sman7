<?php
// app/Models/Peminjaman.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_pinjam';
    protected $fillable = ['id_siswa', 'tanggal_pinjam', 'tanggal_kembali', 'status'];
    protected $casts = ['tanggal_pinjam' => 'date', 'tanggal_kembali' => 'date'];

    public function siswa() {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }
    public function detailPeminjaman() {
        return $this->hasMany(DetailPeminjaman::class, 'id_pinjam', 'id_pinjam');
    }
    public function pengembalian() {
        return $this->hasOne(Pengembalian::class, 'id_pinjam', 'id_pinjam');
    }
    public function isTerlambat(): bool {
        return $this->status === 'dipinjam' && Carbon::now()->gt($this->tanggal_kembali);
    }
    public function hariTerlambat(): int {
        if (!$this->isTerlambat()) return 0;
        return Carbon::now()->diffInDays($this->tanggal_kembali);
    }
}