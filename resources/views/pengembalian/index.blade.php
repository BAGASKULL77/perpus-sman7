@extends('layouts.app')
@section('title', 'Data Pengembalian')
@section('page_title', 'Transaksi Pengembalian')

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
        transition: all 0.3s ease;
    }

    /* Kustomisasi Form Control */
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
        font-size: 0.72rem;
        font-weight: 700;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .badge-on-time {
        background-color: #f0fdf4 !important;
        color: #15803d !important;
        border: 1px solid #bbf7d0 !important;
    }
    .badge-late {
        background-color: #fef2f2 !important;
        color: #b91c1c !important;
        border: 1px solid #fecaca !important;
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
        padding: 16px 10px;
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
    .btn-emerald {
        background-color: #10b981 !important;
        color: #ffffff !important;
        border: none;
    }
    .btn-emerald:hover { background-color: #059669 !important; color: #ffffff !important; }
</style>
@endsection

@section('content')
<div class="smartlib-container rounded-4 p-1">

    {{-- Card Filter Pencarian & Pintasan (Bento Atas) --}}
    <div class="card p-3 mb-4 bento-card shadow-sm">
        <div class="row g-3 align-items-center">
            <div class="col-md-7">
                <form action="{{ route('pengembalian.index') }}" method="GET" class="d-flex gap-2 m-0">
                    <div class="input-group input-bento-group flex-grow-1" style="max-width: 320px; min-width: 200px;">
                        <span class="input-group-text input-group-bento-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control form-bento-input ps-1" placeholder="Cari arsip nama siswa..." value="{{ request('search') }}">
                    </div>
                    <div class="d-flex gap-1.5">
                        <button type="submit" class="btn btn-dark btn-sm btn-bento px-3 shadow-sm">Cari Data</button>
                        @if(request('search'))
                            <a href="{{ route('pengembalian.index') }}" class="btn btn-light border btn-sm btn-bento px-2.5 d-inline-flex align-items-center">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>
            <div class="col-md-5 text-md-end">
                <a href="{{ route('pengembalian.create') }}" class="btn btn-emerald btn-sm btn-bento px-3 py-2 d-inline-flex align-items-center gap-2 shadow-sm">
                    <i class="bi bi-arrow-down-left-circle-fill"></i> Proses Pengembalian Baru
                </a>
            </div>
        </div>
    </div>

    {{-- Card Tabel Utama Log Riwayat (Bento Utama) --}}
    <div class="card p-3 bento-card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover table-bento align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 5%">No</th>
                        <th style="width: 30%">Siswa / Anggota</th>
                        <th style="width: 15%">Tgl Kembali</th>
                        <th style="width: 15%">Hari Terlambat</th>
                        <th style="width: 15%">Kondisi Buku</th>
                        <th style="width: 20%">Kalkulasi Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengembalian as $i => $k)
                    <tr>
                        <td class="text-center text-secondary font-monospace fw-bold" style="font-size: .85rem;">
                            {{ $pengembalian->firstItem() + $i }}
                        </td>
                        <td>
                            <div class="fw-bold fs-6" style="color: #0f172a;">
                                {{ $k->peminjaman->siswa->nama ?? 'Siswa Terhapus' }}
                            </div>
                            <small class="text-muted d-inline-flex align-items-center gap-1" style="font-size: .78rem;">
                                <i class="bi bi-building-fill opacity-60"></i> Kelas {{ $k->peminjaman->siswa->kelas ?? '-' }}
                            </small>
                        </td>
                        <td class="fw-semibold" style="font-size: .88rem;">
                            {{ $k->tanggal_kembali_real->format('d/m/Y') }}
                        </td>
                        <td>
                            @if($k->hari_terlambat > 0)
                                <span class="badge-bento-status badge-late">
                                    <i class="bi bi-clock-history me-1.5"></i>{{ $k->hari_terlambat }} Hari Telat
                                </span>
                            @else
                                <span class="badge-bento-status badge-on-time">
                                    <i class="bi bi-check-circle-fill me-1.5"></i>Tepat Waktu
                                </span>
                            @endif
                        </td>
                        <td>
                            @php 
                                $kLabel = ['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat', 'hilang' => 'Hilang'];
                                $kColor = [
                                    'baik' => 'background-color: #f0fdf4; color: #166534; border: 1px solid #bbf7d0;', 
                                    'rusak_ringan' => 'background-color: #fffbeb; color: #854d0e; border: 1px solid #fef08a;', 
                                    'rusak_berat' => 'background-color: #fff1f2; color: #991b1b; border: 1px solid #fecdd3;', 
                                    'hilang' => 'background-color: #450a0a; color: #ffffff; border: 1px solid #7f1d1d;'
                                ];
                            @endphp
                            <span class="badge px-2.5 py-1.5 fw-bold text-uppercase" style="font-size: 0.68rem; border-radius: 6px; {{ $kColor[$k->kondisi_buku] ?? 'background-color: #f1f5f9; color: #475569;' }}">
                                {{ $kLabel[$k->kondisi_buku] ?? '-' }}
                            </span>
                        </td>
                        <td>
                            @if($k->denda > 0)
                                <div class="d-inline-flex align-items-center gap-1.5 text-danger fw-extrabold" style="font-size: .95rem; font-family: 'Space Grotesk', sans-serif;">
                                    <i class="bi bi-cash-coin"></i> Rp{{ number_format($k->denda, 0, ',', '.') }}
                                </div>
                            @else
                                <span class="text-muted small fw-medium" style="font-style: italic;">— Bebas Denda</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-journal-check fs-1 text-neutral-300 d-block mb-2"></i>
                            <span class="font-heading fw-bold text-muted">Arsip log riwayat pengembalian buku kosong</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination Bar --}}
        @if($pengembalian->hasPages())
        <div class="d-flex justify-content-center border-top border-light pt-4 mt-3">
            {{ $pengembalian->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection