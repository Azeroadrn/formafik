<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail {{ $ormawa->nama_ormawa }} - FormaFIK</title>
</head>
<body>
    <div>
        <a href="{{ url('/') }}">← Kembali ke Beranda</a>
    </div>

    <hr>

    <h1>{{ $ormawa->nama_ormawa }}</h1>
    <p><strong>Kategori:</strong> {{ $ormawa->kategori }}</p>
    <p>
        <strong>Status Rekrutmen:</strong> {{ $ormawa->status_rekrutmen }} |
        <strong>Kuota:</strong> {{ $ormawa->kuota }} |
        <strong>Tanggal Tutup:</strong> {{ $ormawa->tanggal_tutup }}
    </p>

    <p><strong>Deskripsi:</strong><br>{{ $ormawa->deskripsi }}</p>
    <p><strong>Visi & Misi:</strong><br>{!! nl2br(e($ormawa->visi_misi)) !!}</p>
    <p><strong>Program Kerja:</strong><br>{{ $ormawa->proker }}</p>
    <p><strong>Persyaratan:</strong><br>{{ $ormawa->persyaratan }}</p>
    <p><strong>Divisi Tersedia:</strong><br>{{ $ormawa->divisi_tersedia }}</p>
    <p><strong>Narahubung:</strong> {{ $ormawa->narahubung }}</p>

    @if (session('success'))
        <div style="color: green; margin: 12px 0;">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div style="color: red; margin: 12px 0;">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <ul style="color: red; margin: 12px 0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <hr>

    <h2>Unduh Template PDF</h2>
    <p>
        <a href="{{ route('ormawa.template.download', $ormawa->id) }}">
            Unduh {{ basename($ormawa->file_template ?? 'template.pdf') }}
        </a>
    </p>

    <hr>

    <h2>Keahlian yang Dibutuhkan (Relasi M:N)</h2>

    <form action="{{ route('ormawa.keahlian.attach', $ormawa->id) }}" method="POST" style="margin-bottom: 16px;">
        @csrf
        <label for="keahlian_id">Pilih Keahlian:</label>
        <select name="keahlian_id" id="keahlian_id" required>
            <option value="">-- Pilih Keahlian --</option>
            @foreach ($semuaKeahlian as $keahlian)
                <option value="{{ $keahlian->id }}" {{ old('keahlian_id') == $keahlian->id ? 'selected' : '' }}>
                    {{ $keahlian->nama_keahlian }}
                </option>
            @endforeach
        </select>
        <button type="submit">Attach</button>
    </form>

    @if ($ormawa->keahlian->count() > 0)
        <ul>
            @foreach ($ormawa->keahlian as $keahlian)
                <li style="margin-bottom: 8px;">
                    <span>{{ $keahlian->nama_keahlian }}</span>
                    <form action="{{ route('ormawa.keahlian.detach', [$ormawa->id, $keahlian->id]) }}"
                          method="POST"
                          style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Detach</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @else
        <p>Belum ada keahlian yang terhubung dengan ORMAWA ini.</p>
    @endif
</body>
</html>