@extends('layouts.app')
@section('title', 'Data Siswa')
@section('page_title', 'Data Master Siswa')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap');

    /* ── Tema Utama: Premium Cream & High Contrast ── */
    .smartlib-container {
        font-family: 'Plus Jakarta Sans', sans-serif !important;
        background-color: #f7f4ed !important; /* Latar luar krem lembut */
        color: #1e293b;
    }

    .font-heading {
        font-family: 'Space Grotesk', sans-serif !important;
        color: #0f172a !important; /* Hitam pekat tebal agar teks terbaca jelas */
    }

    /* ── Bento Card dengan Background Ivory Cerah ── */
    .bento-card {
        background: #fdfbf7 !important; /* Warna gading/ivory sesuai referensi */
        border: 1px solid #e4e0d5 !important;
        border-radius: 16px !important;
        padding: 24px;
        box-shadow: 0 4px 12px rgba(27, 25, 20, 0.03) !important;
        transition: all 0.3s ease;
    }

    /* Input & Select Custom */
    .form-bento-input {
        background-color: #f4f1ea !important;
        border: 1px solid #e4e0d5 !important;
        color: #0f172a !important;
        font-weight: 500;
        border-radius: 10px !important;
        padding: 8px 12px;
    }
    .form-bento-input:focus {
        border-color: #14b8a6 !important;
        box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.15) !important;
    }
    .input-group-bento-text {
        background-color: #f4f1ea !important;
        border: 1px solid #e4e0d5 !important;
        border-right: none !important;
        color: #64748b;
        border-radius: 10px 0 0 10px !important;
    }

    /* Tombol Taktis */
    .btn-bento {
        font-family: 'Space Grotesk', sans-serif !important;
        font-weight: 700;
        border-radius: 10px !important;
        padding: 8px 16px;
        transition: all 0.2s ease;
    }
    .btn-teal {
        background-color: #14b8a6 !important;
        color: #ffffff !important;
        border: none;
    }
    .btn-teal:hover { background-color: #0d9488 !important; }

    /* Desain Baris Tabel */
    .table-bento-row {
        background-color: #ffffff !important;
        border: 1px solid #e4e0d5 !important;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .table-bento-row:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.03) !important;
    }

    /* Badge & Link Khusus */
    .hover-whatsapp {
        color: #15803d !important;
        font-weight: 600;
        transition: opacity 0.2s;
    }
    .hover-whatsapp:hover { opacity: 0.8; }

    .badge-bento-aktif {
        background: #eff6ff; 
        color: #1d4ed8; 
        font-size: 0.75rem; 
        padding: 5px 12px; 
        border-radius: 8px; 
        font-weight: 700;
    }
</style>
@endsection

@section('content')
<div class="smartlib-container rounded-4 p-1">

    {{-- Card Filter Pencarian & Aksi Utama (Bento Box Atas) --}}
    <div class="card bento-card mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-xl-9 col-lg-8">
                <form action="{{ route('siswa.index') }}" method="GET" class="d-flex gap-2 flex-wrap m-0">
                    {{-- Search Input --}}
                    <div class="input-group input-group-sm flex-grow-1" style="max-width: 280px; min-width: 180px;">
                        <span class="input-group-text input-group-bento-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control form-bento-input" style="border-left: none !important; border-radius: 0 10px 10px 0 !important;" placeholder="Cari nama siswa..." value="{{ request('search') }}">
                    </div>
                    
                    {{-- Dropdown Kelas --}}
                    <div class="input-group input-group-sm" style="max-width: 180px;">
                        <span class="input-group-text input-group-bento-text"><i class="bi bi-building"></i></span>
                        <select name="kelas" class="form-select form-bento-input" style="border-left: none !important; border-radius: 0 10px 10px 0 !important;">
                            <option value="">Semua Kelas</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k }}" {{ request('kelas') === $k ? 'selected' : '' }}>{{ $k }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Trigger Filter --}}
                    <div class="d-flex gap-1.5">
                        <button type="submit" class="btn btn-dark btn-bento btn-sm">Filter</button>
                        @if(request()->anyFilled(['search','kelas']))
                            <a href="{{ route('siswa.index') }}" class="btn btn-light border btn-bento btn-sm text-danger d-inline-flex align-items-center justify-content-center">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>
            
            {{-- Tombol Tambah Siswa Baru --}}
            <div class="col-xl-3 col-lg-4 text-md-end text-start">
                <a href="{{ route('siswa.create') }}" class="btn btn-teal btn-bento btn-sm w-100 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm py-2">
                    <i class="bi bi-person-plus-fill"></i> Tambah Siswa Baru
                </a>
            </div>
        </div>
    </div>

    {{-- Card Tabel Utama Data Master (Bento Box Utama) --}}
    <div class="card bento-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0" style="border-collapse: separate; border-spacing: 0 10px;">
                <thead>
                    <tr class="text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.5px;">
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
                    <tr class="table-bento-row">
                        {{-- Nomor --}}
                        <td class="text-center text-dark font-monospace fw-bold" style="font-size: .85rem; border-radius: 12px 0 0 12px; border-left: 1px solid #e4e0d5; border-top: 1px solid #e4e0d5; border-bottom: 1px solid #e4e0d5;">
                            {{ $siswa->firstItem() + $i }}
                        </td>
                        {{-- Nama --}}
                        <td style="border-top: 1px solid #e4e0d5; border-bottom: 1px solid #e4e0d5;">
                            <div class="fw-bold" style="font-size: .88rem; color: #0f172a !important;">{{ $s->nama }}</div>
                        </td>
                        {{-- Kelas --}}
                        <td style="border-top: 1px solid #e4e0d5; border-bottom: 1px solid #e4e0d5;">
                            <span class="badge bg-light text-dark border px-2.5 py-1.5 fw-bold" style="font-size: 0.72rem; border-radius: 6px;">
                                <i class="bi bi-door-closed me-1 text-muted"></i>{{ $s->kelas }}
                            </span>
                        </td>
                        {{-- WhatsApp --}}
                        <td style="font-size: .85rem; border-top: 1px solid #e4e0d5; border-bottom: 1px solid #e4e0d5;">
                            @if($s->no_hp)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $s->no_hp) }}" target="_blank" class="text-decoration-none hover-whatsapp">
                                    <i class="bi bi-whatsapp text-success me-1"></i>{{ $s->no_hp }}
                                </a>
                            @else
                                <span class="text-muted opacity-50">—</span>
                            @endif
                        </td>
                        {{-- Username --}}
                        <td style="border-top: 1px solid #e4e0d5; border-bottom: 1px solid #e4e0d5;">
                            @if($s->user->username ?? false)
                                <span class="badge bg-secondary-subtle text-dark border border-secondary-subtle px-2 py-1 font-monospace" style="font-size: .75rem; letter-spacing: -0.3px; font-weight: 600;">
                                    @ {{ $s->user->username }}
                                </span>
                            @else
                                <span class="text-muted opacity-50">—</span>
                            @endif
                        </td>
                        {{-- Peminjaman Aktif --}}
                        <td style="border-top: 1px solid #e4e0d5; border-bottom: 1px solid #e4e0d5;">
                            @php $aktif = $s->peminjamanAktif()->count() @endphp
                            @if($aktif > 0)
                                <span class="badge-bento-aktif d-inline-flex align-items-center gap-1.5">
                                    <span class="bg-primary rounded-circle" style="width: 6px; height: 6px;"></span> {{ $aktif }} Buku
                                </span>
                            @else
                                <span class="text-muted font-monospace ps-2" style="font-size:.85rem">—</span>
                            @endif
                        </td>
                        {{-- Dropdown Menu Aksi --}}
                        <td class="text-center" style="border-radius: 0 12px 12px 0; border-right: 1px solid #e4e0d5; border-top: 1px solid #e4e0d5; border-bottom: 1px solid #e4e0d5;">
                            <div class="dropdown">
                                <button class="btn btn-white hover:bg-light btn-sm border" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="padding: 4px 10px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                                    <i class="bi bi-three-dots-vertical text-dark"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="border-radius: 8px; font-size: 0.85rem; border: 1px solid #e4e0d5;">
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2 px-3 py-1.5 text-secondary" href="{{ route('siswa.show', $s) }}">
                                            <i class="bi bi-eye text-info"></i> Lihat Detail
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2 px-3 py-1.5 text-secondary" href="{{ route('siswa.edit', $s) }}">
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
                        <td colspan="7" class="text-center py-5" style="border: 1px solid #e4e0d5; border-radius: 12px;">
                            <div class="py-4">
                                <i class="bi bi-people text-muted opacity-50 mb-3" style="font-size: 3rem; display: block;"></i>
                                <span class="font-heading fw-bold fs-5 d-block">Data Tidak Ditemukan</span>
                                <p class="small text-muted mt-1 mb-0">Tidak ada rekaman data master siswa yang ditemukan.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination Bar --}}
        @if($siswa->hasPages())
        <div class="d-flex justify-content-center border-top border-light pt-3 mt-4">
            {{ $siswa->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection