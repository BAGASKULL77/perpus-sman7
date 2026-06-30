@extends('layouts.siswa')
@section('title', 'Ajukan Peminjaman — SmartLib 7')

@section('content')

{{-- PEMBUNGKUS UTAMA: Background Rak Buku Penuh --}}
<div class="portal-full-screen-bg shadow-lg mb-5" 
     style="background: linear-gradient(to bottom, rgba(26, 20, 14, 0.75), rgba(15, 12, 9, 0.85)), url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?q=80&w=1600&auto=format&fit=crop'); 
            background-size: cover; 
            background-position: center; 
            background-attachment: local;
            border-radius: 28px; 
            padding: 30px;
            border: 1px solid #3e3327;">

    {{-- 1. Header Halaman (Ivory Style) --}}
    <div class="card mb-4 border-0 shadow-sm text-dark" style="background: #fbf9f4; border-radius: 20px; border-bottom: 4px solid #dcd3be !important;">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-dark text-white rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border: 1px solid #3e3327;">
                    <i class="bi bi-send-plus fs-4"></i>
                </div>
                <div>
                    <h4 class="fw-black text-dark mb-1" style="letter-spacing: -0.5px;">Ajukan Peminjaman Buku</h4>
                    <p class="text-muted mb-0 small">Pilih buku pilihanmu dari daftar di bawah ini, lalu kirimkan permintaan sirkulasi langsung ke meja petugas.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Alert: Punya Peminjaman Aktif (Restrukturisasi Visual Lebih Tegas) --}}
    @if($peminjamanAktif > 0)
    <div class="alert border-0 p-4 mb-4 shadow-md" style="background: #fff5f5; border-left: 5px solid #dc2626 !important; border-radius: 20px;">
        <div class="d-flex align-items-start gap-3">
            <i class="bi bi-exclamation-triangle-fill text-danger fs-3 mt-0.5 animate-pulse"></i>
            <div>
                <strong class="text-danger d-block mb-1" style="font-size: 1.05rem;">Kamu Masih Memiliki Peminjaman Aktif!</strong>
                <span class="text-danger-emphasis small d-block" style="font-size: 0.88rem; line-height: 1.6;">
                    Sistem mendeteksi bahwa kamu belum mengembalikan buku pada sirkulasi sebelumnya. Sesuai regulasi, kamu tidak diizinkan mengajukan peminjaman baru sebelum mengembalikan seluruh tanggungan buku yang sedang dibawa.
                </span>
                <a href="{{ route('siswa.portal.dashboard') }}" class="btn btn-sm btn-danger mt-3 px-3 py-2 fw-bold" style="border-radius: 8px; font-size: 0.8rem;">
                    <i class="bi bi-arrow-left-circle me-1"></i> Periksa Peminjaman Aktif Saya
                </a>
            </div>
        </div>
    </div>
    @endif

    {{-- 3. Alert: Sudah Ada Permintaan Menunggu --}}
    @if($permintaanMenunggu)
    <div class="card p-4 mb-4 shadow-md content-panel-premium">
        <div class="d-flex align-items-start gap-3">
            <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-circle border border-warning border-opacity-30 animate-pulse"
                 style="width: 48px; height: 48px; background: #fef3c7;">
                <i class="bi bi-hourglass-split text-warning fs-4"></i>
            </div>
            <div class="flex-grow-1">
                <h5 class="fw-bold text-dark mb-1">Permintaan Kamu Sedang Menunggu Konfirmasi</h5>
                <p class="text-muted small mb-3">Antrean reservasi berhasil dicatat. Silakan bawa gawai atau temui petugas sirkulasi di perpustakaan untuk validasi fisik buku.</p>
                
                {{-- Daftar buku yang diminta --}}
                <div class="mb-3 p-3 rounded-3 box-inner-light">
                    <small class="text-muted fw-bold text-uppercase d-block mb-2" style="letter-spacing:.5px; font-size:.7rem;">
                        <i class="bi bi-journal-check me-1"></i>Buku dalam Keranjang Tunggu:
                    </small>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($permintaanMenunggu->buku() as $b)
                            <span class="badge bg-dark text-white border border-secondary px-3 py-2" style="font-size: .8rem; border-radius: 8px;">
                                <i class="bi bi-book me-1.5 text-warning"></i>{{ $b->judul }}
                            </span>
                        @endforeach
                    </div>
                </div>

                @if($permintaanMenunggu->catatan)
                <div class="mb-4 text-secondary small p-2.5 rounded border border-dashed border-secondary border-opacity-20 bg-white bg-opacity-50">
                    <i class="bi bi-chat-left-text-fill text-muted me-1.5"></i><strong>Catatan Kamu:</strong> "{{ $permintaanMenunggu->catatan }}"
                </div>
                @endif

                <form action="{{ route('siswa.portal.peminjaman.batal', $permintaanMenunggu) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin membatalkan permintaan peminjaman ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger px-3 py-2 fw-bold shadow-2xs" style="border-radius: 8px; font-size: 0.8rem;">
                        <i class="bi bi-x-circle me-1"></i>Batalkan Pengajuan Ini
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endif

    {{-- 4. Form Utama Ajukan Peminjaman --}}
    @if($peminjamanAktif === 0 && !$permintaanMenunggu)

        {{-- Flash Error Validasi --}}
        @if($errors->any())
        <div class="alert alert-danger border-0 p-3 mb-4 shadow-md" style="background:#fff5f5; border-left:5px solid #dc2626!important; border-radius:16px;">
            <div class="d-flex align-items-start">
                <i class="bi bi-exclamation-octagon-fill me-2 text-danger fs-5 mt-0.5"></i>
                <div class="w-100">
                    <strong class="text-danger small d-block mb-1">Gagal Mengirim Permintaan:</strong>
                    <ul class="mb-0 ps-3 text-danger fw-semibold small">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-11 col-xl-10">
                <div class="card p-4 p-md-5 shadow-md content-panel-premium">

                    {{-- Kotak Aturan Baku Perpustakaan --}}
                    <div class="alert border-0 p-3 mb-4 d-flex align-items-start box-inner-light" style="font-size: .86rem;">
                        <i class="bi bi-info-circle-fill me-3 text-dark fs-4 mt-0.5"></i>
                        <div class="text-secondary" style="line-height: 1.6;">
                            <span class="fw-bold text-dark d-block mb-1.5" style="font-size: 0.95rem;">Regulasi Batasan Pinjam Mandiri:</span>
                            <div class="row g-2 text-dark text-opacity-80">
                                <div class="col-md-6"><i class="bi bi-check-circle-fill text-success me-1.5"></i>Buku <strong>Literasi</strong> maksimal <strong>3 eksemplar</strong>.</div>
                                <div class="col-md-6"><i class="bi bi-check-circle-fill text-success me-1.5"></i>Buku <strong>Pelajaran</strong> kuota bebas (tak terbatas).</div>
                                <div class="col-md-6"><i class="bi bi-check-circle-fill text-success me-1.5"></i>Masa simpan pinjam maksimal <strong>7 hari kalender</strong>.</div>
                                <div class="col-md-6"><i class="bi bi-check-circle-fill text-success me-1.5"></i>Wajib verifikasi fisik buku ke petugas setelah kirim form.</div>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('siswa.portal.peminjaman.kirim') }}" method="POST">
                        @csrf

                        {{-- Section Pilih Buku --}}
                        <div class="mb-4">
                            <label class="form-label fw-black small text-dark text-uppercase mb-1" style="letter-spacing: 0.3px;">
                                Pilih Buku Yang Ingin Dipinjam <span class="text-danger">*</span>
                            </label>
                            <small class="text-muted d-block mb-3">
                                <i class="bi bi-info-square me-1"></i>Gunakan bilah cari di bawah untuk mempermudah, lalu centang kotak buku yang sesuai.
                            </small>

                            {{-- Form Pencarian Interaktif --}}
                            <div class="input-group mb-3 shadow-2xs" style="border-radius: 12px; overflow: hidden; border: 1px solid #eae2cc;">
                                <span class="input-group-text border-0 bg-white text-muted"><i class="bi bi-search"></i></span>
                                <input type="text" id="cariJudul" class="form-control form-control-md border-0 ps-1 py-2.5 text-dark"
                                       placeholder="Ketik kata kunci judul buku, kode, atau nama penulis..." style="font-size: 0.9rem; background: #ffffff;">
                            </div>

                            {{-- Kontainer Daftar Buku Scrollable --}}
                            <div id="daftarBuku" class="shadow-2xs" style="max-height: 400px; overflow-y: auto; border: 1px solid #eae2cc; border-radius: 16px; background: #ffffff;">
                                @php
                                    $literasiList   = $buku->where('jenis', 'literasi');
                                    $pelajaranList  = $buku->where('jenis', 'pelajaran');
                                @endphp

                                {{-- Sub-Group: Buku Literasi --}}
                                @if($literasiList->isNotEmpty())
                                    <div class="p-2.5 px-3 border-bottom sticky-top" style="z-index: 10; background: #f5f0e1;">
                                        <small class="fw-black text-dark text-uppercase" style="letter-spacing:.8px; font-size: 0.72rem;">
                                            📘 Koleksi Buku Literasi / Novel & Fiksi (Maks. 3 Buku)
                                        </small>
                                    </div>
                                    @foreach($literasiList as $b)
                                        <div class="d-flex align-items-center gap-3 p-3 border-bottom buku-item"
                                             style="cursor:pointer;" onclick="handleRowClick(event, this)">
                                            <input type="checkbox" name="buku_ids[]" value="{{ $b->id_buku }}"
                                                   class="form-check-input mt-0 checked-box-dark buku-literasi flex-shrink-0"
                                                   style="width:20px; height:20px;"
                                                   {{ in_array($b->id_buku, (array)old('buku_ids',[])) ? 'checked' : '' }}>
                                            <div class="flex-grow-1 min-w-0">
                                                <div class="fw-bold text-truncate mb-0.5 text-dark" style="font-size:.9rem;">{{ $b->judul }}</div>
                                                <div class="text-muted small text-truncate" style="font-size: 0.78rem;">
                                                    <i class="bi bi-person-circle me-1 opacity-60"></i>{{ $b->pengarang ?? 'Penulis tidak terdata' }}
                                                </div>
                                            </div>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-20 px-2.5 py-1.5"
                                                  style="font-size:0.72rem; font-weight:700; border-radius:6px; white-space:nowrap;">
                                                {{ $b->stok }} Eks Tersedia
                                            </span>
                                        </div>
                                    @endforeach
                                @endif

                                {{-- Sub-Group: Buku Pelajaran --}}
                                @if($pelajaranList->isNotEmpty())
                                    <div class="p-2.5 px-3 border-bottom border-top sticky-top" style="z-index: 10; background: #f5f0e1;">
                                        <small class="fw-black text-dark text-uppercase" style="letter-spacing:.8px; font-size: 0.72rem;">
                                            📙 Buku Paket Pelajaran / Penunjang Kurikulum (Bebas Kuota)
                                        </small>
                                    </div>
                                    @foreach($pelajaranList as $b)
                                        <div class="d-flex align-items-center gap-3 p-3 border-bottom buku-item"
                                             style="cursor:pointer;" onclick="handleRowClick(event, this)">
                                            <input type="checkbox" name="buku_ids[]" value="{{ $b->id_buku }}"
                                                   class="form-check-input mt-0 checked-box-dark flex-shrink-0"
                                                   style="width:20px; height:20px;"
                                                   {{ in_array($b->id_buku, (array)old('buku_ids',[])) ? 'checked' : '' }}>
                                            <div class="flex-grow-1 min-w-0">
                                                <div class="fw-bold text-truncate mb-0.5 text-dark" style="font-size:.9rem;">{{ $b->judul }}</div>
                                                <div class="text-muted small text-truncate" style="font-size: 0.78rem;">
                                                    <i class="bi bi-person-circle me-1 opacity-60"></i>{{ $b->pengarang ?? 'Penulis tidak terdata' }}
                                                </div>
                                            </div>
                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-20 px-2.5 py-1.5"
                                                  style="font-size:0.72rem; font-weight:700; border-radius:6px; white-space:nowrap;">
                                                {{ $b->stok }} Eks Tersedia
                                            </span>
                                        </div>
                                    @endforeach
                                @endif

                                @if($buku->isEmpty())
                                    <div class="text-center text-muted py-5">
                                        <i class="bi bi-journal-x fs-1 d-block text-secondary opacity-40 mb-2"></i>
                                        <span class="small fw-medium">Arsip database buku kosong atau tidak ditemukan.</span>
                                    </div>
                                @endif
                            </div>

                            {{-- Footer Pencitung Status Pemilihan Buku --}}
                            <div class="d-flex justify-content-between align-items-center mt-3 px-1">
                                <div class="small fw-bold text-dark text-opacity-80">
                                    Total Buku Terpilih: <span id="jumlahDipilih" class="badge bg-dark ms-1 px-3 py-1.5 rounded-3 fw-bold" style="font-size: 0.8rem;">0</span>
                                </div>
                                <div id="warningLiterasi" class="badge bg-danger text-white p-2 fw-bold d-none animate-pulse" style="border-radius: 8px; font-size: 0.75rem;">
                                    <i class="bi bi-exclamation-circle-fill me-1"></i> Kuota Batas Buku Literasi Penuh!
                                </div>
                            </div>
                        </div>

                        {{-- Kolom Catatan Tambahan --}}
                        <div class="mb-4">
                            <label class="form-label fw-black small text-dark text-uppercase mb-1" style="letter-spacing: 0.3px;">
                                Catatan Keperluan (Opsional)
                            </label>
                            <textarea name="catatan" class="form-control text-dark border shadow-2xs" rows="3"
                                      placeholder="Tulis pesan atau info tambahan ke petugas sirkulasi jika ada..."
                                      style="border-radius: 12px; border-color: #eae2cc !important; font-size: .88rem; resize:none; background: #ffffff;">{{ old('catatan') }}</textarea>
                        </div>

                        {{-- Tombol Navigasi Bawah --}}
                        <div class="d-flex gap-2 justify-content-end border-top border-secondary border-opacity-10 pt-4 mt-3">
                            <a href="{{ route('siswa.portal.katalog') }}" class="btn btn-outline-dark px-4 py-2.5 fw-bold d-inline-flex align-items-center gap-2" style="border-radius: 12px; font-size: 0.85rem;">
                                <i class="bi bi-arrow-left"></i> Kembali ke Katalog
                            </a>
                            <button type="submit" id="btnKirim" class="btn btn-dark px-4 py-2.5 fw-black d-inline-flex align-items-center gap-2 shadow-sm" style="border-radius: 12px; font-size: 0.85rem;">
                                <i class="bi bi-send-fill text-warning"></i> Kirim Permintaan Pinjam
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- STYLING PREMIUM (Khusus Injeksi Visual) --}}
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

.portal-full-screen-bg {
    font-family: 'Plus Jakarta Sans', -apple-system, sans-serif !important;
}

/* Panel Premium Bertemakan Ivory Cream Cerah Kontras Tinggi */
.content-panel-premium {
    background: #fbf9f4 !important;
    border: 1px solid #e5dec9 !important;
    border-radius: 24px !important;
}

/* Box Konten Bagian Dalam */
.box-inner-light {
    background: #f5f0e1 !important;
    border: 1px solid #eae2cc !important;
    border-radius: 14px;
}

.fw-black {
    font-weight: 800 !important;
}

.shadow-md {
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35) !important;
}

.shadow-2xs {
    box-shadow: 0 2px 5px rgba(0,0,0,0.03) !important;
}

/* Interaksi Baris Buku Saat Diarahkan/Dicentang */
.buku-item { 
    transition: all 0.15s ease; 
}
.buku-item:hover { 
    background-color: #fcfbf7 !important; 
}
.buku-item:has(input:checked) { 
    background-color: #f4edd9 !important;
    border-left: 4px solid #3e3327 !important;
}

/* Kustomisasi Tampilan Form Checkbox */
.checked-box-dark:checked {
    background-color: #1a140e !important;
    border-color: #1a140e !important;
}

.animate-pulse {
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.04); }
    100% { transform: scale(1); }
}
</style>

@endsection

@section('styles')
{{-- Menjaga stack tag style bawaan agar tetap valid terkompilasi laravel --}}
@endsection

@section('scripts')
<script>
    function handleRowClick(event, rowElement) {
        if (event.target.tagName === 'INPUT') return;
        const checkbox = rowElement.querySelector('input[type="checkbox"]');
        if (checkbox.disabled) return;
        checkbox.checked = !checkbox.checked;
        checkbox.dispatchEvent(new Event('change'));
    }

    document.getElementById('cariJudul')?.addEventListener('input', function() {
        const q = this.value.toLowerCase();
        document.querySelectorAll('.buku-item').forEach(el => {
            el.style.display = el.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });

    function updateCount() {
        const total = document.querySelectorAll('input[name="buku_ids[]"]:checked').length;
        const el = document.getElementById('jumlahDipilih');
        if (el) el.textContent = total;

        const checkedLit = document.querySelectorAll('input.buku-literasi:checked').length;
        const warning = document.getElementById('warningLiterasi');
        const unchecked = document.querySelectorAll('input.buku-literasi:not(:checked)');

        if (checkedLit >= 3) {
            warning?.classList.remove('d-none');
            unchecked.forEach(cb => {
                cb.disabled = true;
                const row = cb.closest('.buku-item');
                row.style.opacity = '0.4';
                row.style.pointerEvents = 'none';
            });
        } else {
            warning?.classList.add('d-none');
            document.querySelectorAll('input.buku-literasi').forEach(cb => {
                cb.disabled = false;
                const row = cb.closest('.buku-item');
                row.style.opacity = '1';
                row.style.pointerEvents = 'auto';
            });
        }
    }

    document.querySelectorAll('input[name="buku_ids[]"]').forEach(cb => {
        cb.addEventListener('change', updateCount);
    });

    // Jalankan kalkulasi inisiasi awal saat load halaman
    updateCount();
</script>
@endsection