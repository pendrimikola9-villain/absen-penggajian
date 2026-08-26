<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upahku | Sistem Presensi & Penggajian Modern</title>

    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            overflow-x: hidden;
        }

        .bg-upahku-gradient {
            background: radial-gradient(circle at 50% -20%, rgba(0, 182, 155, 0.15), rgba(248, 250, 252, 0) 70%),
                        radial-gradient(circle at 100% 50%, rgba(6, 116, 81, 0.08), rgba(248, 250, 252, 0) 50%);
        }

        .navbar-custom {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #0f172a 30%, #00B69B 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.2;
        }

        .badge-status {
            background: rgba(0, 182, 155, 0.1);
            color: #067451;
            border: 1px solid rgba(0, 182, 155, 0.3);
            border-radius: 30px;
            padding: 6px 16px;
            font-size: 0.85rem;
            font-family: 'JetBrains Mono', monospace;
            font-weight: 600;
        }

        .card-upahku {
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
        }

        .card-upahku:hover {
            border-color: #00B69B;
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 182, 155, 0.12);
        }

        .icon-box {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            background: rgba(0, 182, 155, 0.1);
            color: #00B69B;
            border: 1px solid rgba(0, 182, 155, 0.2);
        }

        .stat-number {
            font-family: 'JetBrains Mono', monospace;
            font-size: 2.2rem;
            font-weight: 700;
            color: #067451;
        }

        .btn-upahku {
            background-color: #067451;
            color: #ffffff;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-upahku:hover {
            background-color: #045239;
            color: #ffffff;
            box-shadow: 0 6px 20px rgba(6, 116, 81, 0.25);
        }

        .btn-outline-upahku {
            border: 2px solid #00B69B;
            color: #00B69B;
            background: transparent;
            transition: all 0.3s ease;
        }

        .btn-outline-upahku:hover {
            background-color: #00B69B;
            color: #ffffff;
        }

        .footer-custom {
            border-top: 1px solid rgba(0, 0, 0, 0.06);
            background: #ffffff;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.4rem;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar Minimalis -->
    <nav class="navbar navbar-expand-lg fixed-top navbar-custom">
        <div class="container py-1">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold fs-4 text-dark" href="#">
                <i class="bi bi-clock-history text-emerald fs-3" style="color: #00B69B;"></i> UPAHKU
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3 my-2 my-lg-0">
                    <li class="nav-item"><a class="nav-link text-secondary fw-semibold" href="#fitur">Keunggulan</a></li>
                    <li class="nav-item"><a class="nav-link text-secondary fw-semibold" href="#modul">Modul Utama</a></li>
                    <li class="nav-item"><a class="nav-link text-secondary fw-semibold" href="#statistik">Statistik</a></li>
                    @auth
                        <li class="nav-item">
                            <a class="btn btn-upahku fw-bold px-4 rounded-pill" href="{{ url('/dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="btn btn-outline-upahku fw-bold px-4 rounded-pill me-2" href="{{ route('login') }}">
                                Masuk Portal
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="py-5 mt-5 bg-upahku-gradient">
        <div class="container py-5 text-center">
            <div class="d-inline-flex align-items-center gap-2 badge-status mb-4">
                <span class="spinner-grow spinner-grow-sm" style="color: #00B69B;" role="status"></span>
                GEOFENCING & PAYROLL AUTOMATION ENGINE ACTIVE
            </div>
            
            <h1 class="hero-title mb-3 mx-auto" style="max-width: 900px;">
                Infrastruktur Presensi & Penggajian Karyawan Modern
            </h1>
            
            <p class="text-secondary fs-5 mb-5 mx-auto" style="max-width: 720px; line-height: 1.6;">
                Platform terpadu pengelolaan absensi berbasis lokasi GPS, manajemen jadwal kerja fleksibel, pengajuan izin/cuti otomatis, hingga pencetakan slip gaji transparan.
            </p>

            <div class="d-flex justify-content-center gap-3 flex-wrap">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-upahku btn-lg fw-bold px-5 py-3 rounded-pill">
                        Buka Dashboard Utama <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-upahku btn-lg fw-bold px-5 py-3 rounded-pill">
                        Akses Masuk Sistem <i class="bi bi-box-arrow-in-right ms-2"></i>
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Stat Counter Bar -->
    <section id="statistik" class="py-4">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-md-3 col-6">
                    <div class="card-upahku p-4">
                        <div class="stat-number">100%</div>
                        <div class="text-secondary small mt-1">Akurasi GPS Geofencing</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card-upahku p-4">
                        <div class="stat-number">24/7</div>
                        <div class="text-secondary small mt-1">Akses Portal Karyawan</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card-upahku p-4">
                        <div class="stat-number">0.00%</div>
                        <div class="text-secondary small mt-1">Tingkat Kecurangan Absen</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card-upahku p-4">
                        <div class="stat-number">Real-Time</div>
                        <div class="text-secondary small mt-1">Kalkulasi Slip Gaji</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Keunggulan Sistem -->
    <section id="fitur" class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h6 class="text-uppercase fw-bold font-monospace" style="color: #00B69B;">Arsitektur Keamanan</h6>
                <h2 class="fw-bold text-dark">Standar Operational HR & Payroll Tingkat Tinggi</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-upahku p-4 h-100">
                        <div class="icon-box mb-4">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Presensi Geofencing Cabang</h5>
                        <p class="text-secondary small mb-0">
                            Pencatatan kehadiran karyawan terkunci otomatis berdasar koordinat lokasi kantor cabang dan batas radius yang presisi.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card-upahku p-4 h-100">
                        <div class="icon-box mb-4">
                            <i class="bi bi-calendar-week-fill"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Manajemen Shift & Toleransi</h5>
                        <p class="text-secondary small mb-0">
                            Pengaturan jam masuk/pulang fleksibel dilengkapi kalkulasi otomatis menit keterlambatan serta aturan hari kerja.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card-upahku p-4 h-100">
                        <div class="icon-box mb-4">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Proteksi Role & Akses Aman</h5>
                        <p class="text-secondary small mb-0">
                            Pemisahan hak akses ketat antara Admin dan Karyawan untuk menjaga kerahasiaan data gaji serta master data perusahaan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modul Utama -->
    <section id="modul" class="py-5 bg-upahku-gradient">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h6 class="text-uppercase fw-bold font-monospace" style="color: #00B69B;">Ekosistem Terintegrasi</h6>
                <h2 class="fw-bold text-dark">Modul Operasional Utama</h2>
            </div>

            <div class="row g-3">
                <div class="col-md-4 col-sm-6">
                    <div class="card-upahku p-3 d-flex align-items-center gap-3">
                        <i class="bi bi-building-check fs-2" style="color: #067451;"></i>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Master Data Cabang</h6>
                            <small class="text-secondary">Radius GPS & Plotting Lokasi</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="card-upahku p-3 d-flex align-items-center gap-3">
                        <i class="bi bi-clock-history fs-2" style="color: #00B69B;"></i>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Jadwal & Shift Kerja</h6>
                            <small class="text-secondary">Jam Masuk, Pulang & Toleransi</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="card-upahku p-3 d-flex align-items-center gap-3">
                        <i class="bi bi-people-fill fs-2" style="color: #067451;"></i>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Manajemen User</h6>
                            <small class="text-secondary">Data Karyawan & Hak Akses</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="card-upahku p-3 d-flex align-items-center gap-3">
                        <i class="bi bi-file-earmark-text-fill fs-2" style="color: #00B69B;"></i>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Rekap & Izin Cuti</h6>
                            <small class="text-secondary">Approval Workflow Interaktif</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="card-upahku p-3 d-flex align-items-center gap-3">
                        <i class="bi bi-wallet2 fs-2" style="color: #067451;"></i>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Manajemen Kasbon</h6>
                            <small class="text-secondary">Pinjaman Darurat & Limitasi</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="card-upahku p-3 d-flex align-items-center gap-3">
                        <i class="bi bi-receipt-cutoff fs-2" style="color: #00B69B;"></i>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Slip Gaji Digital</h6>
                            <small class="text-secondary">Rincian Upah & Potongan Absen</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-custom py-4 text-center">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="text-start">
                    <span class="fw-bold text-dark fs-5"><i class="bi bi-clock-history me-1" style="color: #00B69B;"></i> UPAHKU</span>
                    <p class="text-secondary small mb-0 mt-1">Platform Sistem Presensi & Penggajian Karyawan &copy; {{ date('Y') }} Dev by Pendri Mikola</p>
                </div>
                <div class="badge-status">
                    STATUS: SYSTEM ONLINE (100% OPERATIONAL)
                </div>
            </div>
        </div>
    </footer>

    <!-- JS Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>