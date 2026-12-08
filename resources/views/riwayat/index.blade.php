@extends('layouts.app')
@section('title', 'Riwayat & Revisi Pendaftaran - FormaFIK')

@section('content')
<div class="pendaftaran-page">

    <!-- HEADER HALAMAN -->
    <section class="pendaftaran-header" style="margin-bottom: 24px;">
        <h1 style="text-align: left;">
            Riwayat & Revisi
            <span>Pendaftaran</span>
        </h1>

        <p class="section-sub">
            Pantau status pendaftaran organisasi mahasiswa kamu dan unggah revisi berkas jika diperlukan.
        </p>
    </section>

    <div class="pendaftaran-container" style="display: flex; flex-direction: column; gap: 20px; margin-bottom: 40px;">

        @if(session('success'))
            <section class="pendaftaran-card card" style="border-left: 4px solid #16A34A;">
                <p style="color: #15803D; font-weight: 600; margin: 0;">
                    {{ session('success') }}
                </p>
            </section>
        @endif

        @if($errors->any())
            <section class="pendaftaran-card card" style="border-left: 4px solid #DC2626;">
                <ul style="color: #DC2626; margin: 0; padding-left: 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </section>
        @endif

        @forelse($riwayat as $item)
            <section class="pendaftaran-card card">
                <h3 style="margin: 0 0 10px;">{{ $item->ormawa->nama_ormawa ?? 'ORMAWA' }}</h3>

                <p class="card-desc" style="margin-bottom: 8px;">
                    <strong>Divisi Pilihan:</strong> {{ $item->divisi_pilihan ?? '-' }}<br>
                    <strong>IPK:</strong> {{ $item->ipk ?? '-' }}<br>
                    <strong>Alasan Bergabung:</strong> {{ $item->alasan_bergabung ?? '-' }}
                </p>

                @if($item->file_berkas)
                    <p style="margin-bottom: 16px;">
                        <a href="{{ asset('storage/' . $item->file_berkas) }}" class="btn-secondary" target="_blank">
                            Lihat Berkas Terunggah
                        </a>
                    </p>
                @endif

                <hr style="border: 0; border-top: 1px solid #E5E7EB; margin: 16px 0;">

<!-- FORM KIRIM REVISI -->
                <form
                    action="{{ route('riwayat.revisi', $item->id) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    style="display: flex; flex-direction: column; gap: 12px;"
                >
                    @csrf

                    <div class="form-group">
                        <label for="divisi_pilihan_{{ $item->id }}">
                            Perbarui Divisi Pilihan (Opsional)
                        </label>
                        <input
                            type="text"
                            name="divisi_pilihan"
                            id="divisi_pilihan_{{ $item->id }}"
                            value="{{ old('divisi_pilihan', $item->divisi_pilihan) }}"
                            placeholder="Masukkan divisi pilihan..."
                        >
                    </div>

                    <div class="form-group">
                        <label for="alasan_bergabung_{{ $item->id }}">
                            Perbarui Alasan Bergabung (Opsional)
                        </label>
                        <textarea
                            name="alasan_bergabung"
                            id="alasan_bergabung_{{ $item->id }}"
                            rows="3"
                            placeholder="Ubah alasan bergabung jika diperlukan..."
                        >{{ old('alasan_bergabung', $item->alasan_bergabung) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="file_berkas_{{ $item->id }}">
                            Unggah Berkas Revisi Baru
                        </label>
                        <input
                            type="file"
                            name="file_berkas"
                            id="file_berkas_{{ $item->id }}"
                            accept=".pdf,.doc,.docx,.zip"
                            required
                        >
                        <small>
                            Format PDF, DOC, DOCX, atau ZIP. Maksimal 5 MB.
                        </small>
                    </div>

                    <div class="pendaftaran-action">
                        <button type="submit" class="btn-primary">
                            Kirim Revisi
                        </button>
                    </div>
                </form>

                @if($item->status_pendaftaran === 'Berkas Terkirim')
                    <form
                        action="{{ route('pendaftaran.destroy', $item->id) }}"
                        method="POST"
                        style="margin-top: 12px;"
                        onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pendaftaran ke {{ addslashes($item->ormawa->nama_ormawa ?? 'ORMAWA ini') }}?')"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            Batalkan Pendaftaran
                        </button>
                    </form>
                @endif
            </section>
        @empty
            <section class="pendaftaran-card card">
                <h3 style="margin: 0 0 8px;">Belum Ada Riwayat Pendaftaran</h3>
                <p class="card-desc" style="margin: 0 0 18px;">
                    Kamu belum mendaftar ke organisasi mahasiswa mana pun.
                </p>
                <div>
                    <a href="{{ route('ormawa.index') }}#katalog" class="btn btn-primary">
                        Lihat Katalog Ormawa
                    </a>
                </div>
            </section>
        @endforelse

    </div>
</div>
@endsection