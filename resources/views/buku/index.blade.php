@extends('layouts.app')
@section('title', 'Data Buku')
@section('page_title', 'Data Master Buku')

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
        color: #0f172a !important; /* Hitam pekat tebal */
    }

    /* ── Bento Card dengan Background Ivory Cerah ── */
    .bento-card {
        background: #fdfbf7 !important; /* Warna gading/ivory cerah */
        border: 1px solid #e4e0d5 !important;
        border-radius: 16px !important;
        padding: 24px;
        box-shadow: 0 4px 12px rgba(27, 25, 20, 0.03) !important;
        transition: all 0.3s ease;
    }

    /* Input & Select Custom */
    .form-bento-input {
        background-color: #f4f1ea !important;
        border: 1px solid #e4e0d5 !important;
        color: #0f172a !important;
        font-weight: 500;
        border-radius: 10px !important;
        padding: 10px 14px;
    }
    .form-bento-input:focus {
        border-color: #14b8a6 !important;
        box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.15) !important;
    }
    .input-group-bento-text {
        background-color: #f4f1ea !important;
        border: 1px solid #e4e0d5 !important;
        border-right: none !important;
        color: #64748b;
        border-radius: 10px 0 0 10px !important;
    }

    /* Tombol Taktis */
    .btn-bento {
        font-family: 'Space Grotesk', sans-serif !important;
        font-weight: 700;
        border-radius: 10px !important;
        padding: 10px 20px;
        transition: all 0.2s ease;
    }
    .btn-teal {
        background-color: #14b8a6 !important;
        color: #ffffff !important;
        border: none;
    }
    .btn-teal:hover { background-color: #0d9488 !important; }

    /* Desain Baris Tabel */
    .table-bento-row {
        background-color: #ffffff !important;
        border: 1px solid #e4e0d5 !important;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .table-bento-row:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.03) !important;
    }

    /* Badge Kategori Berkontras Tinggi */
    .badge-cate {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
</style>
@endsection

@section('content')
<div class="smartlib-container rounded-4 p-1">

    {{-- Filter & Aksi Section (Bento Box Atas) --}}
    <div class="card bento-card mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-xl-9 col-lg-8">
                <form action="{{ route('buku.index') }}" method="GET" class="row g-2">
                    {{-- Search Bar --}}
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text input-group-bento-text"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" class="form-control form-bento-input style-init" style="border-left: none !important; border-radius: 0 10px 10px 0 !important;" placeholder="Cari judul/pengarang..." value="{{ request('search') }}">
                        </div>
                    </div>
                    {{-- Dropdown Kategori --}}
                    <div class="col-md-3 col-6">
                        <select name="kategori" class="form-select form-bento-input">
                            <option value="">Semua Kategori</option>
                            @foreach(['pelajaran','fiksi','non-fiksi','referensi'] as $k)
                                <option value="{{ $k }}" {{ request('kategori')===$k?'selected':'' }}>{{ ucfirst($k) }}</option>
                            @endforeach
                        </select>
                    </div>
                    {{-- Dropdown Jenis --}}
                    <div class="col-md-3 col-6">
                        <select name="jenis" class="form-select form-bento-input">
                            <option value="">Semua Jenis</option>
                            <option value="literasi" {{ request('jenis')==='literasi'?'selected':'' }}>Literasi</option>
                            <option value="pelajaran" {{ request('jenis')==='pelajaran'?'selected':'' }}>Pelajaran</option>
                        </select>
                    </div>
                    {{-- Tombol Filter --}}
                    <div class="col-md-2 d-flex gap-1">
                        <button type="submit" class="btn btn-dark btn-bento w-100">Filter</button>
                        @if(request()->anyFilled(['search','kategori','jenis']))
                            <a href="{{ route('buku.index') }}" class="btn btn-light border btn-bento text-danger d-inline-flex align-items-center justify-content-center" title="Reset Filter">
                                <i class="bi bi-x-circle-fill"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>
            {{-- Tombol Tambah Buku Baru --}}
            <div class="col-xl-3 col-lg-4 text-end">
                <a href="{{ route('buku.create') }}" class="btn btn-teal btn-bento w-100 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm">
                    <i class="bi bi-plus-circle-fill"></i> Tambah Buku Baru
                </a>
            </div>
        </div>
    </div>

    {{-- Tabel Data Master (Bento Box Utama) --}}
    <div class="card bento-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0" style="border-collapse: separate; border-spacing: 0 10px;">
                <thead>
                    <tr class="text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                        <th class="ps-3" style="width: 5%">No</th>
                        <th style="width: 35%">Informasi Buku</th>
                        <th style="width: 20%">Pengarang</th>
                        <th style="width: 15%">Kategori</th>
                        <th style="width: 10%">Jenis</th>
                        <th class="text-center" style="width: 10%">Stok</th>
                        <th class="text-end pe-3" style="width: 5%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($buku as $i => $b)
                    <tr class="table-bento-row">
                        {{-- Nomor --}}
                        <td class="ps-3 fw-bold text-dark font-monospace" style="border-radius: 12px 0 0 12px; border-left: 1px solid #e4e0d5; border-top: 1px solid #e4e0d5; border-bottom: 1px solid #e4e0d5;">
                            {{ $buku->firstItem() + $i }}
                        </td>
                        {{-- Judul & ISBN --}}
                        <td style="border-top: 1px solid #e4e0d5; border-bottom: 1px solid #e4e0d5;">
                            <div class="fw-bold text-dark fs-6 mb-0" style="color: #0f172a !important;">{{ $b->judul }}</div>
                            @if($b->isbn)
                                <span class="badge bg-light text-dark border rounded-pill mt-1 font-monospace" style="font-size: 0.68rem; font-weight: 600; padding: 3px 8px;">
                                    <i class="bi bi-upc-scan text-muted me-1"></i>{{ $b->isbn }}
                                </span>
                            @endif
                        </td>
                        {{-- Pengarang --}}
                        <td class="text-dark fw-bold fs-7" style="border-top: 1px solid #e4e0d5; border-bottom: 1px solid #e4e0d5;">
                            {{ $b->pengarang ?? '-' }}
                        </td>
                        {{-- Kategori --}}
                        <td style="border-top: 1px solid #e4e0d5; border-bottom: 1px solid #e4e0d5;">
                            @php 
                                $kColors = [
                                    'pelajaran' => 'background: #e2e8f0; color: #334155;',
                                    'fiksi' => 'background: #e0f2fe; color: #0369a1;',
                                    'non-fiksi' => 'background: #fef3c7; color: #b45309;',
                                    'referensi' => 'background: #f3e8ff; color: #6b21a8;'
                                ] 
                            @endphp
                            <span class="badge badge-cate" style="{{ $kColors[$b->kategori] ?? 'background: #e2e8f0; color: #334155;' }}">
                                {{ $b->kategori }}
                            </span>
                        </td>
                        {{-- Jenis --}}
                        <td style="border-top: 1px solid #e4e0d5; border-bottom: 1px solid #e4e0d5;">
                            @if($b->jenis === 'literasi')
                                <span class="d-inline-flex align-items-center gap-1.5 fw-bold" style="background:#eff6ff; color:#1d4ed8; font-size:.72rem; padding:5px 12px; border-radius:8px; text-transform: uppercase;">
                                    <span style="width: 6px; height: 6px; background: #1d4ed8; border-radius: 50%;"></span> Literasi
                                </span>
                            @else
                                <span class="d-inline-flex align-items-center gap-1.5 fw-bold" style="background:#f0fdf4; color:#15803d; font-size:.72rem; padding:5px 12px; border-radius:8px; text-transform: uppercase;">
                                    <span style="width: 6px; height: 6px; background: #15803d; border-radius: 50%;"></span> Pelajaran
                                </span>
                            @endif
                        </td>
                        {{-- Stok Angka Bulat --}}
                        <td class="text-center" style="border-top: 1px solid #e4e0d5; border-bottom: 1px solid #e4e0d5;">
                            @if($b->stok > 0)
                                <span class="badge bg-success text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="min-width: 32px; height: 26px; font-weight: 700; font-size: 0.8rem; background-color: #16a34a !important;">
                                    {{ $b->stok }}
                                </span>
                            @else
                                <span class="badge bg-danger text-white rounded-3 py-1 px-2.5 fw-bold text-uppercase" style="font-size: 0.7rem; background-color: #dc2626 !important;">Habis</span>
                            @endif
                        </td>
                        {{-- Tombol Aksi Kontras --}}
                        <td class="text-end pe-3" style="border-radius: 0 12px 12px 0; border-right: 1px solid #e4e0d5; border-top: 1px solid #e4e0d5; border-bottom: 1px solid #e4e0d5;">
                            <div class="d-inline-flex gap-1">
                                {{-- Edit --}}
                                <a href="{{ route('buku.edit', $b) }}" class="btn btn-white hover:bg-light text-dark border btn-sm p-2 rounded-3" title="Edit Buku" style="box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                                    <i class="bi bi-pencil-fill px-1 text-warning"></i>
                                </a>
                                {{-- Hapus --}}
                                <form action="{{ route('buku.destroy', $b) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')" class="m-0">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-white hover:bg-light text-dark border btn-sm p-2 rounded-3" title="Hapus Buku" style="box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                                        <i class="bi bi-trash3-fill px-1 text-danger"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5" style="border: 1px solid #e4e0d5; border-radius: 12px;">
                            <div class="py-4">
                                <i class="bi bi-folder-x text-muted opacity-50 mb-3" style="font-size: 3rem; display: block;"></i>
                                <span class="font-heading fw-bold fs-5 d-block">Data Tidak Ditemukan</span>
                                <p class="small text-muted mt-1 mb-0">Coba sesuaikan kata kunci pencarian atau filter kategori Anda.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination Wrapper --}}
        @if($buku->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top border-light">
            <div class="text-dark fw-medium small">
                Menampilkan <span class="fw-bold">{{ $buku->firstItem() }}</span> sampai <span class="fw-bold">{{ $buku->lastItem() }}</span> dari <span class="fw-bold">{{ $buku->total() }}</span> buku
            </div>
            <div>
                {{ $buku->links('pagination::bootstrap-5') }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection