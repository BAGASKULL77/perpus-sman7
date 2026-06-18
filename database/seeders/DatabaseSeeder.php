<?php
// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Buku;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        // Siswa-siswa contoh
        $siswaAccounts = [
            ['username' => 'siswa01', 'nama' => 'Ahmad Fauzi',      'kelas' => 'X-IPA-1'],
            ['username' => 'siswa02', 'nama' => 'Bella Safitri',    'kelas' => 'X-IPA-2'],
            ['username' => 'siswa03', 'nama' => 'Cahya Ramadhan',   'kelas' => 'XI-IPS-1'],
            ['username' => 'siswa04', 'nama' => 'Dina Marliana',    'kelas' => 'XI-IPA-1'],
            ['username' => 'siswa05', 'nama' => 'Eko Prasetyo',     'kelas' => 'XII-IPA-2'],
        ];

        foreach ($siswaAccounts as $data) {
            $user = User::create([
                'username' => $data['username'],
                'password' => Hash::make('siswa123'),
                'role'     => 'siswa',
            ]);
            Siswa::create([
                'id_user' => $user->id_user,
                'nama'    => $data['nama'],
                'kelas'   => $data['kelas'],
            ]);
        }

        // Data Buku
        $buku = [
            ['judul' => 'Matematika Kelas X',        'pengarang' => 'Kemendikbud',     'kategori' => 'pelajaran', 'jenis' => 'pelajaran', 'stok' => 10],
            ['judul' => 'Fisika Kelas XI',            'pengarang' => 'Marthen Kanginan','kategori' => 'pelajaran', 'jenis' => 'pelajaran', 'stok' => 8],
            ['judul' => 'Bahasa Indonesia Kelas XII', 'pengarang' => 'Kemendikbud',     'kategori' => 'pelajaran', 'jenis' => 'pelajaran', 'stok' => 12],
            ['judul' => 'Laskar Pelangi',             'pengarang' => 'Andrea Hirata',  'kategori' => 'fiksi',     'jenis' => 'literasi',  'stok' => 5],
            ['judul' => 'Bumi Manusia',               'pengarang' => 'Pramoedya',       'kategori' => 'fiksi',     'jenis' => 'literasi',  'stok' => 4],
            ['judul' => 'Atomic Habits',              'pengarang' => 'James Clear',     'kategori' => 'non-fiksi', 'jenis' => 'literasi',  'stok' => 3],
            ['judul' => 'Filosofi Teras',             'pengarang' => 'Henry Manampiring','kategori'=> 'non-fiksi', 'jenis' => 'literasi',  'stok' => 4],
            ['judul' => 'Sejarah Indonesia Kelas XI', 'pengarang' => 'Kemendikbud',     'kategori' => 'pelajaran', 'jenis' => 'pelajaran', 'stok' => 9],
        ];

        foreach ($buku as $b) {
            Buku::create($b);
        }
    }
}
