<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#141417">
    <title>@yield('title', 'FormaFIK — Portal ORMAWA FIK UPNVJ')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap">
    <link rel="stylesheet" href="{{ asset('css/formafik.css') }}">
</head>
<body>
    <a href="#main" class="skip-link">Lewati ke konten utama</a>

    <nav class="site-nav" aria-label="Navigasi utama">
        <div class="nav-inner">
            <a href="{{ \Illuminate\Support\Facades\Route::has('ormawa.index') ? route('ormawa.index') : url('/') }}" class="nav-brand" aria-label="FormaFIK — Beranda">
                <svg class="brand-mark" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                    <rect width="48" height="48" rx="14" fill="#F97316"/>
                    <path d="M15 13H33V18.5H21V22.5H30.5V28H21V36H15V13Z" fill="#FFFFFF"/>
                    <circle cx="33.5" cy="32.5" r="3.5" fill="#1E1B4B"/>
                </svg>
                <span>Forma<span class="brand-accent">FIK</span></span>
                <span class="brand-badge">FIK UPNVJ</span>
            </a>

            <ul class="nav-menu">
                <li>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('ormawa.index') ? route('ormawa.index') : url('/') }}" class="nav-link" @if(request()->routeIs('ormawa.index')) aria-current="page" @endif>Beranda</a>
                </li>
                <li>
                    <a href="{{ (\Illuminate\Support\Facades\Route::has('ormawa.index') ? route('ormawa.index') : url('/')) }}#katalog" class="nav-link" @if(request()->routeIs('ormawa.show')) aria-current="true" @endif>Katalog ORMAWA</a>
                </li>
                <li>
                    <a href="{{ (\Illuminate\Support\Facades\Route::has('ormawa.index') ? route('ormawa.index') : url('/')) }}#alur" class="nav-link">Alur Pendaftaran</a>
                </li>
                @auth
                    @if(\Illuminate\Support\Facades\Route::has('riwayat.index'))
                        <li>
                            <a href="{{ route('riwayat.index') }}" class="nav-link" @if(request()->routeIs('riwayat.*')) aria-current="page" @endif>Riwayat Saya</a>
                        </li>
                    @endif
                    @if(\Illuminate\Support\Facades\Route::has('ringkasan'))
                        <li>
                            <a href="{{ route('ringkasan') }}" class="nav-link" @if(request()->routeIs('ringkasan')) aria-current="page" @endif>Ringkasan</a>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="nav-actions">
                @auth
                    <span class="nim-pill" title="{{ Auth::user()->name }}">
                        <span class="nim-dot" aria-hidden="true"></span>
                        <span class="sr-only">Masuk sebagai {{ Auth::user()->name }}, NIM</span>
                        {{ Auth::user()->nim }}
                    </span>
                    @if(\Illuminate\Support\Facades\Route::has('logout'))
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-ghost-dark btn-sm">Keluar</button>
                        </form>
                    @endif
                @endauth
                @guest
                    @if(\Illuminate\Support\Facades\Route::has('login'))
                        <a href="{{ route('login') }}" class="btn btn-ghost-dark btn-sm">Masuk</a>
                    @endif
                    @if(\Illuminate\Support\Facades\Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar ORMAWA</a>
                    @endif
                @endguest
            </div>
        </div>
    </nav>

    <main id="main" class="container">
        @if(session('success'))
            <div class="alert-success" role="status">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-grid">
                <section aria-labelledby="footer-identitas">
                    <h2 id="footer-identitas" class="footer-brand">
                        <svg class="brand-mark" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                            <rect width="48" height="48" rx="14" fill="#F97316"/>
                            <path d="M15 13H33V18.5H21V22.5H30.5V28H21V36H15V13Z" fill="#FFFFFF"/>
                            <circle cx="33.5" cy="32.5" r="3.5" fill="#1E1B4B"/>
                        </svg>
                        <span>Forma<span class="brand-accent">FIK</span> — FIK UPNVJ</span>
                    </h2>
                    <p class="footer-desc">Pusat informasi, verifikasi berkas, dan arsip keanggotaan unit organisasi mahasiswa Fakultas Ilmu Komputer UPN 'Veteran' Jakarta.</p>
                    <div class="footer-badges">
                        <span class="footer-badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="8" r="6"/>
                                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                            </svg>
                            Terakreditasi Unggul
                        </span>
                        <span class="footer-badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
                            </svg>
                            Kampus Bela Negara
                        </span>
                    </div>
                </section>

                <nav aria-labelledby="footer-navigasi">
                    <h2 id="footer-navigasi" class="footer-title">Navigasi Cepat</h2>
                    <ul class="footer-links">
                        <li><a href="{{ \Illuminate\Support\Facades\Route::has('ormawa.index') ? route('ormawa.index') : url('/') }}">Beranda Utama</a></li>
                        <li><a href="{{ (\Illuminate\Support\Facades\Route::has('ormawa.index') ? route('ormawa.index') : url('/')) }}#katalog">Katalog ORMAWA</a></li>
                        <li><a href="{{ (\Illuminate\Support\Facades\Route::has('ormawa.index') ? route('ormawa.index') : url('/')) }}#alur">Alur Pendaftaran</a></li>
                        <li><a href="{{ \Illuminate\Support\Facades\Route::has('riwayat.index') ? route('riwayat.index') : url('/') }}">Cek &amp; Riwayat</a></li>
                    </ul>
                </nav>

                <nav aria-labelledby="footer-lembaga">
                    <h2 id="footer-lembaga" class="footer-title">Lembaga Mahasiswa</h2>
                    <ul class="footer-links">
                        <li><a href="{{ (\Illuminate\Support\Facades\Route::has('ormawa.index') ? route('ormawa.index') : url('/')) }}#katalog">BEM FIK UPNVJ</a></li>
                        <li><a href="{{ (\Illuminate\Support\Facades\Route::has('ormawa.index') ? route('ormawa.index') : url('/')) }}#katalog">Senat Mahasiswa FIK</a></li>
                        <li><a href="{{ (\Illuminate\Support\Facades\Route::has('ormawa.index') ? route('ormawa.index') : url('/')) }}#katalog">HIMA Informatika</a></li>
                        <li><a href="{{ (\Illuminate\Support\Facades\Route::has('ormawa.index') ? route('ormawa.index') : url('/')) }}#katalog">HIMA Sistem Informasi</a></li>
                        <li><a href="{{ (\Illuminate\Support\Facades\Route::has('ormawa.index') ? route('ormawa.index') : url('/')) }}#katalog">HIMA Sains Data</a></li>
                    </ul>
                </nav>

                <section aria-labelledby="footer-sekretariat">
                    <h2 id="footer-sekretariat" class="footer-title">Sekretariat &amp; Helpdesk</h2>
                    <ul class="footer-contact">
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            <address>Gedung Ki Hajar Dewantara Lt. 2, FIK UPNVJ, Jl. RS. Fatmawati Raya, Pondok Labu, Jakarta Selatan 12450</address>
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>
                            </svg>
                            <a href="https://wa.me/6281290002026" target="_blank" rel="noopener noreferrer">WhatsApp: +62 812-9000-2026</a>
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <a href="mailto:helpdesk.fik@upnvj.ac.id">helpdesk.fik@upnvj.ac.id</a>
                        </li>
                    </ul>
                </section>
            </div>

            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} FormaFIK — Fakultas Ilmu Komputer UPN "Veteran" Jakarta • Hak Cipta Dilindungi</p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/formafik.js') }}"></script>
</body>
</html>
