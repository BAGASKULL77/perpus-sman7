@extends('layouts.app')
@section('title', 'Data Pengembalian')
@section('page_title', 'Transaksi Pengembalian')

@section('content')
{{-- Card Filter Pencarian & Pintasan Proses Sirkulasi --}}
<div class="card p-3 mb-4 shadow-sm" style="border-radius: 14px;">
    <div class="row g-3 align-items-center">
        <div class="col-md-7">
            <form action="{{ route('pengembalian.index') }}" method="GET" class="d-flex gap-2 m-0">
                <div class="input-group input-group-sm flex-grow-1" style="max-width: 320px; min-width: 200px;">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-1" placeholder="Cari arsip nama siswa..." value="{{ request('search') }}">
                </div>
                <div class="d-flex gap-1.5">
                    <button type="submit" class="btn btn-primary btn-sm px-3 fw-semibold">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('pengembalian.index') }}" class="btn btn-outline-secondary btn-sm px-2.5 d-inline-flex align-items-center">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
        <div class="col-md-5 text-md-end">
            <a href="{{ route('pengembalian.create') }}" class="btn btn-success btn-sm px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1.5" style="border-radius: 8px;">
                <i class="bi bi-arrow-down-left-circle-fill fs-6"></i> Proses Pengembalian Baru
            </a>
        </div>
    </div>
</div>

{{-- Card Tabel Utama Log Riwayat --}}
<div class="card p-3 shadow-sm" style="border-radius: 14px;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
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
                    <td class="text-center text-secondary font-monospace" style="font-size: .85rem;">
                        {{ $pengembalian->firstItem() + $i }}
                    </td>
                    <td>
                        <div class="fw-bold" style="font-size: .88rem; color: #1e293b;">
                            {{ $k->peminjaman->siswa->nama ?? 'Siswa Terhapus' }}
                        </div>
                        <small class="text-muted d-inline-flex align-items-center gap-1" style="font-size: .75rem;">
                            <i class="bi bi-building-fill opacity-50"></i> Kelas {{ $k->peminjaman->siswa->kelas ?? '-' }}
                        </small>
                    </td>
                    <td style="font-size: .85rem; color: #475569;" class="fw-medium">
                        {{ $k->tanggal_kembali_real->format('d/m/Y') }}
                    </td>
                    <td>
                        @if($k->hari_terlambat > 0)
                            <span class="badge-terlambat">
                                <i class="bi bi-clock-history me-1"></i>{{ $k->hari_terlambat }} Hari
                            </span>
                        @else
                            <span class="d-inline-flex align-items-center gap-1 text-success fw-bold px-2.5 py-1 rounded-pill" style="background: #f0fdf4; font-size: .72rem;">
                                <span class="bg-success rounded-circle" style="width: 5px; height: 5px;"></span> Tepat Waktu
                            </span>
                        @endif
                    </td>
                    <td>
                        @php 
                            $kLabel = ['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat', 'hilang' => 'Hilang'];
                            // Modifikasi: Menggunakan warning (kuning) dan danger (merah) yang didukung penuh oleh Bootstrap
                            $kColor = ['baik' => 'success-subtle text-success border border-success-subtle', 'rusak_ringan' => 'warning-subtle text-warning-emphasis border border-warning-subtle', 'rusak_berat' => 'danger-subtle text-danger border border-danger-subtle', 'hilang' => 'danger border border-danger'];
                        @endphp
                        <span class="badge px-2 py-1.5 fw-bold text-uppercase opacity-90 {{ $kColor[$k->kondisi_buku] ?? 'bg-secondary' }}" style="font-size: 0.7rem; border-radius: 6px;">
                            {{ $kLabel[$k->kondisi_buku] ?? '-' }}
                        </span>
                    </td>
                    <td>
                        @if($k->denda > 0)
                            <div class="d-inline-flex align-items-center gap-1 text-danger fw-bold" style="font-size: .88rem;">
                                <i class="bi bi-cash-coin"></i> Rp {{ number_format($k->denda, 0, ',', '.') }}
                            </div>
                        @else
                            <span class="text-muted small italic" style="font-style: italic;">— Bebas Denda</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-journal-check fs-2 d-block text-muted opacity-40 mb-2"></i>
                        <span class="small fw-medium">Arsip log riwayat pengembalian buku kosong</span>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{-- Pagination Bar --}}
    @if($pengembalian->hasPages())
    <div class="d-flex justify-content-center border-top pt-3 mt-3">
        {{ $pengembalian->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection