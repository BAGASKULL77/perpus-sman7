@extends('layouts.app')
@section('title', 'Proses Pengembalian')
@section('page_title', 'Proses Pengembalian Buku')

@section('content')
{{-- Status Sukses Global (Semua Buku Berhasil Dikembalikan) --}}
@if($peminjaman->isEmpty() && !request('id_pinjam'))
<div class="alert alert-success border-0 p-3 mb-4 shadow-sm" style="background:#f0fdf4; border-left:4px solid #16a34a!important; border-radius:12px;">
    <div class="d-flex align-items-center">
        <i class="bi bi-check-circle-fill me-2.5 text-success fs-5"></i>
        <div class="text-success fw-semibold small">Semua buku sudah dikembalikan! Tidak ada sisa sirkulasi peminjaman aktif saat ini.</div>
    </div>
</div>
@endif

{{-- Form Pencarian Anggota --}}
<div class="card p-3 mb-4 shadow-sm" style="border-radius: 14px;">
    <form action="{{ route('pengembalian.create') }}" method="GET" class="d-flex gap-2 m-0">
        <div class="input-group input-group-sm">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" name="search" class="form-control border-start-0 ps-1" placeholder="Masukkan nama siswa untuk memproses pengembalian..." value="{{ request('search') }}">
        </div>
        <button type="submit" class="btn btn-primary btn-sm px-3 fw-semibold d-inline-flex align-items-center gap-1">
            Cari
        </button>
        @if(request('search'))
            <a href="{{ route('pengembalian.create') }}" class="btn btn-outline-secondary btn-sm px-2.5 d-inline-flex align-items-center">
                <i class="bi bi-arrow-counterclockwise"></i> Reset
            </a>
        @endif
    </form>
</div>

{{-- Panel Daftar Peminjaman Aktif --}}
@if($peminjaman->isNotEmpty())
<div class="card p-3 mb-4 shadow-sm" style="border-radius: 14px;">
    <div class="px-2 pt-1 pb-2">
        <h6 class="fw-bold text-dark mb-1" style="letter-spacing: -0.2px;">Pilih Transaksi Peminjaman Aktif</h6>
        <p class="text-muted small mb-0">Klik tombol pilih untuk memuat data ke dalam formulir pengembalian di bawah.</p>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 25%">Siswa / Anggota</th>
                    <th style="width: 35%">Daftar Buku</th>
                    <th style="width: 15%">Tgl Pinjam</th>
                    <th style="width: 15%">Batas Waktu</th>
                    <th class="text-center" style="width: 10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($peminjaman as $p)
                <tr class="{{ $p->isTerlambat() ? 'table-warning-subtle' : '' }}" style="transition: background-color 0.15s ease;">
                    <td>
                        <div class="fw-bold" style="font-size:.88rem; color:#1e293b;">{{ $p->siswa->nama ?? 'Siswa Terhapus' }}</div>
                        <small class="text-muted d-inline-flex align-items-center gap-1" style="font-size: .75rem;">
                            <i class="bi bi-building-fill opacity-50"></i> Kelas {{ $p->siswa->kelas ?? '-' }}
                        </small>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1">
                            @foreach($p->detailPeminjaman as $d)
                                <div class="text-truncate small text-secondary" style="max-width: 380px;">
                                    <i class="bi bi-bookmark-fill text-muted opacity-40 me-1.5" style="font-size: 0.75rem;"></i>{{ $d->buku->judul ?? '-' }}
                                </div>
                            @endforeach
                        </div>
                    </td>
                    <td style="font-size:.85rem; color:#475569;" class="fw-medium">
                        {{ $p->tanggal_pinjam->format('d/m/Y') }}
                    </td>
                    <td style="font-size:.85rem;">
                        <div class="fw-medium {{ $p->isTerlambat() ? 'text-danger fw-bold' : 'text-secondary' }}">
                            {{ $p->tanggal_kembali->format('d/m/Y') }}
                        </div>
                        @if($p->isTerlambat())
                            <span class="badge-terlambat mt-1 d-inline-block" style="font-size: 0.68rem;">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $p->hariTerlambat() }} Hari Telat
                            </span>
                        @endif
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-success px-3 fw-semibold d-inline-flex align-items-center gap-1 rounded-3 shadow-sm" 
                                onclick="pilihPinjaman({{ $p->id_pinjam }}, '{{ $p->siswa->nama ?? '' }}', '{{ $p->siswa->kelas ?? '' }}')">
                            <i class="bi bi-check2-square fs-6"></i> Pilih
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($peminjaman->hasPages())
    <div class="d-flex justify-content-center border-top pt-3 mt-3">
        {{ $peminjaman->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endif

{{-- Form Eksekusi Pengembalian (Stateful Element) --}}
<div class="card p-4 shadow" id="formPengembalian" style="border-radius: 16px; border-top: 4px solid #16a34a; {{ request('id_pinjam') ? '' : 'display:none' }}">
    <div class="d-flex align-items-center gap-2 mb-3 border-bottom pb-2.5">
        <div class="bg-success-subtle p-2 rounded-3 d-inline-flex align-items-center justify-content-center">
            <i class="bi bi-arrow-down-left-circle-fill text-success fs-5"></i>
        </div>
        <div>
            <h6 class="fw-bold text-dark mb-0">Formulir Verifikasi Pengembalian</h6>
            <small class="text-muted">Periksa kesesuaian fisik buku sebelum melakukan konfirmasi data.</small>
        </div>
    </div>

    {{-- Error Validasi Server --}}
    @if($errors->any())
        <div class="alert alert-danger border-0 p-3 mb-3" style="background:#fef2f2; border-left:4px solid #dc2626!important; border-radius:12px;">
            <div class="d-flex align-items-start">
                <i class="bi bi-exclamation-triangle-fill me-2.5 text-danger fs-5 mt-0.5"></i>
                <ul class="mb-0 ps-3 text-danger fw-medium small">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('pengembalian.store') }}" method="POST" class="m-0">
        @csrf
        <input type="hidden" name="id_pinjam" id="inputIdPinjam" value="{{ request('id_pinjam') }}">

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label small fw-bold text-secondary text-uppercase">Data Sirkulasi Terpilih</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-bookmark-check-fill text-muted"></i></span>
                    <input type="text" id="labelSiswa" class="form-control bg-light border-start-0 fw-semibold text-dark" readonly value="{{ request('id_pinjam') ? 'ID Transaksi #'.request('id_pinjam') : '' }}">
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold text-secondary text-uppercase">Kondisi Fisik Buku <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-shield-fill-exclamation text-muted"></i></span>
                    <select name="kondisi_buku" id="selectKondisi" class="form-select border-start-0 ps-1" required>
                        <option value="baik" {{ old('kondisi_buku')==='baik'?'selected':'' }}>Baik (Bebas denda kerusakan)</option>
                        <option value="rusak_ringan" {{ old('kondisi_buku')==='rusak_ringan'?'selected':'' }}>Rusak Ringan (+ Tambahan Denda Rp 10.000)</option>
                        <option value="rusak_berat" {{ old('kondisi_buku')==='rusak_berat'?'selected':'' }}>Rusak Berat (+ Tambahan Denda Rp 50.000)</option>
                        <option value="hilang" {{ old('kondisi_buku')==='hilang'?'selected':'' }}>Hilang (+ Tambahan Denda Rp 100.000)</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary text-uppercase">Catatan / Keterangan Tambahan</label>
            <textarea name="keterangan" class="form-control" rows="2" placeholder="Tuliskan detail jika buku mengalami kerusakan ringan/berat atau hilang (opsional)..." style="font-size: 0.9rem;">{{ old('keterangan') }}</textarea>
        </div>

        {{-- Info Box Regulasi Finansial --}}
        <div class="alert alert-warning border-0 p-3 mb-4 d-flex align-items-center shadow-sm" style="background:#fffbeb; border-left:4px solid #d97706!important; border-radius:12px;">
            <i class="bi bi-calculator-fill text-warning me-2.5 fs-5"></i>
            <div class="text-dark small fw-medium">
                Komparasi Tarif Denda Keterlambatan: <strong class="text-danger">Rp 1.000 / hari kalender</strong>. Seluruh kalkulasi finansial akan diproses secara otomatis oleh sistem SmartLib.
            </div>
        </div>

        {{-- Tombol Aksi Akhir --}}
        <div class="d-flex gap-2 justify-content-end border-top pt-3 mt-3">
            <a href="{{ route('pengembalian.create') }}" class="btn btn-sm btn-outline-secondary px-3 py-2 fw-semibold" style="border-radius: 10px;">Batal</a>
            <button type="submit" class="btn btn-sm btn-success px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1.5" style="border-radius: 10px;">
                <i class="bi bi-check-circle-fill"></i> Konfirmasi Pengembalian
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
function pilihPinjaman(id, nama, kelas) {
    // Memasukkan data ke dalam field form
    document.getElementById('inputIdPinjam').value = id;
    document.getElementById('labelSiswa').value = nama + ' (Kelas ' + kelas + ' — ID #' + id + ')';
    
    // Menampilkan kontainer form pengembalian
    const formContainer = document.getElementById('formPengembalian');
    formContainer.style.display = '';
    
    // Efek transisi gulir otomatis yang presisi
    formContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
    
    // Meletakkan fokus kontrol langsung ke opsi pilihan kondisi buku
    setTimeout(() => {
        document.getElementById('selectKondisi').focus();
    }, 400);
}
</script>
@endsection