@extends('layouts.app')
@section('title', 'Edit Buku')
@section('page_title', 'Edit Data Buku')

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

    /* Kustomisasi Form Control & Select */
    .form-bento-input {
        background-color: #f4f1ea !important;
        border: 1px solid #e4e0d5 !important;
        color: #0f172a !important;
        font-weight: 500;
        padding: 10px 14px;
        font-size: 0.9rem;
        border-radius: 10px !important;
    }
    .form-bento-input:focus {
        border-color: #14b8a6 !important;
        box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.15) !important;
        background-color: #ffffff !important;
    }

    .form-bento-input-lg {
        padding: 12px 16px;
        font-size: 1rem;
    }

    /* Tombol Taktis */
    .btn-bento {
        font-family: 'Space Grotesk', sans-serif !important;
        font-weight: 700;
        border-radius: 10px !important;
        transition: all 0.2s ease;
    }
    .btn-teal {
        background-color: #14b8a6 !important;
        color: #ffffff !important;
        border: none;
    }
    .btn-teal:hover { background-color: #0d9488 !important; }
</style>
@endsection

@section('content')
<div class="smartlib-container rounded-4 p-1">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card p-4 bento-card shadow-sm">
                
                {{-- Flash Alert Validasi Server --}}
                @if($errors->any())
                    <div class="alert alert-danger border-0 p-3 mb-4" style="background:#fef2f2; border-left:4px solid #dc2626!important; border-radius:12px;">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-exclamation-triangle-fill me-2.5 text-danger fs-5 mt-0.5"></i>
                            <ul class="mb-0 ps-3 text-danger fw-bold small">
                                @foreach($errors->all() as $e)
                                    <li>{{ $e }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
                
                <form action="{{ route('buku.update', $buku) }}" method="POST" class="m-0">
                    @csrf @method('PUT')
                    
                    {{-- Header Identitas Form --}}
                    <div class="d-flex align-items-center gap-2 mb-4 pb-2 border-bottom border-light">
                        <i class="bi bi-pencil-square text-teal fs-5"></i>
                        <h6 class="font-heading fw-bold mb-0" style="letter-spacing: -0.2px; font-size: 1.05rem;">Perbarui Data Koleksi Buku</h6>
                    </div>

                    <div class="row g-3">
                        {{-- Judul Buku --}}
                        <div class="col-12 mb-2">
                            <label class="form-label small fw-bold text-dark text-uppercase">Judul Buku <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control form-bento-input form-bento-input-lg" value="{{ old('judul', $buku->judul) }}" placeholder="Masukkan judul buku secara lengkap..." required>
                        </div>

                        {{-- Pengarang & Penerbit --}}
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark text-uppercase">Pengarang</label>
                            <input type="text" name="pengarang" class="form-control form-bento-input" value="{{ old('pengarang', $buku->pengarang) }}" placeholder="Nama penulis/pengarang">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark text-uppercase">Penerbit</label>
                            <input type="text" name="penerbit" class="form-control form-bento-input" value="{{ old('penerbit', $buku->penerbit) }}" placeholder="Nama perusahaan penerbit">
                        </div>

                        {{-- Tahun, Kategori, Jenis --}}
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark text-uppercase">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" class="form-control form-bento-input" min="1900" max="{{ date('Y') }}" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" placeholder="Contoh: 2024">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark text-uppercase">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori" class="form-select form-bento-input" required>
                                @foreach(['pelajaran','fiksi','non-fiksi','referensi'] as $k)
                                    <option value="{{ $k }}" {{ old('kategori', $buku->kategori)===$k ? 'selected' : '' }}>{{ ucfirst($k) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark text-uppercase">Jenis Koleksi <span class="text-danger">*</span></label>
                            <select name="jenis" class="form-select form-bento-input" required>
                                <option value="literasi" {{ old('jenis', $buku->jenis)==='literasi'?'selected':'' }}>Literasi</option>
                                <option value="pelajaran" {{ old('jenis', $buku->jenis)==='pelajaran'?'selected':'' }}>Pelajaran</option>
                            </select>
                        </div>

                        {{-- Stok & ISBN --}}
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark text-uppercase">Stok Buku <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control form-bento-input" min="0" value="{{ old('stok', $buku->stok) }}" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-dark text-uppercase">Nomor ISBN</label>
                            <input type="text" name="isbn" class="form-control form-bento-input" value="{{ old('isbn', $buku->isbn) }}" placeholder="Contoh: 978-3-16-148410-0">
                        </div>

                        {{-- Tombol Aksi Kontrol --}}
                        <div class="col-12 d-flex gap-2 justify-content-end border-top border-light pt-3 mt-4">
                            <a href="{{ route('buku.index') }}" class="btn btn-sm btn-light border btn-bento px-4 py-2" style="font-weight: 600;">Batal</a>
                            <button type="submit" class="btn btn-sm btn-teal btn-bento px-4 py-2 d-inline-flex align-items-center gap-1.5 shadow-sm">
                                <i class="bi bi-check2-circle-fill fs-6"></i> Update Data Buku
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection