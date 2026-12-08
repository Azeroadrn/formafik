@extends('layouts.app')
@section('title', 'Riwayat & Revisi Pendaftaran - FormaFIK')

@section('content')
<div class="pendaftaran-page">

    <!-- HEADER HALAMAN -->
    <section class="pendaftaran-header" style="margin-bottom: 36px;">
        <h1 style="text-align: left;">
            Riwayat &amp; Revisi
            <span>Pendaftaran</span>
        </h1>

        <p class="section-sub">
            Pantau status pendaftaran organisasi mahasiswa kamu, batalkan lamaran, atau unggah revisi berkas jika diperlukan.
        </p>
    </section>

    <div class="pendaftaran-container" style="display: flex; flex-direction: column; gap: 20px; margin-bottom: 40px;">

        @if($errors->any())
            <div class="alert-error" role="alert">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($riwayat->isNotEmpty())
            <section aria-labelledby="pembatalan-heading" style="margin-bottom: 8px;">
                <div style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 12px; margin-bottom: 14px;">
                    <div>
                        <h2 id="pembatalan-heading" style="margin: 0 0 4px; font-size: 1.25rem; font-weight: 800; letter-spacing: -0.02em; color: var(--text-primary);">
                            Lamaran Saya
                        </h2>
                        <p style="margin: 0; font-size: 0.875rem; color: var(--text-muted);">
                            Batalkan lamaran yang berstatus <strong>Berkas Terkirim</strong> jika ingin menarik pendaftaran.
                        </p>
                    </div>
                    <span class="badge badge-neutral tabular">{{ $riwayat->total() }} lamaran</span>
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
                            @foreach($riwayat as $item)
                                <tr>
                                    <td class="tabular">{{ $riwayat->firstItem() + $loop->index }}</td>
                                    <td>
                                        <strong style="display: block; color: var(--text-primary);">{{ $item->ormawa->nama_ormawa ?? 'ORMAWA' }}</strong>
                                        <span style="display: block; margin-top: 2px; font-size: 0.78rem; color: var(--text-muted);">Divisi: {{ $item->divisi_pilihan ?? '-' }}</span>
                                    </td>
                                    <td><span class="mono">{{ $item->ipk !== null ? number_format($item->ipk, 2) : '-' }}</span></td>
                                    <td>{{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}</td>
                                    <td>
                                        @if($item->status_pendaftaran === 'Diterima')
                                            <span class="badge badge-success">Diterima</span>
                                        @elseif($item->status_pendaftaran === 'Perlu Revisi')
                                            <span class="badge badge-warning">Perlu Revisi</span>
                                        @elseif($item->status_pendaftaran === 'Ditolak')
                                            <span class="badge badge-danger">Ditolak</span>
                                        @elseif($item->status_pendaftaran === 'Berkas Terkirim')
                                            <span class="badge badge-indigo">Berkas Terkirim</span>
                                        @else
                                            <span class="badge badge-neutral">{{ $item->status_pendaftaran ?? '-' }}</span>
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
                                                class="form-delete"
                                                style="margin: 0; display: inline-flex;"
                                                data-confirm="Apakah kamu yakin ingin membatalkan pendaftaran ke {{ $item->ormawa->nama_ormawa ?? 'ORMAWA ini' }}? Data dan berkas yang sudah diunggah akan dihapus."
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
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        @forelse($riwayat as $item)
            <section class="pendaftaran-card card">
                <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 10px;">
                    <h3 style="margin: 0;">{{ $item->ormawa->nama_ormawa ?? 'ORMAWA' }}</h3>
                    @if($item->status_pendaftaran === 'Diterima')
                        <span class="badge badge-success">Diterima</span>
                    @elseif($item->status_pendaftaran === 'Perlu Revisi')
                        <span class="badge badge-warning">Perlu Revisi</span>
                    @elseif($item->status_pendaftaran === 'Ditolak')
                        <span class="badge badge-danger">Ditolak</span>
                    @elseif($item->status_pendaftaran === 'Berkas Terkirim')
                        <span class="badge badge-indigo">Berkas Terkirim</span>
                    @endif
                </div>

                @if($item->catatan_admin)
                    <div class="admin-note-box">
                        <strong>Catatan Admin:</strong>
                        <span>{{ $item->catatan_admin }}</span>
                    </div>
                @endif

                <p class="card-desc" style="margin-bottom: 10px;">
                    <strong>Divisi Pilihan:</strong> {{ $item->divisi_pilihan ?? '-' }}<br>
                    <strong>IPK:</strong> <span class="mono">{{ $item->ipk !== null ? number_format($item->ipk, 2) : '-' }}</span><br>
                    <strong>Alasan Bergabung:</strong> {{ $item->alasan_bergabung ?? '-' }}
                </p>

                @if($item->file_berkas)
                    <p style="margin-bottom: 16px;">
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->file_berkas) }}" class="btn btn-outline btn-sm" target="_blank" rel="noopener noreferrer">
                            Lihat Berkas Terunggah
                        </a>
                    </p>
                @endif

                <hr style="border: 0; border-top: 1px solid var(--border-subtle); margin: 16px 0;">

                <!-- FORM KIRIM REVISI -->
                <form
                    action="{{ route('riwayat.revisi', $item->id) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="revisi-form"
                    style="display: flex; flex-direction: column; gap: 14px;"
                >
                    @csrf

                    <div class="form-group">
                        <label for="divisi_pilihan_{{ $item->id }}">
                            Divisi Pilihan
                        </label>
                        <input
                            type="text"
                            name="divisi_pilihan"
                            id="divisi_pilihan_{{ $item->id }}"
                            value="{{ old('divisi_pilihan', $item->divisi_pilihan) }}"
                            placeholder="Masukkan divisi pilihan..."
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="alasan_bergabung_{{ $item->id }}">
                            Alasan Bergabung
                        </label>
                        <textarea
                            name="alasan_bergabung"
                            id="alasan_bergabung_{{ $item->id }}"
                            rows="3"
                            placeholder="Ubah alasan bergabung jika diperlukan..."
                            data-char-counter="alasan-counter-{{ $item->id }}"
                            required
                        >{{ old('alasan_bergabung', $item->alasan_bergabung) }}</textarea>
                        <small id="alasan-counter-{{ $item->id }}" class="muted">0 karakter</small>
                    </div>

                    <div class="form-group">
                        <label for="file_berkas_{{ $item->id }}">
                            Ganti Berkas Revisi (Opsional)
                        </label>
                        <input
                            type="file"
                            name="file_berkas"
                            id="file_berkas_{{ $item->id }}"
                            accept=".pdf,.jpg,.jpeg,.png"
                            data-max-mb="2"
                            data-allowed-ext="pdf,jpg,jpeg,png"
                        >
                        <small class="muted">
                            Biarkan kosong jika tidak mengganti berkas. Format PDF, JPG, JPEG, atau PNG (maks. 2 MB).
                        </small>
                        <small class="field-error" data-file-error style="display: none;"></small>
                        <small class="field-success" data-file-info style="display: none;"></small>
                        <div class="upload-preview" data-file-preview style="display: none; margin-top: 6px;"></div>
                    </div>

                    <div class="pendaftaran-action" style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                        <button type="submit" class="btn btn-primary btn-sm" data-loading-text="Menyimpan...">
                            Kirim Revisi
                        </button>
                    </div>
                </form>
            </section>
        @empty
            <section class="pendaftaran-card card">
                <h3 style="margin: 0 0 8px;">Belum Ada Riwayat Pendaftaran</h3>
                <p class="card-desc" style="margin: 0 0 18px;">
                    Kamu belum mendaftar ke organisasi mahasiswa mana pun.
                </p>
                <div>
                    <a href="{{ route('ormawa.index') }}#katalog" class="btn btn-primary">
                        Lihat Katalog ORMAWA
                    </a>
                </div>
            </section>
        @endforelse

        {{ $riwayat->links() }}

    </div>
</div>
@endsection
