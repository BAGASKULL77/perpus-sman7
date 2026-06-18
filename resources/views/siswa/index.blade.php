@extends('layouts.app')
@section('title', 'Data Siswa')
@section('page_title', 'Data Master Siswa')

@section('content')
{{-- Card Filter Pencarian & Aksi Utama --}}
<div class="card p-3 mb-4 shadow-sm" style="border-radius: 14px;">
    <div class="row g-3 align-items-center">
        <div class="col-md-8">
            <form action="{{ route('siswa.index') }}" method="GET" class="d-flex gap-2 flex-wrap m-0">
                <div class="input-group input-group-sm flex-grow-1" style="max-width: 280px; min-width: 180px;">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-1" placeholder="Cari nama siswa..." value="{{ request('search') }}">
                </div>
                
                <div class="input-group input-group-sm" style="max-width: 180px;">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-building text-muted"></i></span>
                    <select name="kelas" class="form-select border-start-0 ps-1">
                        <option value="">Semua Kelas</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k }}" {{ request('kelas') === $k ? 'selected' : '' }}>{{ $k }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex gap-1.5">
                    <button type="submit" class="btn btn-primary btn-sm px-3 fw-semibold">Filter</button>
                    @if(request()->anyFilled(['search','kelas']))
                        <a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary btn-sm px-2.5 d-inline-flex align-items-center">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('siswa.create') }}" class="btn btn-primary btn-sm px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1.5" style="border-radius: 8px;">
                <i class="bi bi-person-plus-fill"></i> Tambah Siswa Baru
            </a>
        </div>
    </div>
</div>

{{-- Card Tabel Utama Data Master --}}
<div class="card p-3 shadow-sm" style="border-radius: 14px;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%">No</th>
                    <th style="width: 25%">Nama Lengkap</th>
                    <th style="width: 12%">Kelas</th>
                    <th style="width: 18%">No. HP / WhatsApp</th>
                    <th style="width: 18%">Username</th>
                    <th style="width: 14%">Peminjaman Aktif</th>
                    <th class="text-center" style="width: 8%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($siswa as $i => $s)
                <tr>
                    <td class="text-center text-secondary font-monospace" style="font-size: .85rem;">
                        {{ $siswa->firstItem() + $i }}
                    </td>
                    <td>
                        <div class="fw-bold" style="font-size: .88rem; color: #1e293b;">{{ $s->nama }}</div>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border px-2.5 py-1.5 fw-semibold" style="font-size: 0.72rem; border-radius: 6px;">
                            <i class="bi bi-door-closed me-1 text-muted"></i>{{ $s->kelas }}
                        </span>
                    </td>
                    <td style="font-size: .85rem; color: #475569;">
                        @if($s->no_hp)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $s->no_hp) }}" target="_blank" class="text-decoration-none text-reset hover-whatsapp">
                                <i class="bi bi-whatsapp text-success me-1"></i>{{ $s->no_hp }}
                            </a>
                        @else
                            <span class="text-muted opacity-50">—</span>
                        @endif
                    </td>
                    <td>
                        @if($s->user->username ?? false)
                            <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle px-2 py-1 font-monospace" style="font-size: .75rem; letter-spacing: -0.3px;">
                                @ {{ $s->user->username }}
                            </span>
                        @else
                            <span class="text-muted opacity-50">—</span>
                        @endif
                    </td>
                    <td>
                        @php $aktif = $s->peminjamanAktif()->count() @endphp
                        @if($aktif > 0)
                            <span class="badge-aktif d-inline-flex align-items-center gap-1">
                                <span class="bg-primary rounded-circle" style="width: 5px; height: 5px;"></span> {{ $aktif }} Buku
                            </span>
                        @else
                            <span class="text-muted font-monospace ps-2" style="font-size:.85rem">—</span>
                        @endif
                    </td>
                    <td class="text-center">
                        {{-- Dropdown Menu Aksi Lebih Bersih & Mencegah Layout Pecah --}}
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm border" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="padding: 2px 8px; border-radius: 6px;">
                                <i class="bi bi-three-dots-vertical text-secondary"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="border-radius: 8px; font-size: 0.85rem;">
                                <li>
                                    <a class="dropdown-menu-item d-flex align-items-center gap-2 px-3 py-1.5 text-secondary text-decoration-none" href="{{ route('siswa.show', $s) }}">
                                        <i class="bi bi-eye text-info"></i> Lihat Detail
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-menu-item d-flex align-items-center gap-2 px-3 py-1.5 text-secondary text-decoration-none" href="{{ route('siswa.edit', $s) }}">
                                        <i class="bi bi-pencil-square text-warning"></i> Ubah Data
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <form action="{{ route('siswa.destroy', $s) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="dropdown-item d-flex align-items-center gap-2 px-3 py-1.5 text-danger bg-transparent border-0">
                                            <i class="bi bi-trash"></i> Hapus Siswa
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-people fs-2 d-block text-muted opacity-40 mb-2"></i>
                        <span class="small fw-medium">Tidak ada rekaman data master siswa yang ditemukan</span>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{-- Pagination Bar --}}
    @if($siswa->hasPages())
    <div class="d-flex justify-content-center border-top pt-3 mt-3">
        {{ $siswa->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection