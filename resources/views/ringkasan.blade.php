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
        Rekapitulasi agregat pendaftaran organisasi mahasiswa FIK UPNVJ serta pengelolaan lamaran kamu.
    </p>
</section>

{{-- STATISTIK GLOBAL (2 BARIS BENTO 4 KOLOM) --}}
<div class="stats-stack">
    <section class="stats-bar" aria-label="Statistik jumlah pendaftaran">
        <div class="stats-cell">
            <strong class="metric-value is-indigo">{{ $ringkasanGlobal['total_pendaftaran'] }}</strong>
            <span class="metric-label">Total Pendaftaran</span>
        </div>
        <div class="stats-cell">
            <strong class="metric-value is-teal">{{ $ringkasanGlobal['berkas_terkirim'] }}</strong>
            <span class="metric-label">Berkas Terkirim</span>
        </div>
        <div class="stats-cell">
            <strong class="metric-value is-orange">{{ $ringkasanGlobal['perlu_revisi'] }}</strong>
            <span class="metric-label">Perlu Revisi</span>
        </div>
        <div class="stats-cell">
            <strong class="metric-value is-blue">{{ $ringkasanGlobal['total_mahasiswa'] }}</strong>
            <span class="metric-label">Mahasiswa Terdaftar</span>
        </div>
    </section>

    <section class="stats-bar" aria-label="Statistik agregat IPK">
        <div class="stats-cell">
            <strong class="metric-value">{{ $ringkasanGlobal['total_ormawa'] }}</strong>
            <span class="metric-label">ORMAWA Aktif</span>
        </div>
        <div class="stats-cell">
            <strong class="metric-value is-blue">{{ number_format($ringkasanGlobal['rata_rata_ipk'] ?? 0, 2) }}</strong>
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

{{-- LAMARAN SAYA & PEMBATALAN PENDAFTARAN --}}
<section class="section-block" aria-labelledby="pembatalan-heading">
    <div class="section-bar">
        <div>
            <h2 id="pembatalan-heading">Lamaran Saya &amp; Pembatalan</h2>
            <p>Batalkan lamaran yang berstatus <strong>Berkas Terkirim</strong> jika ingin menarik pendaftaran.</p>
        </div>
        <span class="badge badge-neutral">{{ $pendaftaranSaya->total() }} lamaran</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>ORMAWA &amp; Divisi</th>
                    <th>IPK</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Berkas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendaftaranSaya as $item)
                    <tr>
                        <td>{{ $pendaftaranSaya->firstItem() + $loop->index }}</td>
                        <td>
                            <span class="ormawa-cell-title">{{ $item->ormawa->nama_ormawa ?? 'ORMAWA' }}</span>
                            <span class="ormawa-cell-sub">Divisi: {{ $item->divisi_pilihan }}</span>
                        </td>
                        <td><span class="mono">{{ number_format($item->ipk, 2) }}</span></td>
                        <td>{{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}</td>
                        <td>
                            @if($item->status_pendaftaran === 'Berkas Terkirim')
                                <span class="badge badge-success">Berkas Terkirim</span>
                            @elseif($item->status_pendaftaran === 'Perlu Revisi')
                                <span class="badge badge-warning">Perlu Revisi</span>
                            @else
                                <span class="badge badge-neutral">{{ $item->status_pendaftaran }}</span>
                            @endif
                        </td>
                        <td>
                            @if($item->file_berkas)
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->file_berkas) }}"
                                   class="btn btn-outline btn-sm"
                                   target="_blank" rel="noopener noreferrer">
                                    Lihat Berkas
                                </a>
                            @else
                                <span style="color: var(--text-muted);">-</span>
                            @endif
                        </td>
                        <td>
                            @if($item->status_pendaftaran === 'Berkas Terkirim')
                                <form
                                    action="{{ route('pendaftaran.destroy', $item->id) }}"
                                    method="POST"
                                    style="margin: 0; display: inline-flex;"
                                    onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pendaftaran ke {{ addslashes($item->ormawa->nama_ormawa ?? 'ORMAWA ini') }}? Data dan berkas yang sudah diunggah akan dihapus.')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Batalkan</button>
                                </form>
                            @else
                                <span style="color: var(--text-muted);">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="table-empty">
                            Belum ada lamaran terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 16px;">
        {{ $pendaftaranSaya->links() }}
    </div>
</section>

@endsection
