@extends('layouts.app')

@section('title', 'Data Pendaftar ORMAWA — FormaFIK')

@section('content')
<div class="admin-pendaftar-page">
    <section class="page-head-row">
        <div>
            <h1 class="page-head-title">Data Pendaftar ORMAWA</h1>
            <p class="page-head-sub">
                Daftar seluruh mahasiswa yang telah mendaftar organisasi mahasiswa di FIK UPNVJ.
            </p>
        </div>
        <span class="badge badge-neutral tabular">{{ $pendaftaran->total() }} pendaftaran</span>
    </section>

    {{-- Filter dan pencarian --}}
    <section class="filter-card" aria-label="Filter dan pencarian pendaftar">
        <form action="{{ route('admin.pendaftaran.index') }}" method="GET" class="filter-bar" data-auto-filter>
            <div class="filter-field filter-field-search">
                <label for="filter-search" class="sr-only">Cari nama, email, atau NIM</label>
                <input
                    id="filter-search"
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="filter-input"
                    placeholder="Cari nama, email, atau NIM..."
                >
            </div>

            <div class="filter-field">
                <label for="filter-ormawa" class="sr-only">Filter ORMAWA</label>
                <select id="filter-ormawa" name="ormawa" class="filter-select" data-auto-submit>
                    <option value="">Semua ORMAWA</option>
                    @foreach($daftarOrmawa as $ormawa)
                        <option value="{{ $ormawa->id }}" {{ (string) request('ormawa') === (string) $ormawa->id ? 'selected' : '' }}>
                            {{ $ormawa->nama_ormawa }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-field">
                <label for="filter-status" class="sr-only">Filter Status</label>
                <select id="filter-status" name="status" class="filter-select" data-auto-submit>
                    <option value="">Semua Status</option>
                    <option value="Berkas Terkirim" {{ request('status') === 'Berkas Terkirim' ? 'selected' : '' }}>
                        Berkas Terkirim
                    </option>
                    <option value="Perlu Revisi" {{ request('status') === 'Perlu Revisi' ? 'selected' : '' }}>
                        Perlu Revisi
                    </option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                @if(request()->hasAny(['search', 'ormawa', 'status']) && (request('search') || request('ormawa') || request('status')))
                    <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-outline btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </section>

    {{-- Tabel data pendaftar --}}
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Mahasiswa</th>
                    <th>NIM</th>
                    <th>Email</th>
                    <th>ORMAWA</th>
                    <th>Divisi</th>
                    <th>IPK</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendaftaran as $item)
                    <tr>
                        <td class="tabular">{{ $pendaftaran->firstItem() + $loop->index }}</td>
                        <td>
                            <strong style="color: var(--text-primary);">{{ $item->user->name ?? '-' }}</strong>
                        </td>
                        <td><span class="mono">{{ $item->user->nim ?? '-' }}</span></td>
                        <td><span style="color: var(--text-secondary); font-size: 0.85rem;">{{ $item->user->email ?? '-' }}</span></td>
                        <td>{{ $item->ormawa->nama_ormawa ?? '-' }}</td>
                        <td>{{ $item->divisi_pilihan ?? '-' }}</td>
                        <td><span class="mono">{{ $item->ipk !== null ? number_format($item->ipk, 2) : '-' }}</span></td>
                        <td>
                            @if($item->status_pendaftaran === 'Berkas Terkirim')
                                <span class="badge badge-success">Berkas Terkirim</span>
                            @elseif($item->status_pendaftaran === 'Perlu Revisi')
                                <span class="badge badge-warning">Perlu Revisi</span>
                            @else
                                <span class="badge badge-neutral">{{ $item->status_pendaftaran ?? '-' }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="table-actions">
                                @if($item->file_berkas)
                                    <a href="{{ route('admin.pendaftaran.berkas', $item->id) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn btn-outline btn-sm">
                                        Lihat Berkas
                                    </a>
                                @endif

                                <form action="{{ route('admin.pendaftaran.destroy', $item->id) }}"
                                      method="POST"
                                      class="form-delete"
                                      data-confirm="Yakin ingin menghapus pendaftaran {{ $item->user->name ?? 'mahasiswa ini' }}? Data dan berkasnya akan dihapus permanen.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 32px; color: var(--text-muted);">
                            Tidak ada data pendaftar yang sesuai filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Paginasi --}}
    {{ $pendaftaran->links() }}
</div>
@endsection
