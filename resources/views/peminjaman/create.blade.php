@extends('layouts.app')
@section('title', 'Catat Peminjaman')
@section('page_title', 'Catat Peminjaman Baru')

@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />

<style>
    .buku-item { transition: background-color 0.15s ease; }
    .buku-item:hover { background-color: #f8fafc; }
    .buku-item:has(input:checked) { background-color: #f1f5f9; }
    .input-group:focus-within { border-color: var(--sl-accent); }
    .sticky-top { background-color: #f8fafc !important; }

    /* Custom style Choices.js agar serasi dengan Bootstrap */
    .choices__inner {
        background-color: #fff !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        padding: 6px 12px !important;
        min-height: 43px !important;
        font-size: 0.9rem;
    }
    .choices__list--dropdown {
        border-radius: 10px !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
    }
    .choices__list--dropdown .choices__item--selectable.is-highlighted {
        background-color: var(--sl-accent, #2563eb) !important;
        color: #fff !important;
    }
</style>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4 shadow-sm" style="border-radius: 16px;">
            
            {{-- Flash Alert Validasi Server --}}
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

            {{-- Kotak Regulasi Sirkulasi --}}
            <div class="alert alert-info border-0 p-3 mb-4 d-flex align-items-start" style="background: #f0f9ff; border-left: 4px solid #0284c7 !important; border-radius: 12px; font-size: .86rem;">
                <i class="bi bi-info-circle-fill me-2.5 text-info fs-5 mt-0.5"></i>
                <div class="text-secondary" style="line-height: 1.5;">
                    <span class="fw-bold text-dark d-block mb-1">Aturan Sirkulasi Perpustakaan:</span>
                    * Buku <strong class="text-dark">Literasi</strong> maksimal dapat dipinjam sebanyak <strong class="text-primary">3 buku</strong>.<br>
                    * Buku <strong class="text-dark">Pelajaran</strong> jumlahnya <strong class="text-success">tidak dibatasi</strong>.<br>
                    * Batas waktu durasi peminjaman standar adalah <strong class="text-danger">7 hari kalender</strong>.
                </div>
            </div>

            <form action="{{ route('peminjaman.store') }}" method="POST">
                @csrf
                
                {{-- Komponen Seleksi Siswa dengan Fitur Search --}}
                <div class="mb-4">
                    <label class="form-label fw-bold small text-secondary text-uppercase mb-2">Pilih Anggota / Siswa <span class="text-danger">*</span></label>
                    <div>
                        <select name="id_siswa" id="selectSiswaSearch" class="form-select" required>
                            <option value="">-- Cari Nama Siswa / Kelas --</option>
                            @foreach($siswa as $s)
                                <option value="{{ $s->id_siswa }}" {{ old('id_siswa') == $s->id_siswa ? 'selected' : '' }}>
                                    {{ $s->nama }} — ( Kelas {{ $s->kelas }} )
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Komponen Pilihan Koleksi Buku --}}
                <div class="mb-4">
                    <label class="form-label fw-bold small text-secondary text-uppercase mb-1">Pilih Koleksi Buku <span class="text-danger">*</span></label>
                    <small class="text-muted d-block mb-2.5"><i class="bi bi-cursor-fill me-1"></i>Centang item pada daftar bawah. Jenis literasi dibatasi sistem maks. 3 buku.</small>

                    {{-- Fitur Filter Pencarian Judul Seketika --}}
                    <div class="input-group mb-2 shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <span class="input-group-text border-end-0 bg-white py-1.5"><i class="bi bi-search text-muted small"></i></span>
                        <input type="text" id="cariJudul" class="form-control form-control-sm border-start-0 ps-1 py-1.5" placeholder="Ketik judul buku atau nama pengarang untuk memfilter...">
                    </div>

                    {{-- Wadah Container List Buku Scrollable --}}
                    <div class="shadow-sm" style="max-height:340px; overflow-y:auto; border:1px solid #e2e8f0; border-radius:12px; background: #fff;" id="daftarBuku">
                        @php
                            $literasiList = $buku->where('jenis','literasi');
                            $pelajaranList = $buku->where('jenis','pelajaran');
                        @endphp

                        {{-- Section: Buku Literasi --}}
                        @if($literasiList->isNotEmpty())
                            <div class="p-2 px-3 bg-light border-bottom sticky-top" style="z-index: 10;">
                                <small class="fw-bold text-dark text-uppercase opacity-75" style="letter-spacing:.6px; font-size: 0.7rem;">📚 Buku Literasi (Maksimal 3)</small>
                            </div>
                            @foreach($literasiList as $b)
                                <div class="d-flex align-items-center gap-3 p-2.5 px-3 border-bottom buku-item transition-all" style="cursor:pointer;" onclick="handleRowClick(event, this)">
                                    <input type="checkbox" name="buku_ids[]" value="{{ $b->id_buku }}" class="form-check-input mt-0 buku-literasi flex-shrink-0" style="width: 18px; height: 18px;" {{ in_array($b->id_buku, (array)old('buku_ids',[])) ? 'checked' : '' }}>
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="text-truncate fw-semibold mb-0.5" style="font-size:.86rem; color:#1e293b;">{{ $b->judul }}</div>
                                        <div class="text-muted text-truncate small"><i class="bi bi-pen-fill me-1 opacity-50"></i>{{ $b->pengarang ?? 'Pengarang tidak tercatat' }}</div>
                                    </div>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 0.7rem; font-weight: 700; border-radius: 6px;">{{ $b->stok }} Eks</span>
                                </div>
                            @endforeach
                        @endif

                        {{-- Section: Buku Pelajaran --}}
                        @if($pelajaranList->isNotEmpty())
                            <div class="p-2 px-3 bg-light border-bottom border-top sticky-top" style="z-index: 10; margin-top: -1px;">
                                <small class="fw-bold text-dark text-uppercase opacity-75" style="letter-spacing:.6px; font-size: 0.7rem;">📖 Buku Pelajaran (Bebas Kuota)</small>
                            </div>
                            @foreach($pelajaranList as $b)
                                <div class="d-flex align-items-center gap-3 p-2.5 px-3 border-bottom buku-item transition-all" style="cursor:pointer;" onclick="handleRowClick(event, this)">
                                    <input type="checkbox" name="buku_ids[]" value="{{ $b->id_buku }}" class="form-check-input mt-0 flex-shrink-0" style="width: 18px; height: 18px;" {{ in_array($b->id_buku, (array)old('buku_ids',[])) ? 'checked' : '' }}>
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="text-truncate fw-semibold mb-0.5" style="font-size:.86rem; color:#1e293b;">{{ $b->judul }}</div>
                                        <div class="text-muted text-truncate small"><i class="bi bi-pen-fill me-1 opacity-50"></i>{{ $b->pengarang ?? 'Pengarang tidak tercatat' }}</div>
                                    </div>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1" style="font-size: 0.7rem; font-weight: 700; border-radius: 6px;">{{ $b->stok }} Eks</span>
                                </div>
                            @endforeach
                        @endif

                        @if($buku->isEmpty())
                            <div class="text-center text-muted py-5">
                                <i class="bi bi-journal-x fs-2 d-block text-muted opacity-50 mb-2"></i>
                                Data koleksi buku perpustakaan belum tersedia
                            </div>
                        @endif
                    </div>
                    
                    {{-- Status Counter Terpilih --}}
                    <div class="d-flex justify-content-between align-items-center mt-2 px-1">
                        <small class="text-secondary fw-medium">Total buku dipilih: <span id="jumlahDipilih" class="badge bg-dark ms-1 px-2 py-1 fs-7 rounded-3">0</span></small>
                        <small id="warningLiterasi" class="text-danger fw-semibold d-none"><i class="bi bi-exclamation-circle-fill me-1"></i>Buku literasi sudah mencapai batas maksimal!</small>
                    </div>
                </div>

                {{-- Action Trigger Buttons --}}
                <div class="d-flex gap-2 justify-content-end border-top pt-3 mt-4">
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-outline-secondary px-3 py-2 fw-semibold" style="border-radius: 10px;">Batal</a>
                    <button type="submit" id="btnSimpan" class="btn btn-sm btn-primary px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1.5" style="border-radius: 10px;">
                        <i class="bi bi-cloud-arrow-up-fill fs-6"></i> Simpan Peminjaman
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mengubah select html biasa menjadi searchable input dropdown
        const element = document.getElementById('selectSiswaSearch');
        const choices = new Choices(element, {
            searchEnabled: true,
            searchPlaceholderValue: 'Ketik nama siswa atau kelas untuk mencari...',
            noResultsText: 'Siswa tidak ditemukan',
            itemSelectText: 'Klik untuk memilih',
            allowHTML: false
        });

        // Inisialisasi hitungan awal buku terpilih
        updateCount();
    });

    // Penanganan Klik Baris yang Aman dari Double-Trigger Checkbox
    function handleRowClick(event, rowElement) {
        if (event.target.tagName === 'INPUT') {
            return; 
        }
        const checkbox = rowElement.querySelector('input[type="checkbox"]');
        checkbox.checked = !checkbox.checked;
        checkbox.dispatchEvent(new Event('change'));
    }

    // Penapis Pencarian Judul & Pengarang secara Realtime
    document.getElementById('cariJudul').addEventListener('input', function() {
        const q = this.value.toLowerCase();
        document.querySelectorAll('.buku-item').forEach(el => {
            el.style.display = el.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });

    // Perhitungan Jumlah Pilihan dan Validasi Batas Aturan Literasi
    function updateCount() {
        const totalChecked = document.querySelectorAll('input[name="buku_ids[]"]:checked').length;
        document.getElementById('jumlahDipilih').textContent = totalChecked;

        const checkedLiterasi = document.querySelectorAll('input.buku-literasi:checked').length;
        const warningBox = document.getElementById('warningLiterasi');
        const uncheckedsLiterasi = document.querySelectorAll('input.buku-literasi:not(:checked)');

        if (checkedLiterasi >= 3) {
            warningBox.classList.remove('d-none');
            uncheckedsLiterasi.forEach(cb => {
                cb.disabled = true;
                cb.closest('.buku-item').style.opacity = '0.5';
                cb.closest('.buku-item').style.pointerEvents = 'none';
            });
        } else {
            warningBox.classList.add('d-none');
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
</script>
@endsection