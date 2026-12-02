
@extends('layouts.app')

@section('title', 'Pendaftaran ORMAWA - FormaFIK')

@section('content')

@php
    //Nama ORMAWA yang dipilih
    $namaOrmawa = $ormawaNama ?? 'ORMAWA FIK UPNVJ';

    //Daftar divisi dikirim dari Controller
    $daftarDivisi = $divisi ?? array();

    //Link template dikirim dari Controller
    $template = $templateUrl ?? null;
@endphp

<main class="pendaftaran-page">

    <!--HEADER HALAMAN-->
    <section class="pendaftaran-header">
        <span class="section-label">FORMULIR PENDAFTARAN</span>

        <h1>
            Bergabung dan Mulai
            <span>Berkontribusi</span>
        </h1>

        <p>
            Lengkapi formulir pendaftaran organisasi mahasiswa
            Fakultas Ilmu Komputer UPN Veteran Jakarta.
        </p>
    </section>


    <div class="pendaftaran-container">

        <!-- INFORMASI ORMAWA -->
        <section class="pendaftaran-card">
            <span class="form-number">INFORMASI ORGANISASI</span>

            <h2>{{ $namaOrmawa }}</h2>

            <p>
                Kamu sedang mendaftar sebagai calon anggota
                {{ $namaOrmawa }}.
            </p>
        </section>


        <!-- DOWNLOAD TEMPLATE -->
        <section class="pendaftaran-card">
            <span class="form-number">01 — PERSYARATAN</span>

            <h2>Unduh Template Berkas</h2>

            <p>
                Unduh template resmi pendaftaran, lengkapi dokumen,
                kemudian unggah kembali melalui formulir ini.
            </p>

            @if ($template)
                <a href="{{ $template }}" class="btn-download" download>
                    Unduh Template Pendaftaran
                </a>
            @else
                <p class="form-info">
                    Template pendaftaran belum tersedia.
                </p>
            @endif
        </section>


        <!-- PILIH DIVISI -->
        <section class="pendaftaran-card">
            <span class="form-number">02 — PILIHAN DIVISI</span>

            <h2>Pilih Divisi Tujuan</h2>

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
            action="#"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf

            <section class="pendaftaran-card">
                <span class="form-number">03 — DATA PENDAFTARAN</span>

                <h2>Lengkapi Formulir</h2>

                <!=-- ALASAN BERGABUNG -->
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

            </section>


            <!-- UPLOAD BERKAS -->
            <section class="pendaftaran-card">
                <span class="form-number">04 — UNGGAH DOKUMEN</span>

                <h2>Upload Berkas Pendaftaran</h2>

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
                </div>

            </section>


            <!-- TOMBOL KIRIM -->
            <div class="pendaftaran-action">
                <button type="submit" class="btn-submit">
                    Kirim Pendaftaran
                </button>
            </div>

        </form>

    </div>

</main>

@endsection
