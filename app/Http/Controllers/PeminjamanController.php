<?php
// app/Http/Controllers/PeminjamanController.php
namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\PermintaanPeminjaman;
use App\Models\Siswa;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    const MAX_LITERASI  = 3;
    const DURASI_PINJAM = 7; // hari

    public function index(Request $request) {
        $query = Peminjaman::with(['siswa', 'detailPeminjaman.buku']);
        if ($request->search) $query->whereHas('siswa', fn($q) => $q->where('nama','like',"%{$request->search}%"));
        if ($request->status) $query->where('status', $request->status);
        $peminjaman = $query->latest()->paginate(10)->withQueryString();

        // Ambil semua permintaan yang masih menunggu dari siswa
        $permintaan = PermintaanPeminjaman::with('siswa')
            ->where('status', 'menunggu')
            ->latest()
            ->get();

        return view('peminjaman.index', compact('peminjaman', 'permintaan'));
    }

    public function create() {
        $siswa = Siswa::orderBy('nama')->get();
        $buku  = Buku::where('stok', '>', 0)->orderBy('judul')->get();
        return view('peminjaman.create', compact('siswa', 'buku'));
    }

    public function store(Request $request) {
        $request->validate([
            'id_siswa'  => 'required|exists:siswa,id_siswa',
            'buku_ids'  => 'required|array|min:1',
            'buku_ids.*'=> 'exists:buku,id_buku',
        ]);

        $siswa = Siswa::find($request->id_siswa);

        // Cek apakah siswa masih punya pinjaman aktif
        $pinjamanAktif = $siswa->peminjamanAktif()->count();
        if ($pinjamanAktif > 0) {
            return back()->withErrors(['id_siswa' => 'Siswa masih memiliki pinjaman aktif yang belum dikembalikan.']);
        }

        // Validasi buku literasi maks 3
        $bukuDipilih = Buku::whereIn('id_buku', $request->buku_ids)->get();
        $jmlLiterasi = $bukuDipilih->where('jenis', 'literasi')->count();
        if ($jmlLiterasi > self::MAX_LITERASI) {
            return back()->withErrors(['buku_ids' => "Maksimal " . self::MAX_LITERASI . " buku literasi per peminjaman."]);
        }

        DB::transaction(function () use ($request, $bukuDipilih) {
            $peminjaman = Peminjaman::create([
                'id_siswa'        => $request->id_siswa,
                'tanggal_pinjam'  => Carbon::today(),
                'tanggal_kembali' => Carbon::today()->addDays(self::DURASI_PINJAM),
                'status'          => 'dipinjam',
            ]);

            foreach ($bukuDipilih as $buku) {
                DetailPeminjaman::create([
                    'id_pinjam' => $peminjaman->id_pinjam,
                    'id_buku'   => $buku->id_buku,
                    'jumlah'    => 1,
                ]);
                $buku->decrement('stok');
            }
        });

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat!');
    }

    public function show(Peminjaman $peminjaman) {
        $peminjaman->load(['siswa', 'detailPeminjaman.buku', 'pengembalian']);
        return view('peminjaman.show', compact('peminjaman'));
    }
}