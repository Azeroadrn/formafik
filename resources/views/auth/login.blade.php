<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk ke FormaFIK — Portal ORMAWA FIK UPNVJ</title>

    {{-- Google Fonts: Inter & JetBrains Mono --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --color-primary: #F97316;
            --color-primary-hover: #EA580C;
            --color-primary-dark: #9A3412;
            --color-primary-tint: #FFF7ED;
            --color-secondary: #1E1B4B;
            --color-secondary-hover: #17143B;
            --color-secondary-tint: #EEF2FF;
            --color-tertiary: #312E81;
            --color-neutral-900: #0F172A;
            --color-neutral-700: #334155;
            --color-neutral: #64748B;
            --border-subtle: #E2E8F0;
            --bg-canvas: #F8FAFC;
            --bg-bento-subtle: #F1F5F9;
            --bg-surface: #FFFFFF;
            --bg-chrome-dark: #141417;
            --danger-text: #B91C1C;
            --danger-bg: #FEE2E2;
            --danger-border: #FECACA;
            --success-text: #15803D;
            --success-bg: #DCFCE7;
            --success-border: #86EFAC;
            --radius-section: 24px;
            --radius-card: 16px;
            --radius-inner: 12px;
            --radius-button: 10px;
            --radius-pill: 9999px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-canvas);
            background-image:
                radial-gradient(at 0% 0%, rgba(249, 115, 22, 0.08) 0px, transparent 45%),
                radial-gradient(at 100% 100%, rgba(49, 46, 129, 0.08) 0px, transparent 45%);
            color: var(--color-neutral-900);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* Sticky Dark Top Navbar */
        .navbar {
            background-color: var(--bg-chrome-dark);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .navbar-inner {
            max-width: 1180px;
            margin: 0 auto;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #FFFFFF;
            font-weight: 800;
            font-size: 1.125rem;
            letter-spacing: -0.02em;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--color-primary), #EA580C);
            display: grid;
            place-items: center;
            color: #FFFFFF;
            flex-shrink: 0;
        }

        .brand-badge {
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            background: rgba(249, 115, 22, 0.16);
            color: #FDBA74;
            border: 1px solid rgba(249, 115, 22, 0.35);
            padding: 3px 10px;
            border-radius: var(--radius-pill);
        }

        .nav-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #CBD5E1;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            padding: 8px 14px;
            border-radius: var(--radius-button);
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .nav-back:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
        }

        /* Main Auth Bento Wrapper */
        .auth-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
        }

        .bento-shell {
            width: 100%;
            max-width: 1060px;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 20px;
            align-items: stretch;
        }

        /* Left Showcase Bento Card */
        .bento-showcase {
            background: linear-gradient(155deg, var(--bg-chrome-dark) 0%, var(--color-secondary) 100%);
            color: #FFFFFF;
            border-radius: var(--radius-section);
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px -16px rgba(15, 23, 42, 0.25);
        }

        .bento-showcase::after {
            content: '';
            position: absolute;
            width: 280px;
            height: 280px;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.28) 0%, transparent 70%);
            top: -80px;
            right: -80px;
            pointer-events: none;
        }

        .eyebrow-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #FFEDD5;
            background: rgba(249, 115, 22, 0.18);
            border: 1px solid rgba(249, 115, 22, 0.35);
            padding: 6px 14px;
            border-radius: var(--radius-pill);
            width: fit-content;
            margin-bottom: 24px;
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.25);
        }

        .showcase-title {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1.18;
            letter-spacing: -0.025em;
            margin-bottom: 14px;
        }

        .showcase-title span {
            color: var(--color-primary);
        }

        .showcase-desc {
            font-size: 0.9375rem;
            color: #CBD5E1;
            margin-bottom: 28px;
        }

        .feature-bento-list {
            display: grid;
            gap: 12px;
            margin-bottom: 28px;
        }

        .feature-mini {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px 16px;
            border-radius: var(--radius-inner);
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.09);
        }

        .feature-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(249, 115, 22, 0.16);
            color: #FB923C;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .feature-mini h4 {
            font-size: 0.875rem;
            font-weight: 700;
            color: #FFFFFF;
            margin-bottom: 2px;
        }

        .feature-mini p {
            font-size: 0.8125rem;
            color: #94A3B8;
            line-height: 1.45;
        }

        .prodi-strip {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
        }

        .prodi-label {
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #94A3B8;
            margin-bottom: 10px;
        }

        .prodi-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .prodi-pill {
            font-size: 0.75rem;
            font-weight: 600;
            color: #E2E8F0;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            padding: 5px 12px;
            border-radius: var(--radius-pill);
        }

        /* Right Login Form Bento Card */
        .login-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-section);
            padding: 40px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 10px 30px -12px rgba(15, 23, 42, 0.06);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .card-header {
            margin-bottom: 28px;
        }

        .card-eyebrow {
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--color-primary);
            margin-bottom: 8px;
        }

        .card-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--color-secondary);
            letter-spacing: -0.02em;
            line-height: 1.22;
            margin-bottom: 8px;
        }

        .card-subtitle {
            font-size: 0.9375rem;
            color: var(--color-neutral);
        }

        /* Alerts */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            border-radius: var(--radius-inner);
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .alert-danger {
            background-color: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
        }

        .alert-success {
            background-color: var(--success-bg);
            border: 1px solid var(--success-border);
            color: var(--success-text);
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--color-neutral-700);
            margin-bottom: 7px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-input {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border-radius: var(--radius-inner);
            border: 1px solid var(--border-subtle);
            background-color: var(--bg-canvas);
            color: var(--color-neutral-900);
            font-family: inherit;
            font-size: 0.9375rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .form-input.mono-hint::placeholder {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.8125rem;
        }

        .form-input:focus {
            outline: none;
            background-color: var(--bg-surface);
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.14);
        }

        .form-input.is-invalid {
            border-color: #DC2626;
            background-color: #FEF2F2;
        }

        .form-input.has-toggle {
            padding-right: 46px;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: var(--color-neutral);
            cursor: pointer;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .toggle-password:hover {
            background-color: var(--bg-bento-subtle);
            color: var(--color-neutral-900);
        }

        .field-error {
            display: block;
            margin-top: 6px;
            font-size: 0.8125rem;
            font-weight: 500;
            color: var(--danger-text);
        }

        .form-meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 6px 0 24px;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: 0.875rem;
            color: var(--color-neutral-700);
            cursor: pointer;
            user-select: none;
        }

        .remember-label input[type="checkbox"] {
            width: 17px;
            height: 17px;
            accent-color: var(--color-primary);
            border-radius: 4px;
            cursor: pointer;
        }

        .domain-tag {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--color-tertiary);
            background-color: var(--color-secondary-tint);
            padding: 4px 10px;
            border-radius: var(--radius-pill);
        }

        .btn-primary {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: var(--radius-button);
            background-color: var(--color-primary);
            color: #FFFFFF;
            font-family: inherit;
            font-size: 0.9375rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
            box-shadow: 0 6px 16px -4px rgba(249, 115, 22, 0.45);
        }

        .btn-primary:hover {
            background-color: var(--color-primary-hover);
            transform: translateY(-1px);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .card-footer-note {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--border-subtle);
            text-align: center;
            font-size: 0.875rem;
            color: var(--color-neutral);
        }

        .card-footer-note a {
            color: var(--color-secondary);
            font-weight: 700;
            text-decoration: none;
        }

        .card-footer-note a:hover {
            color: var(--color-primary);
            text-decoration: underline;
        }

        /* Compact Footer */
        .page-footer {
            text-align: center;
            padding: 18px 24px;
            font-size: 0.8125rem;
            color: var(--color-neutral);
            border-top: 1px solid var(--border-subtle);
            background-color: var(--bg-surface);
        }

        /* Responsive */
        @media (max-width: 900px) {
            .bento-shell {
                grid-template-columns: 1fr;
                max-width: 520px;
            }

            .bento-showcase {
                display: none;
            }

            .login-card {
                padding: 32px 24px;
            }
        }
    </style>
</head>
<body>

    {{-- Top Dark Navbar --}}
    <header class="navbar">
        <div class="navbar-inner">
            <a href="{{ url('/') }}" class="brand">
                <span class="brand-icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                        <polyline points="2 17 12 22 22 17"></polyline>
                        <polyline points="2 12 12 17 22 12"></polyline>
                    </svg>
                </span>
                <span>FormaFIK</span>
                <span class="brand-badge">FIK UPNVJ</span>
            </a>

            <a href="{{ url('/') }}" class="nav-back">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="auth-wrapper">
        <div class="bento-shell">

            {{-- Left Bento Showcase Panel --}}
            <section class="bento-showcase" aria-label="Informasi Portal FormaFIK">
                <div>
                    <div class="eyebrow-pill">
                        <span class="eyebrow-dot"></span>
                        <span>Portal Resmi Rekrutmen ORMAWA FIK</span>
                    </div>

                    <h1 class="showcase-title">
                        Bangun Portofolio &amp; <span>Kepemimpinan Nyata</span> di FIK UPNVJ
                    </h1>
                    <p class="showcase-desc">
                        Kelola pendaftaran BEM, Senat Mahasiswa, dan Himpunan Jurusan secara transparan dari satu portal terintegrasi.
                    </p>

                    <div class="feature-bento-list">
                        <div class="feature-mini">
                            <div class="feature-icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                </svg>
                            </div>
                            <div>
                                <h4>Satu Formulir Terintegrasi</h4>
                                <p>Validasi NIM otomatis dan riwayat pendaftaran tersimpan rapi tanpa isi ulang biodata.</p>
                            </div>
                        </div>

                        <div class="feature-mini">
                            <div class="feature-icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                            </div>
                            <div>
                                <h4>Pantau &amp; Revisi Berkas Real-Time</h4>
                                <p>Perbarui dokumen KTM atau berkas seleksi sebelum tenggat langsung dari dasbor.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="prodi-strip">
                    <div class="prodi-label">Terbuka untuk seluruh program studi FIK:</div>
                    <div class="prodi-pills">
                        <span class="prodi-pill">S1 Informatika</span>
                        <span class="prodi-pill">S1 Sistem Informasi</span>
                        <span class="prodi-pill">S1 Sains Data</span>
                        <span class="prodi-pill">D3 Sistem Informasi</span>
                    </div>
                </div>
            </section>

            {{-- Right Login Form Bento Card --}}
            <section class="login-card" aria-labelledby="login-heading">
                <div class="card-header">
                    <div class="card-eyebrow">Autentikasi Mahasiswa</div>
                    <h2 id="login-heading" class="card-title">Masuk ke FormaFIK</h2>
                    <p class="card-subtitle">
                        Gunakan akun mahasiswa FIK UPNVJ terdaftar untuk mengelola pendaftaran ORMAWA.
                    </p>
                </div>

                {{-- Flash Message (misal: setelah logout atau registrasi berhasil) --}}
                @if (session('status'))
                    <div class="alert alert-success" role="status">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0; margin-top:2px;">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                {{-- Error Autentikasi Umum --}}
                @if ($errors->has('auth'))
                    <div class="alert alert-danger" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0; margin-top:2px;">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <span>{{ $errors->first('auth') }}</span>
                    </div>
                @endif

                <a href="{{ route('auth.google.redirect') }}"
                   style="display:flex; align-items:center; justify-content:center; gap:10px; width:100%; height:46px; margin-bottom:16px; border-radius:10px; background:#EEF2FF; color:#1E1B4B; font-weight:600; font-size:0.9375rem; text-decoration:none; border:1px solid #C7D2FE;">
                    <span>Masuk dengan Google (akun UPNVJ)</span>
                </a>

                <form method="POST" action="{{ route('login.post') }}" novalidate>
                    @csrf

                    {{-- Input Email Mahasiswa --}}
                    <div class="form-group">
                        <label for="email" class="form-label">Email Mahasiswa</label>
                        <div class="input-wrapper">
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-input mono-hint @error('email') is-invalid @enderror"
                                placeholder="2510514024@mahasiswa.upnvj.ac.id"
                                autocomplete="email"
                                required
                                autofocus
                            >
                        </div>
                        @error('email')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Input Kata Sandi --}}
                    <div class="form-group">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <div class="input-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-input has-toggle @error('password') is-invalid @enderror"
                                placeholder="Masukkan kata sandi akun"
                                autocomplete="current-password"
                                required
                            >
                            <button
                                type="button"
                                class="toggle-password"
                                id="togglePasswordBtn"
                                aria-label="Tampilkan atau sembunyikan kata sandi"
                            >
                                <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Remember Me & Domain Info --}}
                    <div class="form-meta-row">
                        <label class="remember-label" for="remember">
                            <input
                                type="checkbox"
                                id="remember"
                                name="remember"
                                value="1"
                                {{ old('remember') ? 'checked' : '' }}
                            >
                            <span>Ingat sesi saya</span>
                        </label>
                        <span class="domain-tag">@mahasiswa.upnvj.ac.id</span>
                    </div>

                    {{-- Submit CTA --}}
                    <button type="submit" class="btn-primary">
                        <span>Masuk ke Portal</span>
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>
                </form>

                <div class="card-footer-note">
                    Belum punya akun mahasiswa?
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}">Daftar akun sekarang</a>
                    @else
                        <a href="{{ url('/register') }}">Daftar akun sekarang</a>
                    @endif
                </div>
            </section>
        </div>
    </main>

    {{-- Footer Copyright --}}
    <footer class="page-footer">
        &copy; {{ date('Y') }} FormaFIK &mdash; Fakultas Ilmu Komputer UPN &ldquo;Veteran&rdquo; Jakarta &bull; Hak Cipta Dilindungi
    </footer>

    <script>
        (function () {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const eyeIcon = document.getElementById('eyeIcon');

            if (passwordInput && toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    const isHidden = passwordInput.type === 'password';
                    passwordInput.type = isHidden ? 'text' : 'password';

                    eyeIcon.innerHTML = isHidden
                        ? '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path><line x1="1" y1="1" x2="23" y2="23"></line>'
                        : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
                });
            }
        })();
    </script>
</body>
</html>