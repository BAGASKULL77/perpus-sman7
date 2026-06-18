@extends('layouts.siswa')
@section('title', 'Katalog Buku — SmartLib 7')

@section('content')
{{-- Header Halaman & Filter Pencarian Katalog --}}
<div class="card p-3 mb-4 shadow-sm" style="border-radius: 14px;">
    <div class="row g-3 align-items-center">
        <div class="col-md-6">
            <h5 class="fw-bold text-dark mb-0.5" style="letter-spacing: -0.3px;"><i class="bi bi-grid-3x3-gap text-primary me-2"></i>Katalog Koleksi Buku</h5>
            <p class="text-muted mb-0 small">Jelajahi dan cari pustaka yang tersedia di perpustakaan sekolah</p>
        </div>
        <div class="col-md-6">
            {{-- Form filter lokal pencarian jika diimplementasikan di controller --}}
            <form action="{{ url()->current() }}" method="GET" class="d-flex gap-2 justify-content-md-end m-0">
                <div class="input-group input-group-sm style-search-group" style="max-width: 320px;">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-1" placeholder="Cari judul buku atau penulis..." value="{{ request('search') }}">
                </div>
                @if(request('search'))
                    <a href="{{ url()->current() }}" class="btn btn-outline-secondary btn-sm px-2.5 d-inline-flex align-items-center" style="border-radius: 8px;">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </form>
        </div>
    </div>
</div>

{{-- Grid List Katalog Buku --}}
<div class="row g-3.5">
    @forelse($buku as $b)
    <div class="col-md-6 col-lg-4 d-flex align-items-stretch">
        <div class="card p-3 w-100 shadow-sm card-katalog-hover" style="border-radius: 14px; border: 1px solid #e2e8f0; transition: all 0.2s ease;">
            <div class="d-flex gap-3 h-100">
                {{-- Representasi Visual Ikon Buku Kustom --}}
                <div class="d-flex flex-column align-items-center justify-content-center flex-shrink-0" 
                     style="background: {{ $b->jenis === 'literasi' ? '#eff6ff' : '#f0fdf4' }}; 
                            width: 54px; height: 72px; 
                            border-radius: 10px; 
                            border: 1px solid {{ $b->jenis === 'literasi' ? '#bfdbfe' : '#bbf7d0' }}; shadow-sm">
                    <i class="bi bi-book-half" style="font-size: 1.4rem; color: {{ $b->jenis === 'literasi' ? '#2563eb' : '#16a34a' }}"></i>
                    <span class="font-monospace text-uppercase opacity-50 tracking-tighter" style="font-size: 0.52rem; font-weight: 800; margin-top: 2px; color: {{ $b->jenis === 'literasi' ? '#1e40af' : '#166534' }}">
                        {{ substr($b->jenis, 0, 3) }}
                    </span>
                </div>
                
                {{-- Detail Metadata Deskripsi Pustaka --}}
                <div class="d-flex flex-column justify-content-between flex-grow-1">
                    <div>
                        <div class="fw-extrabold text-dark text-line-clamp" style="font-size: .88rem; line-height: 1.35; letter-spacing: -0.1px;" title="{{ $b->judul }}">
                            {{ $b->judul }}
                        </div>
                        <div class="text-secondary mt-1 text-truncate" style="font-size: .78rem; max-width: 210px;">
                            <i class="bi bi-person me-1 opacity-75"></i>{{ $b->pengarang ?? 'Penulis Anonim' }}
                        </div>
                    </div>
                    
                    {{-- Baris Lencana Koleksi Status Medali --}}
                    <div class="mt-3 d-flex align-items-center gap-1.5 flex-wrap">
                        @if($b->jenis === 'literasi')
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1.5 fw-bold text-uppercase" style="font-size: 0.65rem; border-radius: 6px;">
                                Literasi
                            </span>
                        @else
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1.5 fw-bold text-uppercase" style="font-size: 0.65rem; border-radius: 6px;">
                                Pelajaran
                            </span>
                        @endif

                        <span class="badge bg-light text-secondary border px-2 py-1.5 fw-bold text-uppercase" style="font-size: 0.65rem; border-radius: 6px;">
                            {{ ucfirst($b->kategori) }}
                        </span>

                        @if($b->stok > 0)
                            <span class="badge bg-emerald-subtle text-emerald-emphasis border border-emerald-subtle px-2 py-1.5 fw-bold ms-auto d-inline-flex align-items-center gap-1" style="font-size: 0.65rem; border-radius: 6px; background-color: #dcfce7; color: #15803d; border-color: #bbf7d0;">
                                <span class="bg-success rounded-circle d-inline-block" style="width: 4px; height: 4px;"></span> Tersedia ({{ $b->stok }})
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1.5 fw-bold ms-auto d-inline-flex align-items-center gap-1" style="font-size: 0.65rem; border-radius: 6px; background-color: #fee2e2; color: #b91c1c; border-color: #fca5a5;">
                                <span class="bg-danger rounded-circle d-inline-block" style="width: 4px; height: 4px;"></span> Habis
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    {{-- Tampilan Kosong Ketika Data Tidak Ditemukan --}}
    <div class="col-12 text-center py-5 my-3">
        <div class="bg-light text-muted rounded-circle d-inline-flex align-items-center justify-content-center mb-3 border border-dashed" style="width: 64px; height: 64px;">
            <i class="bi bi-journal-x fs-3 opacity-60"></i>
        </div>
        <p class="text-dark fw-bold small mb-1">Koleksi Pustaka Tidak Ditemukan</p>
        <span class="text-muted small">Belum ada buku terdaftar dalam katalog atau kata kunci pencarian Anda salah.</span>
    </div>
    @endforelse
</div>

{{-- Pagination Bar --}}
@if($buku->hasPages())
<div class="d-flex justify-content-center border-top pt-4 mt-4">
    {{ $buku->links('pagination::bootstrap-5') }}
</div>
@endif
@endsection

@section('styles')
<style>
    /* Sinkronisasi Batasan Baris & Efek Hover Komponen SmartLib 7 */
    .text-line-clamp { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .card-katalog-hover:hover { transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05), 0 4px 6px -4px rgba(0,0,0,0.05) !important; border-color: #cbd5e1 !important; }
    .style-search-group { border-radius: 8px; overflow: hidden; }
    .style-search-group .form-control:focus { border-color: var(--sl-accent, #2563eb); box-shadow: none; }
    .style-search-group:focus-within .input-group-text { border-color: var(--sl-accent, #2563eb); color: var(--sl-accent, #2563eb)!important; background-color: #fff; }
</style>
@endsection