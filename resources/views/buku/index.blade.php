@extends('layouts.app')
@section('title', 'Data Buku')
@section('page_title', 'Data Master Buku')

@section('content')
{{-- Filter & Aksi Section --}}
<div class="card border-0 shadow-sm p-4 rounded-4 mb-4">
    <div class="row g-3 align-items-center">
        <div class="col-xl-9 col-lg-8">
            <form action="{{ route('buku.index') }}" method="GET" class="row g-2">
                {{-- Search Bar dengan Ikon Dalam Input --}}
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text border-0 bg-light text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-0 bg-light rounded-end-3" placeholder="Cari judul atau pengarang..." value="{{ request('search') }}">
                    </div>
                </div>
                {{-- Dropdown Kategori --}}
                <div class="col-md-3 col-6">
                    <select name="kategori" class="form-select border-0 bg-light rounded-3">
                        <option value="">Semua Kategori</option>
                        @foreach(['pelajaran','fiksi','non-fiksi','referensi'] as $k)
                            <option value="{{ $k }}" {{ request('kategori')===$k?'selected':'' }}>{{ ucfirst($k) }}</option>
                        @endforeach
                    </select>
                </div>
                {{-- Dropdown Jenis --}}
                <div class="col-md-3 col-6">
                    <select name="jenis" class="form-select border-0 bg-light rounded-3">
                        <option value="">Semua Jenis</option>
                        <option value="literasi" {{ request('jenis')==='literasi'?'selected':'' }}>Literasi</option>
                        <option value="pelajaran" {{ request('jenis')==='pelajaran'?'selected':'' }}>Pelajaran</option>
                    </select>
                </div>
                {{-- Tombol Trigger Form --}}
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-dark w-100 rounded-3 px-3">Filter</button>
                    @if(request()->anyFilled(['search','kategori','jenis']))
                        <a href="{{ route('buku.index') }}" class="btn btn-light rounded-3 text-danger" title="Reset Filter">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
        {{-- Tombol Tambah Buku Utama --}}
        <div class="col-xl-3 col-lg-4 text-end">
            <a href="{{ route('buku.create') }}" class="btn btn-primary w-100 w-md-auto py-2 px-4 rounded-3 shadow-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Buku Baru
            </a>
        </div>
    </div>
</div>

{{-- Tabel Data Master --}}
<div class="card border-0 shadow-sm p-4 rounded-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0" style="border-collapse: separate; border-spacing: 0 8px;">
            <thead>
                <tr class="text-uppercase text-muted fs-7" style="border-bottom: 2px solid #f1f5f9;">
                    <th class="ps-3" style="width: 5%">No</th>
                    <th style="width: 35%">Informasi Buku</th>
                    <th style="width: 20%">Pengarang</th>
                    <th style="width: 15%">Kategori</th>
                    <th style="width: 10%">Jenis</th>
                    <th class="text-center" style="width: 5%">Stok</th>
                    <th class="text-center ps-4" style="width: 10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($buku as $i => $b)
                <tr class="shadow-sm rounded-3" style="background-color: #ffffff; transition: transform 0.2s; border-bottom: 1px solid #f1f5f9;">
                    <td class="ps-3 fw-bold text-muted">{{ $buku->firstItem() + $i }}</td>
                    <td>
                        <div class="fw-bold text-dark fs-6 mb-0">{{ $b->judul }}</div>
                        @if($b->isbn)
                            <span class="badge bg-light text-secondary border rounded-pill mt-1" style="font-size: 0.7rem; font-weight: 500;">
                                <i class="bi bi-upc me-1"></i>{{ $b->isbn }}
                            </span>
                        @endif
                    </td>
                    <td class="text-secondary fw-semibold fs-7">{{ $b->pengarang ?? '-' }}</td>
                    <td>
                        @php 
                            $kColors = [
                                'pelajaran' => 'background: #f1f5f9; color: #475569;',
                                'fiksi' => 'background: #e0f2fe; color: #0369a1;',
                                'non-fiksi' => 'background: #fef3c7; color: #b45309;',
                                'referensi' => 'background: #f3e8ff; color: #6b21a8;'
                            ] 
                        @endphp
                        <span class="badge rounded-3 py-2 px-3 fs-7" style="{{ $kColors[$b->kategori] ?? 'background: #f1f5f9; color: #475569;' }}">
                            {{ ucfirst($b->kategori) }}
                        </span>
                    </td>
                    <td>
                        @if($b->jenis === 'literasi')
                            <span class="d-inline-flex align-items-center gap-1" style="background:#eff6ff; color:#1d4ed8; font-size:.75rem; padding:5px 12px; border-radius:12px; font-weight:600">
                                <span style="width: 6px; height: 6px; background: #1d4ed8; border-radius: 50%;"></span> Literasi
                            </span>
                        @else
                            <span class="d-inline-flex align-items-center gap-1" style="background:#f0fdf4; color:#15803d; font-size:.75rem; padding:5px 12px; border-radius:12px; font-weight:600">
                                <span style="width: 6px; height: 6px; background: #15803d; border-radius: 50%;"></span> Pelajaran
                            </span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($b->stok > 0)
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px; font-weight: 700;">
                                {{ $b->stok }}
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-3 py-1 px-2">Habis</span>
                        @endif
                    </td>
                    <td class="text-end pe-3">
                        <div class="d-inline-flex gap-1">
                            {{-- Edit --}}
                            <a href="{{ route('buku.edit', $b) }}" class="btn btn-light text-warning border btn-sm p-2 rounded-3" title="Edit Buku">
                                <i class="bi bi-pencil-fill px-1"></i>
                            </a>
                            {{-- Hapus --}}
                            <form action="{{ route('buku.destroy', $b) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')" class="m-0">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-light text-danger border btn-sm p-2 rounded-3" title="Hapus Buku">
                                    <i class="bi bi-trash3-fill px-1"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <div class="py-4">
                            <i class="bi bi-folder-x text-muted opacity-50 mb-3" style="font-size: 3.5rem; display: block;"></i>
                            <span class="fw-semibold text-secondary fs-5">Data Tidak Ditemukan</span>
                            <p class="small text-muted mt-1">Coba sesuaikan kata kunci pencarian atau filter kategori Anda.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{-- Pagination Wrapper --}}
    @if($buku->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
        <div class="text-muted small">
            Menampilkan {{ $buku->firstItem() }} sampai {{ $buku->lastItem() }} dari {{ $buku->total() }} buku
        </div>
        <div>
            {{ $buku->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>
@endsection