<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktek Dokter Mandiri - Surat Keterangan Sakit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 80px;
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
        
        .main-content {
            padding: 30px;
            max-width: 1000px;
            margin: 0 auto;
            width: 100%;
        }
        
        .card-custom {
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
        
        .btn-primary:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }
        
        .page-title {
            color: #0d6efd;
            font-weight: 600;
            margin-bottom: 25px;
            text-align: center;
        }
        
        .form-label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 5px;
        }
        
        .form-control {
            border-radius: 5px;
            padding: 10px 15px;
            border: 1px solid #ced4da;
        }
        
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }
        
        .readonly-field {
            background-color: #e9ecef;
            color: #6c757d;
        }
        
        .section-title {
            color: #0d6efd;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #0d6efd;
        }
        
        .divider {
            border-top: 2px dashed #dee2e6;
            margin: 30px 0;
        }
        
        @media (max-width: 768px) {
            .main-content {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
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

    <!-- Main Content -->
    <div class="main-content">
        <h2 class="page-title"><i class="fas fa-file-medical me-2"></i> Surat Keterangan Sakit</h2>
        
        <div class="card card-custom">
            <div class="card-body">
                <form>
                    <!-- Header -->
                    <div class="text-center mb-4">
                        <h3 class="text-primary">Praktek Dokter Mandiri</h3>
                        <h4 class="text-dark">Surat Keterangan Sakit</h4>
                    </div>
                    
                    <!-- Data Pasien -->
                    <h5 class="section-title">Data Pasien</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">No. Register</label>
                                <input type="text" class="form-control" value="00/1/2025" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" placeholder="Masukkan nama lengkap">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">No. ID (KTP/SIM/Lainnya)</label>
                                <input type="text" class="form-control" placeholder="Masukkan nomor ID">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Umur (Tahun)</label>
                                <input type="number" class="form-control" placeholder="Masukkan umur">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Pekerjaan</label>
                                <input type="text" class="form-control" placeholder="Masukkan pekerjaan">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <input type="text" class="form-control" placeholder="Masukkan alamat">
                            </div>
                        </div>
                    </div>
                    
                    <div class="divider"></div>
                    
                    <!-- Data Medis -->
                    <h5 class="section-title">Data Medis</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Pemeriksaan</label>
                                <input type="date" class="form-control" value="2025-06-22">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Diagnosis</label>
                                <input type="text" class="form-control" placeholder="Masukkan diagnosis">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Terapi</label>
                                <input type="text" class="form-control" placeholder="Masukkan terapi">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jumlah Hari Istirahat</label>
                                <input type="number" class="form-control" placeholder="Jumlah hari">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Mulai Istirahat</label>
                                <input type="date" class="form-control" value="2025-06-22">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Selesai Istirahat</label>
                                <input type="date" class="form-control" value="2025-06-22">
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-file-medical me-2"></i> Buat Surat Keterangan Sakit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Set tanggal hari ini secara otomatis
            const today = new Date();
            const formattedDate = today.toISOString().split('T')[0];
            
            // Set tanggal pemeriksaan, mulai, dan selesai ke hari ini
            document.querySelector('input[type="date"][value="2025-06-22"]').value = formattedDate;
            document.querySelectorAll('input[type="date"][value="2025-06-22"]').forEach(input => {
                input.value = formattedDate;
            });
            
            // Hitung tanggal selesai otomatis berdasarkan jumlah hari istirahat
            const jumlahHariInput = document.querySelector('input[placeholder="Jumlah hari"]');
            const tanggalSelesaiInput = document.querySelectorAll('input[type="date"]')[2];
            
            jumlahHariInput.addEventListener('change', function() {
                const jumlahHari = parseInt(this.value) || 0;
                const mulaiIstirahat = new Date(document.querySelectorAll('input[type="date"]')[1].value);
                
                if (!isNaN(mulaiIstirahat.getTime()) && jumlahHari > 0) {
                    const selesaiIstirahat = new Date(mulaiIstirahat);
                    selesaiIstirahat.setDate(mulaiIstirahat.getDate() + jumlahHari);
                    
                    const formattedSelesai = selesaiIstirahat.toISOString().split('T')[0];
                    tanggalSelesaiInput.value = formattedSelesai;
                }
            });
        });
    </script>
</body>
</html>