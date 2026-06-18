@extends('layouts.app')
@section('title', 'Tambah Siswa')
@section('page_title', 'Tambah Data Siswa')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card p-4 shadow-sm" style="border-radius: 16px;">
            
            {{-- Flash Alert Validasi Server --}}
            @if($errors->any())
                <div class="alert alert-danger border-0 p-3 mb-4" style="background:#fef2f2; border-left:4px solid #dc2626!important; border-radius:12px;">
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

            <form action="{{ route('siswa.store') }}" method="POST" class="m-0">
                @csrf
                
                {{-- Seksi I: Informasi Profil --}}
                <div class="d-flex align-items-center gap-2 mb-3 pb-1 border-bottom">
                    <i class="bi bi-person-vcard text-primary fs-5"></i>
                    <h6 class="fw-bold text-dark mb-0" style="letter-spacing: -0.2px;">Data Pribadi Siswa</h6>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <label class="form-label small fw-bold text-secondary text-uppercase">Nama Lengkap <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                            <input type="text" name="nama" class="form-control border-start-0 ps-1" placeholder="Masukkan nama lengkap siswa" value="{{ old('nama') }}" required autofocus>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary text-uppercase">Kelas <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-building text-muted"></i></span>
                            <input type="text" name="kelas" class="form-control border-start-0 ps-1" placeholder="Format: X-IPA-1" value="{{ old('kelas') }}" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary text-uppercase">No. HP / WhatsApp</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-whatsapp text-muted"></i></span>
                            <input type="tel" name="no_hp" class="form-control border-start-0 ps-1" placeholder="Contoh: 0812XXXXXXXX" value="{{ old('no_hp') }}">
                        </div>
                    </div>
                </div>

                {{-- Seksi II: Kredensial Sistem --}}
                <div class="d-flex align-items-center gap-2 mb-3 pb-1 border-bottom">
                    <i class="bi bi-shield-lock text-primary fs-5"></i>
                    <h6 class="fw-bold text-dark mb-0" style="letter-spacing: -0.2px;">Kredensial Akun Login</h6>
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-bold text-secondary text-uppercase">Username <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-person-badge text-muted"></i></span>
                            <input type="text" name="username" class="form-control border-start-0 ps-1" placeholder="Tentukan nama pengguna unik" value="{{ old('username') }}" required>
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <label class="form-label small fw-bold text-secondary text-uppercase mb-1">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-key text-muted"></i></span>
                            <input type="password" name="password" class="form-control border-start-0 ps-1" placeholder="Buat kata sandi akun" minlength="6" required>
                        </div>
                        <div class="form-text text-muted mt-1" style="font-size: 0.78rem;">
                            <i class="bi bi-info-circle me-1"></i>Keamanan minimum membutuhkan <strong class="text-dark">6 karakter</strong> teks.
                        </div>
                    </div>
                    
                    {{-- Tombol Aksi Kontrol --}}
                    <div class="col-12 d-flex gap-2 justify-content-end border-top pt-3 mt-4">
                        <a href="{{ route('siswa.index') }}" class="btn btn-sm btn-outline-secondary px-3 py-2 fw-semibold" style="border-radius: 10px;">Batal</a>
                        <button type="submit" class="btn btn-sm btn-primary px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1.5" style="border-radius: 10px;">
                            <i class="bi bi-cloud-arrow-up-fill fs-6"></i> Simpan Data Siswa
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    /* Sinkronisasi Fokus Input-Group dengan Desain Utama SmartLib 7 */
    .input-group { border-radius: 10px; overflow: hidden; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
    .input-group-text { border-color: #cbd5e1; transition: all 0.2s ease; }
    .form-control { border-color: #cbd5e1; padding: 10px 12px; font-size: 0.9rem; color: #1e293b; }
    .form-control:focus { border-color: var(--sl-accent, #2563eb); box-shadow: none; }
    .input-group:focus-within .input-group-text { border-color: var(--sl-accent, #2563eb); color: var(--sl-accent, #2563eb)!important; background-color: #fff; }
</style>
@endsection