@extends('layouts.app')
@section('title', 'Dashboard — SmartLib 7')
@section('page_title', 'Dashboard Admin')

@section('styles')
<style>
    /* ── Stat Cards ── */
    .stat-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 20px;          /* <-- padding dalam card agar tidak mepet tepi */
        background: #ffffff;
        box-shadow: 0 1px 6px rgba(15,23,42,.06);
        transition: box-shadow .2s ease, transform .2s ease;
        height: 100%;
    }
    .stat-card:hover {
        box-shadow: 0 6px 20px rgba(15,23,42,.10);
        transform: translateY(-2px);
    }
    .stat-card .stat-label {
        font-size: .68rem;
        text-transform: uppercase;
        letter-spacing: .6px;
        color: #94a3b8;
        font-weight: 600;
        margin-bottom: 6px;
    }
    .stat-card .stat-value {
        font-size: 1.65rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 0;
    }
    .stat-icon {
        width: 40px; height: 40px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
</style>
@endsection

@section('content')
{{-- Stat Cards --}}
<div class="row g-3 mb-4">

    <div class="col-xl-2 col-md-4 col-6">
        <div class="card stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.5px">Total Judul</p>
                    <h2 class="fw-bold mb-0">{{ $stats['total_judul'] }}</h2>
                </div>
                <div class="stat-icon" style="background:#eff6ff">
                    <i class="bi bi-journal-text text-primary"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-md-4 col-6">
        <div class="card stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.5px">Stok Buku</p>
                    <h2 class="fw-bold mb-0">{{ $stats['total_buku'] }}</h2>
                </div>
                <div class="stat-icon" style="background:#f0fdf4">
                    <i class="bi bi-book text-success"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-md-4 col-6">
        <div class="card stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.5px">Total Siswa</p>
                    <h2 class="fw-bold mb-0">{{ $stats['total_siswa'] }}</h2>
                </div>
                <div class="stat-icon" style="background:#f5f3ff">
                    <i class="bi bi-people" style="color:#7c3aed"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-md-4 col-6">
        <div class="card stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.5px">Dipinjam</p>
                    <h2 class="fw-bold mb-0">{{ $stats['pinjam_aktif'] }}</h2>
                </div>
                <div class="stat-icon" style="background:#fffbeb">
                    <i class="bi bi-arrow-up-right-circle text-warning"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-md-4 col-6">
        <div class="card stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                   <p class="text-muted mb-1" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.5px">Terlambat</p>
                    <h2 class="fw-bold mb-0">{{ $stats['terlambat'] }}</h2>
                </div>
                <div class="stat-icon" style="background:#fef2f2">
                    <i class="bi bi-clock-history text-danger"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-md-4 col-6">
        <div class="card stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.5px">Kembali Hari Ini</p>
                    <h2 class="fw-bold mb-0">{{ $stats['dikembalikan_hari_ini'] }}</h2>
                </div>
                <div class="stat-icon" style="background:#f0fdf4">
                    <i class="bi bi-check-circle text-success"></i>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="row g-3">
    {{-- Peminjaman Terbaru --}}
    <div class="col-lg-7">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Peminjaman Terbaru</h6>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-outline-primary" style="font-size:.78rem">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Siswa</th>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pinjam_terbaru as $p)
                        <tr>
                            <td>
                                <div class="fw-semibold" style="font-size:.84rem">{{ $p->siswa->nama ?? '-' }}</div>
                                <small class="text-muted">{{ $p->siswa->kelas ?? '' }}</small>
                            </td>
                            <td style="font-size:.81rem">
                                @foreach($p->detailPeminjaman->take(2) as $d)
                                    <div>{{ Str::limit($d->buku->judul ?? '-', 26) }}</div>
                                @endforeach
                                @if($p->detailPeminjaman->count() > 2)
                                    <small class="text-muted">+{{ $p->detailPeminjaman->count()-2 }} lainnya</small>
                                @endif
                            </td>
                            <td style="font-size:.81rem">{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                            <td>
                                @if($p->status === 'dipinjam')
                                    @if($p->isTerlambat())
                                        <span class="badge-terlambat">Terlambat</span>
                                    @else
                                        <span class="badge-aktif">Aktif</span>
                                    @endif
                                @else
                                    <span class="badge-kembali">Kembali</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        {{-- Akan Jatuh Tempo --}}
        <div class="card p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-exclamation-triangle text-warning me-2"></i>Jatuh Tempo 3 Hari</h6>
                <span class="badge bg-warning text-dark">{{ $akan_terlambat->count() }}</span>
            </div>
            @forelse($akan_terlambat as $p)
            <div class="d-flex align-items-center gap-2 p-2 mb-2 rounded-3"
                 style="background:#fffbeb;border:1px solid #fef08a">
                <div style="background:#f59e0b;width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="bi bi-person-fill text-white" style="font-size:.85rem"></i>
                </div>
                <div class="flex-grow-1 overflow-hidden">
                    <div class="fw-semibold" style="font-size:.82rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $p->siswa->nama ?? '-' }}</div>
                    <small class="text-muted">Deadline: {{ $p->tanggal_kembali->format('d/m/Y') }}</small>
                </div>
            </div>
            @empty
            <div class="text-center text-muted py-3">
                <i class="bi bi-check-circle-fill text-success fs-3 d-block mb-2"></i>
                <small>Tidak ada yang akan terlambat</small>
            </div>
            @endforelse
        </div>

        {{-- Aksi Cepat --}}
        <div class="card p-3">
            <h6 class="fw-bold mb-3"><i class="bi bi-lightning-charge text-warning me-2"></i>Aksi Cepat</h6>
            <div class="d-grid gap-2">
                <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-2"></i>Catat Peminjaman Baru
                </a>
                <a href="{{ route('pengembalian.create') }}" class="btn btn-success btn-sm">
                    <i class="bi bi-arrow-down-left-circle me-2"></i>Proses Pengembalian
                </a>
                <a href="{{ route('buku.create') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-journal-plus me-2"></i>Tambah Buku Baru
                </a>
                <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i>Lihat Laporan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection