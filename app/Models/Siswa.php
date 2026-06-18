<?php
// app/Models/Siswa.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id_siswa';
    protected $fillable = ['id_user', 'nama', 'kelas', 'no_hp'];

    public function user() {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
    public function peminjaman() {
        return $this->hasMany(Peminjaman::class, 'id_siswa', 'id_siswa');
    }
    public function peminjamanAktif() {
        return $this->hasMany(Peminjaman::class, 'id_siswa', 'id_siswa')
                    ->where('status', 'dipinjam');
    }
}