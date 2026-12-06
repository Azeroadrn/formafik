@extends('layouts.app')

@section('title', 'Riwayat Pendaftaran — FormaFIK')

@section('content')

<div class="page-header">
    <div>
        <span class="eyebrow">DASHBOARD MAHASISWA</span>
        <h1>Riwayat Pendaftaran</h1>
        <p>Pantau seluruh aktivitas dan status pendaftaran ORMAWA kamu.</p>
    </div>
</div>

{{-- KARTU STATISTIK --}}
<section class="stats-bar">

    <div class="stats-cell">
        <span class="metric-label">Total Pendaftaran</span>
        <strong class="metric-value">
            {{ $statistik['total'] }}
        </strong>
    </div>

    <div class="stats-cell">
        <span class="metric-label">Berkas Terkirim</span>
        <strong class="metric-value">
            {{ $statistik['terkirim'] }}
        </strong>
    </div>

    <div class="stats-cell">
        <span class="metric-label">Perlu Revisi</span>
        <strong class="metric-value">
            {{ $statistik['revisi'] }}
        </strong>
    </div>

</section>


{{-- RINGKASAN IPK --}}
<section class="stats-bar">

    <div class="stats-cell">
        <span class="metric-label">Rata-rata IPK</span>
        <strong class="metric-value">
            {{ number_format($statistik['rata_rata_ipk'] ?? 0, 2) }}
        </strong>
    </div>

    <div class="stats-cell">
        <span class="metric-label">IPK Terendah</span>
        <strong class="metric-value">
            {{ number_format($statistik['ipk_terendah'] ?? 0, 2) }}
        </strong>
    </div>

    <div class="stats-cell">
        <span class="metric-label">IPK Tertinggi</span>
        <strong class="metric-value">
            {{ number_format($statistik['ipk_tertinggi'] ?? 0, 2) }}
        </strong>
    </div>

</section>


{{-- TABEL RIWAYAT --}}
<section class="card">

    <div class="card-header">
        <div>
            <h2>Daftar Lamaran Saya</h2>
            <p>Informasi seluruh ORMAWA yang pernah kamu daftarkan.</p>
        </div>
    </div>

    <div class="table-wrap">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama ORMAWA</th>
                    <th>Divisi</th>
                    <th>IPK</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                    <th>Berkas</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pendaftaran as $item)

                    <tr>
                        <td>
                            {{ $pendaftaran->firstItem() + $loop->index }}
                        </td>

                        <td>
                            {{ $item->ormawa->nama_ormawa ?? 'ORMAWA' }}
                        </td>

                        <td>
                            {{ $item->divisi_pilihan }}
                        </td>

                        <td>
                            {{ number_format($item->ipk, 2) }}
                        </td>

                        <td>
                            {{ $item->created_at->format('d/m/Y') }}
                        </td>

                        <td>
                            @if($item->status_pendaftaran === 'Berkas Terkirim')
                                <span class="badge-success">
                                    Berkas Terkirim
                                </span>
                            @elseif($item->status_pendaftaran === 'Perlu Revisi')
                                <span class="badge-warning">
                                    Perlu Revisi
                                </span>
                            @else
                                <span>
                                    {{ $item->status_pendaftaran }}
                                </span>
                            @endif
                        </td>

                        <td>
                            @if($item->file_berkas)
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->file_berkas) }}"
                                   target="_blank" rel="noopener noreferrer">
                                    Lihat Berkas
                                </a>
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            @if($item->status_pendaftaran === 'Berkas Terkirim')
                                <form
                                    action="{{ route('pendaftaran.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pendaftaran ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-danger">
                                        Batalkan
                                    </button>
                                </form>
                            @else
                                <span>-</span>
                            @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" style="text-align:center; padding:30px;">
                            Belum ada riwayat pendaftaran.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="pagination-wrapper">
        {{ $pendaftaran->links() }}
    </div>

</section>

@endsection