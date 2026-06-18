@extends('layouts.app')
@section('title', 'Detail Siswa')
@section('page_title', 'Detail Profil Anggota')

@section('content')
{{-- Tombol Navigasi Kembali ke Log Master --}}
<div class="mb-3">
    <a href="{{ route('siswa.index') }}" class="btn btn-sm btn-outline-secondary px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1.5" style="border-radius: 8px;">
        <i class="bi bi-arrow-left"></i> Kembali ke Data Master
    </a>
</div>

<div class="row g-4">
    {{-- Kolom Kiri: Ringkasan Kartu Identitas Digital Anggota --}}
    <div class="col-lg-4">
        <div class="card p-4 text-center shadow-sm" style="border-radius: 16px; border-top: 4px solid var(--sl-primary, #2563eb);">
            {{-- Avatar Wrapper --}}
            <div class="position-relative d-inline-block mx-auto mb-3">
                <div class="bg-primary-subtle rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width:80px; height:80px;">
                    <i class="bi bi-person-fill text-primary" style="font-size: 2.2rem;"></i>
                </div>
                <span class="position-absolute bottom-0 end-0 p-2 bg-success border border-white rounded-circle" title="Status Anggota Aktif"></span>
            </div>

            <h5 class="fw-bold text-dark mb-1" style="letter-spacing: -0.3px;">{{ $siswa->nama }}</h5>
            
            <div class="mb-4">
                <span class="badge bg-light text-dark border px-2.5 py-1.5 fw-bold" style="font-size: 0.75rem; border-radius: 6px;">
                    <i class="bi bi-building me-1 text-muted"></i>Kelas {{ $siswa->kelas }}
                </span>
            </div>
            
            {{-- Detail Atribut Profil --}}
            <div class="text-start bg-light p-3 rounded-3 border mb-3">
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span class="text-secondary small fw-medium text-uppercase" style="font-size: 0.72rem;">Username Akun</span>
                    @if($siswa->user->username ?? false)
                        <span class="badge bg-white text-secondary-emphasis border font-monospace px-2 py-1" style="font-size: 0.78rem;">
                            @ {{ $siswa->user->username }}
                        </span>
                    @else
                        <span class="text-muted font-monospace small">—</span>
                    @endif
                </div>
                
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span class="text-secondary small fw-medium text-uppercase" style="font-size: 0.72rem;">Kontak HP/WA</span>
                    @if($siswa->no_hp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $s->no_hp ?? $siswa->no_hp) }}" target="_blank" class="text-decoration-none text-dark fw-semibold small d-inline-flex align-items-center gap-1">
                            <i class="bi bi-whatsapp text-success"></i> {{ $siswa->no_hp }}
                        </a>
                    @else
                        <span class="text-muted small">—</span>
                    @endif
                </div>
                
                <div class="d-flex justify-content-between align-items-center py-2">
                    <span class="text-secondary small fw-medium text-uppercase" style="font-size: 0.72rem;">Status Tanggungan</span>
                    @if($siswa->peminjamanAktif()->count() > 0)
                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1.5 fw-bold" style="font-size: 0.7rem; border-radius: 6px;">
                            <i class="bi bi-journal-bookmark-fill me-1"></i>Meminjam Buku
                        </span>
                    @else
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 fw-bold" style="font-size: 0.7rem; border-radius: 6px;">
                            <i class="bi bi-check-circle-fill me-1"></i>Bebas Pustaka
                        </span>
                    @endif
                </div>
            </div>
            
            {{-- Tombol Aksi Cepat --}}
            <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-warning btn-sm w-100 py-2 fw-semibold text-white d-inline-flex align-items-center justify-content-center gap-1.5 shadow-sm" style="border-radius: 10px;">
                <i class="bi bi-pencil-square fs-6"></i> Ubah Data Profil
            </a>
        </div>
    </div>

    {{-- Kolom Kanan: Log Riwayat Aktivitas Peminjaman Buku --}}
    <div class="col-lg-8">
        <div class="card p-4 shadow-sm" style="border-radius: 16px;">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <i class="bi bi-clock-history text-secondary fs-5"></i>
                <h6 class="fw-bold text-dark mb-0" style="letter-spacing: -0.2px;">Log Riwayat Peminjaman Buku</h6>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 18%">Tgl Pinjam</th>
                            <th style="width: 40%">Judul Koleksi Buku</th>
                            <th style="width: 18%">Batas Kembali</th>
                            <th style="width: 12%">Status</th>
                            <th style="width: 12%">Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswa->peminjaman as $p)
                        <tr>
                            <td style="font-size:.85rem; color:#475569;" class="fw-medium">
                                {{ $p->tanggal_pinjam->format('d/m/Y') }}
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    @foreach($p->detailPeminjaman as $d)
                                        <div class="text-truncate small text-dark fw-medium" style="max-width: 280px;">
                                            <i class="bi bi-book-half text-muted opacity-50 me-1.5"></i>{{ $d->buku->judul ?? '-' }}
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td style="font-size:.85rem; color:#475569;" class="fw-medium">
                                {{ $p->tanggal_kembali->format('d/m/Y') }}
                            </td>
                            <td>
                                @if($p->status === 'dipinjam')
                                    @if($p->isTerlambat())
                                        <span class="badge px-2 py-1 bg-danger-subtle text-danger border border-danger-subtle fw-bold" style="font-size: 0.68rem; border-radius: 5px;">
                                            TERLAMBAT
                                        </span>
                                    @else
                                        <span class="badge px-2 py-1 bg-primary-subtle text-primary border border-primary-subtle fw-bold" style="font-size: 0.68rem; border-radius: 5px;">
                                            AKTIF
                                        </span>
                                    @endif
                                @else
                                    <span class="badge px-2 py-1 bg-light text-secondary border fw-bold" style="font-size: 0.68rem; border-radius: 5px;">
                                        ARSIP
                                    </span>
                                @endif
                            </td>
                            <td style="font-size:.85rem;">
                                @if($p->pengembalian && $p->pengembalian->denda > 0)
                                    <span class="text-danger fw-bold d-inline-flex align-items-center gap-0.5">
                                        Rp {{ number_format($p->pengembalian->denda, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-muted opacity-50 font-monospace">—</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="bi bi-journal-x fs-3 d-block opacity-40 mb-2"></i>
                                <span class="small fw-medium">Siswa ini belum memiliki catatan riwayat sirkulasi</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection