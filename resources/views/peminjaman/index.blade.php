@extends('layouts.app')
@section('title', 'Data Peminjaman')
@section('page_title', 'Transaksi Peminjaman')

@section('content')
{{-- Card Filter Pencarian & Aksi Utama --}}
<div class="card p-3 mb-4 shadow-sm" style="border-radius: 14px;">
    <div class="row g-3 align-items-center">
        <div class="col-md-8">
            <form action="{{ route('peminjaman.index') }}" method="GET" class="d-flex gap-2 flex-wrap m-0">
                <div class="input-group input-group-sm flex-grow-1" style="max-width: 280px; min-width: 180px;">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-1" placeholder="Cari nama siswa..." value="{{ request('search') }}">
                </div>
                
                <div class="input-group input-group-sm" style="max-width: 180px;">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-filter-square text-muted"></i></span>
                    <select name="status" class="form-select border-start-0 ps-1">
                        <option value="">Semua Status</option>
                        <option value="dipinjam" {{ request('status') === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="dikembalikan" {{ request('status') === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    </select>
                </div>

                <div class="d-flex gap-1.5">
                    <button type="submit" class="btn btn-primary btn-sm px-3 fw-semibold d-inline-flex align-items-center gap-1">
                        Filter
                    </button>
                    @if(request()->anyFilled(['search','status']))
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary btn-sm px-2.5 d-inline-flex align-items-center">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1.5" style="border-radius: 8px;">
                <i class="bi bi-plus-circle-fill"></i> Catat Peminjaman
            </a>
        </div>
    </div>
</div>

{{-- Card Tabel Utama --}}
<div class="card p-3 shadow-sm" style="border-radius: 14px;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%">No</th>
                    <th style="width: 25%">Siswa / Anggota</th>
                    <th style="width: 30%">Buku Dipinjam</th>
                    <th style="width: 13%">Tanggal Pinjam</th>
                    <th style="width: 13%">Tanggal Kembali</th>
                    <th style="width: 10%">Status</th>
                    <th class="text-center" style="width: 4%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $i => $p)
                <tr>
                    <td class="text-center text-secondary font-monospace" style="font-size: .85rem;">
                        {{ $peminjaman->firstItem() + $i }}
                    </td>
                    <td>
                        <div class="fw-bold" style="font-size: .88rem; color: #1e293b;">{{ $p->siswa->nama ?? 'Siswa Terhapus' }}</div>
                        <small class="text-muted d-inline-flex align-items-center gap-1" style="font-size: .75rem;">
                            <i class="bi bi-building-fill opacity-50"></i> Kelas {{ $p->siswa->kelas ?? '-' }}
                        </small>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            @foreach($p->detailPeminjaman->take(2) as $d)
                                <div class="text-truncate" style="max-width: 360px; font-size: .84rem; color: #334155;" title="{{ $d->buku->judul ?? '-' }}">
                                    <i class="bi bi-book me-1.5 text-secondary opacity-50"></i>{{ Str::limit($d->buku->judul ?? '-', 42) }}
                                </div>
                            @endforeach
                            @if($p->detailPeminjaman->count() > 2)
                                <div class="ps-3.5">
                                    <span class="badge bg-light text-secondary border px-2 py-0.5" style="font-size: .7rem; font-weight: 600;">
                                        +{{ $p->detailPeminjaman->count() - 2 }} Buku Lainnya
                                    </span>
                                </div>
                            @endif
                        </div>
                    </td>
                    <td style="font-size: .85rem; color: #475569;" class="fw-medium">
                        {{ $p->tanggal_pinjam->format('d/m/Y') }}
                    </td>
                    <td style="font-size: .85rem;">
                        <div class="fw-medium {{ $p->status === 'dipinjam' && $p->isTerlambat() ? 'text-danger' : 'text-secondary' }}">
                            {{ $p->tanggal_kembali->format('d/m/Y') }}
                        </div>
                        @if($p->status === 'dipinjam' && $p->isTerlambat())
                            <span class="text-danger fw-bold d-block" style="font-size: .72rem; margin-top: 1px;">
                                <i class="bi bi-clock-history me-1"></i>{{ $p->hariTerlambat() }} Hari Telat
                            </span>
                        @endif
                    </td>
                    <td>
                        @if($p->status === 'dipinjam')
                            @if($p->isTerlambat())
                                <span class="badge-terlambat">Terlambat</span>
                            @else
                                <span class="badge-aktif">Dipinjam</span>
                            @endif
                        @else
                            <span class="badge-kembali">Kembali</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('peminjaman.show', $p) }}" class="btn btn-sm btn-light border p-1 px-2.5 rounded-3 d-inline-flex align-items-center" title="Buka Lembar Detail">
                            <i class="bi bi-eye-fill text-secondary me-1" style="font-size: 0.85rem;"></i>
                            <span style="font-size: 0.8rem;" class="fw-semibold text-secondary">Detail</span>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-folder-x fs-2 d-block text-muted opacity-40 mb-2"></i>
                        <span class="small fw-medium">Tidak ada rekaman transaksi peminjaman yang cocok</span>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{-- Pagination Bar --}}
    @if($peminjaman->hasPages())
    <div class="d-flex justify-content-center border-top pt-3 mt-3">
        {{ $peminjaman->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection