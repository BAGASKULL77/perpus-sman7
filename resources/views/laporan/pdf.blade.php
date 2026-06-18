<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan SmartLib 7 — {{ $namaBulan }} {{ $tahun }}</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
        font-family: Arial, sans-serif;
        font-size: 11px;
        color: #1e293b;
        padding: 24px;
        background: #fff;
    }

    /* ── Tombol Print (hanya tampil di layar) ── */
    .print-toolbar {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        padding: 12px 16px;
        background: #f1f5f9;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }
    .btn-print {
        background: #1a3a6c;
        color: #fff;
        border: none;
        padding: 10px 22px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }
    .btn-print:hover { background: #0d2144; }
    .btn-back {
        color: #64748b;
        font-size: 12px;
        text-decoration: none;
    }
    .btn-back:hover { color: #1a3a6c; }
    .print-hint {
        color: #94a3b8;
        font-size: 11px;
        margin-left: auto;
    }

    /* ── Header Laporan ── */
    .header {
        text-align: center;
        border-bottom: 3px solid #1a3a6c;
        padding-bottom: 12px;
        margin-bottom: 20px;
    }
    .header h2 { font-size: 16px; color: #1a3a6c; font-weight: 800; text-transform: uppercase; }
    .header h3 { font-size: 13px; color: #0d2144; margin: 4px 0; }
    .header p  { color: #64748b; font-size: 10px; margin-top: 4px; }

    /* ── Ringkasan Statistik ── */
    .stats-row {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }
    .stat-box {
        flex: 1;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 10px;
        text-align: center;
    }
    .stat-box .val { font-size: 22px; font-weight: 800; color: #1a3a6c; }
    .stat-box .val.danger { color: #dc2626; }
    .stat-box .lbl { font-size: 9px; color: #94a3b8; text-transform: uppercase; letter-spacing: .5px; margin-top: 2px; }

    /* ── Judul Seksi ── */
    h4 {
        font-size: 12px;
        color: #1a3a6c;
        margin: 16px 0 8px;
        border-left: 3px solid #2563eb;
        padding-left: 8px;
    }

    /* ── Tabel ── */
    table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
    th {
        background: #1a3a6c;
        color: #fff;
        padding: 7px 8px;
        font-size: 9px;
        text-align: left;
        letter-spacing: .3px;
    }
    td { padding: 6px 8px; border-bottom: 1px solid #f1f5f9; font-size: 10px; vertical-align: top; }
    tr:nth-child(even) td { background: #f8fafc; }
    tr.total-row td { background: #eff6ff; font-weight: 700; border-top: 2px solid #bfdbfe; }

    .badge-terlambat { color: #dc2626; font-weight: 700; }
    .badge-tepat     { color: #16a34a; font-weight: 600; }
    .badge-dipinjam  { color: #2563eb; font-weight: 600; }
    .denda           { color: #dc2626; font-weight: 700; }

    /* ── Footer ── */
    .footer {
        margin-top: 30px;
        border-top: 1px solid #e2e8f0;
        padding-top: 12px;
        display: flex;
        justify-content: space-between;
        color: #94a3b8;
        font-size: 9px;
    }

    /* ── Print: sembunyikan toolbar, optimalkan halaman ── */
    @media print {
        .print-toolbar { display: none !important; }
        body { padding: 10px; }
        .stats-row { break-inside: avoid; }
        table { page-break-inside: auto; }
        tr { page-break-inside: avoid; }
        thead { display: table-header-group; }
    }
</style>
</head>
<body>

{{-- Toolbar (tidak ikut dicetak) --}}
<div class="print-toolbar">
    <button class="btn-print" onclick="window.print()">
        🖨️ Cetak / Simpan PDF
    </button>
    <a href="{{ route('laporan.index', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn-back">
        ← Kembali ke Laporan
    </a>
    <span class="print-hint">Tips: Di dialog cetak, pilih "Save as PDF" untuk simpan file PDF</span>
</div>

{{-- Header --}}
<div class="header">
    <h2>Laporan Perpustakaan SmartLib 7</h2>
    <h3>SMA Negeri 7 Pontianak</h3>
    <p>Periode: {{ $namaBulan }} {{ $tahun }} &nbsp;|&nbsp; Dicetak: {{ now()->format('d/m/Y H:i') }} WIB</p>
</div>

{{-- Statistik ringkas --}}
<div class="stats-row">
    <div class="stat-box">
        <div class="val">{{ $peminjaman->count() }}</div>
        <div class="lbl">Total Peminjaman</div>
    </div>
    <div class="stat-box">
        <div class="val">{{ $pengembalian->count() }}</div>
        <div class="lbl">Total Pengembalian</div>
    </div>
    <div class="stat-box">
        <div class="val danger">{{ $totalTerlambat }}</div>
        <div class="lbl">Kasus Terlambat</div>
    </div>
    <div class="stat-box">
        <div class="val danger">{{ number_format($totalDenda, 0, ',', '.') }}</div>
        <div class="lbl">Total Denda (Rp)</div>
    </div>
</div>

{{-- Tabel Peminjaman --}}
<h4>DATA PEMINJAMAN</h4>
<table>
    <thead>
        <tr>
            <th style="width:4%">No</th>
            <th style="width:18%">Nama Siswa</th>
            <th style="width:8%">Kelas</th>
            <th>Buku Dipinjam</th>
            <th style="width:10%">Tgl Pinjam</th>
            <th style="width:10%">Tgl Kembali</th>
            <th style="width:10%">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($peminjaman as $i => $p)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ optional($p->siswa)->nama ?? '-' }}</td>
            <td>{{ optional($p->siswa)->kelas ?? '-' }}</td>
            <td>
                @foreach($p->detailPeminjaman as $d)
                    {{ optional($d->buku)->judul ?? '-' }}@if(!$loop->last), @endif
                @endforeach
            </td>
            <td>{{ $p->tanggal_pinjam ? $p->tanggal_pinjam->format('d/m/Y') : '-' }}</td>
            <td>{{ $p->tanggal_kembali ? $p->tanggal_kembali->format('d/m/Y') : '-' }}</td>
            <td>
                @if($p->status === 'dipinjam')
                    @if($p->isTerlambat())
                        <span class="badge-terlambat">Terlambat</span>
                    @else
                        <span class="badge-dipinjam">Dipinjam</span>
                    @endif
                @else
                    <span class="badge-tepat">Dikembalikan</span>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" style="text-align:center; color:#94a3b8; padding:16px">
                Tidak ada data peminjaman untuk periode ini
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

{{-- Tabel Pengembalian --}}
<h4>DATA PENGEMBALIAN</h4>
<table>
    <thead>
        <tr>
            <th style="width:4%">No</th>
            <th style="width:18%">Nama Siswa</th>
            <th style="width:8%">Kelas</th>
            <th style="width:11%">Tgl Kembali</th>
            <th style="width:11%">Hari Terlambat</th>
            <th style="width:12%">Kondisi Buku</th>
            <th style="width:12%">Denda (Rp)</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pengembalian as $i => $k)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ optional(optional($k->peminjaman)->siswa)->nama ?? '-' }}</td>
            <td>{{ optional(optional($k->peminjaman)->siswa)->kelas ?? '-' }}</td>
            <td>{{ $k->tanggal_kembali_real ? $k->tanggal_kembali_real->format('d/m/Y') : '-' }}</td>
            <td>
                @if(($k->hari_terlambat ?? 0) > 0)
                    <span class="badge-terlambat">{{ $k->hari_terlambat }} hari</span>
                @else
                    <span class="badge-tepat">Tepat Waktu</span>
                @endif
            </td>
            <td>{{ ucfirst(str_replace('_', ' ', $k->kondisi_buku ?? '-')) }}</td>
            <td class="{{ ($k->denda ?? 0) > 0 ? 'denda' : '' }}">
                @if(($k->denda ?? 0) > 0)
                    Rp {{ number_format($k->denda, 0, ',', '.') }}
                @else
                    –
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" style="text-align:center; color:#94a3b8; padding:16px">
                Tidak ada data pengembalian untuk periode ini
            </td>
        </tr>
        @endforelse

        {{-- Baris total --}}
        <tr class="total-row">
            <td colspan="6" style="text-align:right; padding-right:12px">Total Denda:</td>
            <td class="denda">Rp {{ number_format($totalDenda, 0, ',', '.') }}</td>
        </tr>
    </tbody>
</table>

{{-- Footer --}}
<div class="footer">
    <div>SmartLib 7 — Perpustakaan SMA Negeri 7 Pontianak</div>
    <div>Dokumen ini dibuat otomatis pada {{ now()->format('d F Y, H:i') }} WIB</div>
</div>

</body>
</html>