@extends('layouts.app')

@section('title', 'FormaFIK Portal Informasi & Pendaftaran ORMAWA FIK UPNVJ')

@section('content')
    @php
        $kategoriAktif = $kategoriAktif ?? (request()->filled('kategori') ? strtoupper((string) request('kategori')) : null);
        $kategoriCounts = $kategoriCounts ?? collect();
        $totalOrmawa = $totalOrmawa ?? ($ormawas instanceof \Illuminate\Pagination\AbstractPaginator ? $ormawas->total() : $ormawas->count());

        $hasShowRoute = \Illuminate\Support\Facades\Route::has('ormawa.show');
        $hasCreateRoute = \Illuminate\Support\Facades\Route::has('pendaftaran.create');
        $hasDownloadRoute = \Illuminate\Support\Facades\Route::has('ormawa.template.download');
        $hasRegisterRoute = \Illuminate\Support\Facades\Route::has('register');

        $ctaDaftarUrl = auth()->check()
            ? ($hasCreateRoute ? url('/#katalog') : url('/daftar'))
            : ($hasRegisterRoute ? route('register') : '#katalog');

        $firstOrmawa = $ormawas->first();
        $ctaPanduanUrl = ($firstOrmawa && $hasDownloadRoute)
            ? route('ormawa.template.download', $firstOrmawa)
            : '#katalog';
    @endphp

    {{-- 1. HERO BENTO (#EFF4FF) --}}
    <section class="hero-bento" aria-labelledby="hero-heading">
        <h1 id="hero-heading" class="hero-title">
            Bangun Portofolio &amp; <span class="hl">Pengalaman Berorganisasi</span> di Ekosistem ORMAWA FIK
        </h1>

        <p class="hero-sub">
            Lihat profil 5 organisasi mahasiswa, unduh berkas persyaratan resmi, dan ikuti seleksi terbuka di Fakultas Ilmu Komputer UPN &ldquo;Veteran&rdquo; Jakarta dalam satu tempat.
        </p>

        <div class="hero-actions">
            <a href="#katalog" class="btn btn-primary btn-lg">
                <span>Eksplorasi ORMAWA</span>
                <svg class="icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"/>
                    <path d="m12 5 7 7-7 7"/>
                </svg>
            </a>
            <a href="#alur" class="btn btn-outline btn-lg">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <path d="M14 2v6h6"/>
                    <path d="M16 13H8"/>
                    <path d="M16 17H8"/>
                    <path d="M10 9H8"/>
                </svg>
                <span>Lihat Alur 3 Langkah</span>
            </a>
        </div>

        <div class="hero-proof" aria-label="Ringkasan ekosistem ORMAWA FIK">
            <span class="hero-proof-item"><strong class="tabular">{{ $totalOrmawa }}</strong> Lembaga Aktif</span>
            <span class="hero-proof-sep" aria-hidden="true"></span>
            <span class="hero-proof-item"><strong class="tabular">28</strong> Divisi Terbuka</span>
            <span class="hero-proof-sep" aria-hidden="true"></span>
            <span class="hero-proof-item">Seleksi Terbuka FIK UPNVJ</span>
        </div>

        <div class="prodi-strip" aria-label="Program studi tercakup">
            <span class="prodi-label">Program Studi FIK UPNVJ</span>
            <div class="prodi-pills">
                <span class="pill">S1 Informatika</span>
                <span class="pill">S1 Sistem Informasi</span>
                <span class="pill">S1 Sains Data</span>
                <span class="pill">D3 Sistem Informasi</span>
            </div>
        </div>
    </section>

    {{-- 2. KEUNGGULAN PLATFORM --}}
    <section id="keunggulan" class="section" aria-labelledby="keunggulan-heading">
        <div class="section-head">
            <div>
                <h2 id="keunggulan-heading" class="section-title">Mengapa Daftar Lewat FormaFIK?</h2>
                <p class="section-sub">
                    Semua informasi kuota, kebutuhan divisi, dan berkas pendaftaran kini tersusun rapi di satu tempat tanpa formulir yang terpisah-pisah.
                </p>
            </div>
        </div>

        <div class="bento-grid-3">
            <article class="bento-card">
                <div class="card-head">
                    <div class="icon-box icon-box-orange" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                            <path d="m9 14 2 2 4-4"/>
                        </svg>
                    </div>
                </div>
                <div class="card-body">
                    <h3 class="card-title">Satu Formulir Terintegrasi</h3>
                    <p class="card-desc">
                        Data mahasiswa FIK langsung tersinkronisasi. NIM, nama lengkap, program studi, dan IPK divalidasi otomatis tanpa perlu mengisi biodata berulang kali.
                    </p>
                </div>
                <div class="card-meta">
                    <span>Estimasi Pengisian</span>
                    <span class="meta-accent tabular">&plusmn; 3 Menit</span>
                </div>
            </article>

            <article class="bento-card">
                <div class="card-head">
                    <div class="icon-box icon-box-indigo" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/>
                            <path d="M14 2v4a2 2 0 0 0 2 2h4"/>
                            <path d="m9 15 2 2 4-4"/>
                        </svg>
                    </div>
                </div>
                <div class="card-body">
                    <h3 class="card-title">Standar Berkas Resmi</h3>
                    <p class="card-desc">
                        Unduh langsung templat CV standar ATS, surat pernyataan komitmen bela negara, dan format persyaratan resmi yang ditetapkan masing-masing ORMAWA.
                    </p>
                </div>
                <div class="card-meta">
                    <span>Dokumen Resmi</span>
                    <span class="meta-indigo tabular">5 Templat Siap Pakai</span>
                </div>
            </article>

            <article class="bento-card">
                <div class="card-head">
                    <div class="icon-box icon-box-green" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"/>
                        </svg>
                    </div>
                </div>
                <div class="card-body">
                    <h3 class="card-title">Pantau Status Langsung</h3>
                    <p class="card-desc">
                        Lihat perkembangan seleksi di setiap tahap: mulai dari konfirmasi berkas terkirim, permintaan revisi mandiri, hingga riwayat lamaranmu.
                    </p>
                </div>
                <div class="card-meta">
                    <span>Pemantauan</span>
                    <span class="meta-green">Tersedia di Riwayat Saya</span>
                </div>
            </article>
        </div>
    </section>

    {{-- 3. ALUR PENDAFTARAN 3 LANGKAH --}}
    <section id="alur" class="section" aria-labelledby="alur-heading">
        <div class="section-head section-head-center">
            <h2 id="alur-heading" class="section-title">Alur Pendaftaran 3 Langkah</h2>
            <p class="section-sub">
                Tahapan seleksi dibuat ringkas dan jelas agar kamu bisa fokus menyiapkan berkas terbaik.
            </p>
        </div>

        <div class="bento-grid-3">
            <article class="bento-card">
                <div class="card-head">
                    <span class="step-num">01</span>
                    <span class="step-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>
                        </svg>
                    </span>
                </div>
                <div class="card-body">
                    <h3 class="card-title">Pilih Lembaga &amp; Divisi</h3>
                    <p class="card-desc">
                        Pelajari profil 5 ORMAWA aktif FIK beserta visi dan misi, kuota, keahlian yang dicari, serta daftar divisi yang tersedia.
                    </p>
                </div>
                <div class="card-meta">
                    <span>5 Lembaga &bull; 28 Divisi</span>
                </div>
            </article>

            <article class="bento-card">
                <div class="card-head">
                    <span class="step-num">02</span>
                    <span class="step-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" x2="12" y1="15" y2="3"/>
                        </svg>
                    </span>
                </div>
                <div class="card-body">
                    <h3 class="card-title">Unduh &amp; Lengkapi Berkas</h3>
                    <p class="card-desc">
                        Unduh templat resmi dari halaman detail ORMAWA, siapkan dokumen pendukung (JPG/PNG maks. 2 MB), lalu isi formulir pendaftaran.
                    </p>
                </div>
                <div class="card-meta">
                    <span>Templat Resmi &bull; Maks. 2 MB</span>
                </div>
            </article>

            <article class="bento-card">
                <div class="card-head">
                    <span class="step-num">03</span>
                    <span class="step-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 2 11 13"/>
                            <path d="m22 2-7 20-4-9-9-4Z"/>
                        </svg>
                    </span>
                </div>
                <div class="card-body">
                    <h3 class="card-title">Kirim &amp; Pantau Hasil</h3>
                    <p class="card-desc">
                        Kirim lamaranmu lewat satu pintu. Pantau status verifikasi dan unggah ulang berkas jika diminta revisi hingga pengumuman seleksi.
                    </p>
                </div>
                <div class="card-meta">
                    <span>Pantau Langsung &bull; Revisi Mandiri</span>
                </div>
            </article>
        </div>
    </section>

    {{-- 4. KATALOG ORGANISASI MAHASISWA FIK --}}
    <section id="katalog" class="section" aria-labelledby="katalog-heading">
        <div class="section-head">
            <div>
                <h2 id="katalog-heading" class="section-title">Katalog Organisasi Mahasiswa FIK</h2>
                <p class="section-sub">
                    Temukan organisasi yang sesuai dengan minat, keahlian, dan bidang yang ingin kamu pelajari.
                </p>
            </div>

            <nav class="filter-tabs" aria-label="Filter kategori ORMAWA">
                <a
                    href="{{ route('ormawa.index') }}#katalog"
                    data-filter=""
                    class="tab-pill {{ empty($kategoriAktif) ? 'is-active' : '' }}"
                    @if(empty($kategoriAktif)) aria-current="true" @endif
                >
                    <span>Semua</span>
                    <span class="tab-count">{{ $totalOrmawa }}</span>
                </a>
                @foreach (['BEM', 'SENAT', 'HIMA'] as $kat)
                    <a
                        href="{{ route('ormawa.index', ['kategori' => $kat]) }}#katalog"
                        data-filter="{{ $kat }}"
                        class="tab-pill {{ $kategoriAktif === $kat ? 'is-active' : '' }}"
                        @if($kategoriAktif === $kat) aria-current="true" @endif
                    >
                        <span>{{ $kat }}</span>
                        @if ($kategoriCounts->has($kat))
                            <span class="tab-count">{{ $kategoriCounts[$kat] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>
        </div>

        @if ($ormawas->isEmpty())
            <div class="empty-bento">
                <div class="icon-box icon-box-indigo" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.3-4.3"/>
                    </svg>
                </div>
                <h3>Belum ada ORMAWA untuk kategori ini</h3>
                <p>Tidak ditemukan lembaga mahasiswa pada filter kategori <strong>{{ $kategoriAktif }}</strong>. Tampilkan kembali seluruh organisasi mahasiswa FIK UPNVJ.</p>
                <a href="{{ route('ormawa.index') }}#katalog" class="btn btn-secondary">Tampilkan Semua ORMAWA</a>
            </div>
        @else
            <div class="catalog-grid">
                @foreach ($ormawas as $item)
                    @php
                        $namaLower = strtolower($item->nama_ormawa);
                        $monogram = match (true) {
                            $item->kategori === 'BEM' => 'BEM',
                            $item->kategori === 'SENAT' => 'SM',
                            str_contains($namaLower, 'informatika') => 'IF',
                            str_contains($namaLower, 'd3') => 'D3',
                            str_contains($namaLower, 'sistem informasi') => 'SI',
                            str_contains($namaLower, 'sains data') => 'SD',
                            default => strtoupper(substr($item->nama_ormawa, 0, 2)),
                        };

                        $iconBoxTone = match (true) {
                            $item->kategori === 'BEM' => 'icon-box-orange',
                            $item->kategori === 'SENAT' => 'icon-box-indigo',
                            str_contains($namaLower, 'd3') => 'icon-box-green',
                            default => 'icon-box-sky',
                        };

                        $kategoriBadgeClass = match ($item->kategori) {
                            'BEM' => 'badge-orange',
                            'SENAT' => 'badge-indigo',
                            default => 'badge-neutral',
                        };

                        $subLabel = match (true) {
                            $item->kategori === 'BEM' => 'Badan Eksekutif Mahasiswa',
                            $item->kategori === 'SENAT' => 'Lembaga Legislatif & Pengawas',
                            str_contains($namaLower, 'informatika') => 'Himpunan S1 Informatika',
                            str_contains($namaLower, 'd3') => 'Himpunan D3 Sistem Informasi',
                            str_contains($namaLower, 'sistem informasi') => 'Himpunan S1 Sistem Informasi',
                            default => 'Himpunan Mahasiswa FIK',
                        };

                        $divisiList = array_values(array_filter(array_map('trim', explode(',', (string) $item->divisi_tersedia))));
                        $divisiCount = count($divisiList);
                        $pendaftarCount = $item->pendaftaran_count ?? $item->pendaftaran->count();
                        $kuota = max(1, (int) $item->kuota);
                        $persenKuota = min(100, (int) round(($pendaftarCount / $kuota) * 100));
                        $isBuka = $item->status_rekrutmen === 'Buka';

                        $showUrl = $hasShowRoute ? route('ormawa.show', $item) : url('/ormawa/' . $item->id);
                        $daftarUrl = $hasCreateRoute
                            ? route('pendaftaran.create', ['ormawa_id' => $item->id])
                            : url('/daftar?ormawa_id=' . $item->id);
                    @endphp

                    <article class="bento-card ormawa-card" data-kategori="{{ $item->kategori }}">
                        <div class="card-body">
                            <div class="ormawa-identity">
                                <div class="icon-box icon-box-initial {{ $iconBoxTone }}" aria-hidden="true">{{ $monogram }}</div>
                                <div class="ormawa-identity-text">
                                    <h3 class="card-title">{{ $item->nama_ormawa }}</h3>
                                    <p class="card-subtitle">{{ $subLabel }}</p>
                                    @if ($item->tanggal_tutup)
                                        <span class="ormawa-deadline">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect width="18" height="18" x="3" y="4" rx="2"/>
                                                <line x1="16" x2="16" y1="2" y2="6"/>
                                                <line x1="8" x2="8" y1="2" y2="6"/>
                                                <line x1="3" x2="21" y1="10" y2="10"/>
                                            </svg>
                                            <span>Tutup {{ $item->tanggal_tutup->format('d M Y') }}</span>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <p class="card-desc">
                                {{ \Illuminate\Support\Str::limit($item->deskripsi, 128) }}
                            </p>

                            @if ($item->keahlian->isNotEmpty())
                                <div class="skill-tags" aria-label="Keahlian dibutuhkan {{ $item->nama_ormawa }}">
                                    @foreach ($item->keahlian as $skill)
                                        <span class="skill-tag">{{ $skill->nama_keahlian }}</span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="ormawa-metrics">
                                <div class="stat-row">
                                    <div class="stat-box">
                                        <div class="stat-value">{{ $item->kuota }} Kuota</div>
                                        <div class="stat-label tabular">{{ $pendaftarCount }} Pendaftar</div>
                                    </div>
                                    <div class="stat-box">
                                        <div class="stat-value">{{ $divisiCount }} Divisi</div>
                                        <div class="stat-label">Bidang Aktif</div>
                                    </div>
                                </div>

                                <div class="quota-progress">
                                    <div class="quota-progress-meta">
                                        <span>Kuota Terisi</span>
                                        <strong>{{ $persenKuota }}%</strong>
                                    </div>
                                    <div class="progress" role="progressbar" aria-valuenow="{{ $persenKuota }}" aria-valuemin="0" aria-valuemax="100" aria-label="Keterisian pendaftar {{ $item->nama_ormawa }}">
                                        <div class="progress-fill {{ $item->kategori === 'SENAT' ? 'is-secondary' : '' }}" style="width: {{ $persenKuota }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-actions">
                            @if (auth()->check() && auth()->user()->isAdmin())
                                <a href="{{ $showUrl }}" class="btn btn-primary" style="width: 100%; justify-content: center;">
                                    <span>Kelola Detail &amp; Keahlian</span>
                                    <svg class="icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14"/>
                                        <path d="m12 5 7 7-7 7"/>
                                    </svg>
                                </a>
                            @else
                                <a href="{{ $showUrl }}" class="ormawa-link-detail">Detail &amp; Keahlian</a>
                                @if ($isBuka)
                                    <a href="{{ $daftarUrl }}" class="btn btn-primary">
                                        <span>Daftar Seleksi</span>
                                        <svg class="icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M5 12h14"/>
                                            <path d="m12 5 7 7-7 7"/>
                                        </svg>
                                    </a>
                                @else
                                    <button type="button" class="btn btn-secondary" disabled>Rekrutmen Tutup</button>
                                @endif
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($ormawas instanceof \Illuminate\Pagination\AbstractPaginator && $ormawas->hasPages())
                {{ $ormawas->links() }}
            @endif
        @endif
    </section>

    {{-- 5. BAR STATISTIK UTAMA --}}
    <section class="section" aria-label="Statistik utama FormaFIK">
        <div class="stats-bar">
            <div class="stats-cell">
                <div class="metric-value is-orange">932+</div>
                <p class="metric-label">Mahasiswa Aktif FIK</p>
            </div>
            <div class="stats-cell">
                <div class="metric-value is-indigo">28</div>
                <p class="metric-label">Divisi &amp; Biro Terverifikasi</p>
            </div>
            <div class="stats-cell">
                <div class="metric-value is-teal">100%</div>
                <p class="metric-label">Seleksi Transparan &amp; Terbuka</p>
            </div>
            <div class="stats-cell">
                <div class="metric-value">1.1/10</div>
                <p class="metric-label">Indeks Kepuasan Pendaftar</p>
            </div>
        </div>
    </section>

    {{-- 6. CERITA FUNGSIONARIS & PENGALAMAN --}}
    <section id="testimoni" class="section" aria-labelledby="testimoni-heading">
        <div class="section-head section-head-center">
            <h2 id="testimoni-heading" class="section-title">Cerita Pengurus &amp; Pengalaman</h2>
            <p class="section-sub">
                Pengalaman mahasiswa yang pernah berkegiatan dan belajar berorganisasi di lingkungan ORMAWA FIK.
            </p>
        </div>

        <div class="bento-grid-3">
            <article class="bento-card">
                <div class="card-body">
                    <span class="quote-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M10 11H6a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h3a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1H6a4 4 0 0 0-4 4v5a4 4 0 0 0 4 4h4a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1Zm10 0h-4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h3a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1h-3a4 4 0 0 0-4 4v5a4 4 0 0 0 4 4h4a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1Z"/>
                        </svg>
                    </span>
                    <p class="quote">
                        &ldquo;FormaFIK bikin seleksi berkas jauh lebih rapi karena tidak lagi tercecer di banyak formulir. Pengalaman mengelola kegiatan kampus di sini juga sangat membantu saya saat melamar magang.&rdquo;
                    </p>
                </div>
                <div class="person">
                    <span class="avatar avatar-orange" aria-hidden="true">06</span>
                    <div>
                        <div class="person-name">user006</div>
                        <div class="person-role">Staff Departemen Kominfo &bull; BEM FIK UPNVJ</div>
                    </div>
                </div>
            </article>

            <article class="bento-card">
                <div class="card-body">
                    <span class="quote-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M10 11H6a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h3a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1H6a4 4 0 0 0-4 4v5a4 4 0 0 0 4 4h4a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1Zm10 0h-4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h3a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1h-3a4 4 0 0 0-4 4v5a4 4 0 0 0 4 4h4a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1Z"/>
                        </svg>
                    </span>
                    <p class="quote">
                        &ldquo;Informasi kuota dan keahlian yang terbuka sejak awal memudahkan mahasiswa memilih bidang yang pas. Di Senat, saya belajar banyak soal diskusi kebijakan dan kerja tim.&rdquo;
                    </p>
                </div>
                <div class="person">
                    <span class="avatar" aria-hidden="true">07</span>
                    <div>
                        <div class="person-name">user007</div>
                        <div class="person-role">Anggota Komisi II &bull; SEMA FIK</div>
                    </div>
                </div>
            </article>

            <article class="bento-card">
                <div class="card-body">
                    <span class="quote-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M10 11H6a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h3a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1H6a4 4 0 0 0-4 4v5a4 4 0 0 0 4 4h4a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1Zm10 0h-4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h3a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1h-3a4 4 0 0 0-4 4v5a4 4 0 0 0 4 4h4a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1Z"/>
                        </svg>
                    </span>
                    <p class="quote">
                        &ldquo;Alurnya jelas dan praktis. Tersedianya templat resmi bikin persiapan berkas jadi lebih cepat dan seragam.&rdquo;
                    </p>
                </div>
                <div class="person">
                    <span class="avatar avatar-emerald" aria-hidden="true">67</span>
                    <div>
                        <div class="person-name">user067</div>
                        <div class="person-role">Anggota Divisi PSDM &bull; HIMA Informatika</div>
                    </div>
                </div>
            </article>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    (function () {
        const katalogSection = document.getElementById('katalog');
        if (!katalogSection) return;

        const totalAll = {{ (int) $totalOrmawa }};

        function getCards() {
            return Array.from(katalogSection.querySelectorAll('.ormawa-card[data-kategori]'));
        }

        function getTabs() {
            return Array.from(katalogSection.querySelectorAll('.filter-tabs a[data-filter]'));
        }

        function applyFilter(kategori, updateUrl) {
            const target = (kategori || '').toUpperCase();
            const cards = getCards();
            const tabs = getTabs();

            cards.forEach(function (card) {
                const match = target === '' || card.dataset.kategori.toUpperCase() === target;
                card.style.display = match ? '' : 'none';
            });

            tabs.forEach(function (tab) {
                const isActive = tab.dataset.filter.toUpperCase() === target;
                tab.classList.toggle('is-active', isActive);
                if (isActive) {
                    tab.setAttribute('aria-current', 'true');
                } else {
                    tab.removeAttribute('aria-current');
                }
            });

            if (updateUrl) {
                const matchedTab = tabs.find(function (t) {
                    return t.dataset.filter.toUpperCase() === target;
                });
                if (matchedTab) {
                    window.history.replaceState({ filter: target }, '', matchedTab.href);
                }
            }
        }

        async function fetchKategori(url) {
            try {
                const res = await fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) {
                    window.location.href = url;
                    return;
                }
                const html = await res.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const nextKatalog = doc.getElementById('katalog');
                if (nextKatalog) {
                    katalogSection.innerHTML = nextKatalog.innerHTML;
                    window.history.replaceState({}, '', url);
                } else {
                    window.location.href = url;
                }
            } catch (err) {
                window.location.href = url;
            }
        }

        katalogSection.addEventListener('click', function (e) {
            const tab = e.target.closest('.filter-tabs a[data-filter]');
            if (!tab) return;

            e.preventDefault();
            const cards = getCards();
            if (cards.length === totalAll && cards.length > 0) {
                applyFilter(tab.dataset.filter, true);
            } else {
                fetchKategori(tab.href);
            }
        });
    })();
</script>
@endpush
