<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Profil Pelapor — Helpdesk TI Kampus</title>
</head>
<body>
    <h1>Profil Pelapor</h1>
    <p><strong>Nama:</strong> {{ $pelapor['nama'] }}</p>
    <p><strong>Program Studi:</strong> {{ $pelapor['prodi'] }}</p>

    <h2>Jenis Masalah TI</h2>
    <ul>
        @foreach ($jenisMasalah as $masalah)
            <li>{{ $masalah }}</li>
        @endforeach
    </ul>

    <p><a href="{{ route('tickets.index') }}">Kembali ke Daftar Tiket</a></p>
</body>
</html>
