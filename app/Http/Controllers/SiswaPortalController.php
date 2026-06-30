<?php
// app/Http/Controllers/SiswaPortalController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman;
use App\Models\Buku;

class SiswaPortalController extends Controller
{
    private function getSiswa()
    {
        return Auth::user()->siswa;
    }

    public function dashboard()
    {
        $siswa = $this->getSiswa();
        if (!$siswa) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Data siswa tidak ditemukan.');
        }

        $peminjamanAktif = Peminjaman::with('detailPeminjaman.buku')
            ->where('id_siswa', $siswa->id_siswa)
            ->where('status', 'dipinjam')
            ->latest()->get();

        $riwayat = Peminjaman::with(['detailPeminjaman.buku', 'pengembalian'])
            ->where('id_siswa', $siswa->id_siswa)
            ->where('status', 'dikembalikan')
            ->latest()->take(10)->get();

        $totalPinjam    = Peminjaman::where('id_siswa', $siswa->id_siswa)->count();
        $totalDenda     = $siswa->peminjaman()->join('pengembalian','peminjaman.id_pinjam','=','pengembalian.id_pinjam')->sum('pengembalian.denda');
        $adaTerlambat   = $peminjamanAktif->filter(fn($p) => $p->isTerlambat())->count();

        return view('siswa_portal.dashboard', compact(
            'siswa', 'peminjamanAktif', 'riwayat',
            'totalPinjam', 'totalDenda', 'adaTerlambat'
        ));
    }

    public function katalog(Request $request)
    {
        $query = Buku::orderBy('judul');
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', "%{$request->search}%")
                  ->orWhere('pengarang', 'like', "%{$request->search}%");
            });
        }
        $buku = $query->paginate(12)->withQueryString();
        return view('siswa_portal.katalog', compact('buku'));
    }

    public function riwayat()
    {
        $siswa = $this->getSiswa();
        $peminjaman = Peminjaman::with(['detailPeminjaman.buku', 'pengembalian'])
            ->where('id_siswa', $siswa->id_siswa)
            ->latest()->paginate(10);
        return view('siswa_portal.riwayat', compact('peminjaman'));
    }
}