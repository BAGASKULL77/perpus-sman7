@extends('layouts.app')
@section('title', 'Edit Buku')
@section('page_title', 'Edit Data Buku')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        {{-- Card dengan Shadow halus untuk kesan modern --}}
        <div class="card border-0 shadow-sm p-4 rounded-4">
            <div class="card-body">
                
                @if($errors->any())
                    <div class="alert alert-danger border-0 bg-danger-subtle text-danger rounded-3 mb-4">
                        <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form action="{{ route('buku.update', $buku) }}" method="POST">
                    @csrf @method('PUT')
                    
                    <div class="row g-3">
                        {{-- Judul --}}
                        <div class="col-12 mb-2">
                            <label class="form-label fw-bold small text-muted">Judul Buku <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control form-control-lg rounded-3" value="{{ old('judul', $buku->judul) }}" required>
                        </div>

                        {{-- Baris Pengarang & Penerbit --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">Pengarang</label>
                            <input type="text" name="pengarang" class="form-control rounded-3" value="{{ old('pengarang', $buku->pengarang) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">Penerbit</label>
                            <input type="text" name="penerbit" class="form-control rounded-3" value="{{ old('penerbit', $buku->penerbit) }}">
                        </div>

                        {{-- Baris Detail --}}
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-muted">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" class="form-control rounded-3" min="1900" max="{{ date('Y') }}" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-muted">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori" class="form-select rounded-3" required>
                                @foreach(['pelajaran','fiksi','non-fiksi','referensi'] as $k)
                                    <option value="{{ $k }}" {{ old('kategori', $buku->kategori)===$k ? 'selected' : '' }}>{{ ucfirst($k) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-muted">Jenis <span class="text-danger">*</span></label>
                            <select name="jenis" class="form-select rounded-3" required>
                                <option value="literasi" {{ old('jenis', $buku->jenis)==='literasi'?'selected':'' }}>Literasi</option>
                                <option value="pelajaran" {{ old('jenis', $buku->jenis)==='pelajaran'?'selected':'' }}>Pelajaran</option>
                            </select>
                        </div>

                        {{-- Baris Stok & ISBN --}}
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-muted">Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control rounded-3" min="0" value="{{ old('stok', $buku->stok) }}" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-bold small text-muted">ISBN</label>
                            <input type="text" name="isbn" class="form-control rounded-3" value="{{ old('isbn', $buku->isbn) }}">
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="col-12 d-flex gap-2 justify-content-end mt-4 pt-2 border-top">
                            <a href="{{ route('buku.index') }}" class="btn btn-light px-4 py-2 rounded-3">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm">
                                <i class="bi bi-check2-circle me-1"></i> Update Data
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection