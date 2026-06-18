@extends('layouts.siswa')
@section('title', 'Riwayat Peminjaman — SmartLib 7')

@section('content')
{{-- Header Halaman Riwayat --}}
<div class="card p-3 mb-4 shadow-sm" style="border-radius: 14px;">
    <div class="d-flex align-items-center gap-2.5">
        <div class="bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
            <i class="bi bi-clock-history fs-5"></i>
        </div>
        <div>
            <h5 class="fw-bold text-dark mb-0.5" style="letter-spacing: -0.3px;">Riwayat Aktivitas Peminjaman</h5>
            <p class="text-muted mb-0 small">Pantau log kronologis peminjaman koleksi pustaka dan status denda kamu</p>
        </div>
    </div>
</div>

{{-- Kontainer Tabel Utama Riwayat --}}
<div class="card p-3 shadow-sm" style="border-radius: 14px;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="text-center" style="width: 6%">No</th>
                    <th style="width: 42%">Koleksi Buku yang Dipinjam</th>
                    <th style="width: 14%">Tgl Pinjam</th>
                    <th style="width: 16%">Batas & Realisasi Kembali</th>
                    <th style="width: 12%">Status</th>
                    <th style="width: 10%">Denda</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $i => $p)
                <tr>
                    {{-- Penomoran Halaman --}}
                    <td class="text-center text-secondary font-monospace" style="font-size: .85rem;">
                        {{ $peminjaman->firstItem() + $i }}
                    </td>
                    
                    {{-- Daftar Buku dalam Transaksi --}}
                    <td>
                        <div class="d-flex flex-column gap-1.5 py-1">
                            @foreach($p->detailPeminjaman as $d)
                            <div class="d-flex align-items-center gap-2 text-dark fw-medium" style="font-size: .85rem;">
                                <i class="bi bi-book text-muted opacity-60" style="font-size: 0.8rem;"></i>
                                <span>{{ $d->buku->judul ?? '-' }}</span>
                            </div>
                            @endforeach
                        </div>
                    </td>
                    
                    {{-- Tanggal Pinjam --}}
                    <td style="font-size:.85rem; color: #475569;" class="fw-medium">
                        {{ $p->tanggal_pinjam->format('d/m/Y') }}
                    </td>
                    
                    {{-- Analisis Komparasi Tanggal Kembali --}}
                    <td style="font-size:.85rem;">
                        <span class="text-dark fw-medium">{{ $p->tanggal_kembali->format('d/m/Y') }}</span>
                        @if($p->pengembalian)
                            <div class="mt-0.5 d-inline-flex align-items-center gap-1 text-muted" style="font-size: 0.75rem;">
                                <i class="bi bi-arrow-return-right text-success opacity-75"></i>
                                <span>Aktual: <span class="font-monospace fw-semibold">{{ $p->pengembalian->tanggal_kembali_real->format('d/m/Y') }}</span></span>
                            </div>
                        @endif
                    </td>
                    
                    {{-- Lencana Status Dinamis --}}
                    <td>
                        @if($p->status === 'dipinjam')
                            @if($p->isTerlambat())
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1.5 fw-extrabold text-uppercase" style="font-size: 0.68rem; border-radius: 6px;">
                                    Terlambat
                                </span>
                            @else
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1.5 fw-extrabold text-uppercase" style="font-size: 0.68rem; border-radius: 6px;">
                                    Dipinjam
                                </span>
                            @endif
                        @else
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1.5 fw-extrabold text-uppercase" style="font-size: 0.68rem; border-radius: 6px;">
                                Selesai
                            </span>
                        @endif
                    </td>
                    
                    {{-- Nominal Denda Sirkulasi --}}
                    <td style="font-size:.85rem;">
                        @if($p->pengembalian && $p->pengembalian->denda > 0)
                            <span class="text-danger fw-extrabold font-monospace">
                                Rp {{ number_format($p->pengembalian->denda, 0, ',', '.') }}
                            </span>
                        @else
                            <span class="text-muted opacity-50 font-monospace ps-1">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                {{-- Tampilan Log Kosong --}}
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3 border border-dashed shadow-sm" style="width: 56px; height: 56px;">
                            <i class="bi bi-inbox fs-3 opacity-60"></i>
                        </div>
                        <p class="text-dark fw-bold small mb-1">Belum Ada Aktivitas Sirkulasi</p>
                        <span class="text-muted small">Kamu belum pernah melakukan transaksi peminjaman buku di perpustakaan ini.</span>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{-- Pagination Bar Elemen --}}
    @if($peminjaman->hasPages())
    <div class="d-flex justify-content-center border-top pt-3 mt-3">
        {{ $peminjaman->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection