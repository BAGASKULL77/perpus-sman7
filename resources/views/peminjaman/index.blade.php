@extends('layouts.app')
@section('title', 'Data Peminjaman')
@section('page_title', 'Transaksi Peminjaman')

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
        color: #0f172a !important; /* Teks hitam pekat tebal agar kontras */
    }

    /* ── Bento Card dengan Background Ivory Cerah ── */
    .bento-card {
        background: #fdfbf7 !important; /* Warna gading/ivory cerah */
        border: 1px solid #e4e0d5 !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 12px rgba(27, 25, 20, 0.03) !important;
    }

    /* Kustomisasi Form Control & Select */
    .input-bento-group {
        border-radius: 10px !important;
        overflow: hidden;
        border: 1px solid #e4e0d5 !important;
    }

    .form-bento-input {
        background-color: #f4f1ea !important;
        border: none !important;
        color: #0f172a !important;
        font-weight: 500;
        padding: 8px 12px;
        font-size: 0.88rem;
    }
    
    .input-group-bento-text {
        background-color: #f4f1ea !important;
        border: none !important;
        color: #64748b;
    }

    /* Sinkronisasi saat form diklik (Fokus) */
    .input-bento-group:focus-within {
        border-color: #14b8a6 !important;
        box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.15) !important;
    }
    .input-bento-group:focus-within .form-bento-input,
    .input-bento-group:focus-within .input-group-bento-text {
        background-color: #ffffff !important;
    }

    /* Desain Badge Status Kustom */
    .badge-bento-status {
        padding: 6px 12px;
        font-size: 0.75rem;
        font-weight: 700;
        border-radius: 8px;
        display: inline-block;
        text-align: center;
        letter-spacing: 0.3px;
        text-transform: uppercase;
    }
    .badge-aktif {
        background-color: rgba(20, 184, 166, 0.1) !important;
        color: #0d9488 !important;
        border: 1px solid rgba(20, 184, 166, 0.2) !important;
    }
    .badge-kembali {
        background-color: rgba(100, 116, 139, 0.1) !important;
        color: #475569 !important;
        border: 1px solid rgba(100, 116, 139, 0.2) !important;
    }
    .badge-terlambat {
        background-color: rgba(239, 68, 68, 0.1) !important;
        color: #b91c1c !important;
        border: 1px solid rgba(239, 68, 68, 0.2) !important;
    }

    /* Desain Tabel Premium */
    .table-bento thead th {
        font-family: 'Space Grotesk', sans-serif !important;
        background-color: #f4f1ea !important;
        color: #0f172a !important;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.78rem;
        letter-spacing: 0.5px;
        padding: 14px 10px;
        border-bottom: 2px solid #e4e0d5 !important;
    }
    .table-bento tbody td {
        padding: 14px 10px;
        border-bottom: 1px solid #e4e0d5 !important;
    }

    /* Tombol Taktis */
    .btn-bento {
        font-family: 'Space Grotesk', sans-serif !important;
        font-weight: 700;
        border-radius: 10px !important;
        transition: all 0.2s ease;
    }
    .btn-teal {
        background-color: #14b8a6 !important;
        color: #ffffff !important;
        border: none;
    }
    .btn-teal:hover { background-color: #0d9488 !important; color: #ffffff !important; }
</style>
@endsection

@section('content')
<div class="smartlib-container rounded-4 p-1">

    {{-- ═══ BAGIAN: PERMINTAAN DARI SISWA ═══ --}}
    @if($permintaan->isNotEmpty())
    <div class="mb-4">
        {{-- Header Notifikasi --}}
        <div class="d-flex align-items-center gap-2 mb-3">
            <div class="d-flex align-items-center justify-content-center rounded-3 shadow-sm"
                 style="width:36px; height:36px; background:#fff7ed; border: 1px solid #ffedd5;">
                <i class="bi bi-bell-fill text-warning" style="font-size:1rem;"></i>
            </div>
            <div>
                <h6 class="font-heading fw-bold mb-0" style="font-size:1rem;">
                    Permintaan Paiminjaman dari Siswa
                    <span class="badge ms-1 px-2 py-1 fw-bold" 
                          style="background:#ff6b35; color:#fff; border-radius:6px; font-size:.72rem;">
                        {{ $permintaan->count() }} Menunggu
                    </span>
                </h6>
                <small class="text-muted">Setujui atau tolak permintaan di bawah ini untuk memproses peminjaman.</small>
            </div>
        </div>

        {{-- Card Permintaan Bento Style --}}
        <div class="row g-3">
            @foreach($permintaan as $req)
            <div class="col-12">
                <div class="card shadow-sm bento-card" style="border-left: 5px solid #f97316 !important;">
                    <div class="card-body p-1">
                        <div class="row align-items-center g-3">
                            
                            {{-- Info Siswa --}}
                            <div class="col-md-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                                         style="width:40px; height:40px; background:#f4f1ea; border: 1px solid #e4e0d5;">
                                        <i class="bi bi-person-fill text-dark"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark" style="font-size:.9rem;">{{ $req->siswa->nama }}</div>
                                        <small class="text-muted d-flex align-items-center gap-1" style="font-size:.78rem;">
                                            <i class="bi bi-building opacity-60"></i> Kelas {{ $req->siswa->kelas }}
                                        </small>
                                    </div>
                                </div>
                            </div>

                            {{-- Buku Diminta --}}
                            <div class="col-md-5">
                                <small class="text-dark fw-bold text-uppercase d-block mb-1" style="font-size:.7rem; letter-spacing:.5px;">
                                    Buku yang Diminta:
                                </small>
                                <div class="d-flex flex-column gap-1">
                                    @foreach($req->buku() as $b)
                                        <div class="d-flex align-items-center gap-2" style="font-size:.86rem; color: #0f172a;">
                                            <i class="bi bi-book text-muted opacity-80"></i>
                                            <span class="text-truncate fw-medium" style="max-width:280px;" title="{{ $b->judul }}">
                                                {{ $b->judul }}
                                            </span>
                                            @if($b->stok > 0)
                                                <span class="badge bg-success-subtle text-success border border-success-subtle px-1.5 py-0" style="font-size:.65rem; border-radius:4px;">{{ $b->stok }} Eks</span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-1.5 py-0" style="font-size:.65rem; border-radius:4px;">Habis</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                                @if($req->catatan)
                                    <div class="mt-1 text-muted small">
                                        <i class="bi bi-chat-left-text me-1"></i>{{ $req->catatan }}
                                    </div>
                                @endif
                            </div>

                            {{-- Waktu & Aksi --}}
                            <div class="col-md-4">
                                <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                                    <small class="text-muted d-flex align-items-center gap-1" style="font-size:.78rem;">
                                        <i class="bi bi-clock opacity-60"></i> 
                                        {{ $req->created_at->diffForHumans() }}
                                    </small>
                                    <div class="d-flex gap-2">
                                        {{-- Tombol Setujui --}}
                                        <form action="{{ route('admin.permintaan.setujui', $req) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit"
                                                    class="btn btn-sm btn-success btn-bento px-3 d-inline-flex align-items-center gap-1"
                                                    style="font-size:.8rem;"
                                                    onclick="return confirm('Setujui permintaan ini dan buat transaksi peminjaman untuk {{ addslashes($req->siswa->nama) }}?')">
                                                <i class="bi bi-check-circle-fill"></i> Setujui
                                            </button>
                                        </form>
                                        {{-- Tombol Tolak --}}
                                        <form action="{{ route('admin.permintaan.tolak', $req) }}" method="POST" class="m-0">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger btn-bento px-2 d-inline-flex align-items-center gap-1"
                                                    style="font-size:.8rem;"
                                                    onclick="return confirm('Tolak permintaan dari {{ addslashes($req->siswa->nama) }}?')">
                                                <i class="bi bi-x-circle"></i> Tolak
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <hr class="my-4" style="border-color: #e4e0d5;">
    </div>
    @endif

    {{-- ═══ BAGIAN: FILTER & PANEL UTAMA ═══ --}}
    <div class="card p-3 mb-4 bento-card shadow-sm">
        <div class="row g-3 align-items-center">
            <div class="col-md-8">
                <form action="{{ route('peminjaman.index') }}" method="GET" class="d-flex gap-2 flex-wrap m-0">
                    
                    {{-- Pencarian --}}
                    <div class="input-group input-bento-group flex-grow-1" style="max-width: 280px; min-width: 180px;">
                        <span class="input-group-text input-group-bento-text border-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control form-bento-input ps-1"
                               placeholder="Cari nama siswa..." value="{{ request('search') }}">
                    </div>

                    {{-- Filter Status --}}
                    <div class="input-group input-bento-group" style="max-width: 180px;">
                        <span class="input-group-text input-group-bento-text border-0"><i class="bi bi-filter-square text-muted"></i></span>
                        <select name="status" class="form-select form-bento-input ps-1">
                            <option value="">Semua Status</option>
                            <option value="dipinjam"     {{ request('status') === 'dipinjam'     ? 'selected' : '' }}>Dipinjam</option>
                            <option value="dikembalikan" {{ request('status') === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        </select>
                    </div>

                    {{-- Tombol Submit Filter --}}
                    <div class="d-flex gap-1">
                        <button type="submit" class="btn btn-teal btn-sm btn-bento px-3 shadow-sm">Filter</button>
                        @if(request()->anyFilled(['search','status']))
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-light border btn-sm btn-bento px-2 d-inline-flex align-items-center">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>
            
            {{-- Tombol Tambah Data --}}
            <div class="col-md-4 text-md-end">
                <a href="{{ route('peminjaman.create') }}"
                   class="btn btn-teal btn-sm btn-bento px-3 py-2 d-inline-flex align-items-center gap-1 shadow-sm">
                    <i class="bi bi-plus-circle-fill"></i> Catat Peminjaman
                </a>
            </div>
        </div>
    </div>

    {{-- Flash Alerts --}}
    @if(session('success'))
    <div class="alert alert-success border-0 d-flex align-items-center gap-2 mb-3" 
         style="background:#f0fdf4; border-left:4px solid #14b8a6!important; border-radius:12px; font-size:.87rem; color: #0f172a;">
        <i class="bi bi-check-circle-fill text-teal fs-5"></i>
        <span class="fw-semibold">{{ session('success') }}</span>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger border-0 d-flex align-items-center gap-2 mb-3"
         style="background:#fef2f2; border-left:4px solid #dc2626!important; border-radius:12px; font-size:.87rem; color: #0f172a;">
        <i class="bi bi-x-circle-fill text-danger fs-5"></i>
        <span class="fw-semibold">{{ session('error') }}</span>
    </div>
    @endif

    {{-- ═══ BAGIAN: TABEL DATA PEMINJAMAN ═══ --}}
    <div class="card p-3 bento-card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover table-bento align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 5%">No</th>
                        <th style="width: 25%">Siswa / Anggota</th>
                        <th style="width: 30%">Buku Dipinjam</th>
                        <th style="width: 13%">Tanggal Pinjam</th>
                        <th style="width: 13%">Tanggal Kembali</th>
                        <th style="width: 10%">Status</th>
                        <th class="text-center" style="width: 4%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $i => $p)
                    <tr>
                        <td class="text-center text-secondary font-monospace fw-bold" style="font-size: .85rem;">
                            {{ $peminjaman->firstItem() + $i }}
                        </td>
                        <td>
                            <div class="fw-bold" style="font-size: .9rem; color: #0f172a;">{{ $p->siswa->nama ?? 'Siswa Terhapus' }}</div>
                            <small class="text-muted d-inline-flex align-items-center gap-1" style="font-size: .78rem;">
                                <i class="bi bi-building-fill opacity-60"></i> Kelas {{ $p->siswa->kelas ?? '-' }}
                            </small>
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-1">
                                @foreach($p->detailPeminjaman->take(2) as $d)
                                    <div class="text-truncate fw-medium" style="max-width: 360px; font-size: .86rem; color: #0f172a;" title="{{ $d->buku->judul ?? '-' }}">
                                        <i class="bi bi-book me-1 text-muted opacity-70"></i>{{ Str::limit($d->buku->judul ?? '-', 42) }}
                                    </div>
                                @endforeach
                                @if($p->detailPeminjaman->count() > 2)
                                    <span class="badge bg-light text-dark border border-light-subtle px-2 py-0.5 mt-1" style="font-size: .7rem; font-weight: 700; width: fit-content; border-radius: 6px;">
                                        +{{ $p->detailPeminjaman->count() - 2 }} Buku Lainnya
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td style="font-size: .86rem; color: #0f172a;" class="fw-semibold">
                            {{ $p->tanggal_pinjam->format('d/m/Y') }}
                        </td>
                        <td style="font-size: .86rem;">
                            <div class="fw-semibold {{ $p->status === 'dipinjam' && $p->isTerlambat() ? 'text-danger' : 'text-dark' }}">
                                {{ $p->tanggal_kembali->format('d/m/Y') }}
                            </div>
                            @if($p->status === 'dipinjam' && $p->isTerlambat())
                                <span class="text-danger fw-bold d-block" style="font-size: .72rem; margin-top: 1px;">
                                    <i class="bi bi-clock-history me-1"></i>{{ $p->hariTerlambat() }} Hari Telat
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($p->status === 'dipinjam')
                                @if($p->isTerlambat())
                                    <span class="badge-bento-status badge-terlambat">Terlambat</span>
                                @else
                                    <span class="badge-bento-status badge-aktif">Dipinjam</span>
                                @endif
                            @else
                                <span class="badge-bento-status badge-kembali">Kembali</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('peminjaman.show', $p) }}"
                               class="btn btn-sm btn-light border btn-bento p-1 px-2.5 d-inline-flex align-items-center">
                                <i class="bi bi-eye-fill text-muted me-1" style="font-size: 0.88rem;"></i>
                                <span style="font-size: 0.8rem;" class="fw-bold text-dark">Detail</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-folder-x fs-2 d-block text-muted opacity-40 mb-2"></i>
                            <span class="small fw-bold">Tidak ada rekaman transaksi peminjaman yang cocok</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($peminjaman->hasPages())
        <div class="d-flex justify-content-center border-top border-light pt-3 mt-3">
            {{ $peminjaman->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection