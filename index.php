<?php
include 'koneksi.php';

// Hitung statistik
$count_pasien = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pasien"));
$count_dokter = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM dokter"));
$count_obat = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM obat"));
$count_event = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM event_donor"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Layanan Kesehatan</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --info-color: #36b9cc;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 1.5rem;
        }
        
        .main-container {
            padding: 40px 0;
        }
        
        .welcome-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
        }
        
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-left: 5px solid;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.15);
        }
        
        .stats-card.primary { border-left-color: var(--primary-color); }
        .stats-card.success { border-left-color: var(--success-color); }
        .stats-card.info { border-left-color: var(--info-color); }
        .stats-card.warning { border-left-color: var(--warning-color); }
        
        .stats-card .icon {
            font-size: 3rem;
            opacity: 0.3;
        }
        
        .stats-card h3 {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 10px 0;
        }
        
        .menu-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            text-align: center;
            cursor: pointer;
            text-decoration: none;
            display: block;
            border: 2px solid transparent;
        }
        
        .menu-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            border-color: var(--primary-color);
            text-decoration: none;
        }
        
        .menu-card .icon {
            font-size: 4rem;
            margin-bottom: 20px;
            color: var(--primary-color);
        }
        
        .menu-card h4 {
            color: #333;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .menu-card p {
            color: #666;
            margin: 0;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-heartbeat"></i> HealthCare System
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item active">
                        <a class="nav-link" href="index.php"><i class="fas fa-home"></i> Dashboard</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container main-container">
        <!-- Welcome Card -->
        <div class="welcome-card">
            <h1 class="display-4"><i class="fas fa-hospital"></i> Selamat Datang</h1>
            <p class="lead">Sistem Manajemen Layanan Kesehatan Terpadu</p>
            <hr>
            <p>Kelola data pasien, dokter, konsultasi, obat, dan donor darah dengan mudah dan efisien.</p>
        </div>

        <!-- Statistics -->
        <div class="row">
            <div class="col-md-3">
                <div class="stats-card primary">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-0">Total Pasien</p>
                            <h3 class="text-primary"><?= $count_pasien ?></h3>
                        </div>
                        <i class="fas fa-users icon text-primary"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card success">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-0">Total Dokter</p>
                            <h3 class="text-success"><?= $count_dokter ?></h3>
                        </div>
                        <i class="fas fa-user-md icon text-success"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card info">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-0">Stok Obat</p>
                            <h3 class="text-info"><?= $count_obat ?></h3>
                        </div>
                        <i class="fas fa-pills icon text-info"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card warning">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-0">Event Donor</p>
                            <h3 class="text-warning"><?= $count_event ?></h3>
                        </div>
                        <i class="fas fa-calendar-alt icon text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Cards -->
        <h2 class="text-white mt-5 mb-4"><i class="fas fa-th-large"></i> Menu Utama</h2>
        <div class="row">
            <div class="col-md-4">
                <a href="pasien/index.php" class="menu-card">
                    <i class="fas fa-user-injured icon"></i>
                    <h4>Data Pasien</h4>
                    <p>Kelola data pasien dan riwayat kesehatan</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="dokter/index.php" class="menu-card">
                    <i class="fas fa-user-md icon"></i>
                    <h4>Data Dokter</h4>
                    <p>Kelola data dokter dan spesialisasi</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="konsultasi/index.php" class="menu-card">
                    <i class="fas fa-stethoscope icon"></i>
                    <h4>Konsultasi</h4>
                    <p>Kelola jadwal dan riwayat konsultasi</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="obat/index.php" class="menu-card">
                    <i class="fas fa-pills icon"></i>
                    <h4>Data Obat</h4>
                    <p>Kelola stok dan informasi obat</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="transaksi_obat/index.php" class="menu-card">
                    <i class="fas fa-shopping-cart icon"></i>
                    <h4>Transaksi Obat</h4>
                    <p>Kelola penjualan dan pembelian obat</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="pendonor/index.php" class="menu-card">
                    <i class="fas fa-hand-holding-heart icon"></i>
                    <h4>Data Pendonor</h4>
                    <p>Kelola data pendonor darah</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="event_donor/index.php" class="menu-card">
                    <i class="fas fa-calendar-check icon"></i>
                    <h4>Event Donor</h4>
                    <p>Kelola event dan kampanye donor darah</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="regist_donor/index.php" class="menu-card">
                    <i class="fas fa-clipboard-list icon"></i>
                    <h4>Registrasi Donor</h4>
                    <p>Kelola pendaftaran donor darah</p>
                </a>
            </div>
            <div class="col-md-4">
                <a href="permintaan_donor/index.php" class="menu-card">
                    <i class="fas fa-tint icon"></i>
                    <h4>Permintaan Donor</h4>
                    <p>Kelola permintaan donor darah</p>
                </a>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>