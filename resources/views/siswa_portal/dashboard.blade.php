@extends('layouts.siswa')
@section('title', 'Portal Siswa — SmartLib 7')

@section('content')

{{-- Welcome Header: Hero Banner Informatif --}}
<div class="card mb-4 border-0 overflow-hidden shadow-sm" style="background: linear-gradient(135deg, #0f172a, #1e3a8a); border-radius: 16px;">
    <div class="card-body p-4 position-relative">
        <div class="position-absolute end-0 top-50 translate-middle-y opacity-10 me-4 d-none d-md-block">
            <i class="bi bi-journal-bookmark" style="font-size: 8rem; color: #fff;"></i>
        </div>
        
        <div class="d-flex align-items-center justify-content-between position-relative" style="z-index: 2;">
            <div>
                <h4 class="text-white fw-bold mb-1" style="letter-spacing: -0.5px;">Selamat Datang, {{ $siswa->nama }}! 👋</h4>
                <p class="mb-0 small d-flex align-items-center gap-2" style="color: rgba(255, 255, 255, 0.75);">
                    <span class="badge bg-white bg-opacity-20 text-white fw-semibold px-2 py-1" style="font-size: 0.72rem; border-radius: 6px;">
                        <i class="bi bi-door-closed me-1"></i>Kelas {{ $siswa->kelas }}
                    </span>
                    <span class="opacity-50">|</span>
                    <span class="fw-medium"><i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d F Y') }}</span>
                </p>
            </div>
            
            <div class="text-center px-3.5 py-2.5 border border-white border-opacity-20 rounded-3" style="background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(4px); min-width: 105px;">
                <div class="text-uppercase tracking-wider opacity-60 text-white font-monospace" style="font-size: 0.62rem; letter-spacing: 0.8px;">Total Pinjam</div>
                <div class="text-white fw-extrabold my-0.5" style="font-size: 1.85rem; line-height: 1.1;">{{ $totalPinjam }}</div>
                <div class="opacity-50 text-white small" style="font-size: 0.68rem;">Buku Koleksi</div>
            </div>
        </div>
    </div>
</div>

{{-- Banner Peringatan Kritis Keterlambatan Pengembalian --}}
@if($adaTerlambat > 0)
<div class="alert border-0 p-3 mb-4 shadow-sm" style="background: #fef2f2; border-left: 4px solid #dc2626!important; border-radius: 12px;">
    <div class="d-flex align-items-start gap-2.5">
        <i class="bi bi-exclamation-triangle-fill text-danger fs-5 mt-0.5"></i>
        <div>
            <strong class="text-danger d-block small mb-0.5">Tanggungan Keterlambatan Terdeteksi!</strong>
            <span class="text-danger-emphasis small" style="font-size: 0.85rem;">
                Kamu memiliki <strong class="fw-bold">{{ $adaTerlambat }} buku</strong> yang telah melewati batas waktu peminjaman resmi. Harap segera melakukan pengembalian atau perpanjangan ke meja sirkulasi petugas perpustakaan.
            </span>
        </div>
    </div>
</div>
@endif

<div class="row g-4">
    {{-- Blok Kiri: Daftar Peminjaman Aktif Berjalan --}}
    <div class="col-lg-7">
        <div class="card p-4 h-100 shadow-sm" style="border-radius: 16px;">
            <div class="d-flex justify-content-between align-items-center mb-3.5 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-book-half text-primary fs-5"></i>
                    <h6 class="fw-bold text-dark mb-0" style="letter-spacing: -0.2px;">Buku Sedang Dipinjam</h6>
                </div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill font-monospace px-2.5 py-1 fw-bold" style="font-size: 0.75rem;">
                    {{ $peminjamanAktif->count() }} Pustaka
                </span>
            </div>

            @forelse($peminjamanAktif as $p)
            <div class="mb-3 p-3 rounded-3" 
                 style="background: {{ $p->isTerlambat() ? '#fdf2f2' : '#f8fafc' }}; 
                        border: 1px solid {{ $p->isTerlambat() ? '#fca5a5' : '#e2e8f0' }};
                        transition: transform 0.2s ease;">
                
                <div class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-2.5">
                    <div>
                        <div class="fw-bold text-dark font-monospace" style="font-size: .82rem">
                            #CODEX-{{ $p->id_pinjam }}
                        </div>
                        <div class="text-secondary mt-0.5" style="font-size: 0.76rem;">
                            <i class="bi bi-clock-history me-1"></i>{{ $p->tanggal_pinjam->format('d/m/Y') }} s/d <span class="fw-semibold text-dark">{{ $p->tanggal_kembali->format('d/m/Y') }}</span>
                        </div>
                    </div>
                    @if($p->isTerlambat())
                        <span class="badge bg-danger text-white px-2 py-1 fw-bold" style="font-size: 0.68rem; border-radius: 5px;">
                            TERLAMBAT {{ $p->hariTerlambat() }} HARI
                        </span>
                    @else
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-bold" style="font-size: 0.68rem; border-radius: 5px;">
                            AKTIF
                        </span>
                    @endif
                </div>

                {{-- Baris Koleksi Item Buku di Dalam Satu Kode Transaksi --}}
                <div class="d-flex flex-column gap-2.5">
                    @foreach($p->detailPeminjaman as $d)
                    <div class="d-flex align-items-center gap-2.5">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" 
                             style="background: {{ $d->buku->jenis === 'literasi' ? '#eff6ff' : '#f0fdf4' }}; width: 36px; height: 36px; border: 1px solid {{ $d->buku->jenis === 'literasi' ? '#bfdbfe' : '#bbf7d0' }};">
                            <i class="bi bi-book-bookmark" style="color: {{ $d->buku->jenis === 'literasi' ? '#2563eb' : '#16a34a' }}; font-size: 0.9rem"></i>
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-dark fw-bold text-truncate" style="font-size: 0.85rem; max-width: 320px;">{{ $d->buku->judul ?? '-' }}</div>
                            <div class="text-muted text-truncate" style="font-size: 0.75rem;">Oleh: {{ $d->buku->pengarang ?? 'Penulis Anonim' }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @empty
            {{-- Keadaan Kosong (Empty State) --}}
            <div class="text-center py-5 my-2">
                <div class="bg-success-subtle text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 56px; height: 56px;">
                    <i class="bi bi-emoji-smile-fill fs-3"></i>
                </div>
                <p class="text-dark fw-bold small mb-1">Wah, Tas Bukumu Masih Kosong!</p>
                <p class="text-muted small mb-3">Kamu tidak memiliki tanggungan peminjaman buku yang sedang berjalan saat ini.</p>
                <a href="{{ route('siswa.portal.katalog') }}" class="btn btn-sm btn-primary px-3 py-2 fw-semibold" style="border-radius: 8px;">
                    <i class="bi bi-search me-1"></i> Mulai Jelajahi Katalog Buku
                </a>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Blok Kanan: Panel Aturan & Log Pintasan Riwayat Singkat --}}
    <div class="col-lg-5">
        {{-- Sub-Komponen I: Aturan Baku Sirkulasi --}}
        <div class="card p-4 mb-4 shadow-sm" style="border-radius: 16px;">
            <div class="d-flex align-items-center gap-2 mb-3.5 pb-2 border-bottom">
                <i class="bi bi-info-circle text-primary fs-5"></i>
                <h6 class="fw-bold text-dark mb-0" style="letter-spacing: -0.2px;">Regulasi Peminjaman</h6>
            </div>
            
            <div class="d-flex flex-column gap-3">
                <div class="d-flex align-items-start gap-2.5">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 fw-bold text-uppercase font-monospace" style="font-size: 0.65rem; min-width: 75px; text-align: center;">Literasi</span>
                    <div class="small text-secondary mt-0.5">Batas kuota maksimal pengambilan adalah <strong class="text-dark">3 eksemplar buku</strong> per sirkulasi.</div>
                </div>
                <div class="d-flex align-items-start gap-2.5">
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-bold text-uppercase font-monospace" style="font-size: 0.65rem; min-width: 75px; text-align: center;">Pelajaran</span>
                    <div class="small text-secondary mt-0.5">Buku paket penunjang belajar mengajar <strong class="text-dark">bebas dipinjam</strong> tanpa batasan kuota.</div>
                </div>
                <div class="d-flex align-items-start gap-2.5">
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1 fw-bold text-uppercase font-monospace" style="font-size: 0.65rem; min-width: 75px; text-align: center;">Durasi</span>
                    <div class="small text-secondary mt-0.5">Masa pinjam simpan mandiri berdurasi maksimal <strong class="text-dark">7 hari kalender</strong>.</div>
                </div>
                <div class="d-flex align-items-start gap-2.5">
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fw-bold text-uppercase font-monospace" style="font-size: 0.65rem; min-width: 75px; text-align: center;">Denda</span>
                    <div class="small text-secondary mt-0.5">Keterlambatan dikenakan denda akumulatif sebesar <strong class="text-danger fw-bold">Rp 1.000 / hari</strong> per buku.</div>
                </div>
            </div>
        </div>

        {{-- Sub-Komponen II: Log Pintasan Riwayat Terakhir --}}
        <div class="card p-4 shadow-sm" style="border-radius: 16px;">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-clock-history text-secondary fs-5"></i>
                    <h6 class="fw-bold text-dark mb-0" style="letter-spacing: -0.2px;">Riwayat Terakhir</h6>
                </div>
                <a href="{{ route('siswa.portal.riwayat') }}" class="btn btn-sm btn-link text-decoration-none fw-bold p-0 small" style="font-size: 0.8rem;">Lihat Semua</a>
            </div>
            
            <div class="d-flex flex-column gap-1">
                @forelse($riwayat->take(4) as $r)
                <div class="d-flex align-items-center gap-2.5 py-2.5 border-bottom last-border-none">
                    <div class="bg-indigo-subtle text-indigo rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="background: #e0e7ff; width: 36px; height: 36px; border: 1px solid #c7d2fe;">
                        <i class="bi bi-check2-circle text-indigo fs-5" style="color: #4338ca;"></i>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        @foreach($r->detailPeminjaman->take(1) as $d)
                            <div class="text-dark fw-bold text-truncate small mb-0.5">{{ Str::limit($d->buku->judul ?? '-', 32) }}</div>
                        @endforeach
                        <small class="text-muted d-block" style="font-size: 0.72rem;">Dikembalikan: {{ $r->pengembalian?->tanggal_kembali_real?->format('d/m/Y') ?? '-' }}</small>
                    </div>
                    @if($r->pengembalian?->denda > 0)
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle font-monospace fw-bold" style="font-size: 0.72rem;">
                            -Rp {{ number_format($r->pengembalian->denda, 0, ',', '.') }}
                        </span>
                    @endif
                </div>
                @empty
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-hdd-stack opacity-40 fs-3 d-block mb-1.5"></i>
                    <span class="small fw-medium d-block">Belum ada catatan arsip pengembalian</span>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection