@extends('layouts.siswa')
@section('title', 'Katalog Buku — SmartLib 7')

@section('content')

{{-- PEMBUNGKUS UTAMA: Background Rak Buku Penuh --}}
<div class="portal-full-screen-bg shadow-lg mb-5" 
     style="background: linear-gradient(to bottom, rgba(26, 20, 14, 0.75), rgba(15, 12, 9, 0.85)), url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?q=80&w=1600&auto=format&fit=crop'); 
            background-size: cover; 
            background-position: center; 
            background-attachment: local;
            border-radius: 28px; 
            padding: 30px;
            border: 1px solid #3e3327;">

    {{-- 1. Header Halaman & Filter Pencarian Katalog (Ivory Style) --}}
    <div class="card p-4 mb-4 border-0 shadow-sm text-dark" style="background: #fbf9f4; border-radius: 20px; border-bottom: 4px solid #dcd3be !important;">
        <div class="row g-3 align-items-center">
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-dark text-white rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; border: 1px solid #3e3327;">
                        <i class="bi bi-grid-3x3-gap fs-5 text-warning"></i>
                    </div>
                    <div>
                        <h4 class="fw-black text-dark mb-0.5" style="letter-spacing: -0.5px;">Katalog Koleksi Buku</h4>
                        <p class="text-muted mb-0 small">Jelajahi dan cari pustaka terlengkap yang tersedia di perpustakaan sekolah.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <form action="{{ url()->current() }}" method="GET" class="d-flex gap-2 justify-content-md-end m-0">
                    <div class="input-group shadow-2xs style-search-group" style="max-width: 340px; border-radius: 12px; overflow: hidden; border: 1px solid #eae2cc;">
                        <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-search small"></i></span>
                        <input type="text" name="search" class="form-control border-0 ps-1 py-2 text-dark bg-white" style="font-size: 0.88rem;" placeholder="Cari judul buku atau penulis..." value="{{ request('search') }}">
                    </div>
                    @if(request('search'))
                        <a href="{{ url()->current() }}" class="btn btn-dark px-3 d-inline-flex align-items-center" style="border-radius: 12px;">
                            <i class="bi bi-arrow-counterclockwise text-warning"></i>
                        </a>
                    @endif
                </form>
            </div>
        </div>
    </div>

    {{-- 2. Grid List Katalog Buku --}}
    <div class="row g-4">
        @forelse($buku as $b)
        <div class="col-md-6 col-lg-4 d-flex align-items-stretch">
            <div class="card p-3 w-100 shadow-md card-katalog-premium">
                <div class="d-flex gap-3 h-100">
                    
                    {{-- Representasi Visual Sampul Buku --}}
                    <div class="d-flex flex-column align-items-center justify-content-center flex-shrink-0" 
                         style="background: {{ $b->jenis === 'literasi' ? '#f5f0e1' : '#eae2cc' }}; 
                                width: 58px; height: 82px; 
                                border-radius: 10px; 
                                border: 1px solid #dcd3be;
                                box-shadow: inset 0 0 10px rgba(0,0,0,0.03);">
                        <i class="bi bi-book-half" style="font-size: 1.5rem; color: #1a140e;"></i>
                        <span class="font-monospace text-uppercase tracking-tighter fw-black" style="font-size: 0.55rem; margin-top: 4px; color: #3e3327;">
                            {{ substr($b->jenis, 0, 3) }}
                        </span>
                    </div>
                    
                    {{-- Detail Metadata Deskripsi Pustaka --}}
                    <div class="d-flex flex-column justify-content-between flex-grow-1 min-w-0">
                        <div>
                            <div class="fw-bold text-dark text-line-clamp mb-1" style="font-size: .92rem; line-height: 1.35; letter-spacing: -0.2px;" title="{{ $b->judul }}">
                                {{ $b->judul }}
                            </div>
                            <div class="text-muted text-truncate" style="font-size: .78rem;">
                                <i class="bi bi-person me-1 opacity-75"></i>{{ $b->pengarang ?? 'Penulis Anonim' }}
                            </div>
                        </div>
                        
                        {{-- Baris Status & Atribut Buku --}}
                        <div class="mt-3">
                            <div class="d-flex align-items-center gap-1.5 flex-wrap mb-2">
                                @if($b->jenis === 'literasi')
                                    <span class="badge bg-dark text-white px-2 py-1 fw-bold text-uppercase font-monospace" style="font-size: 0.62rem; border-radius: 5px;">
                                        Literasi
                                    </span>
                                @else
                                    <span class="badge bg-secondary text-white px-2 py-1 fw-bold text-uppercase font-monospace" style="font-size: 0.62rem; border-radius: 5px;">
                                        Pelajaran
                                    </span>
                                @endif

                                <span class="badge px-2 py-1 border border-secondary border-opacity-20 text-dark opacity-75 fw-bold text-uppercase font-monospace" style="font-size: 0.62rem; border-radius: 5px; background: rgba(0,0,0,0.03);">
                                    {{ ucfirst($b->kategori) }}
                                </span>
                            </div>

                            <div class="d-flex align-items-center justify-content-between pt-2 border-top border-secondary border-opacity-10 mt-1">
                                @if($b->stok > 0)
                                    <span class="badge px-2.5 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5" style="font-size: 0.68rem; border-radius: 6px; background-color: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;">
                                        <span class="bg-success rounded-circle d-inline-block animate-pulse" style="width: 5px; height: 5px;"></span> {{ $b->stok }} Tersedia
                                    </span>
                                    
                                    <a href="{{ route('siswa.portal.peminjaman.ajukan') }}"
                                       class="btn btn-sm btn-dark fw-bold d-inline-flex align-items-center justify-content-center gap-1 px-2.5 shadow-2xs"
                                       style="border-radius: 8px; font-size: .75rem; padding: 4px 10px;">
                                        <i class="bi bi-send-plus-fill text-warning"></i> Pinjam
                                    </a>
                                @else
                                    <span class="badge px-2.5 py-1.5 fw-bold w-100 d-inline-flex align-items-center justify-content-center gap-1.5" style="font-size: 0.68rem; border-radius: 6px; background-color: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5;">
                                        <span class="bg-danger rounded-circle d-inline-block" style="width: 5px; height: 5px;"></span> Stok Habis Terpinjam
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        @empty
        {{-- Tampilan Kosong Ketika Data Tidak Ditemukan --}}
        <div class="col-12 text-center py-5 my-3">
            <div class="bg-white text-muted rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-md" style="width: 64px; height: 64px; background: #fbf9f4!important; border: 1px solid #e5dec9;">
                <i class="bi bi-journal-x fs-3 text-dark text-opacity-60"></i>
            </div>
            <h6 class="text-white fw-bold mb-1">Koleksi Pustaka Tidak Ditemukan</h6>
            <p class="text-white text-opacity-60 small mb-0" style="max-width: 340px; margin: 0 auto;">Belum ada arsip pustaka dalam daftar, atau kata kunci pencarian Anda tidak cocok dengan koleksi perpustakaan kami.</p>
        </div>
        @endforelse
    </div>

    {{-- 3. Pagination Bar --}}
    @if($buku->hasPages())
    <div class="d-flex justify-content-center mt-5 pagination-premium-wrapper">
        {{ $buku->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

{{-- STYLING PREMIUM (Khusus Injeksi Visual Halaman) --}}
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

.portal-full-screen-bg {
    font-family: 'Plus Jakarta Sans', -apple-system, sans-serif !important;
}

/* Panel Premium Berwarna Ivory Cream Cerah Kontras Tinggi */
.card-katalog-premium {
    background: #fbf9f4 !important;
    border: 1px solid #e5dec9 !important;
    border-radius: 20px !important;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}

.card-katalog-premium:hover { 
    transform: translateY(-4px); 
    box-shadow: 0 14px 30px rgba(0, 0, 0, 0.45) !important; 
    border-color: #c7bda2 !important; 
}

.text-line-clamp { 
    display: -webkit-box; 
    -webkit-line-clamp: 2; 
    -webkit-box-orient: vertical; 
    overflow: hidden; 
}

.fw-black {
    font-weight: 800 !important;
}

.shadow-md {
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3) !important;
}

.shadow-2xs {
    box-shadow: 0 2px 4px rgba(0,0,0,0.02) !important;
}

/* Kustomisasi Pagination Bootstrap 5 Agar Serasi Dengan Tema Ivory Gelap */
.pagination-premium-wrapper .pagination .page-item .page-link {
    background-color: #fbf9f4 !important;
    color: #1a140e !important;
    border: 1px solid #e5dec9 !important;
    padding: 8px 16px;
    font-weight: 600;
    font-size: 0.85rem;
}
.pagination-premium-wrapper .pagination .page-item.active .page-link {
    background-color: #1a140e !important;
    border-color: #1a140e !important;
    color: #ffffff !important;
}
.pagination-premium-wrapper .pagination .page-item:first-child .page-link {
    border-top-left-radius: 10px;
    border-bottom-left-radius: 10px;
}
.pagination-premium-wrapper .pagination .page-item:last-child .page-link {
    border-top-right-radius: 10px;
    border-bottom-right-radius: 10px;
}

.animate-pulse {
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.15); opacity: 0.8; }
    100% { transform: scale(1); opacity: 1; }
}
</style>

@endsection