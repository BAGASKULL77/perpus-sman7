<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SmartLib 7</title>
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
            background: linear-gradient(135deg, var(--sl-navy) 0%, #061124 100%); 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif;
            padding: 20px;
        }

        /* ── Login Card Refinement ── */
        .login-card { 
            background: #ffffff; 
            border-radius: 20px; 
            padding: 40px; 
            width: 100%; 
            max-width: 420px; 
            box-shadow: 0 20px 50px rgba(7, 16, 34, 0.4); 
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* ── Logo Box Branding ── */
        .logo-box { 
            background: linear-gradient(135deg, var(--sl-accent), var(--sl-cyan)); 
            width: 56px; 
            height: 56px; 
            border-radius: 14px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            margin: 0 auto 18px; 
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.3);
        }

        /* ── Form Inputs Controls ── */
        .form-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            letter-spacing: 0.2px;
            margin-bottom: 6px;
        }
        .input-group-text {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: #64748b;
            padding-left: 16px;
            padding-right: 12px;
            transition: all 0.2s ease;
        }
        .form-control {
            border-color: #cbd5e1;
            padding: 11px 14px;
            font-size: 0.9rem;
            color: #1e293b;
            background-color: #fff;
        }
        .form-control::placeholder {
            color: #94a3b8;
            font-size: 0.88rem;
        }
        /* Efek Focus Grup Saat Input Aktif */
        .input-group:focus-within .input-group-text {
            border-color: var(--sl-accent);
            color: var(--sl-accent);
            background-color: #fff;
        }
        .form-control:focus { 
            border-color: var(--sl-accent); 
            box-shadow: none;
        }

        /* ── Premium Action Button ── */
        .btn-login { 
            background: linear-gradient(90deg, var(--sl-accent), #1d4ed8); 
            border: none; 
            padding: 12px; 
            font-weight: 600; 
            font-size: 0.92rem;
            letter-spacing: 0.3px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
            transition: all 0.2s ease;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.35);
            background: linear-gradient(90deg, #1d4ed8, #1e40af);
        }
        .btn-login:active {
            transform: translateY(1px);
        }

        /* ── Alert Error Box Customization ── */
        .alert-custom {
            background: #fef2f2;
            border-left: 4px solid #dc2626 !important;
            border-radius: 10px;
            color: #991b1b;
            font-weight: 500;
            font-size: 0.82rem;
            padding: 12px 16px;
        }
    </style>
</head>
<body>

    <div class="login-card">
        {{-- Branding Perusahaan / Sekolah --}}
        <div class="logo-box">
            <i class="bi bi-book-half text-white fs-4"></i>
        </div>
        <h5 class="text-center fw-bold text-dark mb-1" style="letter-spacing: -0.3px;">Sistem Perpustakaan</h5>
        <p class="text-center text-muted mb-4" style="font-size: 0.85rem; font-weight: 500;">SmartLib 7 — SMAN 7 Pontianak</p>

        {{-- Laravel Flash Error Handling Alert Box --}}
        @if($errors->any())
            <div class="alert alert-custom d-flex align-items-center mb-3 shadow-sm border-0" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2.5 text-danger fs-6 flex-shrink-0"></i>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        {{-- Form Login Otentikasi --}}
        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            
            {{-- Input Field: Username --}}
            <div class="mb-3">
                <label class="form-label text-uppercase">Username</label>
                <div class="input-group rounded-3 overflow-hidden shadow-sm" style="border-radius: 10px !important;">
                    <span class="input-group-text border-end-0"><i class="bi bi-person-fill"></i></span>
                    <input type="text" 
                           name="username" 
                           class="form-control border-start-0 ps-1" 
                           placeholder="Masukkan nama pengguna" 
                           value="{{ old('username') }}" 
                           required 
                           autocomplete="username"
                           autofocus>
                </div>
            </div>
            
            {{-- Input Field: Password --}}
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label text-uppercase mb-0">Password</label>
                </div>
                <div class="input-group rounded-3 overflow-hidden shadow-sm" style="border-radius: 10px !important;">
                    <span class="input-group-text border-end-0"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" 
                           name="password" 
                           class="form-control border-start-0 ps-1" 
                           placeholder="Masukkan kata sandi" 
                           required 
                           autocomplete="current-password">
                </div>
            </div>
            
            {{-- Action Submit Trigger --}}
            <button type="submit" class="btn btn-login btn-primary w-100 text-white rounded-3" style="border-radius: 10px !important;">
                <i class="bi bi-box-arrow-in-right me-2"></i>Otentikasi Akun
            </button>
        </form>
    </div>

</body>
</html>