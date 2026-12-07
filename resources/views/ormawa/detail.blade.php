@extends('layouts.app')
@section('title', 'Detail ' . $ormawa->nama_ormawa . ' - FormaFIK')

@push('styles')
<style>
    .detail-wrap {
        max-width: 900px;
        margin: 8px auto 24px;
    }
    .detail-wrap .back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #ea580c;
        text-decoration: none;
        font-weight: 700;
        font-size: 14px;
        margin-bottom: 16px;
    }
    .detail-wrap .back-link:hover {
        text-decoration: underline;
    }
    .detail-wrap .detail-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
        margin-bottom: 22px;
    }
    .detail-wrap .title {
        margin: 0 0 8px;
        font-size: 30px;
        font-weight: 800;
        color: #0f172a;
    }
    .detail-wrap .kategori-badge {
        display: inline-block;
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fed7aa;
        font-weight: 700;
        font-size: 13px;
        padding: 4px 12px;
        border-radius: 999px;
        margin-bottom: 16px;
    }
    .detail-wrap .meta-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 22px;
        font-size: 14px;
    }
    .detail-wrap .meta-label {
        display: block;
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
    }
    .detail-wrap .meta-value {
        font-weight: 700;
        color: #0f172a;
    }
    .detail-wrap .info-item {
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    .detail-wrap .info-item:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }
    .detail-wrap .info-label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #475569;
        margin-bottom: 6px;
    }
    .detail-wrap .section-title {
        margin: 0 0 6px;
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }
    .detail-wrap .section-desc {
        margin: 0 0 18px;
        color: #475569;
        font-size: 14px;
    }
    .detail-wrap .btn-orange {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background-color: #f97316;
        color: #ffffff;
        font-weight: 700;
        font-size: 14px;
        padding: 10px 18px;
        border: none;
        border-radius: 10px;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .detail-wrap .btn-orange:hover {
        background-color: #ea580c;
    }
    .detail-wrap .attach-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 22px;
    }
    .detail-wrap .attach-form {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        margin-top: 8px;
    }
    .detail-wrap .form-select {
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        background-color: #ffffff;
        color: #0f172a;
        min-width: 240px;
        flex: 1;
    }
    .detail-wrap .sub-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
        font-size: 14px;
        font-weight: 700;
        color: #334155;
    }
    .detail-wrap .count-badge {
        background: #f1f5f9;
        color: #475569;
        font-size: 12px;
        padding: 2px 10px;
        border-radius: 999px;
    }
    .detail-wrap .keahlian-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .detail-wrap .keahlian-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 16px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }
    .detail-wrap .keahlian-name {
        font-weight: 600;
        color: #0f172a;
    }
    .detail-wrap .btn-detach {
        background-color: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }
    .detail-wrap .btn-detach:hover {
        background-color: #fee2e2;
    }
    .detail-wrap .empty-text {
        color: #64748b;
        font-style: italic;
        margin: 0;
        font-size: 14px;
    }
</style>
@endpush

@section('content')
<div class="detail-wrap">
    <a href="{{ url('/') }}" class="back-link">← Kembali ke Beranda</a>

    @if ($errors->any())
        <div class="alert-error" role="alert">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="detail-card">
        <span class="kategori-badge">Kategori: {{ $ormawa->kategori }}</span>
        <h1 class="title">{{ $ormawa->nama_ormawa }}</h1>

        <div class="meta-grid">
            <div>
                <span class="meta-label">Status Rekrutmen</span>
                <span class="meta-value">{{ $ormawa->status_rekrutmen }}</span>
            </div>
            <div>
                <span class="meta-label">Kuota</span>
                <span class="meta-value">{{ $ormawa->kuota }}</span>
            </div>
            <div>
                <span class="meta-label">Tanggal Tutup</span>
                <span class="meta-value">{{ $ormawa->tanggal_tutup }}</span>
            </div>
        </div>

        <div class="info-item">
            <span class="info-label">Deskripsi</span>
            <div>{{ $ormawa->deskripsi }}</div>
        </div>

        <div class="info-item">
            <span class="info-label">Visi &amp; Misi</span>
            <div>{!! nl2br(e($ormawa->visi_misi)) !!}</div>
        </div>

        <div class="info-item">
            <span class="info-label">Program Kerja</span>
            <div>{{ $ormawa->proker }}</div>
        </div>

        <div class="info-item">
            <span class="info-label">Persyaratan</span>
            <div>{{ $ormawa->persyaratan }}</div>
        </div>

        <div class="info-item">
            <span class="info-label">Divisi Tersedia</span>
            <div>{{ $ormawa->divisi_tersedia }}</div>
        </div>

        <div class="info-item">
            <span class="info-label">Narahubung</span>
            <div>{{ $ormawa->narahubung }}</div>
        </div>
    </section>

    @php
        $teksIdentitas = strtolower(($ormawa->kategori ?? '') . ' ' . ($ormawa->nama_ormawa ?? ''));

        if (str_contains($teksIdentitas, 'bem')) {
            $namaFile = 'formulir_pendafataran_BEM.docx';
        } elseif (str_contains($teksIdentitas, 'senat') || str_contains($teksIdentitas, 'senat')) {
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

    @if ($namaFile)
        <section class="detail-card">
            <h2 class="section-title">Unduh Template PDF</h2>
            <p class="section-desc">
                Unduh berkas template resmi lembaga sebelum mengajukan pendaftaran.
            </p>

            <a href="{{ asset('templates/' . $namaFile) }}" download="{{ $namaFile }}" class="btn-orange">
                Unduh {{ $namaFile }}
            </a>
        </section>
    @endif

    <section class="detail-card">
        <h2 class="section-title">Keahlian yang Dibutuhkan</h2>
        <p class="section-desc">
            Daftar kemampuan yang dicari oleh {{ $ormawa->nama_ormawa }}.
        </p>

        <div class="attach-box">
            <label for="keahlian_id" class="info-label" style="margin-bottom: 4px;">Tambah Keahlian ke Organisasi</label>
            <form action="{{ route('ormawa.keahlian.attach', $ormawa->id) }}" method="POST" class="attach-form">
                @csrf
                <select name="keahlian_id" id="keahlian_id" class="form-select" required>
                    <option value="">-- Pilih keahlian yang mau ditambahkan --</option>
                    @foreach ($semuaKeahlian as $keahlian)
                        <option value="{{ $keahlian->id }}" {{ old('keahlian_id') == $keahlian->id ? 'selected' : '' }}>
                            {{ $keahlian->nama_keahlian }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn-orange">Tambah Keahlian</button>
            </form>
        </div>

        <div class="sub-heading">
            <span>Keahlian yang dicari</span>
            <span class="count-badge">{{ $ormawa->keahlian->count() }} keahlian</span>
        </div>

        @if ($ormawa->keahlian->count() > 0)
            <ul class="keahlian-list">
                @foreach ($ormawa->keahlian as $keahlian)
                    <li class="keahlian-item">
                        <span class="keahlian-name">{{ $keahlian->nama_keahlian }}</span>
                        <form action="{{ route('ormawa.keahlian.detach', [$ormawa->id, $keahlian->id]) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-detach">Hapus</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="empty-text">Belum ada keahlian yang ditambahkan untuk organisasi ini.</p>
        @endif
    </section>
</div>
@endsection
