@extends('layouts.app')
@section('title', 'Laporan — SmartLib 7')
@section('page_title', 'Laporan Perpustakaan')

@section('content')
{{-- Filter Periode & Ekspor Aksi --}}
<div class="card border-0 shadow-sm p-4 rounded-4 mb-4">
    <form action="{{ route('laporan.index') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-sm-auto">
            <label class="form-label small fw-bold text-muted mb-1.5">Bulan</label>
            <select name="bulan" class="form-select border-0 bg-light rounded-3" style="min-width: 160px;">
                @foreach(range(1,12) as $b)
                    <option value="{{ $b }}" {{ $bulan==$b ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($b)->isoFormat('MMMM') }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-auto">
            <label class="form-label small fw-bold text-muted mb-1.5">Tahun</label>
            <select name="tahun" class="form-select border-0 bg-light rounded-3" style="min-width: 110px;">
                @foreach(range(date('Y'), date('Y')-3) as $y)
                    <option value="{{ $y }}" {{ $tahun==$y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-auto ms-md-auto d-flex gap-2 flex-wrap pt-2">
            <button type="submit" class="btn btn-dark rounded-3 px-3">
                <i class="bi bi-filter me-1"></i> Saring Data
            </button>
            <a href="{{ route('laporan.pdf', ['bulan'=>$bulan,'tahun'=>$tahun]) }}"
               target="_blank" class="btn btn-light text-danger border border-danger-subtle rounded-3 px-3">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Cetak PDF
            </a>
            <a href="{{ route('laporan.excel', ['bulan'=>$bulan,'tahun'=>$tahun]) }}"
               class="btn btn-light text-success border border-success-subtle rounded-3 px-3">
                <i class="bi bi-file-earmark-excel-fill me-1"></i> Ekspor Excel
            </a>
        </div>
    </form>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="card border-0 shadow-sm p-3 rounded-4 h-100 bg-white">
            <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: .65rem; letter-spacing: .8px;">Total Peminjaman</p>
            <div class="d-flex align-items-baseline gap-2">
                <h3 class="fw-bold text-dark mb-0">{{ $peminjaman->count() }}</h3>
                <small class="text-muted">transaksi</small>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card border-0 shadow-sm p-3 rounded-4 h-100 bg-white">
            <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: .65rem; letter-spacing: .8px;">Total Pengembalian</p>
            <div class="d-flex align-items-baseline gap-2">
                <h3 class="fw-bold text-dark mb-0">{{ $pengembalian->count() }}</h3>
                <small class="text-muted">transaksi</small>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card border-0 shadow-sm p-3 rounded-4 h-100 bg-white">
            <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: .65rem; letter-spacing: .8px;">Kasus Terlambat</p>
            <div class="d-flex align-items-baseline gap-2">
                <h3 class="fw-bold text-danger mb-0">{{ $totalTerlambat }}</h3>
                <small class="text-danger-subtle fw-semibold">kasus</small>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card border-0 shadow-sm p-3 rounded-4 h-100 bg-white">
            <p class="text-muted mb-1 text-uppercase fw-bold" style="font-size: .65rem; letter-spacing: .8px;">Total Denda Terbuku</p>
            <h3 class="fw-bold text-danger mb-0" style="font-size: 1.45rem;">Rp {{ number_format($totalDenda,0,',','.') }}</h3>
        </div>
    </div>
</div>

{{-- Tabel Peminjaman --}}
<div class="card border-0 shadow-sm p-4 rounded-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-box-arrow-up text-primary me-2"></i>Daftar Peminjaman Periode Ini</h6>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-3 px-2.5 py-1.5 fw-bold fs-7">{{ $peminjaman->count() }} Transaksi</span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle table-hover mb-0">
            <thead>
                <tr class="text-uppercase text-muted fs-7" style="border-bottom: 2px solid #f1f5f9;">
                    <th class="pb-2" style="width: 5%">No</th>
                    <th class="pb-2" style="width: 25%">Siswa</th>
                    <th class="pb-2" style="width: 35%">Buku</th>
                    <th class="pb-2" style="width: 12%">Tgl Pinjam</th>
                    <th class="pb-2" style="width: 13%">Tgl Kembali</th>
                    <th class="pb-2 text-end" style="width: 10%">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $i => $p)
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td class="fw-bold text-muted">{{ $i+1 }}</td>
                    <td class="py-3">
                        <div class="fw-bold text-dark" style="font-size: .85rem">{{ $p->siswa->nama ?? '-' }}</div>
                        <span class="text-muted small fw-medium">{{ $p->siswa->kelas ?? '' }}</span>
                    </td>
                    <td class="py-3 text-secondary" style="font-size: .81rem; line-height: 1.4">
                        @foreach($p->detailPeminjaman->take(2) as $d)
                            <div class="text-truncate fw-semibold" style="max-width: 280px;"><i class="bi bi-book me-1.5 opacity-50"></i>{{ Str::limit($d->buku->judul ?? '-', 30) }}</div>
                        @endforeach
                    </td>
                    <td class="text-muted fw-semibold" style="font-size: .81rem">{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td class="text-muted fw-semibold" style="font-size: .81rem">{{ $p->tanggal_kembali->format('d/m/Y') }}</td>
                    <td class="text-end">
                        @if($p->status==='dipinjam')
                            @if($p->isTerlambat())
                                <span class="d-inline-flex align-items-center gap-1" style="background:#fef2f2; color:#b91c1c; font-size:.72rem; padding:4px 10px; border-radius:8px; font-weight:700">Terlambat</span>
                            @else
                                <span class="d-inline-flex align-items-center gap-1" style="background:#eff6ff; color:#1d4ed8; font-size:.72rem; padding:4px 10px; border-radius:8px; font-weight:700">Aktif</span>
                            @endif
                        @else
                            <span class="d-inline-flex align-items-center gap-1" style="background:#f0fdf4; color:#15803d; font-size:.72rem; padding:4px 10px; border-radius:8px; font-weight:700">Kembali</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-calendar-x opacity-50 fs-2 d-block mb-1"></i>
                        <small class="fw-medium">Tidak ada data sirkulasi peminjaman untuk periode ini</small>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Tabel Pengembalian --}}
<div class="card border-0 shadow-sm p-4 rounded-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-box-arrow-in-down text-success me-2"></i>Daftar Pengembalian Periode Ini</h6>
        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-3 px-2.5 py-1.5 fw-bold fs-7">{{ $pengembalian->count() }} Transaksi</span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle table-hover mb-0">
            <thead>
                <tr class="text-uppercase text-muted fs-7" style="border-bottom: 2px solid #f1f5f9;">
                    <th class="pb-2" style="width: 5%">No</th>
                    <th class="pb-2" style="width: 30%">Siswa</th>
                    <th class="pb-2" style="width: 15%">Tgl Kembali</th>
                    <th class="pb-2" style="width: 20%">Durasi Keterlambatan</th>
                    <th class="pb-2" style="width: 15%">Kondisi Buku</th>
                    <th class="pb-2 text-end" style="width: 15%">Denda</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengembalian as $i => $k)
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td class="fw-bold text-muted">{{ $i+1 }}</td>
                    <td class="py-3">
                        <div class="fw-bold text-dark" style="font-size: .85rem">{{ $k->peminjaman->siswa->nama ?? '-' }}</div>
                        <span class="text-muted small fw-medium">{{ $k->peminjaman->siswa->kelas ?? '' }}</span>
                    </td>
                    <td class="text-muted fw-semibold" style="font-size: .81rem">{{ $k->tanggal_kembali_real->format('d/m/Y') }}</td>
                    <td>
                        @if($k->hari_terlambat > 0)
                            <span class="d-inline-flex align-items-center gap-1" style="background:#fef2f2; color:#b91c1c; font-size:.72rem; padding:4px 10px; border-radius:8px; font-weight:700">
                                {{ $k->hari_terlambat }} hari
                            </span>
                        @else
                            <span class="d-inline-flex align-items-center gap-1" style="background:#f0fdf4; color:#16a34a; font-size:.72rem; padding:4px 10px; border-radius:8px; font-weight:700">
                                Tepat Waktu
                            </span>
                        @endif
                    </td>
                    <td class="fw-semibold text-secondary" style="font-size: .81rem;">
                        <i class="bi bi-shield-check me-1 opacity-50"></i>{{ ucfirst(str_replace('_',' ',$k->kondisi_buku)) }}
                    </td>
                    <td class="text-end font-monospace">
                        @if($k->denda > 0)
                            <span class="text-danger fw-bold fs-7">Rp {{ number_format($k->denda,0,',','.') }}</span>
                        @else
                            <span class="text-muted fw-semibold small">–</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-calendar-x opacity-50 fs-2 d-block mb-1"></i>
                        <small class="fw-medium">Tidak ada data sirkulasi pengembalian untuk periode ini</small>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection