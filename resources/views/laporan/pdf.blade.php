<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan SmartLib 7 — {{ $namaBulan }} {{ $tahun }}</title>
<style>
    /* ── Reset & Aturan Cetak Halaman ── */
    @page {
        size: A4 portrait;
        margin: 15mm 15mm 20mm 15mm;
    }
    
    * { 
        margin: 0; 
        padding: 0; 
        box-sizing: border-box; 
    }
    
    body {
        font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        font-size: 11px;
        color: #0f172a; /* Hitam pekat tebal untuk kontras maksimal */
        background: #fdfbf7; /* Latar gading/ivory cerah */
        line-height: 1.4;
        padding-bottom: 40px;
    }

    /* ── Bilah Alat Cetak (Hanya tampil di browser, sembunyi saat di-print) ── */
    .print-toolbar {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 25px;
        padding: 14px 18px;
        background: #f4f1ea;
        border-radius: 12px;
        border: 1px solid #e4e0d5;
    }
    .btn-print {
        background: #0f172a;
        color: #fdfbf7;
        border: none;
        padding: 10px 22px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.3px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    .btn-print:hover {
        background: #1e293b;
    }
    .toolbar-info {
        font-size: 11px;
        color: #64748b;
        font-weight: 500;
    }

    /* ── Header Dokumen / Kop Laporan ── */
    .header-container {
        display: table;
        width: 100%;
        border-bottom: 2px solid #0f172a;
        padding-bottom: 14px;
        margin-bottom: 25px;
    }
    .header-logo-cell {
        display: table-cell;
        width: 65px;
        vertical-align: middle;
    }
    .header-logo-placeholder {
        width: 52px;
        height: 52px;
        background: #0f172a;
        color: #fdfbf7;
        border-radius: 10px;
        text-align: center;
        line-height: 52px;
        font-size: 20px;
        font-weight: 700;
    }
    .header-text-cell {
        display: table-cell;
        vertical-align: middle;
        padding-left: 5px;
    }
    .title-main {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.4px;
        text-transform: uppercase;
    }
    .title-sub {
        font-size: 11px;
        color: #475569;
        font-weight: 500;
        margin-top: 2px;
    }

    /* ── Ringkasan Kinerja (Bento Grid Cetak) ── */
    .summary-table {
        width: 100%;
        margin-bottom: 25px;
        border-spacing: 8px 0;
        margin-left: -8px;
        margin-right: -8px;
    }
    .summary-card-cell {
        display: table-cell;
        width: 25%;
    }
    .summary-card {
        background: #fdfbf7;
        border: 1px solid #e4e0d5;
        border-radius: 10px;
        padding: 10px 14px;
    }
    .summary-label {
        font-size: 8px;
        text-transform: uppercase;
        color: #64748b;
        font-weight: 700;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    .summary-value {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
    }

    /* ── Blok Judul Bagian Tabel ── */
    .section-title {
        font-size: 12px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        display: flex;
        align-items: center;
    }

    /* ── Format Desain Tabel Premium ── */
    .report-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 30px;
        background: #fdfbf7;
    }
    .report-table th {
        background: #f4f1ea;
        color: #0f172a;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 8.5px;
        letter-spacing: 0.4px;
        padding: 9px 8px;
        border-bottom: 1.5px solid #e4e0d5;
        text-align: left;
    }
    .report-table td {
        padding: 9px 8px;
        border-bottom: 1px solid #e4e0d5;
        color: #0f172a;
        vertical-align: middle;
    }
    
    /* Striping baris tabel */
    .report-table collision:nth-child(even) {
        background-color: #fcfaf4;
    }

    /* Badges Versi Cetak */
    .badge-print {
        display: inline-block;
        font-size: 8px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 2px 6px;
        border-radius: 4px;
    }
    .badge-aktif { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
    .badge-terlambat { background: #fef2f2; color: #991b1b; border: 1px solid #fecdd3; }
    .badge-kembali { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }

    /* Kelas Utilitas Penjajaran Teks */
    .text-center { text-align: center !important; }
    .text-right { text-align: right !important; }
    
    .total-row {
        background: #f4f1ea !important;
        font-weight: 700;
    }
    .total-row td {
        border-top: 1.5px solid #e4e0d5;
        border-bottom: 1.5px solid #0f172a;
        font-size: 11px;
    }
    .denda-value {
        color: #b91c1c;
        font-weight: 700;
    }

    /* ── Layout Tanda Tangan Administrasi ── */
    .signature-container {
        display: table;
        width: 100%;
        margin-top: 40px;
        page-break-inside: avoid;
    }
    .signature-space-cell {
        display: table-cell;
        width: 60%;
    }
    .signature-box-cell {
        display: table-cell;
        width: 40%;
        text-align: center;
    }
    .signature-date {
        margin-bottom: 50px;
        color: #475569;
    }
    .signature-line {
        font-weight: 700;
        color: #0f172a;
        text-decoration: underline;
    }
    .signature-sub {
        font-size: 10px;
        color: #64748b;
        margin-top: 2px;
    }

    /* ── Aturan Media Cetak Fisik ── */
    @media print {
        .print-toolbar { display: none !important; }
        body { background: #ffffff; padding: 0; }
        .summary-card { background: #ffffff !important; }
    }
</style>
</head>
<body>

    {{-- Bilah Alat Cetak Browser (Otomatis Hilang Saat Di-print) --}}
    <div class="print-toolbar">
        <button class="btn-print" onclick="window.print()">
            Cetak Dokumen Laporan
        </button>
        <span class="toolbar-info">
            <i class="bi bi-info-circle"></i> Gunakan opsi printer target "Save as PDF" jika ingin menyimpan laporan secara digital.
        </span>
    </div>

    {{-- Header Dokumen / Kop Surat Laporan --}}
    <div class="header-container">
        <div class="header-logo-cell">
            <div class="header-logo-placeholder">SL</div>
        </div>
        <div class="header-text-cell">
            <h1 class="title-main">SmartLib 7 — Laporan Bulanan</h1>
            <div class="title-sub">Arsip Rekapitulasi Sirkulasi Perpustakaan Periode: <strong>{{ $namaBulan }} {{ $tahun }}</strong></div>
        </div>
    </div>

    {{-- Ringkasan Indikator Kinerja Utama (Bento Cards Row) --}}
    <table class="summary-table">
        <tr>
            <td class="summary-card-cell">
                <div class="summary-card">
                    <div class="summary-label">Total Peminjaman</div>
                    <div class="summary-value">{{ $peminjaman->count() }} Transaksi</div>
                </div>
            </td>
            <td class="summary-card-cell">
                <div class="summary-card">
                    <div class="summary-label">Total Pengembalian</div>
                    <div class="summary-value">{{ $pengembalian->count() }} Transaksi</div>
                </div>
            </td>
            <td class="summary-card-cell">
                <div class="summary-card">
                    <div class="summary-label">Kasus Terlambat</div>
                    <div class="summary-value" style="color: #b91c1c;">{{ $totalTerlambat }} Kasus</div>
                </div>
            </td>
            <td class="summary-card-cell">
                <div class="summary-card">
                    <div class="summary-label">Pendapatan Denda</div>
                    <div class="summary-value" style="color: #16a34a;">Rp {{ number_format($totalDenda, 0, ',', '.') }}</div>
                </div>
            </td>
        </tr>
    </table>

    {{-- SEKSI I: TABEL LOG DATA PEMINJAMAN --}}
    <h2 class="section-title">I. Log Rekam Jejak Peminjaman Buku</h2>
    <table class="report-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 5%">No</th>
                <th style="width: 25%">Nama Anggota</th>
                <th style="width: 40%">Judul Buku Kategori</th>
                <th style="width: 10%">Tgl Pinjam</th>
                <th style="width: 10%">Batas Waktu</th>
                <th class="text-right" style="width: 10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $i => $p)
            <tr>
                <td class="text-center" style="font-weight: 700; color: #64748b;">{{ $i + 1 }}</td>
                <td>
                    <div style="font-weight: 700;">{{ $p->siswa->nama ?? '-' }}</div>
                    <div style="color: #64748b; font-size: 9.5px; margin-top: 1px;">Kelas {{ $p->siswa->kelas ?? '' }}</div>
                </td>
                <td>
                    @foreach($p->detailPeminjaman as $d)
                        <div style="margin-bottom: 2px;">• {{ $d->buku->judul ?? '-' }}</div>
                    @endforeach
                </td>
                <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                <td>{{ $p->tanggal_kembali->format('d/m/Y') }}</td>
                <td class="text-right">
                    @if($p->status === 'dipinjam')
                        @if($p->isTerlambat())
                            <span class="badge-print badge-terlambat">Terlambat</span>
                        @else
                            <span class="badge-print badge-aktif">Aktif</span>
                        @endif
                    @else
                        <span class="badge-print badge-kembali">Kembali</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center" style="color: #64748b; padding: 20px;">
                    Tidak ada rekaman transaksi peminjaman aktif terdaftar untuk periode saat ini
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- SEKSI II: TABEL LOG DATA PENGEMBALIAN --}}
    <h2 class="section-title">II. Log Rekam Jejak Pengembalian & Konfirmasi Buku</h2>
    <table class="report-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 5%">No</th>
                <th style="width: 25%">Nama Anggota</th>
                <th style="width: 15%">Tgl Dikembalikan</th>
                <th style="width: 20%">Durasi Keterlambatan</th>
                <th style="width: 20%">Kondisi Fisik Buku</th>
                <th class="text-right" style="width: 15%">Kalkulasi Denda</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengembalian as $i => $k)
            <tr>
                <td class="text-center" style="font-weight: 700; color: #64748b;">{{ $i + 1 }}</td>
                <td>
                    <div style="font-weight: 700;">{{ $k->peminjaman->siswa->nama ?? '-' }}</div>
                    <div style="color: #64748b; font-size: 9.5px; margin-top: 1px;">Kelas {{ $k->peminjaman->siswa->kelas ?? '' }}</div>
                </td>
                <td>{{ $k->tanggal_kembali_real ? $k->tanggal_kembali_real->format('d/m/Y') : '-' }}</td>
                <td>
                    @if(($k->hari_terlambat ?? 0) > 0)
                        <span class="badge-print badge-terlambat" style="font-weight: 700;">{{ $k->hari_terlambat }} hari</span>
                    @else
                        <span class="badge-print badge-kembali">Tepat Waktu</span>
                    @endif
                </td>
                <td style="font-weight: 600;">
                    {{ ucfirst(str_replace('_', ' ', $k->kondisi_buku ?? '-')) }}
                </td>
                <td class="text-right {{ ($k->denda ?? 0) > 0 ? 'denda-value' : '' }}" style="font-weight: 600;">
                    @if(($k->denda ?? 0) > 0)
                        Rp {{ number_format($k->denda, 0, ',', '.') }}
                    @else
                        –
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center" style="color: #64748b; padding: 20px;">
                    Tidak ada rekaman transaksi sirkulasi pengembalian buku terdaftar untuk periode ini
                </td>
            </tr>
            @endforelse

            {{-- Baris Akumulasi Total Finansial Laporan --}}
            <tr class="total-row">
                <td colspan="5" class="text-right" style="padding-right: 15px;">Total Akumulasi Penerimaan Kas Denda:</td>
                <td class="text-right denda-value" style="font-size: 12px;">Rp {{ number_format($totalDenda, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    {{-- Layout Area Tanda Tangan Lapangan Kontrol --}}
    <div class="signature-container">
        <div class="signature-space-cell"></div>
        <div class="signature-box-cell">
            <div class="signature-date">Pontianak, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</div>
            <div class="signature-line" style="margin-bottom: 2px;">{{ auth()->user()->name ?? 'Kepala Pustakawan' }}</div>
            <div class="signature-sub">NIP. ————————</div>
        </div>
    </div>

</body>
</html>