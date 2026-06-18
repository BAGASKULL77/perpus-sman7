<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SmartLib 7 - Admin')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --sl-navy:   #0d2144;
            --sl-blue:   #1a3a6c;
            --sl-accent: #2563eb;
            --sl-cyan:   #38bdf8;
            --sl-gold:   #f59e0b;
            --sidebar-w: 260px;
        }
        body { 
            background: #f8fafc; 
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif; 
            color: #1e293b;
        }

        /* ── Sidebar Modern Layout ── */
        .sidebar {
            width: var(--sidebar-w);
            height: 100vh;
            background: linear-gradient(180deg, var(--sl-navy) 0%, #061124 100%);
            position: fixed; top: 0; left: 0; z-index: 1040;
            display: flex; flex-direction: column;
            box-shadow: 4px 0 24px rgba(7, 16, 34, 0.15);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar-brand {
            padding: 20px 18px;
            border-bottom: 1px solid rgba(255,255,255,.06);
        }
        .sidebar-brand .brand-logo {
            width: 40px; height: 40px; border-radius: 12px;
            background: linear-gradient(135deg, var(--sl-accent), var(--sl-cyan));
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem; color: #fff; font-weight: 900;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(37,99,235,.3);
        }
        .sidebar-brand h6 { color:#fff; font-weight:800; font-size:.92rem; margin:0; letter-spacing:.3px; }
        .sidebar-brand small { color:rgba(255,255,255,.45); font-size:.7rem; font-weight: 500; }

        .nav-section {
            padding: 16px 20px 6px;
            color: rgba(255,255,255,.3);
            font-size: .65rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 700;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.7);
            padding: 10px 18px;
            border-radius: 10px;
            margin: 2px 12px;
            font-size: .86rem;
            font-weight: 500;
            display: flex; align-items: center; gap: 12px;
            transition: all .2s ease;
        }
        .sidebar .nav-link i { font-size: 1.1rem; width: 22px; flex-shrink:0; opacity: 0.8; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,.06); color: #fff; }
        .sidebar .nav-link.active {
            background: linear-gradient(90deg, var(--sl-accent), #1d4ed8);
            color: #fff;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(37,99,235,.35);
        }
        .sidebar-footer {
            margin-top: auto;
            padding: 16px 14px;
            border-top: 1px solid rgba(255,255,255,.06);
            background: rgba(0, 0, 0, 0.1);
        }
        .sidebar-footer form button {
            background: rgba(239,68,68,.1);
            color: #f87171;
            border: 1px solid rgba(239,68,68,.15);
            width: 100%;
            padding: 9px 16px;
            border-radius: 10px;
            font-size: .85rem;
            font-weight: 600;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            cursor: pointer; transition: all .2s ease;
        }
        .sidebar-footer form button:hover { background: #ef4444; color:#fff; border-color: #ef4444; }

        /* ── Main Workspace Layout ── */
        .main-content { margin-left: var(--sidebar-w); min-height: 100vh; transition: margin-left 0.3s; }
        .topbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            padding: 14px 28px;
            border-bottom: 1px solid #e2e8f0;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 1030;
        }
        .topbar-title h6 { font-weight: 800; margin:0; color:#0f172a; font-size: 1.05rem; }
        .topbar-title small { color:#64748b; font-size:.78rem; font-weight: 500; }
        .page-body { padding: 28px; }

        /* ── Komponen Global Overlay Seluler ── */
        .sidebar-overlay {
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
            background: rgba(15, 23, 42, 0.4); backdrop-filter: blur(2px);
            z-index: 1035; display: none;
        }
        .sidebar-overlay.show { display: block; }

        /* ── Responsive Viewport Adjustments ── */
        @media(max-width:768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .topbar { padding: 14px 20px; }
            .page-body { padding: 20px; }
        }
    </style>
    @yield('styles')
</head>
<body>

{{-- Overlay penutup sidebar untuk klik layar luar pada HP --}}
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleMobileSidebar()"></div>

{{-- Sidebar Navigation Component --}}
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2.5">
            <div class="brand-logo">7</div>
            <div>
                <h6>SmartLib 7</h6>
                <small>Perpustakaan SMAN 7 PTK</small>
            </div>
        </div>
        <button class="btn p-1 text-white opacity-50 d-md-none border-0" onclick="toggleMobileSidebar()">
            <i class="bi bi-x-lg fs-5"></i>
        </button>
    </div>

    <nav class="flex-grow-1 overflow-auto py-2">
        <div class="nav-section">Menu Utama</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        <div class="nav-section">Data Master</div>
        <a href="{{ route('buku.index') }}" class="nav-link {{ request()->routeIs('buku.*') ? 'active' : '' }}">
            <i class="bi bi-book-half"></i> Data Buku
        </a>
        <a href="{{ route('siswa.index') }}" class="nav-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}">
            <i class="bi bi-person-lines-fill"></i> Data Siswa
        </a>

        <div class="nav-section">Sirkulasi</div>
        <a href="{{ route('peminjaman.index') }}" class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-up"></i> Peminjaman
        </a>
        <a href="{{ route('pengembalian.index') }}" class="nav-link {{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-in-down"></i> Pengembalian
        </a>

        <div class="nav-section">Laporan</div>
        <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <i class="bi bi-journal-check"></i> Laporan Perpustakaan
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2 px-2 mb-2.5">
            <i class="bi bi-person-badge text-primary fs-5"></i>
            <div class="overflow-hidden">
                <div class="text-white text-truncate fw-bold" style="font-size:.82rem;">{{ Auth::user()->username }}</div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-1.5 py-0.5" style="font-size:.62rem; font-weight:700;">ADMIN</span>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"><i class="bi bi-power"></i> Keluar Aplikasi</button>
        </form>
    </div>
</div>

{{-- Main App Workspace Area --}}
<div class="main-content">
    <div class="topbar">
        <div class="topbar-title">
            <h6>@yield('page_title', 'Dashboard')</h6>
            <small class="text-capitalize"><i class="bi bi-calendar3 me-1.5 opacity-75"></i>{{ now()->translatedFormat('l, d F Y') }}</small>
        </div>
        <div>
            <button class="btn btn-light border d-md-none rounded-3" onclick="toggleMobileSidebar()">
                <i class="bi bi-list fs-5"></i>
            </button>
        </div>
    </div>

    <div class="page-body">
        {{-- Flash Notification Center --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 p-3 mb-4 shadow-sm" role="alert"
                 style="background: #f0fdf4; border-left: 4px solid #16a34a !important; border-radius: 12px;">
                <div class="d-flex align-items-center pe-3">
                    <i class="bi bi-check-circle-fill me-2.5 text-success fs-5"></i>
                    <div class="text-success fw-semibold small">{{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close small" data-bs-dismiss="alert" style="padding: 1.2rem;"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 p-3 mb-4 shadow-sm" role="alert"
                 style="background: #fef2f2; border-left: 4px solid #dc2626 !important; border-radius: 12px;">
                <div class="d-flex align-items-center pe-3">
                    <i class="bi bi-exclamation-triangle-fill me-2.5 text-danger fs-5"></i>
                    <div class="text-danger fw-semibold small">{{ session('error') }}</div>
                </div>
                <button type="button" class="btn-close small" data-bs-dismiss="alert" style="padding: 1.2rem;"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleMobileSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        
        sidebar.classList.toggle('open');
        overlay.classList.toggle('show');
    }
</script>
@yield('scripts')
</body>
</html>