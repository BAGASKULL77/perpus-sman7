@extends('layouts.app')
@section('title', 'Dashboard — SmartLib 7')
@section('page_title', 'Dashboard Admin')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap');

    /* ── Tema Utama: Premium Cream & High Contrast ── */
    .smartlib-dashboard-wrapper {
        font-family: 'Plus Jakarta Sans', sans-serif !important;
        background-color: #f7f4ed !important; /* Latar luar krem lembut */
        color: #1e293b;
        padding: 1.5rem;
    }

    .font-heading {
        font-family: 'Space Grotesk', sans-serif !important;
        color: #0f172a !important; /* Hitam pekat tebal agar sangat terbaca */
    }

    /* ── Bento Card dengan Background Ivory Cerah ── */
    .bento-card {
        background: #fdfbf7 !important; /* Warna gading/ivory sesuai gambar */
        border: 1px solid #e4e0d5 !important;
        border-radius: 16px !important;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(27, 25, 20, 0.03) !important;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .bento-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(27, 25, 20, 0.06) !important;
        border-color: #cbd5e1 !important;
    }

    /* ── Tombol Flat Premium & Sharp ── */
    .btn-bento-action {
        font-family: 'Space Grotesk', sans-serif !important;
        font-weight: 700;
        border-radius: 12px !important;
        padding: 10px 16px;
        font-size: 0.85rem;
        transition: all 0.2s ease;
        border: none;
    }

    .btn-teal-primary {
        background-color: #14b8a6 !important; /* Teal premium */
        color: #ffffff !important;
    }
    .btn-teal-primary:hover { background-color: #0d9488 !important; }

    .btn-emerald-success {
        background-color: #10b981 !important;
        color: #ffffff !important;
    }
    .btn-emerald-success:hover { background-color: #059669 !important; }

    /* ── Lencana Badge Kontras Tinggi ── */
    .badge-bento {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 8px !important;
    }
    .badge-bento-active { background: #e0f2fe; color: #0369a1; }
    .badge-bento-overdue { background: #fee2e2; color: #b91c1c; font-weight: 800; }
    .badge-bento-cleared { background: #f0fdf4; color: #15803d; }

    /* Custom Scrollbar untuk area list */
    .custom-scroll::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scroll::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    .custom-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
</style>
@endsection

@section('content')
<div class="smartlib-dashboard-wrapper rounded-4">

    {{-- Header Sapaan Atas ala Bento Header --}}
    <div class="bento-card mb-4 bg-white">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-dark text-white mb-2 px-2 py-1" style="font-size: 0.65rem; border-radius: 6px;">KONSOL UTAMA</span>
                <h3 class="font-heading fw-bold mb-1 fs-3">Selamat Datang di Portal Manajemen, Admin.</h3>
                <p class="text-muted mb-0 font-monospace" style="font-size: 0.8rem;">Sistem SmartLib 7 berjalan optimal. Semua indikator sirkulasi terpantau normal.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <div class="text-muted small">Status Server: <span class="text-success fw-bold">ONLINE</span></div>
            </div>
        </div>
    </div>

    {{-- ── GRID DATA STATISTIK UTAMA (Bento Box Grid) ── --}}
    <div class="row g-3 mb-4">
        
        {{-- Stat 1: Total Judul --}}
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card bento-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="text-muted text-uppercase fw-bold tracking-wider" style="font-size: .65rem;">Total Judul</span>
                    <div class="text-primary fs-5 opacity-75"><i class="bi bi-journal-text"></i></div>
                </div>
                <h2 class="font-heading fw-extrabold mb-0 fs-2" style="font-weight: 800; color: #0f172a;">{{ $stats['total_judul'] }}</h2>
                <span class="text-muted mt-1 d-block text-[11px]">Koleksi judul unik</span>
            </div>
        </div>

        {{-- Stat 2: Stok Buku --}}
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card bento-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="text-muted text-uppercase fw-bold tracking-wider" style="font-size: .65rem;">Stok Buku</span>
                    <div class="text-success fs-5 opacity-75"><i class="bi bi-book"></i></div>
                </div>
                <h2 class="font-heading fw-extrabold mb-0 fs-2" style="font-weight: 800; color: #0f172a;">{{ $stats['total_buku'] }}</h2>
                <span class="text-muted mt-1 d-block text-[11px]">Total eksemplar fisik</span>
            </div>
        </div>

        {{-- Stat 3: Total Siswa --}}
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card bento-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="text-muted text-uppercase fw-bold tracking-wider" style="font-size: .65rem;">Total Siswa</span>
                    <div class="text-info fs-5 opacity-75"><i class="bi bi-people"></i></div>
                </div>
                <h2 class="font-heading fw-extrabold mb-0 fs-2" style="font-weight: 800; color: #0f172a;">{{ $stats['total_siswa'] }}</h2>
                <span class="text-muted mt-1 d-block text-[11px]">Anggota terdaftar</span>
            </div>
        </div>

        {{-- Stat 4: Dipinjam --}}
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card bento-card" style="background-color: #fffdf5 !important; border-color: #fef08a !important;">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="text-warning-emphasis text-uppercase fw-bold tracking-wider" style="font-size: .65rem; color: #a16207;">Dipinjam</span>
                    <div class="text-warning fs-5"><i class="bi bi-arrow-up-right-circle-fill"></i></div>
                </div>
                <h2 class="font-heading fw-extrabold mb-0 fs-2" style="font-weight: 800; color: #a16207;">{{ $stats['pinjam_aktif'] }}</h2>
                <span class="text-muted mt-1 d-block text-[11px]">Sedang di luar</span>
            </div>
        </div>

        {{-- Stat 5: Terlambat --}}
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card bento-card" style="background-color: #fef2f2 !important; border-color: #fca5a5 !important;">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="text-danger-emphasis text-uppercase fw-bold tracking-wider" style="font-size: .65rem; color: #b91c1c;">Terlambat</span>
                    <div class="text-danger fs-5"><i class="bi bi-exclamation-circle-fill"></i></div>
                </div>
                <h2 class="font-heading fw-extrabold mb-0 fs-2" style="font-weight: 800; color: #b91c1c;">{{ $stats['terlambat'] }}</h2>
                <span class="text-danger opacity-75 mt-1 d-block text-[11px]">Butuh tindakan</span>
            </div>
        </div>

        {{-- Stat 6: Kembali Hari Ini --}}
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card bento-card" style="background-color: #f0fdf4 !important; border-color: #bbf7d0 !important;">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="text-success-emphasis text-uppercase fw-bold tracking-wider" style="font-size: .65rem; color: #166534;">Kembali Hari Ini</span>
                    <div class="text-success fs-5"><i class="bi bi-check-circle-fill"></i></div>
                </div>
                <h2 class="font-heading fw-extrabold mb-0 fs-2" style="font-weight: 800; color: #166534;">{{ $stats['dikembalikan_hari_ini'] }}</h2>
                <span class="text-muted mt-1 d-block text-[11px]">Sirkulasi hari ini</span>
            </div>
        </div>
    </div>

    {{-- ── TABEL MANIFEST LOG & STRATEGI AKSI ── --}}
    <div class="row g-3">
        
        {{-- Bagian Kiri: Tabel Aktivitas Terbaru --}}
        <div class="col-lg-7">
            <div class="card bento-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-light">
                    <h5 class="font-heading fw-bold mb-0 fs-6">
                        <i class="bi bi-arrow-down-up text-teal-primary me-2"></i>Aktivitas Peminjaman Terbaru
                    </h5>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-light border fw-semibold" style="font-size:.75rem; border-radius: 8px;">
                        Lihat Semua
                    </a>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="color: #334155;">
                        <thead class="table-light">
                            <tr class="text-muted text-uppercase fw-bold" style="font-size: 0.68rem; letter-spacing: 0.5px;">
                                <th>Nama Siswa</th>
                                <th>Judul Buku</th>
                                <th>Tgl Pinjam</th>
                                <th class="text-end">Status</th>
                            </tr>
                        </thead>
                        <tbody style="font-size: 0.82rem;">
                            @forelse($pinjam_terbaru as $p)
                            <tr>
                                <td class="py-3">
                                    <div class="fw-bold text-dark" style="color: #0f172a !important;">{{ $p->siswa->nama ?? '-' }}</div>
                                    <small class="text-muted text-[11px]">{{ $p->siswa->kelas ?? '' }}</small>
                                </td>
                                <td class="py-3 text-secondary">
                                    @foreach($p->detailPeminjaman->take(2) as $d)
                                        <div class="text-truncate" style="max-width: 200px;">• {{ Str::limit($d->buku->judul ?? '-', 28) }}</div>
                                    @endforeach
                                    @if($p->detailPeminjaman->count() > 2)
                                        <span class="text-primary text-[11px] fw-medium">+{{ $p->detailPeminjaman->count()-2 }} buku lainnya</span>
                                    @endif
                                </td>
                                <td class="py-3 text-muted font-monospace">{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td class="py-3 text-end">
                                    @if($p->status === 'dipinjam')
                                        @if($p->isTerlambat())
                                            <span class="badge-bento badge-bento-overdue">Terlambat</span>
                                        @else
                                            <span class="badge-bento badge-bento-active">Aktif</span>
                                        @endif
                                    @else
                                        <span class="badge-bento badge-bento-cleared">Kembali</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-5">
                                    <i class="bi bi-folder2-open d-block fs-2 text-neutral-300 mb-2"></i>
                                    Belum ada log data transmisi sirkulasi.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Bagian Kanan: Modul Pendukung (Jatuh Tempo & Quick Action) --}}
        <div class="col-lg-5">
            
            {{-- Modul Jatuh Tempo --}}
            <div class="card bento-card mb-3" style="background-color: #fffdf9 !important;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="font-heading fw-bold mb-0 fs-6">
                        <i class="bi bi-bell-fill text-warning me-2"></i>Jatuh Tempo (3 Hari Kedepan)
                    </h6>
                    <span class="badge bg-warning text-dark font-bold px-2 py-1" style="border-radius: 6px; font-size: 0.7rem;">{{ $akan_terlambat->count() }} Orang</span>
                </div>
                
                <div class="custom-scroll max-h-[180px] overflow-y-auto pe-1">
                    @forelse($akan_terlambat as $p)
                    <div class="d-flex align-items-center gap-3 p-2.5 mb-2 bg-white border border-light-subtle rounded-3 shadow-sm">
                        <div class="bg-warning-subtle text-warning rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:34px; height:34px;">
                            <i class="bi bi-person-exclamation fs-6"></i>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <div class="fw-bold text-dark text-truncate" style="font-size: .82rem;">{{ $p->siswa->nama ?? '-' }}</div>
                            <small class="text-muted text-[11px]">Batas Pengembalian: <span class="text-danger fw-semibold">{{ $p->tanggal_kembali->format('d/m/Y') }}</span></small>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-shield-check text-success fs-3 d-block mb-1"></i>
                        <small style="font-size: 0.75rem;">Sistem Aman. Tidak ada berkas jatuh tempo terdekat.</small>
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Modul Aksi Cepat / Shortcut Pintas --}}
            <div class="card bento-card">
                <div class="mb-3">
                    <h6 class="font-heading fw-bold mb-1 fs-6">
                        <i class="bi bi-lightning-fill text-teal-primary me-2"></i>Konsol Akses Cepat
                    </h6>
                </div>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('peminjaman.create') }}" class="btn btn-bento-action btn-teal-primary text-start d-flex justify-content-between align-items-center shadow-sm">
                        <span><i class="bi bi-plus-circle-fill me-2"></i>Catat Peminjaman Baru</span>
                        <i class="bi bi-chevron-right small opacity-75"></i>
                    </a>
                    
                    <a href="{{ route('pengembalian.create') }}" class="btn btn-bento-action btn-emerald-success text-start d-flex justify-content-between align-items-center shadow-sm">
                        <span><i class="bi bi-arrow-down-left-circle-fill me-2"></i>Proses Pengembalian</span>
                        <i class="bi bi-chevron-right small opacity-75"></i>
                    </a>
                    
                    <a href="{{ route('buku.create') }}" class="btn bg-white hover:bg-light text-dark border btn-bento-action text-start d-flex justify-content-between align-items-center shadow-sm">
                        <span class="text-secondary"><i class="bi bi-journal-plus me-2 text-dark"></i>Tambah Aset Buku Baru</span>
                        <i class="bi bi-chevron-right small text-muted"></i>
                    </a>
                    
                    <a href="{{ route('laporan.index') }}" class="btn bg-white hover:bg-light text-dark border btn-bento-action text-start d-flex justify-content-between align-items-center shadow-sm">
                        <span class="text-secondary"><i class="bi bi-file-earmark-text me-2 text-dark"></i>Cetak Laporan Sirkulasi</span>
                        <i class="bi bi-chevron-right small text-muted"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection