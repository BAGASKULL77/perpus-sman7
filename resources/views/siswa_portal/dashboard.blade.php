@extends('layouts.siswa')
@section('title', 'Portal Siswa — SmartLib 7')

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
    
    {{-- 1. Welcome Header: Banner Atas (Frosted Glass / Ivory Style) --}}
    <div class="card mb-4 border-0 shadow-sm text-dark welcome-glass-card" style="background: #fbf9f4; border-radius: 20px; border-bottom: 4px solid #dcd3be !important;">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center">
                
                {{-- Sisi Kiri: Ucapan & Data Kelas --}}
                <div class="col-md-8 border-end-custom">
                    <h3 class="text-dark fw-black mb-2" style="font-size: 2rem; letter-spacing: -0.5px;">
                        Selamat Datang, {{ $siswa->nama }}! 👋
                    </h3>
                    <p class="mb-0 small d-flex align-items-center gap-2 text-muted">
                        <span class="badge bg-dark text-white fw-bold px-2.5 py-1.5" style="font-size: 0.75rem; border-radius: 8px;">
                            <i class="bi bi-door-closed me-1"></i>Kelas {{ $siswa->kelas }}
                        </span>
                        <span class="opacity-50">|</span>
                        <span class="fw-bold font-monospace text-secondary"><i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d F Y') }}</span>
                    </p>
                </div>
                
                {{-- Sisi Kanan: Widget Angka Total Pinjam --}}
                <div class="col-md-4 text-md-center mt-4 mt-md-0 d-flex d-md-block align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase tracking-wider text-muted fw-bold font-monospace" style="font-size: 0.65rem; letter-spacing: 1px;">Total Pinjam</div>
                        <div class="text-dark fw-black my-1" style="font-size: 2.8rem; line-height: 1;">{{ $totalPinjam }}</div>
                    </div>
                    <div class="text-secondary small font-monospace" style="font-size: 0.72rem;">
                        <i class="bi bi-journal-bookmark-fill text-warning me-1"></i>Buku Koleksi
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- 2. Banner Peringatan Kritis Keterlambatan Pengembalian (Tetap Berfungsi Penuh) --}}
    @if($adaTerlambat > 0)
    <div class="alert border-0 p-3 mb-4 shadow-md" style="background: #fef2f2; border-left: 5px solid #dc2626!important; border-radius: 16px;">
        <div class="d-flex align-items-start gap-3">
            <i class="bi bi-exclamation-triangle-fill text-danger fs-4 mt-0.5 animate-pulse"></i>
            <div>
                <strong class="text-danger d-block small mb-1" style="font-size: 0.9rem;">Tanggungan Keterlambatan Terdeteksi!</strong>
                <span class="text-danger-emphasis small" style="font-size: 0.85rem; line-height: 1.5;">
                    Kamu memiliki <strong class="fw-bold">{{ $adaTerlambat }} buku</strong> yang telah melewati batas waktu peminjaman resmi. Harap segera melakukan pengembalian atau perpanjangan ke meja sirkulasi petugas perpustakaan.
                </span>
            </div>
        </div>
    </div>
    @endif

    {{-- 3. Grid Utama Konten (Bento Style Dengan Panel Ivory Berkontras Tinggi di Atas Background) --}}
    <div class="row g-4">
        
        {{-- BLOK KIRI: Daftar Peminjaman Aktif Berjalan --}}
        <div class="col-lg-7">
            <div class="card p-4 h-100 shadow-md content-panel-premium">
                <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-secondary border-opacity-10">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-book-half text-dark fs-5"></i>
                        <h6 class="fw-bold text-dark mb-0" style="letter-spacing: -0.2px; font-size: 1.1rem;">Buku Sedang Dipinjam</h6>
                    </div>
                    <span class="badge bg-dark text-white rounded-pill font-monospace px-3 py-1.5 fw-bold" style="font-size: 0.72rem;">
                        {{ $peminjamanAktif->count() }} Pustaka
                    </span>
                </div>

                @forelse($peminjamanAktif as $p)
                <div class="mb-3 p-3 rounded-4 transition-card" 
                     style="background: {{ $p->isTerlambat() ? '#fff5f5' : '#ffffff' }}; 
                            border: 1px solid {{ $p->isTerlambat() ? '#feb2b2' : '#eae2cc' }};">
                    
                    <div class="d-flex justify-content-between align-items-start border-bottom border-light pb-2 mb-3">
                        <div>
                            <div class="fw-bold text-dark font-monospace" style="font-size: .85rem">
                                #CODEX-{{ $p->id_pinjam }}
                            </div>
                            <div class="text-muted mt-1" style="font-size: 0.76rem;">
                                <i class="bi bi-clock-history me-1"></i>{{ $p->tanggal_pinjam->format('d/m/Y') }} s/d <span class="fw-bold text-dark">{{ $p->tanggal_kembali->format('d/m/Y') }}</span>
                            </div>
                        </div>
                        @if($p->isTerlambat())
                            <span class="badge bg-danger text-white px-2.5 py-1.5 fw-bold" style="font-size: 0.65rem; border-radius: 6px;">
                                TERLAMBAT {{ $p->hariTerlambat() }} HARI
                            </span>
                        @else
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-20 px-2.5 py-1.5 fw-bold" style="font-size: 0.65rem; border-radius: 6px;">
                                AKTIF
                            </span>
                        @endif
                    </div>

                    {{-- Baris Koleksi Item Buku di Dalam Satu Kode Transaksi --}}
                    <div class="d-flex flex-column gap-3">
                        @foreach($p->detailPeminjaman as $d)
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" 
                                 style="background: {{ $d->buku->jenis === 'literasi' ? '#eff6ff' : '#f0fdf4' }}; width: 40px; height: 40px; border: 1px solid {{ $d->buku->jenis === 'literasi' ? '#bfdbfe' : '#bbf7d0' }};">
                                <i class="bi bi-book-bookmark" style="color: {{ $d->buku->jenis === 'literasi' ? '#2563eb' : '#16a34a' }}; font-size: 1rem"></i>
                            </div>
                            <div class="overflow-hidden">
                                <div class="text-dark fw-bold text-truncate" style="font-size: 0.9rem; max-width: 380px;">{{ $d->buku->judul ?? '-' }}</div>
                                <div class="text-muted text-truncate" style="font-size: 0.78rem;">Oleh: {{ $d->buku->pengarang ?? 'Penulis Anonim' }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @empty
                {{-- Keadaan Kosong (Empty State Asli Tetap Mengarah ke Route Katalog) --}}
                <div class="text-center py-5 my-3">
                    <div class="bg-light text-muted rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-2xs" style="width: 64px; height: 64px;">
                        <i class="bi bi-emoji-smile fs-2 text-dark text-opacity-60"></i>
                    </div>
                    <h6 class="text-dark fw-bold mb-1" style="font-size: 1rem;">Wah, Tas Bukumu Masih Kosong!</h6>
                    <p class="text-muted small mb-4" style="max-width: 300px; margin: 0 auto;">Kamu tidak memiliki tanggungan peminjaman buku yang sedang berjalan saat ini.</p>
                    <a href="{{ route('siswa.portal.katalog') }}" class="btn btn-dark px-4 py-2.5 fw-bold shadow-sm" style="border-radius: 10px; font-size: 0.85rem;">
                        <i class="bi bi-search me-2"></i> Mulai Jelajahi Katalog Buku
                    </a>
                </div>
                @endforelse
            </div>
        </div>

        {{-- BLOK KANAN: Panel Aturan & Log Pintasan Riwayat Singkat --}}
        <div class="col-lg-5">
            {{-- Sub-Komponen I: Aturan Baku Sirkulasi --}}
            <div class="card p-4 mb-4 shadow-md content-panel-premium">
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary border-opacity-10">
                    <i class="bi bi-shield-exclamation text-dark fs-5"></i>
                    <h6 class="fw-bold text-dark mb-0" style="letter-spacing: -0.2px; font-size: 1.1rem;">Regulasi Peminjaman</h6>
                </div>
                
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-start gap-3 p-2.5 rounded-3 box-inner-light">
                        <span class="badge bg-dark text-white px-2 py-1.5 fw-bold text-uppercase font-monospace" style="font-size: 0.65rem; min-width: 75px; text-align: center;">Literasi</span>
                        <div class="small text-secondary mt-0.5">Batas kuota maksimal pengambilan adalah <strong class="text-dark">3 total buku</strong> per sirkulasi.</div>
                    </div>
                    <div class="d-flex align-items-start gap-3 p-2.5 rounded-3 box-inner-light">
                        <span class="badge bg-secondary text-white px-2 py-1.5 fw-bold text-uppercase font-monospace" style="font-size: 0.65rem; min-width: 75px; text-align: center;">Pelajaran</span>
                        <div class="small text-secondary mt-0.5">Buku paket penunjang belajar mengajar <strong class="text-dark">bebas dipinjam</strong> tanpa batasan kuota.</div>
                    </div>
                    <div class="d-flex align-items-start gap-3 p-2.5 rounded-3 box-inner-light">
                        <span class="badge bg-warning text-dark px-2 py-1.5 fw-bold text-uppercase font-monospace" style="font-size: 0.65rem; min-width: 75px; text-align: center; background-color: #e0a94d!important;">Durasi</span>
                        <div class="small text-secondary mt-0.5">Masa pinjam simpan mandiri berdurasi maksimal <strong class="text-dark">7 hari kalender</strong>.</div>
                    </div>
                    <div class="d-flex align-items-start gap-3 p-2.5 rounded-3 box-inner-light">
                        <span class="badge bg-danger text-white px-2 py-1.5 fw-bold text-uppercase font-monospace" style="font-size: 0.65rem; min-width: 75px; text-align: center;">Denda</span>
                        <div class="small text-secondary mt-0.5">Keterlambatan dikenakan denda akumulatif sebesar <strong class="text-danger fw-bold">Rp 1.000 / hari</strong> per buku.</div>
                    </div>
                </div>
            </div>

            {{-- Sub-Komponen II: Log Pintasan Riwayat Terakhir (Tetap Berfungsi Penuh Menuju Route Riwayat) --}}
            <div class="card p-4 shadow-md content-panel-premium">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-secondary border-opacity-10">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-clock-history text-dark fs-5"></i>
                        <h6 class="fw-bold text-dark mb-0" style="letter-spacing: -0.2px; font-size: 1.1rem;">Riwayat Terakhir</h6>
                    </div>
                    <a href="{{ route('siswa.portal.riwayat') }}" class="btn btn-sm btn-link text-decoration-none fw-bold p-0 font-monospace text-dark text-opacity-70" style="font-size: 0.8rem;">Lihat Semua &rarr;</a>
                </div>
                
                <div class="d-flex flex-column gap-1">
                    @forelse($riwayat->take(4) as $r)
                    <div class="d-flex align-items-center gap-3 py-2.5 border-bottom border-light">
                        <div class="bg-success bg-opacity-10 text-success rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; border: 1px solid rgba(22, 163, 74, 0.2);">
                            <i class="bi bi-check2-circle fs-5"></i>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            @foreach($r->detailPeminjaman->take(1) as $d)
                                <div class="text-dark fw-bold text-truncate small mb-0.5" style="font-size: 0.88rem;">{{ Str::limit($d->buku->judul ?? '-', 32) }}</div>
                            @endforeach
                            <small class="text-muted d-block" style="font-size: 0.75rem;">Dikembalikan: {{ $r->pengembalian?->tanggal_kembali_real?->format('d/m/Y') ?? '-' }}</small>
                        </div>
                        @if($r->pengembalian?->denda > 0)
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-10 font-monospace fw-bold" style="font-size: 0.72rem;">
                                -Rp {{ number_format($r->pengembalian->denda, 0, ',', '.') }}
                            </span>
                        @endif
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-archive opacity-30 fs-2 d-block mb-2"></i>
                        <span class="small font-monospace">Belum ada catatan arsip pengembalian</span>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>

{{-- STYLING PREMIUM (Khusus Injeksi Visual) --}}
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

.portal-full-screen-bg {
    font-family: 'Plus Jakarta Sans', -apple-system, sans-serif !important;
}

/* Panel Cerah di Atas Background Agar Tulisan Jelas */
.content-panel-premium {
    background: #fbf9f4 !important;
    border: 1px solid #e5dec9 !important;
    border-radius: 24px !important;
}

/* Box Aturan Dalam Panel */
.box-inner-light {
    background: #f5f0e1;
    border: 1px solid #eae2cc;
}

/* Ketebalan Huruf */
.fw-black {
    font-weight: 800 !important;
}

/* Bayangan Efek Premium */
.shadow-md {
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3) !important;
}

.transition-card {
    border-radius: 16px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.transition-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
}

@media (min-width: 768px) {
    .border-end-custom {
        border-right: 2px solid #eae2cc !important;
    }
}

.animate-pulse {
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.08); }
    100% { transform: scale(1); }
}
</style>

@endsection