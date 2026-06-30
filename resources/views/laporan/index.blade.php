@extends('layouts.app')
@section('title', 'Laporan — SmartLib 7')
@section('page_title', 'Laporan Perpustakaan')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap');

    /* ── Tema Utama: Premium Cream & High Contrast ── */
    .smartlib-container {
        font-family: 'Plus Jakarta Sans', sans-serif !important;
        background-color: #f7f4ed !important; /* Latar luar krem lembut */
        color: #1e293b;
    }

    .font-heading {
        font-family: 'Space Grotesk', sans-serif !important;
        color: #0f172a !important; /* Hitam pekat tebal agar teks kontras */
    }

    /* ── Bento Card dengan Background Ivory Cerah ── */
    .bento-card {
        background: #fdfbf7 !important; /* Warna gading/ivory cerah */
        border: 1px solid #e4e0d5 !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 12px rgba(27, 25, 20, 0.03) !important;
    }

    /* Kustomisasi Form Control Dropdown */
    .select-bento {
        background-color: #f4f1ea !important;
        border: 1px solid #e4e0d5 !important;
        color: #0f172a !important;
        font-weight: 600;
        font-size: 0.88rem;
        padding: 8px 12px;
        border-radius: 10px !important;
        transition: all 0.2s ease;
    }
    .select-bento:focus {
        border-color: #14b8a6 !important;
        background-color: #ffffff !important;
        box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.15) !important;
    }

    /* Desain Tabel Premium */
    .table-bento thead th {
        font-family: 'Space Grotesk', sans-serif !important;
        background-color: #f4f1ea !important;
        color: #0f172a !important;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        padding: 14px 10px;
        border-bottom: 2px solid #e4e0d5 !important;
    }
    .table-bento tbody td {
        padding: 14px 10px;
        border-bottom: 1px solid #e4e0d5 !important;
        color: #0f172a;
    }

    /* Tombol Taktis */
    .btn-bento {
        font-family: 'Space Grotesk', sans-serif !important;
        font-weight: 700;
        border-radius: 10px !important;
        transition: all 0.2s ease;
    }
</style>
@endsection

@section('content')
<div class="smartlib-container rounded-4 p-1">

    {{-- Filter Periode & Ekspor Aksi (Bento Atas) --}}
    <div class="card p-4 bento-card shadow-sm mb-4">
        <form action="{{ route('laporan.index') }}" method="GET" class="row g-3 align-items-end m-0">
            <div class="col-sm-auto">
                <label class="form-label small fw-bold text-dark text-uppercase mb-1.5" style="font-size: 0.72rem; letter-spacing: 0.3px;">Bulan</label>
                <select name="bulan" class="form-select select-bento" style="min-width: 160px;">
                    @foreach(range(1,12) as $b)
                        <option value="{{ $b }}" {{ $bulan==$b ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($b)->isoFormat('MMMM') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-auto">
                <label class="form-label small fw-bold text-dark text-uppercase mb-1.5" style="font-size: 0.72rem; letter-spacing: 0.3px;">Tahun</label>
                <select name="tahun" class="form-select select-bento" style="min-width: 110px;">
                    @foreach(range(date('Y'), date('Y')-3) as $y)
                        <option value="{{ $y }}" {{ $tahun==$y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-auto ms-md-auto d-flex gap-2 flex-wrap pt-2">
                <button type="submit" class="btn btn-dark btn-sm btn-bento px-3 shadow-sm py-2">
                    <i class="bi bi-filter me-1"></i> Saring Data
                </button>
                <a href="{{ route('laporan.pdf', ['bulan'=>$bulan,'tahun'=>$tahun]) }}"
                   target="_blank" class="btn btn-light text-danger border border-danger-subtle btn-sm btn-bento px-3 py-2">
                    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Cetak PDF
                </a>
                <a href="{{ route('laporan.excel', ['bulan'=>$bulan,'tahun'=>$tahun]) }}"
                   class="btn btn-light text-success border border-success-subtle btn-sm btn-bento px-3 py-2">
                    <i class="bi bi-file-earmark-excel-fill me-1"></i> Ekspor Excel
                </a>
            </div>
        </form>
    </div>

    {{-- Summary Cards (Bento Mini Row) --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="card p-3 bento-card shadow-sm h-100">
                <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: .65rem; letter-spacing: .8px;">Total Peminjaman</p>
                <div class="d-flex align-items-baseline gap-1.5">
                    <h3 class="font-heading fw-extrabold mb-0" style="font-size: 1.8rem;">{{ $peminjaman->count() }}</h3>
                    <small class="text-muted fw-semibold" style="font-size: 0.8rem;">transaksi</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card p-3 bento-card shadow-sm h-100">
                <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: .65rem; letter-spacing: .8px;">Total Pengembalian</p>
                <div class="d-flex align-items-baseline gap-1.5">
                    <h3 class="font-heading fw-extrabold mb-0" style="font-size: 1.8rem;">{{ $pengembalian->count() }}</h3>
                    <small class="text-muted fw-semibold" style="font-size: 0.8rem;">transaksi</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card p-3 bento-card shadow-sm h-100" style="border-left: 3px solid #ef4444 !important;">
                <p class="text-danger mb-1 text-uppercase fw-bold" style="font-size: .65rem; letter-spacing: .8px;">Kasus Terlambat</p>
                <div class="d-flex align-items-baseline gap-1.5">
                    <h3 class="font-heading fw-extrabold text-danger mb-0" style="font-size: 1.8rem;">{{ $totalTerlambat }}</h3>
                    <small class="text-danger opacity-75 fw-semibold" style="font-size: 0.8rem;">kasus</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card p-3 bento-card shadow-sm h-100" style="border-left: 3px solid #10b981 !important;">
                <p class="text-success mb-1 text-uppercase fw-bold" style="font-size: .65rem; letter-spacing: .8px;">Total Denda Terbuku</p>
                <h3 class="font-heading fw-extrabold text-success mb-0" style="font-size: 1.55rem; padding-top: 2px;">Rp {{ number_format($totalDenda,0,',','.') }}</h3>
            </div>
        </div>
    </div>

    {{-- Tabel Peminjaman (Bento Utama Kiri/Atas) --}}
    <div class="card p-4 bento-card shadow-sm mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="font-heading fw-bold mb-0" style="font-size: 1rem;"><i class="bi bi-box-arrow-up text-primary me-2"></i>Daftar Peminjaman Periode Ini</h6>
            <span class="badge bg-light border text-dark px-2.5 py-1.5 fw-bold font-heading" style="font-size: 0.72rem; border-color: #e4e0d5 !important;">{{ $peminjaman->count() }} Transaksi</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-bento align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 5%">No</th>
                        <th style="width: 25%">Siswa</th>
                        <th style="width: 35%">Buku</th>
                        <th style="width: 12%">Tgl Pinjam</th>
                        <th style="width: 13%">Tgl Kembali</th>
                        <th class="text-end" style="width: 10%">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $i => $p)
                    <tr>
                        <td class="text-center text-secondary font-monospace fw-bold" style="font-size: .82rem;">{{ $i+1 }}</td>
                        <td class="py-3">
                            <div class="fw-bold" style="font-size: .88rem; color: #0f172a;">{{ $p->siswa->nama ?? '-' }}</div>
                            <span class="text-muted small fw-medium" style="font-size: 0.78rem;">{{ $p->siswa->kelas ?? '' }}</span>
                        </td>
                        <td class="py-3 text-secondary">
                            <div class="d-flex flex-column gap-1">
                                @foreach($p->detailPeminjaman->take(2) as $d)
                                    <div class="text-truncate fw-medium text-dark small" style="max-width: 280px;">
                                        <i class="bi bi-book me-1.5 opacity-60"></i>{{ Str::limit($d->buku->judul ?? '-', 30) }}
                                    </div>
                                @endforeach
                            </div>
                        </td>
                        <td class="fw-semibold" style="font-size: .85rem;">{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                        <td class="fw-semibold" style="font-size: .85rem;">{{ $p->tanggal_kembali->format('d/m/Y') }}</td>
                        <td class="text-end">
                            @if($p->status==='dipinjam')
                                @if($p->isTerlambat())
                                    <span class="badge fw-bold text-uppercase" style="font-size:.65rem; padding:5px 9px; background-color: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; border-radius: 6px;">Terlambat</span>
                                @else
                                    <span class="badge fw-bold text-uppercase" style="font-size:.65rem; padding:5px 9px; background-color: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; border-radius: 6px;">Aktif</span>
                                @endif
                            @else
                                <span class="badge fw-bold text-uppercase" style="font-size:.65rem; padding:5px 9px; background-color: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; border-radius: 6px;">Kembali</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-calendar-x opacity-40 fs-2 d-block mb-2"></i>
                            <span class="font-heading fw-bold text-muted small">Tidak ada data sirkulasi peminjaman untuk periode ini</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tabel Pengembalian (Bento Utama Kanan/Bawah) --}}
    <div class="card p-4 bento-card shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="font-heading fw-bold mb-0" style="font-size: 1rem;"><i class="bi bi-box-arrow-in-down text-success me-2"></i>Daftar Pengembalian Periode Ini</h6>
            <span class="badge bg-light border text-dark px-2.5 py-1.5 fw-bold font-heading" style="font-size: 0.72rem; border-color: #e4e0d5 !important;">{{ $pengembalian->count() }} Transaksi</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-bento align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 5%">No</th>
                        <th style="width: 30%">Siswa</th>
                        <th style="width: 15%">Tgl Kembali</th>
                        <th style="width: 20%">Durasi Keterlambatan</th>
                        <th style="width: 15%">Kondisi Buku</th>
                        <th class="text-end" style="width: 15%">Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengembalian as $i => $k)
                    <tr>
                        <td class="text-center text-secondary font-monospace fw-bold" style="font-size: .82rem;">{{ $i+1 }}</td>
                        <td class="py-3">
                            <div class="fw-bold" style="font-size: .88rem; color: #0f172a;">{{ $k->peminjaman->siswa->nama ?? '-' }}</div>
                            <span class="text-muted small fw-medium" style="font-size: 0.78rem;">{{ $k->peminjaman->siswa->kelas ?? '' }}</span>
                        </td>
                        <td class="fw-semibold" style="font-size: .85rem;">{{ $k->tanggal_kembali_real->format('d/m/Y') }}</td>
                        <td>
                            @if($k->hari_terlambat > 0)
                                <span class="badge fw-bold text-uppercase" style="font-size:0.68rem; padding:4px 8px; background-color: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; border-radius:6px;">
                                    {{ $k->hari_terlambat }} hari
                                </span>
                            @else
                                <span class="badge fw-bold text-uppercase" style="font-size:0.68rem; padding:4px 8px; background-color: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; border-radius:6px;">
                                    Tepat Waktu
                                </span>
                            @endif
                        </td>
                        <td class="fw-semibold text-secondary" style="font-size: .85rem;">
                            <i class="bi bi-shield-check me-1.5 opacity-60"></i>{{ ucfirst(str_replace('_',' ',$k->kondisi_buku)) }}
                        </td>
                        <td class="text-end font-monospace">
                            @if($k->denda > 0)
                                <span class="text-danger fw-extrabold font-heading" style="font-size: 0.92rem;">Rp {{ number_format($k->denda,0,',','.') }}</span>
                            @else
                                <span class="text-muted fw-semibold small">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-calendar-x opacity-40 fs-2 d-block mb-2"></i>
                            <span class="font-heading fw-bold text-muted small">Tidak ada data sirkulasi pengembalian untuk periode ini</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection