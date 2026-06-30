@extends('layouts.siswa')
@section('title', 'Riwayat Peminjaman — SmartLib 7')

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

    {{-- 1. Header Halaman Riwayat (Ivory Style) --}}
    <div class="card mb-4 border-0 shadow-sm text-dark" style="background: #fbf9f4; border-radius: 20px; border-bottom: 4px solid #dcd3be !important;">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-dark text-white rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; border: 1px solid #3e3327;">
                    <i class="bi bi-clock-history fs-5 text-warning"></i>
                </div>
                <div>
                    <h4 class="fw-black text-dark mb-0.5" style="letter-spacing: -0.5px;">Riwayat Aktivitas Peminjaman</h4>
                    <p class="text-muted mb-0 small">Pantau log kronologis peminjaman koleksi pustaka, tanggal tenggat, beserta status denda kamu.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Kontainer Utama Tabel Riwayat --}}
    <div class="card p-4 shadow-md content-panel-premium">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 custom-premium-table">
                <thead>
                    <tr>
                        <th class="text-center text-uppercase font-monospace text-secondary" style="width: 6%; font-size: 0.75rem; font-weight: 800;">No</th>
                        <th class="text-uppercase font-monospace text-secondary" style="width: 44%; font-size: 0.75rem; font-weight: 800;">Koleksi Buku yang Dipinjam</th>
                        <th class="text-uppercase font-monospace text-secondary" style="width: 13%; font-size: 0.75rem; font-weight: 800;">Tgl Pinjam</th>
                        <th class="text-uppercase font-monospace text-secondary" style="width: 17%; font-size: 0.75rem; font-weight: 800;">Batas & Realisasi</th>
                        <th class="text-uppercase font-monospace text-secondary" style="width: 10%; font-size: 0.75rem; font-weight: 800;">Status</th>
                        <th class="text-uppercase font-monospace text-secondary text-end" style="width: 10%; font-size: 0.75rem; font-weight: 800;">Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $i => $p)
                    <tr>
                        {{-- Penomoran Urutan --}}
                        <td class="text-center text-dark opacity-75 font-monospace fw-bold" style="font-size: .85rem;">
                            {{ $peminjaman->firstItem() + $i }}
                        </td>
                        
                        {{-- Log Judul Buku Terkait --}}
                        <td>
                            <div class="d-flex flex-column gap-2 py-1">
                                @foreach($p->detailPeminjaman as $d)
                                <div class="d-flex align-items-start gap-2 text-dark fw-bold" style="font-size: .88rem; line-height: 1.4;">
                                    <i class="bi bi-book-half text-dark opacity-40 mt-0.5" style="font-size: 0.85rem;"></i>
                                    <span>{{ $d->buku->judul ?? '-' }}</span>
                                </div>
                                @endforeach
                            </div>
                        </td>
                        
                        {{-- Tanggal Registrasi Pinjam --}}
                        <td style="font-size:.85rem; color: #1a140e;" class="fw-bold font-monospace">
                            {{ $p->tanggal_pinjam->format('d/m/Y') }}
                        </td>
                        
                        {{-- Komparasi Validasi Tenggat & Pengembalian Aktual --}}
                        <td style="font-size:.85rem;">
                            <span class="text-dark fw-bold font-monospace">{{ $p->tanggal_kembali->format('d/m/Y') }}</span>
                            @if($p->pengembalian)
                                <div class="mt-1 d-flex align-items-center gap-1.5 text-muted" style="font-size: 0.75rem;">
                                    <i class="bi bi-arrow-return-right text-success fw-bold"></i>
                                    <span class="text-secondary">Selesai: <span class="font-monospace fw-bold text-success">{{ $p->pengembalian->tanggal_kembali_real->format('d/m/Y') }}</span></span>
                                </div>
                            @endif
                        </td>
                        
                        {{-- Lencana Indikator Status Dinamis --}}
                        <td>
                            @if($p->status === 'dipinjam')
                                @if($p->isTerlambat())
                                    <span class="badge bg-danger text-white px-2.5 py-1.5 fw-black text-uppercase shadow-2xs border border-danger border-opacity-20 animate-pulse" style="font-size: 0.65rem; border-radius: 6px;">
                                        Terlambat
                                    </span>
                                @else
                                    <span class="badge bg-dark text-white px-2.5 py-1.5 fw-black text-uppercase shadow-2xs border border-secondary" style="font-size: 0.65rem; border-radius: 6px;">
                                        Dipinjam
                                    </span>
                                @endif
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-30 px-2.5 py-1.5 fw-black text-uppercase font-monospace" style="font-size: 0.65rem; border-radius: 6px; background: #dcfce7 !important; color: #15803d !important;">
                                    Selesai
                                </span>
                            @endif
                        </td>
                        
                        {{-- Kalkulasi Nominal Invoice Denda --}}
                        <td class="text-end" style="font-size:.88rem;">
                            @if($p->pengembalian && $p->pengembalian->denda > 0)
                                <span class="text-danger fw-black font-monospace">
                                    Rp{{ number_format($p->pengembalian->denda, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="text-muted opacity-40 font-monospace pe-2">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    {{-- Tampilan Kosong Jika Log Nihil --}}
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <div class="bg-white text-muted rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm border" style="width: 60px; height: 60px; background: #f5f0e1!important; border-color: #e5dec9!important;">
                                <i class="bi bi-inbox fs-3 text-dark text-opacity-50"></i>
                            </div>
                            <h6 class="text-dark fw-bold mb-1">Belum Ada Aktivitas Sirkulasi</h6>
                            <p class="text-muted small mb-0">Kamu belum terikat dalam transaksi peminjaman pustaka apa pun saat ini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Navigasi Pagination --}}
        @if($peminjaman->hasPages())
        <div class="d-flex justify-content-center border-top border-secondary border-opacity-10 pt-4 mt-3 pagination-premium-wrapper">
            {{ $peminjaman->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

{{-- STYLING PREMIUM (Khusus Injeksi Visual Halaman) --}}
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

.portal-full-screen-bg {
    font-family: 'Plus Jakarta Sans', -apple-system, sans-serif !important;
}

/* Panel Premium Berwarna Ivory Cream Kontras Tinggi */
.content-panel-premium {
    background: #fbf9f4 !important;
    border: 1px solid #e5dec9 !important;
    border-radius: 24px !important;
}

.fw-black {
    font-weight: 800 !important;
}

.shadow-md {
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35) !important;
}

.shadow-2xs {
    box-shadow: 0 2px 4px rgba(0,0,0,0.03) !important;
}

/* Kustomisasi Baris & Header Tabel */
.custom-premium-table thead th {
    border-bottom: 2px solid #eae2cc !important;
    padding-bottom: 14px;
}

.custom-premium-table tbody tr {
    border-bottom: 1px solid #eae2cc !important;
}

.custom-premium-table tbody tr:last-child {
    border-bottom: none !important;
}

.custom-premium-table tbody tr:hover {
    background-color: #f5f2e9 !important;
}

/* Kustomisasi Elemen Pagination Bootstrap 5 */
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
    0% { transform: scale(1); }
    50% { transform: scale(1.04); }
    100% { transform: scale(1); }
}
</style>

@endsection