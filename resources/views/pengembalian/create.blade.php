@extends('layouts.app')
@section('title', 'Proses Pengembalian')
@section('page_title', 'Proses Pengembalian Buku')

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
        color: #0f172a !important; /* Teks hitam pekat tebal agar kontras */
    }

    /* ── Bento Card dengan Background Ivory Cerah ── */
    .bento-card {
        background: #fdfbf7 !important; /* Warna gading/ivory cerah */
        border: 1px solid #e4e0d5 !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 12px rgba(27, 25, 20, 0.03) !important;
    }

    /* Kustomisasi Form Control & Select Group */
    .input-bento-group {
        border-radius: 10px !important;
        overflow: hidden;
        border: 1px solid #e4e0d5 !important;
    }

    .form-bento-input {
        background-color: #f4f1ea !important;
        border: none !important;
        color: #0f172a !important;
        font-weight: 500;
        padding: 8px 12px;
        font-size: 0.88rem;
    }
    
    .input-group-bento-text {
        background-color: #f4f1ea !important;
        border: none !important;
        color: #64748b;
    }

    /* Sinkronisasi saat form diklik (Fokus) */
    .input-bento-group:focus-within {
        border-color: #10b981 !important; /* Aksen emerald */
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15) !important;
    }
    .input-bento-group:focus-within .form-bento-input,
    .input-bento-group:focus-within .input-group-bento-text {
        background-color: #ffffff !important;
    }

    /* Kustomisasi Textarea */
    .textarea-bento {
        background-color: #f4f1ea !important;
        border: 1px solid #e4e0d5 !important;
        color: #0f172a !important;
        font-weight: 500;
        border-radius: 10px !important;
    }
    .textarea-bento:focus {
        border-color: #10b981 !important;
        background-color: #ffffff !important;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15) !important;
    }

    /* Badge Terlambat Khusus */
    .badge-bento-terlambat {
        background-color: rgba(239, 68, 68, 0.1) !important;
        color: #b91c1c !important;
        border: 1px solid rgba(239, 68, 68, 0.2) !important;
        padding: 4px 8px;
        font-size: 0.72rem;
        font-weight: 700;
        border-radius: 6px;
    }

    /* Desain Tabel Premium */
    .table-bento thead th {
        font-family: 'Space Grotesk', sans-serif !important;
        background-color: #f4f1ea !important;
        color: #0f172a !important;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        padding: 14px 10px;
        border-bottom: 2px solid #e4e0d5 !important;
    }
    .table-bento tbody td {
        padding: 14px 10px;
        border-bottom: 1px solid #e4e0d5 !important;
    }

    /* Tombol Taktis */
    .btn-bento {
        font-family: 'Space Grotesk', sans-serif !important;
        font-weight: 700;
        border-radius: 10px !important;
        transition: all 0.2s ease;
    }
    .btn-emerald {
        background-color: #10b981 !important;
        color: #ffffff !important;
        border: none;
    }
    .btn-emerald:hover { background-color: #059669 !important; color: #ffffff !important; }
</style>
@endsection

@section('content')
<div class="smartlib-container rounded-4 p-1">

    {{-- Status Sukses Global (Semua Buku Berhasil Dikembalikan) --}}
    @if($peminjaman->isEmpty() && !request('id_pinjam'))
    <div class="alert border-0 p-3 mb-4 shadow-sm" style="background:#f0fdf4; border-left:4px solid #10b981!important; border-radius:12px; color: #0f172a;">
        <div class="d-flex align-items-center">
            <i class="bi bi-check-circle-fill me-2.5 text-success fs-5"></i>
            <div class="fw-semibold small">Semua buku sudah dikembalikan! Tidak ada sisa sirkulasi peminjaman aktif saat ini.</div>
        </div>
    </div>
    @endif

    {{-- Form Pencarian Anggota (Bento Card Atas) --}}
    <div class="card p-3 mb-4 bento-card shadow-sm">
        <form action="{{ route('pengembalian.create') }}" method="GET" class="d-flex gap-2 m-0">
            <div class="input-group input-bento-group flex-grow-1">
                <span class="input-group-text input-group-bento-text"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control form-bento-input ps-1" placeholder="Masukkan nama siswa untuk memproses pengembalian..." value="{{ request('search') }}">
            </div>
            <button type="submit" class="btn btn-dark btn-sm btn-bento px-4 d-inline-flex align-items-center gap-1 shadow-sm">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('pengembalian.create') }}" class="btn btn-light border btn-sm btn-bento px-2.5 d-inline-flex align-items-center">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Panel Daftar Peminjaman Aktif (Bento Card Utama) --}}
    @if($peminjaman->isNotEmpty())
    <div class="card p-3 mb-4 bento-card shadow-sm">
        <div class="px-2 pt-1 pb-2">
            <h6 class="font-heading fw-bold mb-1" style="font-size: 1.05rem;">Pilih Transaksi Peminjaman Aktif</h6>
            <p class="text-muted small mb-0">Klik tombol pilih untuk memuat data ke dalam formulir pengembalian di bawah.</p>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-bento align-middle mb-0">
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
                    <tr class="{{ $p->isTerlambat() ? 'table-danger-subtle' : '' }}" style="transition: background-color 0.15s ease;">
                        <td>
                            <div class="fw-bold" style="font-size:.9rem; color:#0f172a;">{{ $p->siswa->nama ?? 'Siswa Terhapus' }}</div>
                            <small class="text-muted d-inline-flex align-items-center gap-1" style="font-size: .78rem;">
                                <i class="bi bi-building-fill opacity-60"></i> Kelas {{ $p->siswa->kelas ?? '-' }}
                            </small>
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-1">
                                @foreach($p->detailPeminjaman as $d)
                                    <div class="text-truncate small fw-medium" style="max-width: 380px; color: #0f172a;">
                                        <i class="bi bi-bookmark-fill text-muted opacity-60 me-1.5" style="font-size: 0.75rem;"></i>{{ $d->buku->judul ?? '-' }}
                                    </div>
                                @endforeach
                            </div>
                        </td>
                        <td style="font-size:.86rem; color:#0f172a;" class="fw-semibold">
                            {{ $p->tanggal_pinjam->format('d/m/Y') }}
                        </td>
                        <td style="font-size:.86rem;">
                            <div class="fw-semibold {{ $p->isTerlambat() ? 'text-danger' : 'text-dark' }}">
                                {{ $p->tanggal_kembali->format('d/m/Y') }}
                            </div>
                            @if($p->isTerlambat())
                                <span class="badge-bento-terlambat mt-1 d-inline-block">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $p->hariTerlambat() }} Hari Telat
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-emerald btn-bento px-3 d-inline-flex align-items-center gap-1 shadow-sm" 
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
        <div class="d-flex justify-content-center border-top border-light pt-3 mt-3">
            {{ $peminjaman->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
    @endif

    {{-- Form Eksekusi Pengembalian (Bento Card Bawah / Stateful Element) --}}
    <div class="card p-4 bento-card shadow-sm" id="formPengembalian" style="border-top: 4px solid #10b981 !important; {{ request('id_pinjam') ? '' : 'display:none' }}">
        <div class="d-flex align-items-center gap-2 mb-3 border-bottom border-light pb-2.5">
            <div class="p-2 rounded-3 d-inline-flex align-items-center justify-content-center" style="background: rgba(16, 185, 129, 0.1);">
                <i class="bi bi-arrow-down-left-circle-fill text-emerald fs-5"></i>
            </div>
            <div>
                <h6 class="font-heading fw-bold mb-0" style="font-size: 1rem;">Formulir Verifikasi Pengembalian</h6>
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
                    <label class="form-label small fw-bold text-dark text-uppercase mb-2">Data Sirkulasi Terpilih</label>
                    <div class="input-group input-bento-group">
                        <span class="input-group-text input-group-bento-text"><i class="bi bi-bookmark-check-fill"></i></span>
                        <input type="text" id="labelSiswa" class="form-control form-bento-input fw-semibold text-dark" style="background-color: #eae6db !important;" readonly value="{{ request('id_pinjam') ? 'ID Transaksi #'.request('id_pinjam') : '' }}">
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-bold text-dark text-uppercase mb-2">Kondisi Fisik Buku <span class="text-danger">*</span></label>
                    <div class="input-group input-bento-group">
                        <span class="input-group-text input-group-bento-text"><i class="bi bi-shield-fill-exclamation"></i></span>
                        <select name="kondisi_buku" id="selectKondisi" class="form-select form-bento-input ps-1" required>
                            <option value="baik" {{ old('kondisi_buku')==='baik'?'selected':'' }}>Baik (Bebas denda kerusakan)</option>
                            <option value="rusak_ringan" {{ old('kondisi_buku')==='rusak_ringan'?'selected':'' }}>Rusak Ringan (+ Tambahan Denda Rp 10.000)</option>
                            <option value="rusak_berat" {{ old('kondisi_buku')==='rusak_berat'?'selected':'' }}>Rusak Berat (+ Tambahan Denda Rp 50.000)</option>
                            <option value="hilang" {{ old('kondisi_buku')==='hilang'?'selected':'' }}>Hilang (+ Tambahan Denda Rp 100.000)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-dark text-uppercase mb-2">Catatan / Keterangan Tambahan</label>
                <textarea name="keterangan" class="form-control textarea-bento" rows="2" placeholder="Tuliskan detail jika buku mengalami kerusakan ringan/berat atau hilang (opsional)..." style="font-size: 0.9rem;">{{ old('keterangan') }}</textarea>
            </div>

            {{-- Info Box Regulasi Finansial --}}
            <div class="alert border-0 p-3 mb-4 d-flex align-items-center shadow-sm" style="background:#fffbeb; border-left:4px solid #d97706!important; border-radius:12px; border: 1px solid #fef08a;">
                <i class="bi bi-calculator-fill text-warning me-2.5 fs-5"></i>
                <div class="text-dark small fw-semibold">
                    Komparasi Tarif Denda Keterlambatan: <strong class="text-danger">Rp 1.000 / hari kalender</strong>. Seluruh kalkulasi finansial akan diproses secara otomatis oleh sistem SmartLib.
                </div>
            </div>

            {{-- Tombol Aksi Akhir --}}
            <div class="d-flex gap-2 justify-content-end border-top border-light pt-3 mt-3">
                <a href="{{ route('pengembalian.create') }}" class="btn btn-sm btn-light border btn-bento px-4 py-2" style="font-weight:600;">Batal</a>
                <button type="submit" class="btn btn-sm btn-emerald btn-bento px-4 py-2 d-inline-flex align-items-center gap-1.5 shadow-sm">
                    <i class="bi bi-check-circle-fill"></i> Konfirmasi Pengembalian
                </button>
            </div>
        </form>
    </div>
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