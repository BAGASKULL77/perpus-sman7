<?php
// app/Http/Controllers/LaporanController.php
namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? Carbon::now()->month;
        $tahun = $request->tahun ?? Carbon::now()->year;

        $peminjaman = Peminjaman::with(['siswa', 'detailPeminjaman.buku'])
            ->whereMonth('tanggal_pinjam', $bulan)
            ->whereYear('tanggal_pinjam', $tahun)
            ->latest()->get();

        $pengembalian = Pengembalian::with(['peminjaman.siswa'])
            ->whereMonth('tanggal_kembali_real', $bulan)
            ->whereYear('tanggal_kembali_real', $tahun)
            ->latest()->get();

        $totalDenda     = $pengembalian->sum('denda');
        $totalTerlambat = $pengembalian->where('hari_terlambat', '>', 0)->count();

        return view('laporan.index', compact(
            'peminjaman', 'pengembalian', 'totalDenda', 'totalTerlambat', 'bulan', 'tahun'
        ));
    }

    /**
     * Export PDF — buka halaman HTML lalu browser print/save as PDF
     */
    public function exportPdf(Request $request)
    {
        $bulan = $request->bulan ?? Carbon::now()->month;
        $tahun = $request->tahun ?? Carbon::now()->year;

        $peminjaman = Peminjaman::with(['siswa', 'detailPeminjaman.buku'])
            ->whereMonth('tanggal_pinjam', $bulan)
            ->whereYear('tanggal_pinjam', $tahun)
            ->latest()->get();

        $pengembalian = Pengembalian::with(['peminjaman.siswa'])
            ->whereMonth('tanggal_kembali_real', $bulan)
            ->whereYear('tanggal_kembali_real', $tahun)
            ->latest()->get();

        $totalDenda     = $pengembalian->sum('denda');
        $totalTerlambat = $pengembalian->where('hari_terlambat', '>', 0)->count();
        $namaBulan      = Carbon::createFromDate(2000, (int) $bulan, 1)->isoFormat('MMMM');

        return view('laporan.pdf', compact(
            'peminjaman', 'pengembalian', 'totalDenda', 'totalTerlambat', 'bulan', 'tahun', 'namaBulan'
        ));
    }

    /**
     * Export Excel (CSV dengan BOM — langsung buka rapi di Excel)
     */
    public function exportExcel(Request $request)
    {
        $bulan     = $request->bulan ?? Carbon::now()->month;
        $tahun     = $request->tahun ?? Carbon::now()->year;
        $namaBulan = Carbon::createFromDate(2000, (int) $bulan, 1)->isoFormat('MMMM');

        $peminjaman = Peminjaman::with(['siswa', 'detailPeminjaman.buku'])
            ->whereMonth('tanggal_pinjam', $bulan)
            ->whereYear('tanggal_pinjam', $tahun)
            ->latest()->get();

        $pengembalian = Pengembalian::with(['peminjaman.siswa'])
            ->whereMonth('tanggal_kembali_real', $bulan)
            ->whereYear('tanggal_kembali_real', $tahun)
            ->latest()->get();

        $filename = "Laporan_SmartLib7_{$namaBulan}_{$tahun}.csv";

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($peminjaman, $pengembalian, $namaBulan, $tahun) {
            $file = fopen('php://output', 'w');

            // BOM supaya Excel baca UTF-8 dengan benar
            fputs($file, "\xEF\xBB\xBF");

            // Info header laporan
            fputcsv($file, ["LAPORAN PERPUSTAKAAN SMARTLIB 7"]);
            fputcsv($file, ["SMA Negeri 7 Pontianak"]);
            fputcsv($file, ["Periode: {$namaBulan} {$tahun}"]);
            fputcsv($file, ["Dicetak: " . now()->format('d/m/Y H:i') . " WIB"]);
            fputcsv($file, []);

            // ── Tabel Peminjaman ──────────────────────────────────────
            fputcsv($file, ["=== DATA PEMINJAMAN ==="]);
            fputcsv($file, ["No", "Nama Siswa", "Kelas", "Buku Dipinjam", "Tgl Pinjam", "Tgl Kembali", "Status"]);

            foreach ($peminjaman as $i => $p) {
                // Null-safe: cek relasi sebelum akses
                $judulBuku = $p->detailPeminjaman
                    ->map(fn($d) => optional($d->buku)->judul ?? '-')
                    ->implode(', ');

                if ($p->status === 'dipinjam') {
                    $status = $p->isTerlambat() ? 'Terlambat' : 'Dipinjam';
                } else {
                    $status = 'Dikembalikan';
                }

                fputcsv($file, [
                    $i + 1,
                    optional($p->siswa)->nama   ?? '-',
                    optional($p->siswa)->kelas  ?? '-',
                    $judulBuku,
                    $p->tanggal_pinjam  ? $p->tanggal_pinjam->format('d/m/Y')  : '-',
                    $p->tanggal_kembali ? $p->tanggal_kembali->format('d/m/Y') : '-',
                    $status,
                ]);
            }

            fputcsv($file, []);
            fputcsv($file, ["Total Peminjaman:", $peminjaman->count()]);
            fputcsv($file, []);

            // ── Tabel Pengembalian ────────────────────────────────────
            fputcsv($file, ["=== DATA PENGEMBALIAN ==="]);
            fputcsv($file, ["No", "Nama Siswa", "Kelas", "Tgl Kembali", "Hari Terlambat", "Kondisi Buku", "Denda (Rp)"]);

            foreach ($pengembalian as $i => $k) {
                $siswa = optional($k->peminjaman)->siswa;

                fputcsv($file, [
                    $i + 1,
                    optional($siswa)->nama  ?? '-',
                    optional($siswa)->kelas ?? '-',
                    $k->tanggal_kembali_real ? $k->tanggal_kembali_real->format('d/m/Y') : '-',
                    $k->hari_terlambat ?? 0,
                    ucfirst(str_replace('_', ' ', $k->kondisi_buku ?? '-')),
                    number_format($k->denda ?? 0, 0, ',', '.'),
                ]);
            }

            fputcsv($file, []);
            fputcsv($file, ["Total Denda:", "", "", "", "", "",
                "Rp " . number_format($pengembalian->sum('denda'), 0, ',', '.')
            ]);
            fputcsv($file, ["Kasus Terlambat:", "", "", "", "", "",
                $pengembalian->where('hari_terlambat', '>', 0)->count() . " kasus"
            ]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}