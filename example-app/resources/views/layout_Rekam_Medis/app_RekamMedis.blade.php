<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Praktek Dokter Mandiri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Praktek Dokter Mandiri</a>
            <div>
                <a class="nav-link text-white" href="{{ route('home') }}">Beranda</a>
                <a class="nav-link text-white" href="{{ route('rekam-medis.index') }}">Rekam Medis</a>
                <a class="nav-link text-white" href="{{ route('surat_keterangan.index') }}">Surat Keterangan</a>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        @yield('content')
    </div>
</body>
</html>
