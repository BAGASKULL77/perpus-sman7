<?php
// app/Http/Controllers/DashboardController.php
namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Siswa;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index() {
        $stats = [
            'total_buku'      => Buku::sum('stok'),
            'total_judul'     => Buku::count(),
            'total_siswa'     => Siswa::count(),
            'pinjam_aktif'    => Peminjaman::where('status', 'dipinjam')->count(),
            'terlambat'       => Peminjaman::where('status', 'dipinjam')
                                    ->where('tanggal_kembali', '<', Carbon::today())->count(),
            'dikembalikan_hari_ini' => Pengembalian::whereDate('tanggal_kembali_real', Carbon::today())->count(),
        ];

        $pinjam_terbaru = Peminjaman::with(['siswa', 'detailPeminjaman.buku'])
            ->latest()->take(5)->get();

        $akan_terlambat = Peminjaman::with('siswa')
            ->where('status', 'dipinjam')
            ->whereBetween('tanggal_kembali', [Carbon::today(), Carbon::today()->addDays(3)])
            ->get();

        return view('dashboard.index', compact('stats', 'pinjam_terbaru', 'akan_terlambat'));
    }
}