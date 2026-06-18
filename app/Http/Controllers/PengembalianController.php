<?php
// app/Http/Controllers/PengembalianController.php
namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    public function index(Request $request) {
        $query = Pengembalian::with(['peminjaman.siswa', 'peminjaman.detailPeminjaman.buku']);
        if ($request->search) $query->whereHas('peminjaman.siswa', fn($q) => $q->where('nama','like',"%{$request->search}%"));
        $pengembalian = $query->latest()->paginate(10)->withQueryString();
        return view('pengembalian.index', compact('pengembalian'));
    }

    public function create(Request $request) {
        // Cari peminjaman aktif yang belum dikembalikan
        $query = Peminjaman::with(['siswa', 'detailPeminjaman.buku'])
            ->where('status', 'dipinjam');
        if ($request->search) $query->whereHas('siswa', fn($q) => $q->where('nama','like',"%{$request->search}%"));
        $peminjaman = $query->latest()->paginate(10)->withQueryString();
        return view('pengembalian.create', compact('peminjaman'));
    }

    public function store(Request $request) {
        $request->validate([
            'id_pinjam'     => 'required|exists:peminjaman,id_pinjam',
            'kondisi_buku'  => 'required|in:baik,rusak_ringan,rusak_berat,hilang',
            'keterangan'    => 'nullable|string',
        ]);

        $peminjaman = Peminjaman::findOrFail($request->id_pinjam);
        if ($peminjaman->status !== 'dipinjam') {
            return back()->withErrors(['id_pinjam' => 'Buku sudah pernah dikembalikan.']);
        }

        $today = Carbon::today();
        $hariTerlambat = max(0, $today->diffInDays($peminjaman->tanggal_kembali, false) * -1);
        $denda = Pengembalian::hitungDenda((int)$hariTerlambat, $request->kondisi_buku);

        DB::transaction(function () use ($request, $peminjaman, $today, $hariTerlambat, $denda) {
            Pengembalian::create([
                'id_pinjam'            => $peminjaman->id_pinjam,
                'tanggal_kembali_real' => $today,
                'hari_terlambat'       => $hariTerlambat,
                'denda'                => $denda,
                'kondisi_buku'         => $request->kondisi_buku,
                'keterangan'           => $request->keterangan,
            ]);

            $peminjaman->update(['status' => 'dikembalikan']);

            // Kembalikan stok buku (jika tidak hilang)
            if ($request->kondisi_buku !== 'hilang') {
                foreach ($peminjaman->detailPeminjaman as $detail) {
                    $detail->buku->increment('stok');
                }
            }
        });

        return redirect()->route('pengembalian.index')->with('success', "Pengembalian berhasil dicatat. Denda: Rp " . number_format($denda, 0, ',', '.'));
    }
}