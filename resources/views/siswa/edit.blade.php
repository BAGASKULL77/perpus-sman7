@extends('layouts.app')
@section('title', 'Edit Siswa')
@section('page_title', 'Edit Data Siswa')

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

    /* Kustomisasi Input Group & Form Control */
    .input-bento-group {
        border-radius: 10px !important;
        overflow: hidden;
        border: 1px solid #e4e0d5 !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .form-bento-input {
        background-color: #f4f1ea !important;
        border: none !important;
        color: #0f172a !important;
        font-weight: 500;
        padding: 10px 12px;
        font-size: 0.9rem;
    }
    
    .input-group-bento-text {
        background-color: #f4f1ea !important;
        border: none !important;
        color: #64748b;
        padding-left: 14px;
        padding-right: 14px;
    }

    /* Sinkronisasi saat form diklik (Fokus) */
    .input-bento-group:focus-within {
        border-color: #14b8a6 !important;
        box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.15) !important;
    }
    .input-bento-group:focus-within .form-bento-input {
        background-color: #ffffff !important;
    }
    .input-bento-group:focus-within .input-group-bento-text {
        background-color: #ffffff !important;
    }

    /* Penanganan State Error untuk Input Group Bento */
    .input-bento-group.is-invalid-group { 
        border-color: #dc2626 !important; 
    }
    .input-bento-group.is-invalid-group .input-group-bento-text { 
        background-color: #fef2f2 !important; 
        color: #dc2626 !important; 
    }
    .input-bento-group.is-invalid-group .form-bento-input { 
        background-color: #fef2f2 !important; 
    }
    .input-bento-group.is-invalid-group:focus-within { 
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15) !important; 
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
        <div class="col-lg-7">
            <div class="card p-4 bento-card shadow-sm">
                
                {{-- Flash Alert Ringkasan Validasi Server --}}
                @if($errors->any())
                    <div class="alert alert-danger border-0 p-3 mb-4" style="background:#fef2f2; border-left:4px solid #dc2626!important; border-radius:12px;">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-exclamation-triangle-fill me-2.5 text-danger fs-5 mt-0.5"></i>
                            <div>
                                <span class="fw-bold small d-block mb-1 text-danger">Gagal Menyimpan Data:</span>
                                <ul class="mb-0 ps-3 text-danger fw-bold small">
                                    @foreach($errors->all() as $e)
                                        <li>{{ $e }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <form action="{{ route('siswa.update', $siswa) }}" method="POST" class="m-0">
                    @csrf
                    @method('PUT')
                    
                    {{-- Seksi I: Informasi Profil --}}
                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-light">
                        <i class="bi bi-person-vcard text-teal fs-5"></i>
                        <h6 class="font-heading fw-bold mb-0" style="letter-spacing: -0.2px; font-size: 1.05rem;">Data Pribadi Siswa</h6>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark text-uppercase">Nama Lengkap <span class="text-danger">*</span></label>
                            <div class="input-group input-bento-group @error('nama') is-invalid-group @enderror">
                                <span class="input-group-text input-group-bento-text"><i class="bi bi-person text-muted"></i></span>
                                <input type="text" name="nama" class="form-control form-bento-input ps-1" placeholder="Masukkan nama lengkap siswa" value="{{ old('nama', $siswa->nama) }}" required autofocus>
                            </div>
                            @error('nama')
                                <div class="invalid-feedback d-block mt-1 ps-1" style="font-size: 0.75rem; font-weight: 600;">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark text-uppercase">Kelas <span class="text-danger">*</span></label>
                            <div class="input-group input-bento-group @error('kelas') is-invalid-group @enderror">
                                <span class="input-group-text input-group-bento-text"><i class="bi bi-building text-muted"></i></span>
                                <input type="text" name="kelas" class="form-control form-bento-input ps-1" placeholder="Format: X-IPA-1" value="{{ old('kelas', $siswa->kelas) }}" required>
                            </div>
                            @error('kelas')
                                <div class="invalid-feedback d-block mt-1 ps-1" style="font-size: 0.75rem; font-weight: 600;">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark text-uppercase">No. HP / WhatsApp</label>
                            <div class="input-group input-bento-group @error('no_hp') is-invalid-group @enderror">
                                <span class="input-group-text input-group-bento-text"><i class="bi bi-whatsapp text-muted"></i></span>
                                <input type="tel" name="no_hp" class="form-control form-bento-input ps-1" placeholder="Contoh: 0812XXXXXXXX" value="{{ old('no_hp', $siswa->no_hp) }}">
                            </div>
                            @error('no_hp')
                                <div class="invalid-feedback d-block mt-1 ps-1" style="font-size: 0.75rem; font-weight: 600;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Seksi II: Kredensial Sistem --}}
                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-light">
                        <i class="bi bi-shield-lock text-teal fs-5"></i>
                        <h6 class="font-heading fw-bold mb-0" style="letter-spacing: -0.2px; font-size: 1.05rem;">Kredensial Akun Login</h6>
                    </div>

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark text-uppercase">Username <span class="text-danger">*</span></label>
                            <div class="input-group input-bento-group @error('username') is-invalid-group @enderror">
                                <span class="input-group-text input-group-bento-text"><i class="bi bi-person-badge text-muted"></i></span>
                                <input type="text" name="username" class="form-control form-bento-input ps-1" placeholder="Tentukan nama pengguna unik" value="{{ old('username', $siswa->username) }}" required>
                            </div>
                            @error('username')
                                <div class="invalid-feedback d-block mt-1 ps-1" style="font-size: 0.75rem; font-weight: 600;">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark text-uppercase mb-1">Password Baru</label>
                            <div class="input-group input-bento-group @error('password') is-invalid-group @enderror">
                                <span class="input-group-text input-group-bento-text"><i class="bi bi-key text-muted"></i></span>
                                {{-- Input Password --}}
                                <input type="password" name="password" id="password" class="form-control form-bento-input ps-1" placeholder="Masukkan password baru jika ingin diubah" minlength="6">
                                {{-- Tombol Intip Password Mata --}}
                                <button class="btn" type="button" id="togglePassword" style="background-color: #f4f1ea; border: none; color: #64748b; transition: all 0.2s; padding-right: 14px; padding-left: 14px; border-radius: 0 !important;">
                                    <i class="bi bi-eye-fill" id="eyeIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block mt-1 ps-1" style="font-size: 0.75rem; font-weight: 600;">{{ $message }}</div>
                            @else
                                <div class="form-text text-muted mt-1.5" style="font-size: 0.78rem;">
                                    <i class="bi bi-info-circle me-1"></i>Biarkan kosong jika tidak ingin mengubah password. Minimal <strong class="text-dark">6 karakter</strong>.
                                </div>
                            @enderror
                        </div>
                        
                        {{-- Tombol Aksi Kontrol --}}
                        <div class="col-12 d-flex gap-2 justify-content-end border-top border-light pt-3 mt-4">
                            <a href="{{ route('siswa.index') }}" class="btn btn-sm btn-light border btn-bento px-4 py-2" style="font-weight: 600;">Batal</a>
                            <button type="submit" class="btn btn-sm btn-teal btn-bento px-4 py-2 d-inline-flex align-items-center gap-1.5 shadow-sm">
                                <i class="bi bi-cloud-arrow-up-fill fs-6"></i> Update Data Siswa
                            </button>
                        </div>
                    </div>
                </form>
                
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#password');
        const eyeIcon = document.querySelector('#eyeIcon');

        togglePassword.addEventListener('click', function () {
            // Ubah type input password ke text atau sebaliknya
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Ubah ikon mata sesuai keadaan
            if (type === 'text') {
                eyeIcon.classList.remove('bi-eye-fill');
                eyeIcon.classList.add('bi-eye-slash-fill');
                this.style.color = '#14b8a6'; // Aksen teal aktif saat password terlihat
                this.style.backgroundColor = '#ffffff';
            } else {
                eyeIcon.classList.remove('bi-eye-slash-fill');
                eyeIcon.classList.add('bi-eye-fill');
                this.style.color = '#64748b'; // Kembali ke warna bawaan
                this.style.backgroundColor = '#f4f1ea';
            }
        });
    });
</script>
@endsection