<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#141417">
    <title>@yield('title', 'FormaFIK - Portal ORMAWA FIK UPNVJ')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap">
    <link rel="stylesheet" href="{{ asset('css/formafik.css') }}">
    @stack('styles')
</head>
<body>
    @php
        $homeUrl = \Illuminate\Support\Facades\Route::has('ormawa.index') ? route('ormawa.index') : url('/');
        $riwayatUrl = \Illuminate\Support\Facades\Route::has('riwayat.index') ? route('riwayat.index') : url('/riwayat');
        $ringkasanUrl = \Illuminate\Support\Facades\Route::has('ringkasan') ? route('ringkasan') : url('/ringkasan');
        $loginUrl = \Illuminate\Support\Facades\Route::has('login') ? route('login') : url('/login');
        $registerUrl = \Illuminate\Support\Facades\Route::has('register') ? route('register') : url('/register');
        $logoutUrl = \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : url('/logout');
    @endphp

    <a href="#main" class="skip-link">Lewati ke konten utama</a>

    <nav class="site-nav" aria-label="Navigasi utama">
        <div class="nav-inner">
            <a href="{{ $homeUrl }}" class="nav-brand" aria-label="FormaFIK — Beranda">
                <span>Forma<span class="brand-accent">FIK</span></span>
            </a>

            @auth
    <ul class="nav-menu">
        <li>
            <a href="{{ $homeUrl }}" class="nav-link"
               @if(request()->routeIs('ormawa.index') || request()->is('/')) aria-current="page" @endif>
                Beranda
            </a>
        </li>

        @if(Auth::user()?->isAdmin())
            <li>
                <a href="{{ $ringkasanUrl }}" class="nav-link"
                   @if(request()->routeIs('ringkasan')) aria-current="page" @endif>
                    Ringkasan
                </a>
            </li>

            <li>
                <a href="{{ route('admin.pendaftaran.index') }}" class="nav-link"
                   @if(request()->routeIs('admin.pendaftaran.*')) aria-current="page" @endif>
                    Data Pendaftar
                </a>
            </li>
        @else
            <li>
                <a href="{{ $riwayatUrl }}" class="nav-link"
                   @if(request()->routeIs('riwayat.*')) aria-current="page" @endif>
                    Riwayat Saya
                </a>
            </li>
        @endif
    </ul>
@endauth

            <div class="nav-actions">
                @auth
                    <span class="nim-pill" title="{{ Auth::user()->name }}">
                        <span class="nim-dot" aria-hidden="true"></span>
                        <span class="sr-only">Masuk sebagai {{ Auth::user()->name }}</span>
                        {{ Auth::user()?->isAdmin() ? 'Admin' : (Auth::user()->nim ?? Auth::user()->name) }}
                    </span>
                    <form action="{{ $logoutUrl }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-ghost-dark btn-sm">Keluar</button>
                    </form>
                @endauth
                @guest
                    <a href="{{ $loginUrl }}" class="btn btn-ghost-dark btn-sm">Masuk</a>
                    <a href="{{ url('/#katalog') }}" class="btn btn-primary btn-sm">Daftar ORMAWA</a>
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

        @if(session('error'))
            <div class="alert-error" role="alert">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" x2="12" y1="8" y2="12"/>
                    <line x1="12" x2="12.01" y1="16" y2="16"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-grid">
                <section aria-labelledby="footer-identitas">
                    <h2 id="footer-identitas" class="footer-brand">
                        <span>Forma<span class="brand-accent">FIK</span> - FIK UPNVJ</span>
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
                        <li><a href="{{ $homeUrl }}">Beranda Utama</a></li>
                        <li><a href="{{ $homeUrl }}#katalog">Katalog ORMAWA</a></li>
                        <li><a href="{{ $homeUrl }}#alur">Alur Pendaftaran</a></li>
                        <li><a href="{{ $riwayatUrl }}">Cek &amp; Riwayat</a></li>
                    </ul>
                </nav>

                <nav aria-labelledby="footer-lembaga">
                    <h2 id="footer-lembaga" class="footer-title">Lembaga Mahasiswa</h2>
                    @php
                        $footerOrmawas = \Illuminate\Support\Facades\Schema::hasTable('ormawa')
                            ? \App\Models\Ormawa::orderBy('id')->get(['id', 'nama_ormawa'])
                            : collect();
                    @endphp
                    <ul class="footer-links">
                        @forelse($footerOrmawas as $lembaga)
                            <li>
                                <a href="{{ \Illuminate\Support\Facades\Route::has('ormawa.show') ? route('ormawa.show', $lembaga->id) : url('/ormawa/' . $lembaga->id) }}">
                                    {{ $lembaga->nama_ormawa }}
                                </a>
                            </li>
                        @empty
                            <li><a href="{{ $homeUrl }}#katalog">BEM FIK UPNVJ</a></li>
                            <li><a href="{{ $homeUrl }}#katalog">Senat Mahasiswa FIK</a></li>
                            <li><a href="{{ $homeUrl }}#katalog">HIMA Informatika</a></li>
                            <li><a href="{{ $homeUrl }}#katalog">HIMA Sistem Informasi</a></li>
                        @endforelse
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
                            <span>WhatsApp: +62 812-3456-7890</span>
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
                <p>&copy; {{ date('Y') }} FormaFIK - Fakultas Ilmu Komputer UPN "Veteran" Jakarta</p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/formafik.js') }}"></script>
    @stack('scripts')
</body>
</html>
