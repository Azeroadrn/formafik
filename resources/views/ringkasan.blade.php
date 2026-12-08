@extends('layouts.app')

@section('title', 'Ringkasan Statistik & Pembatalan — FormaFIK')

@push('styles')
<style>
    .stats-stack {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 36px;
    }
    .stats-bar-5 {
        grid-template-columns: repeat(5, minmax(0, 1fr));
    }
    .metric-value.is-danger {
        color: var(--status-danger-text);
    }
    @media (max-width: 1024px) {
        .stats-bar-5 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 480px) {
        .stats-bar-5 {
            grid-template-columns: 1fr;
        }
    }
    .stats-bar .metric-value {
        display: block;
    }
    .stats-bar .metric-label {
        display: block;
        margin-top: 6px;
    }
    .stats-bar .metric-sub {
        display: inline-block;
        margin-top: 4px;
        font-family: var(--font-mono);
        font-size: 0.7rem;
        color: var(--text-muted);
        background: var(--bg-bento-subtle);
        padding: 2px 8px;
        border-radius: var(--radius-pill);
    }
    .section-block {
        margin-bottom: 36px;
    }
    .section-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }
    .section-bar h2 {
        margin: 0 0 4px;
        font-size: 1.25rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--text-primary);
    }
    .section-bar p {
        margin: 0;
        font-size: 0.875rem;
        color: var(--text-muted);
    }
    .quota-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 140px;
    }
    .quota-progress {
        flex: 1;
        width: 100%;
        height: 7px;
        border: 0;
        border-radius: 999px;
        background: var(--bg-bento-subtle);
        overflow: hidden;
        appearance: none;
        -webkit-appearance: none;
    }
    .quota-progress::-webkit-progress-bar {
        background: var(--bg-bento-subtle);
        border-radius: 999px;
    }
    .quota-progress::-webkit-progress-value {
        background: linear-gradient(90deg, var(--color-primary), #FB923C);
        border-radius: 999px;
    }
    .quota-progress::-moz-progress-bar {
        background: linear-gradient(90deg, var(--color-primary), #FB923C);
        border-radius: 999px;
    }
    .quota-text {
        font-family: var(--font-mono);
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--text-strong);
        white-space: nowrap;
    }
    .ormawa-cell-title {
        display: block;
        font-weight: 700;
        color: var(--text-primary);
    }
    .ormawa-cell-sub {
        display: block;
        margin-top: 2px;
        font-size: 0.78rem;
        color: var(--text-muted);
    }
</style>
@endpush

@section('content')

<!-- HEADER HALAMAN -->
<section class="pendaftaran-header" style="margin-bottom: 24px;" aria-labelledby="ringkasan-heading">

    <h1 id="ringkasan-heading" style="text-align: left;">
        Ringkasan Statistik
    </h1>

    <p class="section-sub">
        Rekapitulasi agregat pendaftaran organisasi mahasiswa Fakultas Ilmu Komputer UPNVJ.
    </p>
</section>

{{-- STATISTIK GLOBAL (2 BARIS BENTO 5 KOLOM) --}}
<div class="stats-stack">
    <section class="stats-bar stats-bar-5" aria-label="Statistik status pendaftaran">
        <div class="stats-cell">
            <strong class="metric-value is-indigo">{{ $ringkasanGlobal['total_pendaftaran'] }}</strong>
            <span class="metric-label">Total Pendaftaran</span>
        </div>
        <div class="stats-cell">
            <strong class="metric-value is-blue">{{ $ringkasanGlobal['berkas_terkirim'] }}</strong>
            <span class="metric-label">Berkas Terkirim</span>
        </div>
        <div class="stats-cell">
            <strong class="metric-value is-orange">{{ $ringkasanGlobal['perlu_revisi'] }}</strong>
            <span class="metric-label">Perlu Revisi</span>
        </div>
        <div class="stats-cell">
            <strong class="metric-value is-teal">{{ $ringkasanGlobal['diterima'] }}</strong>
            <span class="metric-label">Diterima</span>
        </div>
        <div class="stats-cell">
            <strong class="metric-value is-danger">{{ $ringkasanGlobal['ditolak'] }}</strong>
            <span class="metric-label">Ditolak</span>
        </div>
    </section>

    <section class="stats-bar stats-bar-5" aria-label="Statistik agregat IPK dan lembaga">
        <div class="stats-cell">
            <strong class="metric-value is-blue">{{ $ringkasanGlobal['total_mahasiswa'] }}</strong>
            <span class="metric-label">Mahasiswa Terdaftar</span>
        </div>
        <div class="stats-cell">
            <strong class="metric-value">{{ $ringkasanGlobal['total_ormawa'] }}</strong>
            <span class="metric-label">ORMAWA Aktif</span>
        </div>
        <div class="stats-cell">
            <strong class="metric-value is-indigo">{{ number_format($ringkasanGlobal['rata_rata_ipk'] ?? 0, 2) }}</strong>
            <span class="metric-label">Rata-rata IPK</span>
        </div>
        <div class="stats-cell">
            <strong class="metric-value is-orange">{{ number_format($ringkasanGlobal['ipk_terendah'] ?? 0, 2) }}</strong>
            <span class="metric-label">IPK Terendah</span>
        </div>
        <div class="stats-cell">
            <strong class="metric-value is-teal">{{ number_format($ringkasanGlobal['ipk_tertinggi'] ?? 0, 2) }}</strong>
            <span class="metric-label">IPK Tertinggi</span>
        </div>
    </section>
</div>

{{-- REKAP PER ORMAWA --}}
<section class="section-block" aria-labelledby="rekap-ormawa-heading">
    <div class="section-bar">
        <div>
            <h2 id="rekap-ormawa-heading">Rekapitulasi Agregat per ORMAWA</h2>
            <p>Menggunakan eager aggregate <code>withCount</code>, <code>withAvg</code>, <code>withMin</code>, dan <code>withMax</code>.</p>
        </div>
        <span class="badge badge-indigo">{{ $rekapOrmawa->count() }} organisasi</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama ORMAWA</th>
                    <th>Keterisian Kuota</th>
                    <th>Rata-rata IPK</th>
                    <th>IPK Min</th>
                    <th>IPK Max</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapOrmawa as $ormawa)
                    @php
                        $persen = $ormawa->kuota > 0
                            ? min(100, round(($ormawa->pendaftaran_count / $ormawa->kuota) * 100))
                            : 0;
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <a href="{{ route('ormawa.show', $ormawa->id) }}" style="font-weight: 700; color: var(--text-primary);">
                                {{ $ormawa->nama_ormawa }}
                            </a>
                        </td>
                        <td>
                            <div class="quota-wrap">
                                <progress class="quota-progress" value="{{ $persen }}" max="100" aria-label="Keterisian kuota {{ $ormawa->nama_ormawa }}"></progress>
                                <span class="quota-text">{{ $ormawa->pendaftaran_count }}/{{ $ormawa->kuota }}</span>
                            </div>
                        </td>
                        <td><span class="mono">{{ $ormawa->pendaftaran_avg_ipk !== null ? number_format($ormawa->pendaftaran_avg_ipk, 2) : '-' }}</span></td>
                        <td><span class="mono">{{ $ormawa->pendaftaran_min_ipk !== null ? number_format($ormawa->pendaftaran_min_ipk, 2) : '-' }}</span></td>
                        <td><span class="mono">{{ $ormawa->pendaftaran_max_ipk !== null ? number_format($ormawa->pendaftaran_max_ipk, 2) : '-' }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="table-empty">Belum ada data ORMAWA.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

@endsection
