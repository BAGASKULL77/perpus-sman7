@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
{{-- Header Welcome Sub-Sistem Admin --}}
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="fw-extrabold text-dark mb-1" style="letter-spacing: -0.5px;">Sistem Informasi Perpustakaan SMAN 7 Pontianak</h4>
        <p class="text-secondary small mb-0 d-flex align-items-center gap-2">
            <span class="badge bg-primary-subtle text-primary fw-semibold px-2.5 py-1" style="border-radius: 6px;">
                <i class="bi bi-shield-check me-1"></i>Panel Administrator
            </span>
            <span class="opacity-50">|</span>
            <span><i class="bi bi-clock me-1 text-muted"></i>Ringkasan data analitik per: <strong>{{ now()->translatedFormat('d F Y') }}</strong></span>
        </p>
    </div>
</div>

{{-- Baris Metrik Statistik Utama Perpustakaan --}}
<div class="row g-4">
    {{-- Metrik I: Total Judul Koleksi Buku --}}
    <div class="col-md-4">
        <div class="card bg-white p-3.5 shadow-sm h-100 border-0 border-start border-primary border-4" style="border-radius: 12px;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary text-uppercase font-monospace tracking-wider d-block mb-1" style="font-size: 0.68rem; font-weight: 700; letter-spacing: 0.5px;">
                        Total Koleksi Judul
                    </span>
                    <h2 class="fw-extrabold text-dark mb-0 font-monospace" style="letter-spacing: -0.5px;">120</h2>
                </div>
                <div class="bg-primary-subtle rounded-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background-color: #eff6ff; border: 1px solid #bfdbfe;">
                    <i class="bi bi-bookshelf text-primary fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Metrik II: Total Anggota Siswa Terdaftar --}}
    <div class="col-md-4">
        <div class="card bg-white p-3.5 shadow-sm h-100 border-0 border-start border-success border-4" style="border-radius: 12px;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary text-uppercase font-monospace tracking-wider d-block mb-1" style="font-size: 0.68rem; font-weight: 700; letter-spacing: 0.5px;">
                        Anggota Siswa Aktif
                    </span>
                    <h2 class="fw-extrabold text-dark mb-0 font-monospace" style="letter-spacing: -0.5px;">450</h2>
                </div>
                <div class="bg-success-subtle rounded-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background-color: #f0fdf4; border: 1px solid #bbf7d0;">
                    <i class="bi bi-people-fill text-success fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Metrik III: Total Buku Sedang Dipinjam --}}
    <div class="col-md-4">
        <div class="card bg-white p-3.5 shadow-sm h-100 border-0 border-start border-danger border-4" style="border-radius: 12px;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary text-uppercase font-monospace tracking-wider d-block mb-1" style="font-size: 0.68rem; font-weight: 700; letter-spacing: 0.5px;">
                        Sirkulasi Sedang Aktif
                    </span>
                    <h2 class="fw-extrabold text-dark mb-0 font-monospace" style="letter-spacing: -0.5px;">12</h2>
                </div>
                <div class="bg-danger-subtle rounded-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; background-color: #fef2f2; border: 1px solid #fca5a5;">
                    <i class="bi bi-journal-arrow-up text-danger fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Panel Pintasan Instruksi Operasional Admin --}}
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card p-4 bg-white text-center shadow-sm" style="border-radius: 16px; border: 1px dashed #cbd5e1;">
            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm border" style="width: 60px; height: 60px;">
                <i class="bi bi-sliders text-secondary fs-4"></i>
            </div>
            <h5 class="fw-bold text-dark mb-1.5" style="letter-spacing: -0.2px;">Pusat Kendali Sirkulasi & Data Master</h5>
            <p class="text-muted mx-auto mb-0 small" style="max-width: 540px; line-height: 1.5;">
                Gunakan bilah menu navigasi utama untuk memantau otentikasi akun, melakukan pendaftaran entitas siswa baru, memanipulasi stok inventaris buku, serta mengeksekusi pengembalian denda.
            </p>
        </div>
    </div>
</div>
@endsection