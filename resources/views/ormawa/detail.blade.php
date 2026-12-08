@extends('layouts.app')

@section('title', $ormawa->nama_ormawa . ' — FormaFIK')

@push('styles')
<style>
    .detail-page {
        padding-bottom: 56px;
    }

    /* Breadcrumb / Top Nav Row */
    .detail-crumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 24px;
    }
    .status-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-height: 34px;
        padding: 0 13px;
        border-radius: var(--radius-pill);
        border: 1px solid var(--border-subtle);
        background: var(--bg-surface);
        color: var(--text-primary);
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        font-size: 0.8125rem;
        font-weight: 600;
        line-height: 1;
    }
    .status-chip svg {
        width: 15px;
        height: 15px;
        flex: none;
    }
    .status-chip.is-open svg {
        color: #059669;
    }
    .status-chip.is-closed {
        color: var(--text-muted);
    }
    .status-chip.is-closed svg {
        color: var(--text-muted);
    }

    /* Editorial Page Header (flush with 1180px container, no box clutter) */
    .detail-header {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 24px 40px;
        align-items: end;
        padding-bottom: 28px;
        margin-bottom: 28px;
        border-bottom: 1px solid var(--border-subtle);
    }
    .detail-title {
        margin: 0 0 12px;
        font-size: clamp(1.85rem, 1.4rem + 1.4vw, 2.5rem);
        font-weight: 800;
        letter-spacing: -0.032em;
        line-height: 1.12;
        color: var(--text-primary);
        text-wrap: balance;
    }
    .detail-lead {
        margin: 0;
        max-width: 64ch;
        color: var(--text-secondary);
        font-size: 1rem;
        line-height: 1.65;
    }
    .detail-cta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    /* 4-Column Key Facts Bar */
    .facts-strip {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-card);
        box-shadow: var(--shadow-card);
        margin-bottom: 28px;
        overflow: hidden;
    }
    .fact-cell {
        padding: 20px 24px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        min-width: 0;
    }
    .fact-cell + .fact-cell {
        border-left: 1px solid var(--border-subtle);
    }
    .fact-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--text-muted);
    }
    .fact-val {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-primary);
        font-variant-numeric: tabular-nums;
        line-height: 1.35;
        word-break: break-word;
    }

    /* Clean Content Surface */
    .detail-panel {
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-radius: 20px;
        padding: 8px 36px;
        box-shadow: var(--shadow-card);
        margin-bottom: 24px;
    }

    /* Specification Rows */
    .spec-row {
        display: grid;
        grid-template-columns: 240px minmax(0, 1fr);
        gap: 12px 36px;
        padding: 26px 0;
        border-bottom: 1px solid var(--border-subtle);
        align-items: start;
    }
    .spec-row:last-child {
        border-bottom: 0;
    }
    .spec-heading {
        margin: 0;
        padding-top: 2px;
        font-size: 0.9375rem;
        font-weight: 700;
        color: var(--text-primary);
        letter-spacing: -0.01em;
    }
    .spec-body {
        color: var(--text-secondary);
        font-size: 0.95rem;
        line-height: 1.72;
        max-width: 68ch;
    }

    /* Program Kerja 2-Column List */
    .proker-grid {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 10px 20px;
    }
    .proker-grid li {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 0.925rem;
        font-weight: 500;
        color: var(--text-strong);
    }
    .proker-grid svg {
        width: 15px;
        height: 15px;
        flex: none;
        color: var(--color-primary);
    }

    /* Divisi Tags */
    .divisi-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .divisi-tag {
        display: inline-flex;
        align-items: center;
        padding: 6px 13px;
        border-radius: var(--radius-pill);
        background: var(--color-indigo-tint);
        border: 1px solid #C7D2FE;
        color: var(--color-tertiary);
        font-size: 0.8125rem;
        font-weight: 600;
    }

    /* Keahlian M:N Panel (Same 2-Column Editorial Grid) */
    .skill-panel {
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        border-radius: 20px;
        padding: 32px 36px;
        box-shadow: var(--shadow-card);
        display: grid;
        grid-template-columns: 240px minmax(0, 1fr);
        gap: 20px 36px;
        align-items: start;
    }
    .skill-aside h2 {
        margin: 0 0 8px;
        font-size: 1.0625rem;
        font-weight: 800;
        letter-spacing: -0.015em;
        color: var(--text-primary);
    }
    .skill-aside p {
        margin: 0 0 12px;
        color: var(--text-secondary);
        font-size: 0.875rem;
        line-height: 1.6;
    }
    .skill-form {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        padding-bottom: 18px;
        margin-bottom: 18px;
        border-bottom: 1px solid var(--border-subtle);
    }
    .skill-select {
        flex: 1;
        min-width: 220px;
        min-height: 42px;
        padding: 0 14px;
        border: 1px solid var(--border-strong);
        border-radius: var(--radius-button);
        background: var(--bg-surface);
        color: var(--text-primary);
        font-family: inherit;
        font-size: 0.875rem;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .skill-select:focus {
        outline: none;
        border-color: var(--color-primary);
        box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.16);
    }
    .skill-rows {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .skill-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid var(--border-subtle);
    }
    .skill-row:first-child {
        padding-top: 0;
    }
    .skill-row:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }
    .skill-row form {
        margin: 0;
        display: inline-flex;
    }
    .skill-name {
        font-size: 0.9375rem;
        font-weight: 600;
        color: var(--text-primary);
    }
    .btn-detach-clean {
        padding: 5px 12px;
        border-radius: 8px;
        border: 1px solid var(--status-danger-border);
        background: #FEF2F2;
        color: var(--status-danger-solid);
        font-family: inherit;
        font-size: 0.8125rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .btn-detach-clean:hover {
        background: var(--status-danger-bg);
    }
    .btn-detach-clean:focus-visible {
        outline: 2px solid var(--status-danger-solid);
        outline-offset: 2px;
    }
    .skill-empty {
        margin: 0;
        font-size: 0.9rem;
        color: var(--text-muted);
    }

    @media (max-width: 900px) {
        .detail-header {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        .facts-strip {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .fact-cell:nth-child(3) {
            border-left: 0;
            border-top: 1px solid var(--border-subtle);
        }
        .fact-cell:nth-child(4) {
            border-top: 1px solid var(--border-subtle);
        }
        .detail-panel {
            padding: 6px 24px;
        }
        .spec-row,
        .skill-panel {
            grid-template-columns: 1fr;
            gap: 10px;
        }
        .skill-panel {
            padding: 24px;
        }
    }
    @media (max-width: 540px) {
        .facts-strip {
            grid-template-columns: 1fr;
        }
        .fact-cell + .fact-cell {
            border-left: 0;
            border-top: 1px solid var(--border-subtle);
        }
        .detail-cta .btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
@php
    $prokerItems = array_values(array_filter(array_map('trim', explode(',', (string) $ormawa->proker))));
    $divisiItems = array_values(array_filter(array_map('trim', explode(',', (string) $ormawa->divisi_tersedia))));
    $isBuka = strtolower((string) $ormawa->status_rekrutmen) === 'buka';
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
    $hasTemplate = \Illuminate\Support\Facades\Route::has('ormawa.template.download') && !empty($ormawa->file_template);
    $openEditMode = $isAdmin && ($errors->hasAny([
        'nama_ormawa', 'kategori', 'status_rekrutmen', 'kuota', 'tanggal_tutup',
        'narahubung', 'deskripsi', 'visi_misi', 'proker', 'persyaratan',
        'divisi_tersedia', 'file_template'
    ]));
@endphp

<div class="detail-page">
    <div class="detail-crumb">
        <a href="{{ route('ormawa.index') }}" class="btn btn-outline btn-sm">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m12 19-7-7 7-7"/>
                <path d="M19 12H5"/>
            </svg>
            <span>Kembali ke Beranda</span>
        </a>

        <span id="ormawa-status-chip" class="status-chip {{ $isBuka ? 'is-open' : 'is-closed' }}">
            @if ($isBuka)
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
            @else
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="8" y1="12" x2="16" y2="12"/>
                </svg>
            @endif
            <span data-status-chip-text>Rekrutmen {{ $ormawa->status_rekrutmen }}</span>
        </span>
    </div>

    <div id="ormawa-live-toast" class="alert-success" role="status" style="display: none;"></div>

    @if ($errors->any())
        <div class="alert-error" role="alert">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- HEADER EDITORIAL SEJAJAR CONTAINER --}}
    <header class="detail-header">
        <div>
            <h1 class="detail-title">{{ $ormawa->nama_ormawa }}</h1>
            <p class="detail-lead">{{ $ormawa->deskripsi }}</p>
        </div>

        <div class="detail-cta">
            @if ($isAdmin)
                <button
                    type="button"
                    id="btn-toggle-ormawa-status"
                    class="btn btn-outline"
                    data-url="{{ route('ormawa.status.toggle', $ormawa->id) }}"
                    data-status="{{ $ormawa->status_rekrutmen }}"
                >
                    {{ $isBuka ? 'Tutup Rekrutmen' : 'Buka Rekrutmen' }}
                </button>

                <button
                    type="button"
                    id="btn-toggle-edit-ormawa"
                    class="btn btn-primary"
                    aria-expanded="{{ $openEditMode ? 'true' : 'false' }}"
                    aria-controls="ormawa-edit-panel"
                >
                    <span>{{ $openEditMode ? 'Tutup Mode Edit' : 'Edit Detail ORMAWA' }}</span>
                </button>
            @else
                @if ($isBuka)
                    <a href="{{ route('pendaftaran.create', ['ormawa_id' => $ormawa->id]) }}" class="btn btn-primary">
                        <span>Daftar Sekarang</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </a>
                @else
                    <button type="button" class="btn btn-secondary" disabled>Rekrutmen Tutup</button>
                @endif

                @if ($hasTemplate)
                    <a href="{{ route('ormawa.template.download', $ormawa->id) }}" class="btn btn-outline">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" x2="12" y1="15" y2="3"/>
                        </svg>
                        <span>Unduh Template</span>
                    </a>
                @endif
            @endif
        </div>
    </header>

    {{-- PANEL EDIT INLINE KHUSUS ADMIN --}}
    @if ($isAdmin)
        <section id="ormawa-edit-panel" class="detail-panel edit-ormawa-panel" style="display: {{ $openEditMode ? 'block' : 'none' }};">
            <div class="edit-panel-head">
                <div>
                    <h2>Edit Detail ORMAWA</h2>
                    <p>Perbarui seluruh profil, status rekrutmen, jadwal tutup, kuota, divisi, program kerja, maupun file template PDF.</p>
                </div>
                <span class="badge badge-indigo">Mode Edit Admin</span>
            </div>

            <form action="{{ route('ormawa.update', $ormawa->id) }}" method="POST" enctype="multipart/form-data" class="ormawa-edit-form">
                @csrf
                @method('PUT')

                <div class="edit-grid-2">
                    <div class="form-group">
                        <label for="edit_nama_ormawa">Nama ORMAWA</label>
                        <input id="edit_nama_ormawa" type="text" name="nama_ormawa" value="{{ old('nama_ormawa', $ormawa->nama_ormawa) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_kategori">Kategori Lembaga</label>
                        <select id="edit_kategori" name="kategori" required>
                            @foreach (['BEM', 'SENAT', 'HIMA'] as $kat)
                                <option value="{{ $kat }}" {{ old('kategori', $ormawa->kategori) === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="edit_status_rekrutmen">Status Rekrutmen</label>
                        <select id="edit_status_rekrutmen" name="status_rekrutmen" required>
                            <option value="Buka" {{ old('status_rekrutmen', $ormawa->status_rekrutmen) === 'Buka' ? 'selected' : '' }}>Buka</option>
                            <option value="Tutup" {{ old('status_rekrutmen', $ormawa->status_rekrutmen) === 'Tutup' ? 'selected' : '' }}>Tutup</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="edit_tanggal_tutup">Batas Pendaftaran</label>
                        <input id="edit_tanggal_tutup" type="date" name="tanggal_tutup" value="{{ old('tanggal_tutup', optional($ormawa->tanggal_tutup)->format('Y-m-d')) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_kuota">Kuota Pendaftar</label>
                        <input id="edit_kuota" type="number" name="kuota" min="1" max="500" value="{{ old('kuota', $ormawa->kuota) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_narahubung">Narahubung</label>
                        <input id="edit_narahubung" type="text" name="narahubung" value="{{ old('narahubung', $ormawa->narahubung) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="edit_deskripsi">Deskripsi Singkat</label>
                    <textarea id="edit_deskripsi" name="deskripsi" rows="3" required>{{ old('deskripsi', $ormawa->deskripsi) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="edit_visi_misi">Visi &amp; Misi</label>
                    <textarea id="edit_visi_misi" name="visi_misi" rows="4" required>{{ old('visi_misi', $ormawa->visi_misi) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="edit_persyaratan">Persyaratan Pendaftaran</label>
                    <textarea id="edit_persyaratan" name="persyaratan" rows="3" required>{{ old('persyaratan', $ormawa->persyaratan) }}</textarea>
                </div>

                {{-- TAG EDITOR INTERAKTIF: DIVISI TERSEDIA --}}
                <div class="form-group">
                    <label for="chip-input-divisi">Divisi Tersedia</label>
                    <div class="chip-editor" data-chip-editor="divisi">
                        <input type="hidden" name="divisi_tersedia" id="edit_divisi_tersedia" value="{{ old('divisi_tersedia', $ormawa->divisi_tersedia) }}" data-chip-hidden>
                        <div class="chip-list" data-chip-list></div>
                        <div class="chip-add-row">
                            <input id="chip-input-divisi" type="text" placeholder="Ketik nama divisi baru lalu tekan Tambah / Enter..." data-chip-input>
                            <button type="button" class="btn btn-outline btn-sm" data-chip-add>+ Tambah Divisi</button>
                        </div>
                    </div>
                    <small class="muted">Klik tanda &times; pada chip untuk menghapus divisi.</small>
                </div>

                {{-- TAG EDITOR INTERAKTIF: PROGRAM KERJA --}}
                <div class="form-group">
                    <label for="chip-input-proker">Program Kerja</label>
                    <div class="chip-editor" data-chip-editor="proker">
                        <input type="hidden" name="proker" id="edit_proker" value="{{ old('proker', $ormawa->proker) }}" data-chip-hidden>
                        <div class="chip-list" data-chip-list></div>
                        <div class="chip-add-row">
                            <input id="chip-input-proker" type="text" placeholder="Ketik program kerja baru lalu tekan Tambah / Enter..." data-chip-input>
                            <button type="button" class="btn btn-outline btn-sm" data-chip-add>+ Tambah Proker</button>
                        </div>
                    </div>
                    <small class="muted">Klik tanda &times; pada chip untuk menghapus program kerja.</small>
                </div>

                <div class="form-group">
                    <label for="edit_file_template">Ganti Template Berkas PDF (Opsional)</label>
                    <input id="edit_file_template" type="file" name="file_template" accept=".pdf">
                    <small class="muted">
                        File aktif saat ini: <code>{{ $ormawa->file_template ? basename($ormawa->file_template) : 'Belum ada' }}</code>. Unggah PDF baru (maks. 4 MB) jika ingin mengganti.
                    </small>
                </div>

                <div class="edit-form-actions">
                    <button type="button" id="btn-cancel-edit-ormawa" class="btn btn-outline">Batal</button>
                    <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Simpan Perubahan</button>
                </div>
            </form>
        </section>
    @endif

    {{-- 4 KOLOM RINGKASAN REKRUTMEN --}}
    <section class="facts-strip" aria-label="Informasi rekrutmen">
        <div class="fact-cell">
            <span class="fact-label">Status Rekrutmen</span>
            <span class="fact-val" id="fact-status-rekrutmen">{{ $ormawa->status_rekrutmen }}</span>
        </div>

        <div class="fact-cell">
            <span class="fact-label">Kuota Tersedia</span>
            <span class="fact-val">{{ $ormawa->kuota }} mahasiswa</span>
        </div>

        <div class="fact-cell">
            <span class="fact-label">Batas Pendaftaran</span>
            <span class="fact-val">{{ \Carbon\Carbon::parse($ormawa->tanggal_tutup)->format('d M Y') }}</span>
        </div>

        <div class="fact-cell">
            <span class="fact-label">Narahubung</span>
            <span class="fact-val">{{ $ormawa->narahubung }}</span>
        </div>
    </section>

    {{-- PROFIL LENGKAP --}}
    <article class="detail-panel">
        <section class="spec-row">
            <h2 class="spec-heading">Visi &amp; Misi</h2>
            <div class="spec-body">{!! nl2br(e($ormawa->visi_misi)) !!}</div>
        </section>

        <section class="spec-row">
            <h2 class="spec-heading">Program Kerja</h2>
            <div class="spec-body">
                @if (count($prokerItems) > 0)
                    <ul class="proker-grid">
                        @foreach ($prokerItems as $proker)
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"/>
                                </svg>
                                <span>{{ $proker }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    {{ $ormawa->proker }}
                @endif
            </div>
        </section>

        <section class="spec-row">
            <h2 class="spec-heading">Persyaratan</h2>
            <div class="spec-body">{{ $ormawa->persyaratan }}</div>
        </section>

        <section class="spec-row">
            <h2 class="spec-heading">Divisi Tersedia</h2>
            <div class="spec-body">
                @if (count($divisiItems) > 0)
                    <div class="divisi-list">
                        @foreach ($divisiItems as $divisi)
                            <span class="divisi-tag">{{ $divisi }}</span>
                        @endforeach
                    </div>
                @else
                    {{ $ormawa->divisi_tersedia }}
                @endif
            </div>
        </section>
    </article>

    {{-- KEAHLIAN YANG DIBUTUHKAN (M:N) --}}
    <section class="skill-panel" aria-labelledby="keahlian-heading">
        <div class="skill-aside">
            <h2 id="keahlian-heading">Keahlian yang Dibutuhkan</h2>
            <p>Daftar kemampuan yang dicari oleh {{ $ormawa->nama_ormawa }}.</p>
            <span class="badge badge-neutral">{{ $ormawa->keahlian->count() }} keahlian</span>
        </div>

        <div>
            @if (auth()->check() && auth()->user()->isAdmin())
                <form action="{{ route('ormawa.keahlian.attach', $ormawa->id) }}" method="POST" class="skill-form">
                    @csrf
                    <select name="keahlian_id" id="keahlian_id" class="skill-select" aria-label="Pilih keahlian untuk ditambahkan" required>
                        <option value="">-- Pilih keahlian yang mau ditambahkan --</option>
                        @foreach ($semuaKeahlian as $keahlian)
                            <option value="{{ $keahlian->id }}" {{ old('keahlian_id') == $keahlian->id ? 'selected' : '' }}>
                                {{ $keahlian->nama_keahlian }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary">Tambah Keahlian</button>
                </form>
            @endif

            @if ($ormawa->keahlian->count() > 0)
                <ul class="skill-rows">
                    @foreach ($ormawa->keahlian as $keahlian)
                        <li class="skill-row">
                            <span class="skill-name">{{ $keahlian->nama_keahlian }}</span>
                            @if (auth()->check() && auth()->user()->isAdmin())
                                <form action="{{ route('ormawa.keahlian.detach', [$ormawa->id, $keahlian->id]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-detach-clean">Hapus</button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="skill-empty">Belum ada keahlian yang ditambahkan untuk organisasi ini.</p>
            @endif
        </div>
    </section>
</div>
@endsection
