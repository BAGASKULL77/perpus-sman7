<?php
// app/Models/User.php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $primaryKey = 'id_user';
    protected $fillable = ['username', 'password', 'role'];
    protected $hidden   = ['password', 'remember_token'];

    public function getAuthIdentifierName() { return 'username'; }

    public function siswa() {
        return $this->hasOne(Siswa::class, 'id_user', 'id_user');
    }
}