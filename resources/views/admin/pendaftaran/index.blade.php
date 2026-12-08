
@extends('layouts.app')

@section('title', 'Data Pendaftar ORMAWA — FormaFIK')

@section('content')
<div class="container">
    <section style="margin-bottom: 24px;">
        <h1>Data Pendaftar ORMAWA</h1>
        <p>Daftar seluruh mahasiswa yang telah mendaftar organisasi mahasiswa.</p>
    </section>

    {{-- Filter dan pencarian --}}
    <form action="{{ route('admin.pendaftaran.index') }}"
          method="GET"
          style="display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 24px;">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama, email, atau NIM..."
        >

        <select name="ormawa">
            <option value="">Semua ORMAWA</option>
            @foreach($daftarOrmawa as $ormawa)
                <option value="{{ $ormawa->id }}"
                    {{ request('ormawa') == $ormawa->id ? 'selected' : '' }}>
                    {{ $ormawa->nama_ormawa }}
                </option>
            @endforeach
        </select>

        <select name="status">
            <option value="">Semua Status</option>
            <option value="Berkas Terkirim"
                {{ request('status') == 'Berkas Terkirim' ? 'selected' : '' }}>
                Berkas Terkirim
            </option>
            <option value="Perlu Revisi"
                {{ request('status') == 'Perlu Revisi' ? 'selected' : '' }}>
                Perlu Revisi
            </option>
            <option value="Diterima"
                {{ request('status') == 'Diterima' ? 'selected' : '' }}>
                Diterima
            </option>
            <option value="Ditolak"
                {{ request('status') == 'Ditolak' ? 'selected' : '' }}>
                Ditolak
            </option>
        </select>

        <button type="submit" class="btn btn-primary">
            Cari
        </button>

        <a href="{{ route('admin.pendaftaran.index') }}"
           class="btn btn-ghost-dark">
            Reset
        </a>
    </form>

    {{-- Tabel data pendaftar --}}
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th>No.</th>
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
                        <td>{{ $pendaftaran->firstItem() + $loop->index }}</td>
                        <td>{{ $item->user->name ?? '-' }}</td>
                        <td>{{ $item->user->nim ?? '-' }}</td>
                        <td>{{ $item->user->email ?? '-' }}</td>
                        <td>{{ $item->ormawa->nama_ormawa ?? '-' }}</td>
                        <td>{{ $item->divisi_pilihan ?? '-' }}</td>
                        <td>{{ $item->ipk !== null ? number_format($item->ipk, 2) : '-' }}</td>
                        <td>{{ $item->status_pendaftaran ?? '-' }}</td>
                        <td>
    @if($item->file_berkas)
        <a href="{{ route('admin.pendaftaran.berkas', $item->id) }}"
           target="_blank"
           rel="noopener noreferrer"
           class="btn btn-ghost-dark btn-sm">
            Lihat Berkas
        </a>
    @endif

    <form action="{{ route('admin.pendaftaran.destroy', $item->id) }}"
          method="POST"
          style="display: inline;"
          onsubmit="return confirm('Yakin ingin menghapus pendaftaran ini? Data dan berkasnya akan dihapus permanen.');">
        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-sm"
                style="background: #dc2626; color: white;">
            Hapus
        </button>
    </form>
</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 24px;">
                            Belum ada data pendaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div style="margin-top: 24px;">
        {{ $pendaftaran->links() }}
    </div>
</div>
@endsection