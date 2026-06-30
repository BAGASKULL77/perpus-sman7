<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SmartLib 7 - Portal Siswa')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --sl-navy:   #0d2144;
            --sl-blue:   #1a3a6c;
            --sl-accent: #2563eb;
            --sl-cyan:   #38bdf8;
        }
        body { 
            background: #f8fafc; 
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif; 
            color: #1e293b;
        }

        /* ── Navbar Premium Desain ── */
        .portal-navbar {
            background: linear-gradient(135deg, var(--sl-navy) 0%, #07152c 100%);
            padding: 0 24px;
            position: sticky; top: 0; z-index: 1030;
            box-shadow: 0 4px 20px rgba(13, 33, 68, 0.12);
        }
        .portal-navbar .brand-logo {
            width: 38px; height: 38px; border-radius: 10px;
            background: linear-gradient(135deg, var(--sl-accent), var(--sl-cyan));
            display: flex; align-items: center; justify-content: center;
            font-weight: 900; color:#fff; font-size:1.05rem;
            box-shadow: 0 4px 10px rgba(37,99,235,.25);
        }
        .portal-navbar .navbar-brand span { color:#fff; font-weight:800; font-size:1.05rem; letter-spacing: -0.2px; }
        .portal-navbar .navbar-brand small { color:rgba(255,255,255,.45); font-size:.72rem; display:block; font-weight: 500; }
        
        .portal-navbar .nav-link {
            color: rgba(255,255,255,.65) !important;
            font-size:.88rem; font-weight: 500;
            padding: 22px 16px !important;
            border-bottom: 3px solid transparent;
            transition: all .2s ease;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .portal-navbar .nav-link i { font-size: 1.05rem; opacity: 0.8; }
        .portal-navbar .nav-link:hover {
            color: rgba(255,255,255,0.95) !important;
        }
        .portal-navbar .nav-link.active {
            color: #fff !important;
            font-weight: 600;
            border-bottom-color: var(--sl-cyan);
        }
        
        /* User Profile Pill */
        .portal-navbar .user-pill {
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 12px; padding: 6px 14px;
            color: #fff; font-size:.84rem; font-weight: 600;
            display: inline-flex; align-items: center; gap: 8px;
        }

        /* ── Main Layout Container ── */
        .page-body { padding: 32px 24px; max-width: 1140px; margin: 0 auto; }

        /* ── Modifikasi Kartu & Elemen Global ── */
        .card { border: none; border-radius: 16px; box-shadow: 0 1px 4px rgba(0,0,0,.03), 0 4px 12px rgba(0,0,0,.04); }
        .table th { font-size:.75rem; color:#64748b; text-transform:uppercase; letter-spacing:.6px; font-weight:700; border-bottom:2px solid #f1f5f9; background:#fafbfc; }
        .table td { font-size:.87rem; vertical-align:middle; }

        /* ── Komponen Status Badges ── */
        .badge-aktif     { background:#dcfce7; color:#15803d; font-weight:700; font-size:.72rem; padding:5px 12px; border-radius:8px; }
        .badge-terlambat { background:#fee2e2; color:#b91c1c; font-weight:700; font-size:.72rem; padding:5px 12px; border-radius:8px; }
        .badge-kembali   { background:#e0e7ff; color:#4338ca; font-weight:700; font-size:.72rem; padding:5px 12px; border-radius:8px; }

        /* ── Penyesuaian Tampilan Seluler (Mobile Optimization) ── */
        @media(max-width:767.98px) {
            .portal-navbar { padding: 10px 16px; }
            .portal-navbar .nav-link {
                padding: 12px 14px !important;
                border-bottom: none;
                border-left: 3px solid transparent;
                width: 100%;
            }
            .portal-navbar .nav-link.active {
                border-left-color: var(--sl-cyan);
                background: rgba(255,255,255,0.04);
                border-radius: 8px;
            }
            .portal-navbar .navbar-collapse {
                background: #081429;
                margin: 10px -16px -10px -16px;
                padding: 16px;
                border-top: 1px solid rgba(255,255,255,0.06);
            }
            .ms-auto.d-flex {
                border-top: 1px dashed rgba(255,255,255,0.1);
                padding-top: 16px;
                margin-top: 8px;
                width: 100%;
                justify-content: space-between;
            }
            .page-body { padding: 20px 16px; }
        }
    </style>
    @yield('styles')
</head>
<body>

{{-- Navigasi Atas Utama --}}
<nav class="portal-navbar navbar navbar-expand-md navbar-dark">
    <div class="container-fluid px-0">
        <a class="navbar-brand d-flex align-items-center gap-2.5 text-decoration-none" href="{{ route('siswa.portal.dashboard') }}">
            <div class="brand-logo">7</div>
            <div>
                <span>SmartLib 7</span>
                <small>Portal Layanan Siswa</small>
            </div>
        </a>

        <button class="navbar-toggler border-0 p-2" type="button" data-bs-toggle="collapse" data-bs-target="#portalNav" aria-controls="portalNav" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-grid-fill fs-4 text-white"></i>
        </button>

        <div class="collapse navbar-collapse" id="portalNav">
            <ul class="navbar-nav ms-md-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('siswa.portal.dashboard') ? 'active' : '' }}"
                       href="{{ route('siswa.portal.dashboard') }}">
                        <i class="bi bi-house-door-fill"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('siswa.portal.katalog') ? 'active' : '' }}"
                       href="{{ route('siswa.portal.katalog') }}">
                        <i class="bi bi-collection-fill"></i> Katalog Buku
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('siswa.portal.riwayat') ? 'active' : '' }}"
                       href="{{ route('siswa.portal.riwayat') }}">
                        <i class="bi bi-hourglass-split"></i> Riwayat Sirkulasi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('siswa.portal.peminjaman.ajukan') ? 'active' : '' }}"
                       href="{{ route('siswa.portal.peminjaman.ajukan') }}">
                        <i class="bi bi-send-plus-fill"></i> Ajukan Peminjaman
                    </a>
                </li>
            </ul>

            <div class="ms-auto d-flex align-items-center gap-2.5 py-2 py-md-0">
                <span class="user-pill">
                    <i class="bi bi-person-circle opacity-75"></i>
                    {{ Auth::user()->siswa->nama ?? Auth::user()->username }}
                </span>
                <form action="{{ route('logout') }}" method="POST" class="mb-0">
                    @csrf
                    <button type="submit" class="btn btn-sm d-inline-flex align-items-center gap-1.5"
                            style="background:rgba(239,68,68,.12); color:#fca5a5; border:1px solid rgba(239,68,68,.2); font-size:.8rem; padding:6px 12px; border-radius:10px; font-weight: 600;">
                        <i class="bi bi-power"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

{{-- Konten Utama Portal --}}
<div class="page-body">
    {{-- Notifikasi System Box --}}
    @if(session('success'))
        <div class="alert alert-success border-0 p-3 mb-4 shadow-sm" 
             style="background:#f0fdf4; border-left:4px solid #16a34a!important; border-radius:12px">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2.5 text-success fs-5"></i>
                <div class="text-success fw-semibold small">{{ session('success') }}</div>
            </div>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger border-0 p-3 mb-4 shadow-sm" 
             style="background:#fef2f2; border-left:4px solid #dc2626!important; border-radius:12px">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2.5 text-danger fs-5"></i>
                <div class="text-danger fw-semibold small">{{ session('error') }}</div>
            </div>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>