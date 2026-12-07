@extends('layouts.app')

@section('title', 'Daftar ' . $ormawa->nama_ormawa . ' — FormaFIK')

@push('styles')
<style>
    .daftar-page {
        padding-bottom: 56px;
    }

    /* Breadcrumb / Top Nav Row */
    .daftar-crumb {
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

    /* Editorial Page Header */
    .daftar-header {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 24px 40px;
        align-items: end;
        padding-bottom: 28px;
        margin-bottom: 28px;
        border-bottom: 1px solid var(--border-subtle);
    }
    .daftar-title {
        margin: 0 0 12px;
        font-size: clamp(1.85rem, 1.4rem + 1.4vw, 2.5rem);
        font-weight: 800;
        letter-spacing: -0.032em;
        line-height: 1.12;
        color: var(--text-primary);
        text-wrap: balance;
    }
    .daftar-lead {
        margin: 0;
        max-width: 64ch;
        color: var(--text-secondary);
        font-size: 1rem;
        line-height: 1.65;
    }
    .daftar-cta {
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
    .daftar-panel {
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
    .spec-aside {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .spec-heading {
        margin: 0;
        padding-top: 2px;
        font-size: 0.9375rem;
        font-weight: 700;
        color: var(--text-primary);
        letter-spacing: -0.01em;
    }
    .spec-hint {
        margin: 0;
        font-size: 0.8125rem;
        line-height: 1.55;
        color: var(--text-muted);
    }
    .spec-body {
        color: var(--text-secondary);
        font-size: 0.95rem;
        line-height: 1.65;
        max-width: 68ch;
    }

    /* Form Controls */
    .form-stack {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }
    .form-field {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }
    .form-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-primary);
    }
    .form-control {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--border-strong);
        border-radius: var(--radius-button);
        background: var(--bg-surface);
        color: var(--text-primary);
        font-family: inherit;
        font-size: 0.9375rem;
        line-height: 1.5;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    select.form-control,
    input[type="number"].form-control {
        min-height: 44px;
    }
    textarea.form-control {
        resize: vertical;
        min-height: 120px;
    }
    .form-control:focus {
        outline: none;
        border-color: var(--color-primary);
        box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.16);
    }
    .form-control-ipk {
        max-width: 220px;
    }

    /* Template Inline Box */
    .template-box {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 14px 18px;
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-inner);
        background: var(--bg-canvas);
    }
    .template-meta {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }
    .template-name {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-primary);
        word-break: break-word;
    }
    .template-note {
        font-size: 0.8125rem;
        color: var(--text-muted);
    }

    /* File Upload Box */
    .upload-box {
        padding: 18px;
        border: 1.5px dashed var(--border-strong);
        border-radius: var(--radius-inner);
        background: var(--bg-canvas);
        display: flex;
        flex-direction: column;
        gap: 10px;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .upload-box:focus-within {
        border-color: var(--color-primary);
        background: var(--color-primary-tint);
    }
    .upload-input {
        width: 100%;
        font-family: inherit;
        font-size: 0.875rem;
        color: var(--text-secondary);
        cursor: pointer;
    }
    .upload-input::file-selector-button {
        margin-right: 12px;
        padding: 8px 14px;
        border: 1px solid var(--border-strong);
        border-radius: 8px;
        background: var(--bg-surface);
        color: var(--text-primary);
        font-family: inherit;
        font-size: 0.8125rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    .upload-input::file-selector-button:hover {
        background: var(--bg-bento-subtle);
        border-color: #94A3B8;
    }
    .field-help {
        font-size: 0.8125rem;
        color: var(--text-muted);
    }
    .field-error {
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--status-danger-solid);
    }
    .field-success {
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--status-success-text);
    }

    /* Action Row */
    .daftar-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
    }

    @media (max-width: 900px) {
        .daftar-header {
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
        .daftar-panel {
            padding: 6px 24px;
        }
        .spec-row {
            grid-template-columns: 1fr;
            gap: 12px;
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
        .daftar-cta .btn,
        .daftar-actions .btn {
            width: 100%;
            justify-content: center;
        }
        .form-control-ipk {
            max-width: 100%;
        }
    }
</style>
@endpush

@section('content')
@php
    $namaOrmawa = $ormawa->nama_ormawa;
    $daftarDivisi = array_values(array_filter(array_map('trim', $divisi ?? [])));
    $isBuka = strtolower((string) $ormawa->status_rekrutmen) === 'buka';

    $teksIdentitas = strtolower(($ormawa->kategori ?? '') . ' ' . ($ormawa->nama_ormawa ?? ''));

    if (str_contains($teksIdentitas, 'bem')) {
        $namaFile = 'formulir_pendafataran_BEM.docx';
    } elseif (str_contains($teksIdentitas, 'senat')) {
        $namaFile = 'formulir_pendafataran_SENAT.docx';
    } elseif (
        str_contains($teksIdentitas, 'hima') ||
        str_contains($teksIdentitas, 'himpunan') ||
        str_contains($teksIdentitas, 'd3s1') ||
        str_contains($teksIdentitas, 's1si') ||
        str_contains($teksIdentitas, 'himaif')
    ) {
        $namaFile = 'formulir_pendafataran_HIMA.docx';
    } else {
        $namaFile = null;
    }
@endphp

<div class="daftar-page">
    <div class="daftar-crumb">
        <a href="{{ route('ormawa.show', $ormawa->id) }}" class="btn btn-outline btn-sm">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m12 19-7-7 7-7"/>
                <path d="M19 12H5"/>
            </svg>
            <span>Kembali ke Profil ORMAWA</span>
        </a>

        <span class="status-chip {{ $isBuka ? 'is-open' : 'is-closed' }}">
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
            <span>Rekrutmen {{ $ormawa->status_rekrutmen }}</span>
        </span>
    </div>

    @if ($errors->any())
        <div class="alert-error" role="alert">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- HEADER EDITORIAL --}}
    <header class="daftar-header">
        <div>
            <h1 class="daftar-title">Daftar {{ $namaOrmawa }}</h1>
            <p class="daftar-lead">
                Lengkapi formulir pendaftaran calon anggota {{ $namaOrmawa }} Fakultas Ilmu Komputer UPN 'Veteran' Jakarta.
            </p>
        </div>

        <div class="daftar-cta">
            @if ($namaFile)
                <a href="{{ asset('templates/' . $namaFile) }}" download="{{ $namaFile }}" class="btn btn-outline" title="Unduh {{ $namaFile }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" x2="12" y1="15" y2="3"/>
                    </svg>
                    <span>Unduh Template</span>
                </a>
            @elseif (\Illuminate\Support\Facades\Route::has('ormawa.template.download') && !empty($ormawa->file_template))
                <a href="{{ route('ormawa.template.download', $ormawa->id) }}" class="btn btn-outline">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" x2="12" y1="15" y2="3"/>
                    </svg>
                    <span>Unduh Template</span>
                </a>
            @endif
        </div>
    </header>

    {{-- 4 KOLOM RINGKASAN KONTEKS --}}
    <section class="facts-strip" aria-label="Informasi rekrutmen">
        <div class="fact-cell">
            <span class="fact-label">Organisasi Tujuan</span>
            <span class="fact-val">{{ $namaOrmawa }}</span>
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

    {{-- FORMULIR PENDAFTARAN --}}
    <form
        id="form-pendaftaran"
        action="{{ route('pendaftaran.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        <input type="hidden" name="ormawa_id" value="{{ $ormawa->id }}">

        <article class="daftar-panel">
            <section class="spec-row">
                <div class="spec-aside">
                    <h2 class="spec-heading">Template Berkas</h2>
                    <p class="spec-hint">Unduh, lengkapi dokumen resmi, lalu unggah kembali di bawah.</p>
                </div>
                <div class="spec-body">
                    @if ($namaFile)
                        <div class="template-box">
                            <div class="template-meta">
                                <span class="template-name">{{ $namaFile }}</span>
                                <span class="template-note">Dokumen template resmi {{ $namaOrmawa }}</span>
                            </div>
                            <a href="{{ asset('templates/' . $namaFile) }}" download="{{ $namaFile }}" class="btn btn-outline btn-sm">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="7 10 12 15 17 10"/>
                                    <line x1="12" x2="12" y1="15" y2="3"/>
                                </svg>
                                <span>Unduh Berkas</span>
                            </a>
                        </div>
                    @elseif (\Illuminate\Support\Facades\Route::has('ormawa.template.download') && !empty($ormawa->file_template))
                        <div class="template-box">
                            <div class="template-meta">
                                <span class="template-name">Template Pendaftaran {{ $namaOrmawa }}</span>
                                <span class="template-note">Dokumen resmi persyaratan pendaftaran</span>
                            </div>
                            <a href="{{ route('ormawa.template.download', $ormawa->id) }}" class="btn btn-outline btn-sm">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="7 10 12 15 17 10"/>
                                    <line x1="12" x2="12" y1="15" y2="3"/>
                                </svg>
                                <span>Unduh Berkas</span>
                            </a>
                        </div>
                    @else
                        <p class="field-help" style="margin: 0;">Template pendaftaran belum tersedia untuk organisasi ini.</p>
                    @endif
                </div>
            </section>

            <section class="spec-row">
                <div class="spec-aside">
                    <label for="divisi_pilihan" class="spec-heading">Divisi Tujuan</label>
                    <p class="spec-hint">Pilih satu divisi yang paling sesuai dengan minat dan keahlianmu.</p>
                </div>
                <div class="spec-body">
                    <div class="form-field">
                        <select name="divisi_pilihan" id="divisi_pilihan" class="form-control" required>
                            <option value="">-- Pilih divisi tujuan --</option>
                            @foreach ($daftarDivisi as $pilihan)
                                <option value="{{ $pilihan }}" {{ old('divisi_pilihan') === $pilihan ? 'selected' : '' }}>
                                    {{ $pilihan }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </section>

            <section class="spec-row">
                <div class="spec-aside">
                    <h2 class="spec-heading">Motivasi &amp; Akademik</h2>
                    <p class="spec-hint">Jelaskan komitmen bergabung serta masukkan nilai IPK terakhir.</p>
                </div>
                <div class="spec-body">
                    <div class="form-stack">
                        <div class="form-field">
                            <label for="alasan_bergabung" class="form-label">Alasan Bergabung</label>
                            <textarea
                                name="alasan_bergabung"
                                id="alasan_bergabung"
                                rows="5"
                                class="form-control"
                                placeholder="Ceritakan alasan kamu ingin bergabung dengan {{ $namaOrmawa }}..."
                                required
                            >{{ old('alasan_bergabung') }}</textarea>
                        </div>

                        <div class="form-field">
                            <label for="ipk" class="form-label">IPK Terakhir</label>
                            <input
                                type="number"
                                name="ipk"
                                id="ipk"
                                step="0.01"
                                min="0"
                                max="4"
                                class="form-control form-control-ipk"
                                placeholder="Contoh: 3.75"
                                value="{{ old('ipk') }}"
                                required
                            >
                            <small class="field-help">Gunakan skala 0.00 sampai 4.00.</small>
                            <small id="peringatan-ipk" class="field-error" style="display: none;">
                                IPK harus berada di antara 0.00 hingga 4.00.
                            </small>
                        </div>
                    </div>
                </div>
            </section>

            <section class="spec-row">
                <div class="spec-aside">
                    <label for="file_berkas" class="spec-heading">Upload Berkas</label>
                    <p class="spec-hint">Unggah dokumen persyaratan yang sudah dilengkapi. Maksimal 2 MB.</p>
                </div>
                <div class="spec-body">
                    <div class="upload-box">
                        <input
                            type="file"
                            name="file_berkas"
                            id="file_berkas"
                            class="upload-input"
                            accept=".pdf,.jpg,.jpeg,.png"
                            required
                        >
                        <small class="field-help">Format yang didukung: PDF, JPG, JPEG, atau PNG (maks. 2 MB).</small>
                        <small id="peringatan-file" class="field-error" style="display: none;">
                            Ukuran file melebihi 2 MB. Silakan pilih file lain.
                        </small>
                        <small id="info-file" class="field-success" style="display: none;"></small>
                    </div>
                </div>
            </section>
        </article>

        <div class="daftar-actions">
            <a href="{{ route('ormawa.show', $ormawa->id) }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">
                <span>Kirim Pendaftaran</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"/>
                    <path d="m12 5 7 7-7 7"/>
                </svg>
            </button>
        </div>
    </form>
</div>

<script>
    const inputFile = document.getElementById('file_berkas');
    const peringatanFile = document.getElementById('peringatan-file');
    const infoFile = document.getElementById('info-file');
    const inputIpk = document.getElementById('ipk');
    const peringatanIpk = document.getElementById('peringatan-ipk');
    const formPendaftaran = document.getElementById('form-pendaftaran');

    const maksimalUkuran = 2 * 1024 * 1024; // 2 MB

    inputFile.addEventListener('change', function () {
        const file = this.files[0];

        peringatanFile.style.display = 'none';
        infoFile.style.display = 'none';

        if (!file) return;

        if (file.size > maksimalUkuran) {
            peringatanFile.style.display = 'block';
            this.value = '';
        } else {
            infoFile.textContent = 'File siap diunggah (' +
                (file.size / (1024 * 1024)).toFixed(2) + ' MB)';
            infoFile.style.display = 'block';
        }
    });

    inputIpk.addEventListener('input', function () {
        const nilai = parseFloat(this.value);
        if (this.value !== '' && (isNaN(nilai) || nilai < 0 || nilai > 4)) {
            peringatanIpk.style.display = 'block';
        } else {
            peringatanIpk.style.display = 'none';
        }
    });

    formPendaftaran.addEventListener('submit', function (event) {
        const file = inputFile.files[0];
        const nilaiIpk = parseFloat(inputIpk.value);

        if (file && file.size > maksimalUkuran) {
            event.preventDefault();
            peringatanFile.style.display = 'block';
            inputFile.value = '';
        }

        if (isNaN(nilaiIpk) || nilaiIpk < 0 || nilaiIpk > 4) {
            event.preventDefault();
            peringatanIpk.style.display = 'block';
        }
    });
</script>
@endsection
