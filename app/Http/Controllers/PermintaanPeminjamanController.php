<?php
// app/Http/Controllers/PermintaanPeminjamanController.php
namespace App\Http\Controllers;

use App\Models\PermintaanPeminjaman;
use App\Models\Buku;
use App\Models\Siswa;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PermintaanPeminjamanController extends Controller
{
    const MAX_LITERASI  = 3;
    const DURASI_PINJAM = 7;

    // ─── SISWA PORTAL ───────────────────────────────────────────────

    /**
     * Halaman form siswa untuk mengajukan permintaan peminjaman buku
     */
    public function ajukan()
    {
        $siswa = Auth::user()->siswa;
        if (!$siswa) {
            return redirect()->route('siswa.portal.dashboard');
        }

        // Cek apakah siswa punya peminjaman aktif
        $peminjamanAktif = $siswa->peminjamanAktif()->count();

        // Cek apakah siswa sudah punya permintaan menunggu
        $permintaanMenunggu = PermintaanPeminjaman::where('id_siswa', $siswa->id_siswa)
            ->where('status', 'menunggu')
            ->first();

        $buku = Buku::where('stok', '>', 0)->orderBy('judul')->get();

        return view('siswa_portal.ajukan_peminjaman', compact(
            'siswa', 'buku', 'peminjamanAktif', 'permintaanMenunggu'
        ));
    }

    /**
     * Simpan permintaan peminjaman dari siswa
     */
    public function kirim(Request $request)
    {
        $request->validate([
            'buku_ids'   => 'required|array|min:1',
            'buku_ids.*' => 'exists:buku,id_buku',
            'catatan'    => 'nullable|string|max:500',
        ]);

        $siswa = Auth::user()->siswa;

        // Cek peminjaman aktif
        if ($siswa->peminjamanAktif()->count() > 0) {
            return back()->withErrors(['buku_ids' => 'Kamu masih memiliki peminjaman aktif yang belum dikembalikan.']);
        }

        // Cek permintaan menunggu
        $sudahAda = PermintaanPeminjaman::where('id_siswa', $siswa->id_siswa)
            ->where('status', 'menunggu')->exists();
        if ($sudahAda) {
            return back()->withErrors(['buku_ids' => 'Kamu sudah memiliki permintaan yang sedang menunggu persetujuan admin.']);
        }

        // Validasi maks 3 literasi
        $bukuDipilih = Buku::whereIn('id_buku', $request->buku_ids)->get();
        $jmlLiterasi = $bukuDipilih->where('jenis', 'literasi')->count();
        if ($jmlLiterasi > self::MAX_LITERASI) {
            return back()->withErrors(['buku_ids' => 'Maksimal ' . self::MAX_LITERASI . ' buku literasi per permintaan.']);
        }

        PermintaanPeminjaman::create([
            'id_siswa' => $siswa->id_siswa,
            'buku_ids' => $request->buku_ids,
            'catatan'  => $request->catatan,
            'status'   => 'menunggu',
        ]);

        return redirect()->route('siswa.portal.dashboard')
            ->with('success', 'Permintaan peminjaman berhasil dikirim! Silakan tunggu konfirmasi dari petugas perpustakaan.');
    }

    /**
     * Batalkan permintaan yang masih menunggu
     */
    public function batal(PermintaanPeminjaman $permintaan)
    {
        $siswa = Auth::user()->siswa;
        if ($permintaan->id_siswa !== $siswa->id_siswa) {
            abort(403);
        }
        $permintaan->delete();
        return redirect()->route('siswa.portal.dashboard')
            ->with('success', 'Permintaan peminjaman berhasil dibatalkan.');
    }

    // ─── ADMIN ──────────────────────────────────────────────────────

    /**
     * Daftar semua permintaan peminjaman (untuk admin di halaman peminjaman)
     */
    public function index(Request $request)
    {
        $query = PermintaanPeminjaman::with('siswa')
            ->where('status', 'menunggu');

        if ($request->search) {
            $query->whereHas('siswa', fn($q) => $q->where('nama', 'like', "%{$request->search}%"));
        }

        $permintaan = $query->latest()->get();
        return $permintaan; // dipakai internal dari PeminjamanController
    }

    /**
     * Admin setujui permintaan → buat transaksi peminjaman
     */
    public function setujui(Request $request, PermintaanPeminjaman $permintaan)
    {
        if ($permintaan->status !== 'menunggu') {
            return back()->with('error', 'Permintaan ini sudah diproses.');
        }

        $siswa = $permintaan->siswa;

        // Cek peminjaman aktif
        if ($siswa->peminjamanAktif()->count() > 0) {
            return back()->withErrors(['id_siswa' => 'Siswa masih memiliki pinjaman aktif.']);
        }

        $bukuDipilih = Buku::whereIn('id_buku', $permintaan->buku_ids)
            ->where('stok', '>', 0)->get();

        if ($bukuDipilih->isEmpty()) {
            return back()->with('error', 'Semua buku yang diminta sudah habis stoknya.');
        }

        DB::transaction(function () use ($permintaan, $siswa, $bukuDipilih) {
            $peminjaman = Peminjaman::create([
                'id_siswa'        => $siswa->id_siswa,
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

            $permintaan->update(['status' => 'diproses']);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Permintaan disetujui dan peminjaman berhasil dicatat!');
    }

    /**
     * Admin tolak permintaan
     */
    public function tolak(PermintaanPeminjaman $permintaan)
    {
        $permintaan->update(['status' => 'ditolak']);
        return back()->with('success', 'Permintaan peminjaman telah ditolak.');
    }
}
