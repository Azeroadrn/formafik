@extends('layouts.app')
@section('title', 'Pendaftaran ORMAWA - FormaFIK')
@section('content')
@php
    //Nama ORMAWA diambil dari database
    $namaOrmawa = $ormawa->nama_ormawa;

    //Daftar divisi dari Controller
    $daftarDivisi = $divisi ?? array();

    //Link template dari data ORMAWA
    $template = $ormawa->file_template;
@endphp

<main class="pendaftaran-page container">

    <!--HEADER HALAMAN-->
    <section class="pendaftaran-header" style="margin-bottom: 24px;">
        <span class="section-eyebrow">FORMULIR PENDAFTARAN</span>

        <h1 style="text-align: left;">
            Bergabung dan Mulai
            <span>Berkontribusi</span>
        </h1>

        <p class="section-sub">
            Lengkapi formulir pendaftaran organisasi mahasiswa
            Fakultas Ilmu Komputer UPN Veteran Jakarta.
        </p>
    </section>


    <div class="pendaftaran-container"style="display: flex; flex-direction: column; gap: 16px;">

        <!-- INFORMASI ORMAWA -->
        <section class="pendaftaran-card card">
            <span class="form-number">INFORMASI ORGANISASI</span>

            <h3>{{ $namaOrmawa }}</h3>

            <p class="card-desc">
                Kamu sedang mendaftar sebagai calon anggota
                {{ $namaOrmawa }}.
            </p>
        </section>


        <!-- DOWNLOAD TEMPLATE -->
        <section class="pendaftaran-card card">
            <span class="form-number section-eyebrow">01 — PERSYARATAN</span>

            <h3>Unduh Template Berkas</h3>

            <p class="card-desc">
                Unduh template resmi pendaftaran, lengkapi dokumen,
                kemudian unggah kembali melalui formulir ini.
            </p>

            @if ($template)
                <a href="{{ $template }}" class="btn-secondary" download>
                    Unduh Template Pendaftaran
                </a>
            @else
                <p class="form-info">
                    Template pendaftaran belum tersedia.
                </p>
            @endif
        </section>


        <!-- PILIH DIVISI -->
        <section class="pendaftaran-card card">
            <span class="form-number section-eyebrow">02 — PILIHAN DIVISI</span>

            <h3>Pilih Divisi Tujuan</h3>

            <label for="divisi_pilihan">
                Divisi yang ingin kamu pilih
            </label>

            <select
                name="divisi_pilihan"
                id="divisi_pilihan"
                form="form-pendaftaran"
                required
            >
                <option value="">Pilih divisi</option>

                @foreach ($daftarDivisi as $pilihan)
                    <option value="{{ $pilihan }}">
                        {{ $pilihan }}
                    </option>
                @endforeach

            </select>
        </section>


        <!-- FORM PENDAFTARAN -->
        <form
            id="form-pendaftaran"
            action="{{ route('pendaftaran.store') }}"
            method="POST"
            enctype="multipart/form-data"
            style="display: flex; flex-direction: column; gap: 16px;"
        >

            @csrf
            <input type="hidden" name="ormawa_id" value="{{ $ormawa->id }}">

            <section class="pendaftaran-card card">
                <span class="form-number section-eyebrow">03 — DATA PENDAFTARAN</span>

                <h3>Lengkapi Formulir</h3>

                <!-- ALASAN BERGABUNG -->
                <div class="form-group">
                    <label for="alasan_bergabung">
                        Alasan Bergabung
                    </label>

                    <textarea
                        name="alasan_bergabung"
                        id="alasan_bergabung"
                        rows="5"
                        placeholder="Ceritakan alasan kamu ingin bergabung..."
                        required
                    >{{ old('alasan_bergabung') }}</textarea>
                </div>


                <!-- IPK -->
                <div class="form-group">
                    <label for="ipk">IPK</label>

                    <input
                        type="number"
                        name="ipk"
                        id="ipk"
                        step="0.01"
                        min="0"
                        max="4"
                        placeholder="Contoh: 3.75"
                        value="{{ old('ipk') }}"
                        required
                    >
                </div>
            <small id="peringatan-ipk" style="display: none; color: #DC2626;">
                IPK tidak boleh lebih dari 4,00.
            </small>
            </section>


            <!-- UPLOAD BERKAS -->
            <section class="pendaftaran-card card">
                <span class="form-number section-eyebrow">04 — UNGGAH DOKUMEN</span>

                <h3>Upload Berkas Pendaftaran</h3>

                <p>
                    Unggah dokumen yang sudah kamu lengkapi.
                    Ukuran maksimal file adalah 2 MB.
                </p>

                <div class="form-group">
                    <label for="file_berkas">
                        Pilih Berkas
                    </label>

                    <input
                        type="file"
                        name="file_berkas"
                        id="file_berkas"
                        accept=".pdf,.jpg,.jpeg,.png"
                        required
                    >

                    <small>
                        Format PDF, JPG, atau PNG. Maksimal 2 MB.
                    </small>

                    <small
                        id="peringatan-file"
                        style="display: none; color: #DC2626; margin-top: 8px;"
                    >
                        Ukuran file melebihi 2 MB. Silakan pilih file lain.
                    </small>

                    <small
                    id="info-file"
                    style="display: none; color: #16A34A; margin-top: 8px;"
                    ></small>
                </div>

            </section>


            <!-- TOMBOL KIRIM -->
            <div class="pendaftaran-action">
                <button type="submit" class="btn-primary">
                    Kirim Pendaftaran
                </button>
            </div>

        </form>

    </div>

</main>

<script>
    const inputFile = document.getElementById('file_berkas');
    const peringatanFile = document.getElementById('peringatan-file');
    const infoFile = document.getElementById('info-file');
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
            infoFile.textContent = 'File berhasil dipilih. Ukuran: ' +
                (file.size / (1024 * 1024)).toFixed(2) + ' MB';

            infoFile.style.display = 'block';
        }
    });

    formPendaftaran.addEventListener('submit', function (event) {
        const file = inputFile.files[0];

        if (file && file.size > maksimalUkuran) {
            event.preventDefault();
            peringatanFile.style.display = 'block';
            inputFile.value = '';
        }
    });
</script>

@endsection
