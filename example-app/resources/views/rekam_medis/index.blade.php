<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktek Dokter Mandiri - Rekam Medis Pasien</title>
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
            max-width: 1400px;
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
        
        .table th {
            background-color: #f0f0f0;
            color: black;
        }
        
        .empty-state {
            padding: 60px 0;
            text-align: center;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 60px;
            margin-bottom: 15px;
            color: #dee2e6;
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box input {
            padding-right: 40px;
            border-radius: 20px;
        }
        
        .search-box i {
            position: absolute;
            right: 15px;
            top: 10px;
            color: #6c757d;
        }
        
        .page-title {
            color: #0d6efd;
            font-weight: 600;
            margin-bottom: 0;
        }
        
        .form-label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 5px;
        }
        
        .readonly-field {
            background-color: #e9ecef;
            color: #6c757d;
        }
        
        @media (max-width: 768px) {
            .main-content {
                padding: 15px;
            }
            
            .d-flex.justify-content-between {
                flex-direction: column;
            }
            
            .d-flex.justify-content-between .d-flex {
                margin-top: 15px;
                width: 100%;
            }
            
            .search-box {
                width: 100%;
                margin-right: 0;
                margin-bottom: 10px;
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
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="page-title"><i class="fas fa-notes-medical me-2"></i> Rekam Medis Pasien</h2>
            <div class="d-flex">
                <div class="search-box me-2">
                    <input type="text" class="form-control" placeholder="Cari pasien...">
                    <i class="fas fa-search"></i>
                </div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahPasienModal">
                    <i class="fas fa-plus-circle me-1"></i> Tambah Pasien Baru
                </button>
            </div>
        </div>

        <div class="card card-custom">
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>No. Rekam Medis</th>
                                <th>Nama Pasien</th>
                                <th>Umur</th>
                                <th>Tanggal Kunjungan</th>
                                <th>Diagnosis</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="fas fa-file-medical-alt fa-3x mb-3 text-primary"></i>
                                        <h4>Belum ada data rekam medis</h4>
                                        <p>Mulai dengan menambahkan pasien baru</p>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Pasien Baru -->
    <div class="modal fade" id="tambahPasienModal" tabindex="-1" aria-labelledby="tambahPasienModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahPasienModalLabel">
                        <i class="fas fa-user-plus me-2"></i> Tambah Pasien Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">No. Rekam Medis</label>
                                    <input type="text" class="form-control readonly-field" value="RM-2508-001" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Tanggal Kunjungan</label>
                                    <input type="text" class="form-control readonly-field" value="22/08/2025" readonly>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">No. ID (KTP/SIM/Lainnya)</label>
                            <input type="text" class="form-control" placeholder="Masukkan nomor ID">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" placeholder="Masukkan nama lengkap pasien">
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Umur (Tahun)</label>
                                    <input type="number" class="form-control" placeholder="Masukkan umur">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Pekerjaan</label>
                                    <input type="text" class="form-control" placeholder="Masukkan pekerjaan">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" rows="2" placeholder="Masukkan alamat lengkap"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Diagnosis</label>
                            <textarea class="form-control" rows="2" placeholder="Masukkan diagnosis"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Terapi</label>
                            <textarea class="form-control" rows="2" placeholder="Masukkan terapi yang diberikan"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Batal
                    </button>
                    <button type="button" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan Data
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script untuk menangani form submission (bisa ditambahkan sesuai kebutuhan)
        document.addEventListener('DOMContentLoaded', function() {
            // Contoh fungsi untuk mengisi nomor rekam medis otomatis
            function generateMedicalRecordNumber() {
                const now = new Date();
                const year = now.getFullYear().toString().slice(-2);
                const month = (now.getMonth() + 1).toString().padStart(2, '0');
                const randomNum = Math.floor(Math.random() * 100).toString().padStart(3, '0');
                return `RM-${year}${month}-${randomNum}`;
            }
            
            // Set nomor rekam medis otomatis saat modal dibuka
            const tambahPasienModal = document.getElementById('tambahPasienModal');
            tambahPasienModal.addEventListener('show.bs.modal', function () {
                const medicalRecordField = this.querySelector('input[readonly]');
                medicalRecordField.value = generateMedicalRecordNumber();
                
                // Set tanggal hari ini
                const today = new Date();
                const day = today.getDate().toString().padStart(2, '0');
                const month = (today.getMonth() + 1).toString().padStart(2, '0');
                const year = today.getFullYear();
                const dateField = this.querySelectorAll('input[readonly]')[1];
                dateField.value = `${day}/${month}/${year}`;
            });
        });
    </script>
</body>
</html>