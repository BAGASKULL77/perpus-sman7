<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SmartLib 7</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            display: flex;
            background: #0b0f19;
            font-family: 'Segoe UI', sans-serif;
        }

        /* ── Left panel (Premium Library Overlay Style) ── */
        .left-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 50px 40px;
            color: #fff;
            /* Foto gerbang/papan nama SMAN 7 Pontianak sebagai latar belakang, dengan overlay gelap agar teks tetap terbaca */
            background: linear-gradient(135deg, rgba(13, 33, 68, 0.88) 0%, rgba(15, 52, 96, 0.82) 100%), 
                        url('{{ asset("images/foto_sekolah.jpg") }}');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        /* Logo Header di Kiri Atas */
        .left-panel .brand-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
        }
        .left-panel .brand-header img {
            width: 45px;
            height: auto;
        }
        .left-panel .brand-header-text h3 {
            font-size: 1.5rem; font-weight: 800; margin: 0; line-height: 1.2;
        }
        .left-panel .brand-header-text p {
            font-size: 0.75rem; color: rgba(255,255,255,0.6); margin: 0; text-transform: uppercase; letter-spacing: 0.5px;
        }

        /* Headline Utama */
        .hero-title-box {
            text-align: center;
            margin-bottom: 35px;
            max-width: 500px;
        }
        .hero-title-box span {
            font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1.5px; color: #38bdf8; font-weight: 600; display: block; margin-bottom: 8px;
        }
        .hero-title-box h1 { font-size: 2.1rem; font-weight: 800; line-height: 1.35; margin: 0; text-shadow: 0 4px 10px rgba(0,0,0,0.2); }

        /* ── TOMBOL PORTAL SWITCHER (Gaya Premium Landing Page) ── */
        .portal-switcher {
            display: flex;
            gap: 15px;
            width: 100%;
            max-width: 380px;
            margin-bottom: 40px;
        }
        .btn-portal-siswa {
            flex: 1;
            padding: 12px 20px;
            border: none;
            background: #46a2da;
            color: #ffffff;
            font-size: 0.88rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 15px rgba(70, 162, 218, 0.3);
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-portal-siswa:hover {
            background: #358fc5;
            transform: translateY(-1px);
        }
        .btn-portal-admin {
            flex: 1;
            padding: 12px 20px;
            border: 2px solid rgba(255, 255, 255, 0.8);
            background: transparent;
            color: #ffffff;
            font-size: 0.88rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-portal-admin:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: #ffffff;
            transform: translateY(-1px);
        }
        /* State Aktif/Nonaktif Dinamis */
        .btn-portal-siswa.inactive {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.4);
            color: rgba(255, 255, 255, 0.6);
            box-shadow: none;
        }
        .btn-portal-admin.active {
            background: #46a2da;
            border-color: #46a2da;
            color: #ffffff;
            box-shadow: 0 6px 15px rgba(70, 162, 218, 0.3);
        }

        /* Fitur List — Grid 2 Kolom (2x2), bukan menurun 1 kolom */
        .features-container {
            width: 100%;
            max-width: 460px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            column-gap: 18px;
            row-gap: 16px;
        }
        .feature-item {
            display: flex; align-items: flex-start; gap: 10px;
            color: rgba(255,255,255,.8); font-size: .85rem;
            margin-bottom: 0;
        }
        .feature-item .fi-icon {
            width: 34px; height: 34px; border-radius: 8px;
            background: rgba(255,255,255,.1);
            display: flex; align-items: center; justify-content: center;
            font-size: .95rem; flex-shrink: 0; color: #38bdf8;
        }
        .feature-item span { line-height: 1.3; padding-top: 6px; }

        @media (max-width: 480px) {
            .features-container { grid-template-columns: 1fr; }
        }

        /* ── Right panel / login card ── */
        .right-panel {
            width: 440px;
            background: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 48px 40px;
            box-shadow: -10px 0 40px rgba(0,0,0,.3);
        }
        
        /* PENGGANTIAN ANGKA 7 MENJADI LOGO BARU ANDA */
        .right-panel .custom-logo-container {
            margin-bottom: 20px;
            text-align: center;
        }
        .right-panel .custom-logo-container img {
            width: 160px; /* Ukuran proporsional, pas dan rapi */
            height: auto;
            object-fit: contain;
        }

        .right-panel h4 { font-weight: 800; color: #1e293b; margin: 0 0 6px; font-size: 1.6rem; }
        .right-panel .sub { color: #64748b; font-size: .85rem; margin-bottom: 30px; text-align:center; line-height: 1.4; }

        .form-label { font-size: .82rem; font-weight: 600; color: #374151; margin-bottom: 6px; }
        .input-group-text { background: #f8fafc; border-color: #e2e8f0; color: #94a3b8; }
        .form-control { border-color: #e2e8f0; font-size: .9rem; padding: 10px 12px; }
        .form-control:focus { border-color: #46a2da; box-shadow: 0 0 0 3px rgba(70,162,218,.15); }
        
        .btn-login {
            background: linear-gradient(135deg, #1a3a6c, #2563eb);
            border: none; padding: 12px; font-weight: 700;
            font-size: .95rem; letter-spacing: .3px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-login:hover { opacity: .95; transform: translateY(-1px); box-shadow: 0 8px 20px rgba(37,99,235,0.25); }
        
        .hint-box {
            background: #f8fafc; border: 1px dashed #cbd5e1;
            border-radius: 8px; padding: 12px 16px;
            font-size: .78rem; color: #64748b; margin-top: 25px; width: 100%;
        }
        .hint-box strong { color: #1e293b; }

        @media(max-width:900px) {
            body { flex-direction: column; }
            .left-panel { padding: 40px 20px; }
            .right-panel { width: 100%; padding: 40px 24px; box-shadow: none; }
        }
    </style>
</head>
<body>

    {{-- LEFT: Branding & Portal Switcher --}}
    <div class="left-panel">
        
        <div class="brand-header">
            <img src="{{ asset('logo.png') }}" alt="SmartLib 7" onerror="this.src='https://placehold.co/50/ffffff/2563eb?text=7'">
            <div class="brand-header-text">
                <h3>SmartLib 7</h3>
                <p>SMA Negeri 7 Pontianak</p>
            </div>
        </div>

        <div class="hero-title-box">
            <span>Selamat Datang di SmartLib 7</span>
            <h1>Jendela Dunia & Ruang Eksplorasi Ilmu Tanpa Batas</h1>
        </div>

        <div class="portal-switcher">
            <button class="btn-portal-siswa" id="portalSiswaBtn" type="button" onclick="switchPortalRole('siswa')">
                <i class="bi bi-mortarboard-fill"></i> Portal Siswa
            </button>
            <button class="btn-portal-admin" id="portalAdminBtn" type="button" onclick="switchPortalRole('admin')">
                <i class="bi bi-shield-lock-fill"></i> Akses Admin
            </button>
        </div>

        <div class="features-container">
            <div class="feature-item">
                <div class="fi-icon"><i class="bi bi-journal-text"></i></div>
                <span>Katalog Buku Digital 1000+ Judul</span>
            </div>
            <div class="feature-item">
                <div class="fi-icon"><i class="bi bi-arrow-left-right"></i></div>
                <span>Sistem Sirkulasi Mandiri & Otomatis</span>
            </div>
            <div class="feature-item">
                <div class="fi-icon"><i class="bi bi-bar-chart-line"></i></div>
                <span>Laporan & Statistik Real-Time</span>
            </div>
            <div class="feature-item">
                <div class="fi-icon"><i class="bi bi-shield-check"></i></div>
                <span>Multi-Role: Admin & Siswa</span>
            </div>
        </div>
    </div>

    {{-- RIGHT: Login form --}}
    <div class="right-panel">
        
        <div class="custom-logo-container">
            <img src="{{ asset('logo.png') }}" alt="SmartLib 7 Logo" onerror="this.src='https://placehold.co/160x100/2563eb/ffffff?text=SmartLib+7'">
        </div>

        <h4>Selamat Datang</h4>
        <p class="sub" id="portalSubText">Masuk ke Portal Siswa untuk mengakses<br>layanan perpustakaan digital</p>

        {{-- Laravel Error Handling --}}
        @if($errors->any())
            <div class="alert alert-danger w-100 py-2 mb-3 rounded-3" style="font-size:.84rem">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Form bawaan Laravel Anda tetap UTUH (Form Action & Method aman) --}}
        <form action="{{ route('login.post') }}" method="POST" class="w-100">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" id="usernameInput" class="form-control"
                        placeholder="Masukkan username"
                        value="{{ old('username') }}" required autofocus>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="passInput"
                        class="form-control" placeholder="Masukkan password" required>
                    <button type="button" class="input-group-text" style="cursor:pointer"
                        onclick="togglePass()"><i class="bi bi-eye" id="eyeIcon"></i></button>
                </div>
            </div>
            
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember" style="font-size:.82rem;color:#64748b">Ingat saya</label>
                </div>
            </div>
            
            <button type="submit" class="btn btn-login btn-primary w-100 text-white">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk Sistem
            </button>
        </form>

        <div class="hint-box">
            <div class="mb-1"><strong>Login Admin:</strong> <code>admin</code> / <code>admin123</code></div>
            <div><strong>Login Siswa:</strong> <code>siswa01</code> / <code>siswa123</code></div>
        </div>
    </div>

<script>
// Fungsi toggle intip password bawaan Anda (tetap dipertahankan tanpa perubahan)
function togglePass() {
    const p = document.getElementById('passInput');
    const i = document.getElementById('eyeIcon');
    if (p.type === 'password') {
        p.type = 'text'; i.className = 'bi bi-eye-slash';
    } else {
        p.type = 'password'; i.className = 'bi bi-eye';
    }
}

// Fungsi tambahan untuk mengubah teks petunjuk & isi form otomatis saat tombol Portal di-klik
function switchPortalRole(role) {
    const siswaBtn = document.getElementById('portalSiswaBtn');
    const adminBtn = document.getElementById('portalAdminBtn');
    const subText = document.getElementById('portalSubText');
    const userInput = document.getElementById('usernameInput');
    const passInput = document.getElementById('passInput');

    if (role === 'siswa') {
        siswaBtn.classList.remove('inactive');
        adminBtn.classList.remove('active');
        subText.innerHTML = "Masuk ke Portal Siswa untuk mengakses<br>layanan perpustakaan digital";
        
        userInput.value = "siswa01";
        passInput.value = "siswa123";
    } else {
        siswaBtn.classList.add('inactive');
        adminBtn.classList.add('active');
        subText.innerHTML = "Masuk ke Akses Admin untuk mengelola<br>data & sistem perpustakaan digital";
        
        userInput.value = "admin";
        passInput.value = "admin123";
    }
}
</script>
</body>
</html>