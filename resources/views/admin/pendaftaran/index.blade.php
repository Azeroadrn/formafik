@extends('layouts.app')

@section('title', 'Data Pendaftar ORMAWA — FormaFIK')

@section('content')
<div class="admin-pendaftar-page">
    <section class="page-head-row">
        <div>
            <h1 class="page-head-title">Data Pendaftar ORMAWA</h1>
            <p class="page-head-sub">
                Verifikasi berkas, ubah status seleksi secara langsung, dan beri catatan untuk mahasiswa pendaftar.
            </p>
        </div>
        <span class="badge badge-neutral tabular">{{ $pendaftaran->total() }} pendaftaran</span>
    </section>

    <div id="admin-status-toast" class="alert-success" role="status" style="display: none;"></div>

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
                    @foreach($daftarStatus as $statusOpt)
                        <option value="{{ $statusOpt }}" {{ request('status') === $statusOpt ? 'selected' : '' }}>
                            {{ $statusOpt }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                @if(request('search') || request('ormawa') || request('status'))
                    <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-outline btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </section>

    {{-- Tabel data pendaftar (6 kolom padat, tanpa scroll horizontal di desktop) --}}
    <div class="table-wrap table-wrap-fit">
        <table class="admin-table">
            <thead>
                <tr>
                    <th class="col-no">No</th>
                    <th class="col-mhs">Mahasiswa</th>
                    <th class="col-ormawa">ORMAWA &amp; Divisi</th>
                    <th class="col-ipk">IPK</th>
                    <th class="col-status">Status &amp; Catatan</th>
                    <th class="col-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendaftaran as $item)
                    @php
                        $statusTone = match ($item->status_pendaftaran) {
                            'Diterima' => 'is-diterima',
                            'Perlu Revisi' => 'is-revisi',
                            'Ditolak' => 'is-ditolak',
                            default => 'is-terkirim',
                        };
                    @endphp
                    <tr data-pendaftaran-row="{{ $item->id }}">
                        <td class="col-no tabular">{{ $pendaftaran->firstItem() + $loop->index }}</td>
                        <td class="col-mhs">
                            <strong class="cell-title">{{ $item->user->name ?? '-' }}</strong>
                            <span class="cell-sub">
                                <span class="cell-email">{{ $item->user->email ?? '-' }}</span>
                            </span>
                        </td>
                        <td class="col-ormawa">
                            <strong class="cell-title">{{ $item->ormawa->nama_ormawa ?? '-' }}</strong>
                            <span class="cell-sub">Divisi: {{ $item->divisi_pilihan ?? '-' }}</span>
                        </td>
                        <td class="col-ipk">
                            <span class="mono">{{ $item->ipk !== null ? number_format($item->ipk, 2) : '-' }}</span>
                        </td>
                        <td class="col-status">
                            <div class="status-control">
                                <select
                                    class="status-select {{ $statusTone }}"
                                    aria-label="Ubah status {{ $item->user->name ?? 'pendaftar' }}"
                                    data-status-select
                                    data-url="{{ route('admin.pendaftaran.status', $item->id) }}"
                                    data-id="{{ $item->id }}"
                                >
                                    @foreach($daftarStatus as $statusOpt)
                                        <option value="{{ $statusOpt }}" {{ $item->status_pendaftaran === $statusOpt ? 'selected' : '' }}>
                                            {{ $statusOpt }}
                                        </option>
                                    @endforeach
                                </select>

                                <button
                                    type="button"
                                    class="note-trigger"
                                    data-open-note-modal
                                    data-id="{{ $item->id }}"
                                    data-url="{{ route('admin.pendaftaran.status', $item->id) }}"
                                    data-nama="{{ $item->user->name ?? 'Mahasiswa' }}"
                                    data-ormawa="{{ $item->ormawa->nama_ormawa ?? 'ORMAWA' }}"
                                    data-status="{{ $item->status_pendaftaran }}"
                                    data-catatan="{{ $item->catatan_admin ?? '' }}"
                                    title="Tambah atau ubah catatan admin"
                                >
                                    {{ $item->catatan_admin ? 'Edit Catatan' : '+ Catatan' }}
                                </button>
                            </div>
                            <p class="cell-note" data-row-note="{{ $item->id }}" @if(!$item->catatan_admin) style="display: none;" @endif>
                                {{ $item->catatan_admin }}
                            </p>
                        </td>
                        <td class="col-aksi">
                            <div class="table-actions">
                                @if($item->file_berkas)
                                    <a href="{{ route('admin.pendaftaran.berkas', $item->id) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn btn-outline btn-xs"
                                       title="Lihat berkas pendaftaran">
                                        Berkas
                                    </a>
                                @endif

                                <form action="{{ route('admin.pendaftaran.destroy', $item->id) }}"
                                      method="POST"
                                      class="form-delete"
                                      data-confirm="Yakin ingin menghapus pendaftaran {{ $item->user->name ?? 'mahasiswa ini' }}? Data dan berkasnya akan dihapus permanen.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-xs">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 32px; color: var(--text-muted);">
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

{{-- MODAL CATATAN & KEPUTUSAN ADMIN --}}
<div id="modal-catatan-admin" class="ff-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modal-catatan-title" hidden>
    <div class="ff-modal-card">
        <div class="ff-modal-head">
            <div>
                <h2 id="modal-catatan-title">Status &amp; Catatan Admin</h2>
                <p id="modal-catatan-sub" class="muted"></p>
            </div>
            <button type="button" class="ff-modal-close" data-close-note-modal aria-label="Tutup modal">&times;</button>
        </div>

        <form id="form-catatan-admin" method="POST" class="ff-modal-body">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label for="modal-status-select">Status Pendaftaran</label>
                <select id="modal-status-select" name="status_pendaftaran" required>
                    @foreach($daftarStatus as $statusOpt)
                        <option value="{{ $statusOpt }}">{{ $statusOpt }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="modal-catatan-text">Catatan untuk Mahasiswa (Opsional)</label>
                <textarea
                    id="modal-catatan-text"
                    name="catatan_admin"
                    rows="3"
                    maxlength="500"
                    placeholder="Contoh: Mohon unggah ulang KRS terbaru, atau alasan keputusan seleksi..."
                ></textarea>
                <small class="muted">Catatan ini akan langsung tampil di halaman Riwayat Mahasiswa.</small>
            </div>

            <div class="ff-modal-actions">
                <button type="button" class="btn btn-outline btn-sm" data-close-note-modal>Batal</button>
                <button type="submit" class="btn btn-primary btn-sm" data-loading-text="Menyimpan...">Simpan Keputusan</button>
            </div>
        </form>
    </div>
</div>
@endsection
