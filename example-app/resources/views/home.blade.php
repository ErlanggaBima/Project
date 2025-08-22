<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktek Dokter Mandiri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 80px; /* Untuk memberi ruang pada fixed header */
        }
        .navbar {
            background-color: #0d6efd;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 12px 0;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
        }
        .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            margin: 0 5px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        .nav-link:hover, .nav-link.active {
            color: white !important;
            background-color: rgba(255, 255, 255, 0.15);
        }
        .doctor-card {
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border: none;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }
        .doctor-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #f0f0f0;
        }
        .practice-hours {
            background-color: #e8f4ff;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        .practice-hours h5 {
            color: #0d6efd;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 8px;
        }
        .info-item {
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
        }
        .info-icon {
            width: 24px;
            margin-right: 10px;
            color: #0d6efd;
            flex-shrink: 0;
        }
        .feature-card {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            border: none;
            transition: transform 0.3s;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }
        .btn-feature {
            padding: 10px 20px;
            border-radius: 30px;
            font-weight: 600;
        }
        .section-title {
            color: #0d6efd;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 10px;
            margin-bottom: 20px;
            display: inline-block;
        }
        @media (max-width: 768px) {
            .practice-hours {
                margin-top: 20px;
            }
            body {
                padding-top: 70px;
            }
        }
    </style>
</head>
<body>
    <!-- Header dengan Navigasi -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-stethoscope me-2"></i>Praktek Dokter Mandiri
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('home') }}"><i class="fas fa-home me-1"></i> Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('rekam-medis.index') }}"><i class="fas fa-file-medical-alt me-1"></i> Rekam Medis</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('surat_keterangan.index') }}"><i class="fas fa-file-medical me-1"></i> Surat Keterangan</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card doctor-card p-4">
            <div class="row">
                <!-- Kolom kiri: Foto dan informasi dokter -->
                <div class="col-md-8">
                    <div class="d-flex align-items-start">
                        <img src="{{ asset('images/mdi--account-outline.png') }}" alt="Foto Dokter" class="doctor-img me-4">
                        <div>
                            <h2 class="mb-1">dr. Kevyn Renaldy Wiratama Popang</h2>
                            <p class="text-muted mb-3">Dokter Umum</p>
                            
                            <div class="info-item">
                                <div class="info-icon"><i class="fas fa-id-card"></i></div>
                                <div><strong>No. SIP:</strong> 440/006/DPM_PTSP/SIOPM/V/2025</div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                                <div><strong>Alamat:</strong> Jl. Trans Sulawesi-Labata, Bahadopi - Morowali, Prov. Sulawesi Tengah</div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-icon"><i class="fas fa-phone"></i></div>
                                <div><strong>No. Telp:</strong> 081242319773 / 081520346790</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Kolom kanan: Jam praktek -->
                <div class="col-md-4">
                    <div class="practice-hours">
                        <h5><i class="far fa-clock me-2"></i>Jam Praktek</h5>
                        <p class="mb-1"><strong>Senin - Sabtu:</strong> 08:00 - 16:00 WITA</p>
                        <p class="mb-0"><strong>Minggu:</strong> 09:00 - 13:00 WITA</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- <h2 class="section-title mt-5">Layanan</h2> --}}
        
        <div class="row mt-4">
            <div class="col-md-6 mb-4">
                <div class="card feature-card p-4">
                    <div class="card-body text-center">
                        <i class="fas fa-file-medical-alt fa-3x mb-3 text-primary"></i>
                        <h4>Rekam Medis Pasien</h4>
                        <p class="text-muted">Akses dan kelola data rekam medis pasien dengan mudah dan aman. Simpan riwayat pemeriksaan, diagnosis, dan terapi pasien.</p>
                        <a href="{{ route('rekam-medis.index') }}" class="btn btn-primary btn-feature">
                            <i class="fas fa-database me-2"></i>Akses Rekam Medis
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="card feature-card p-4">
                    <div class="card-body text-center">
                        <i class="fas fa-file-medical fa-3x mb-3 text-success"></i>
                        <h4>Surat Keterangan Sakit</h4>
                        <p class="text-muted">Buat dan cetak surat keterangan sakit untuk pasien dengan cepat. Atur tanggal pemeriksaan dan masa istirahat sesuai kebutuhan.</p>
                        <a href="{{ route('rekam-medis.index') }}" class="btn btn-success btn-feature">
                            <i class="fas fa-print me-2"></i>Buat Surat Keterangan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">&copy; 2025 Praktek Dokter Mandiri - dr. Kevyn Renaldy Wiratama Popang</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>