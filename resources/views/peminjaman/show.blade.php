@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('page_title', 'Detail Transaksi Peminjaman')

@section('content')

{{-- Tombol Kembali --}}
<div class="mb-3">
    <a href="{{ route('peminjaman.index') }}" class="btn btn-light border btn-sm px-3 d-inline-flex align-items-center gap-1">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
    </a>
</div>

<div class="row g-4">
    {{-- Kolom Kiri: Info Siswa & Status --}}
    <div class="col-lg-4">
        <div class="card p-4 shadow-sm" style="border-radius: 16px;">
            <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                <div class="bg-indigo-subtle text-indigo rounded-3 d-flex align-items-center justify-content-center" style="width:48px;height:48px;flex-shrink:0;">
                    <i class="bi bi-person-fill fs-4" style="color:#4338ca;"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0">{{ $peminjaman->siswa->nama ?? 'Siswa Terhapus' }}</h5>
                    <small class="text-muted">Kelas {{ $peminjaman->siswa->kelas ?? '-' }}</small>
                </div>
            </div>

            <div class="mb-2 d-flex justify-content-between">
                <span class="text-muted small">Tanggal Pinjam</span>
                <span class="fw-semibold small">{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</span>
            </div>
            <div class="mb-2 d-flex justify-content-between">
                <span class="text-muted small">Tanggal Kembali</span>
                <span class="fw-semibold small {{ $peminjaman->status === 'dipinjam' && $peminjaman->isTerlambat() ? 'text-danger' : '' }}">
                    {{ $peminjaman->tanggal_kembali->format('d/m/Y') }}
                </span>
            </div>
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <span class="text-muted small">Status</span>
                @if($peminjaman->status === 'dipinjam')
                    @if($peminjaman->isTerlambat())
                        <span class="badge-terlambat">Terlambat {{ $peminjaman->hariTerlambat() }} Hari</span>
                    @else
                        <span class="badge-aktif">Dipinjam</span>
                    @endif
                @else
                    <span class="badge-kembali">Kembali</span>
                @endif
            </div>

            @if($peminjaman->status === 'dipinjam')
                <a href="{{ route('pengembalian.create') }}" class="btn btn-primary w-100 fw-semibold d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-box-arrow-in-left"></i> Proses Pengembalian
                </a>
            @endif
        </div>
    </div>

    {{-- Kolom Kanan: Daftar Buku & Info Pengembalian --}}
    <div class="col-lg-8">
        <div class="card p-4 shadow-sm mb-4" style="border-radius: 16px;">
            <h6 class="fw-bold mb-3" style="letter-spacing:-0.2px;">
                <i class="bi bi-journal-bookmark-fill me-2 text-secondary"></i>Buku yang Dipinjam
            </h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width:5%">No</th>
                            <th>Judul Buku</th>
                            <th style="width:15%">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjaman->detailPeminjaman as $i => $d)
                        <tr>
                            <td class="text-secondary font-monospace" style="font-size:.85rem;">{{ $i + 1 }}</td>
                            <td class="fw-semibold" style="font-size:.88rem;">{{ $d->buku->judul ?? 'Buku Terhapus' }}</td>
                            <td>{{ $d->jumlah }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">Tidak ada data buku.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($peminjaman->pengembalian)
        <div class="card p-4 shadow-sm" style="border-radius: 16px;">
            <h6 class="fw-bold mb-3" style="letter-spacing:-0.2px;">
                <i class="bi bi-check2-circle me-2 text-success"></i>Informasi Pengembalian
            </h6>
            <div class="mb-2 d-flex justify-content-between">
                <span class="text-muted small">Tanggal Kembali Aktual</span>
                <span class="fw-semibold small">{{ $peminjaman->pengembalian->tanggal_kembali_real->format('d/m/Y') }}</span>
            </div>
            <div class="mb-2 d-flex justify-content-between">
                <span class="text-muted small">Hari Terlambat</span>
                <span class="fw-semibold small">{{ $peminjaman->pengembalian->hari_terlambat }} hari</span>
            </div>
            <div class="mb-2 d-flex justify-content-between">
                <span class="text-muted small">Kondisi Buku</span>
                <span class="fw-semibold small">{{ ucwords(str_replace('_',' ', $peminjaman->pengembalian->kondisi_buku)) }}</span>
            </div>
            <div class="mb-2 d-flex justify-content-between">
                <span class="text-muted small">Denda</span>
                <span class="fw-bold text-danger small">Rp {{ number_format($peminjaman->pengembalian->denda, 0, ',', '.') }}</span>
            </div>
            @if($peminjaman->pengembalian->keterangan)
            <div class="mt-2 pt-2 border-top">
                <span class="text-muted small d-block mb-1">Keterangan</span>
                <span class="small">{{ $peminjaman->pengembalian->keterangan }}</span>
            </div>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection