<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <h1>Selamat Datang di Aplikasi Rekam Medis</h1>

    <p>Silakan pilih menu:</p>
    <ul>
        <li><a href="{{ route('home') }}">Rekam Medis Pasien</a></li>
        <li><a href="#">Tentang Dokter</a></li>
    </ul>
</body>
</html>
