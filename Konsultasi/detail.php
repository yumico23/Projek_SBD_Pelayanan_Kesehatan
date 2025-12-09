<?php
include '../koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data konsultasi lengkap
$query = "SELECT k.*, 
          p.nama_pasien, p.email as email_pasien, p.no_hp as hp_pasien, p.alamat, p.tgl_lahir, p.jenis_kelamin, p.gol_darah,
          d.nama_dokter, d.email as email_dokter, d.no_hp as hp_dokter, d.spesialisasi
          FROM konsultasi k 
          JOIN pasien p ON k.id_pasien = p.id_pasien 
          JOIN dokter d ON k.id_dokter = d.id_dokter 
          WHERE k.id_konsultasi='$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if(!$data) {
    echo "<script>
            alert('Data tidak ditemukan!');
            window.location.href='index.php';
          </script>";
    exit;
}

// Hitung umur pasien
$tgl_lahir = new DateTime($data['tgl_lahir']);
$today = new DateTime();
$umur = $today->diff($tgl_lahir)->y;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Konsultasi</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        
        .detail-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .header-konsultasi {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        
        .status-badge {
            font-size: 1.2rem;
            padding: 10px 25px;
            border-radius: 25px;
        }
        
        .info-section {
            background: #f8f9fc;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 5px solid #4e73df;
        }
        
        .info-row {
            padding: 10px 0;
            border-bottom: 1px solid #e3e6f0;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #5a5c69;
            min-width: 150px;
            display: inline-block;
        }
        
        .section-header {
            background: #4e73df;
            color: white;
            padding: 12px 20px;
            border-radius: 10px 10px 0 0;
            margin: -30px -30px 20px -30px;
            font-weight: 600;
        }
        
        .medical-record {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 10px;
            border-left: 5px solid #2196f3;
        }
        
        .print-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #4e73df;
            color: white;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            font-size: 1.5rem;
        }
        
        .print-btn:hover {
            background: #224abe;
            transform: scale(1.1);
        }
        
        @media print {
            body {
                background: white;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Konsultasi -->
        <div class="header-konsultasi">
            <div class="text-center">
                <h1><i class="fas fa-file-medical"></i> Detail Konsultasi</h1>
                <h3 class="mt-3"><?= $data['id_konsultasi'] ?></h3>
                <p class="mb-3">
                    <?php
                    $status_class = [
                        'Pending' => 'warning',
                        'Selesai' => 'success',
                        'Batal' => 'danger'
                    ];
                    ?>
                    <span class="badge badge-<?= $status_class[$data['status_konsul']] ?> status-badge">
                        <?= $data['status_konsul'] ?>
                    </span>
                </p>
                <p class="mb-0">
                    <i class="fas fa-calendar-alt"></i> 
                    <?= formatTanggalIndo(date('Y-m-d', strtotime($data['tgl_konsultasi']))) ?>
                    <br>
                    <i class="fas fa-clock"></i> 
                    <?= date('H:i', strtotime($data['tgl_konsultasi'])) ?> WIB
                </p>
            </div>
        </div>

        <div class="row">
            <!-- Data Pasien -->
            <div class="col-md-6">
                <div class="detail-card">
                    <div class="section-header">
                        <i class="fas fa-user-injured"></i> Data Pasien
                    </div>
                    
                    <div class="info-section">
                        <div class="info-row">
                            <span class="info-label">ID Pasien</span>
                            <span class="badge badge-info"><?= $data['id_pasien'] ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Nama Lengkap</span>
                            <strong><?= $data['nama_pasien'] ?></strong>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Umur</span>
                            <?= $umur ?> tahun
                        </div>
                        <div class="info-row">
                            <span class="info-label">Jenis Kelamin</span>
                            <?php if($data['jenis_kelamin'] == 'Laki-laki'): ?>
                                <span class="badge badge-primary">
                                    <i class="fas fa-mars"></i> Laki-laki
                                </span>
                            <?php else: ?>
                                <span class="badge badge-danger">
                                    <i class="fas fa-venus"></i> Perempuan
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Golongan Darah</span>
                            <span class="badge badge-warning"><?= $data['gol_darah'] ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">No. HP</span>
                            <i class="fas fa-phone text-muted"></i> <?= $data['hp_pasien'] ?>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Email</span>
                            <i class="fas fa-envelope text-muted"></i> <?= $data['email_pasien'] ?>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Alamat</span>
                            <i class="fas fa-map-marker-alt text-muted"></i> <?= $data['alamat'] ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Dokter -->
            <div class="col-md-6">
                <div class="detail-card">
                    <div class="section-header">
                        <i class="fas fa-user-md"></i> Data Dokter
                    </div>
                    
                    <div class="info-section">
                        <div class="info-row">
                            <span class="info-label">ID Dokter</span>
                            <span class="badge badge-success"><?= $data['id_dokter'] ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Nama Dokter</span>
                            <strong><?= $data['nama_dokter'] ?></strong>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Spesialisasi</span>
                            <span class="badge badge-info">
                                <i class="fas fa-stethoscope"></i> <?= $data['spesialisasi'] ?>
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">No. HP</span>
                            <i class="fas fa-phone text-muted"></i> <?= $data['hp_dokter'] ?>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Email</span>
                            <i class="fas fa-envelope text-muted"></i> <?= $data['email_dokter'] ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rekam Medis Konsultasi -->
        <div class="detail-card">
            <div class="section-header">
                <i class="fas fa-notes-medical"></i> Rekam Medis Konsultasi
            </div>
            
            <div class="medical-record mb-3">
                <h5><i class="fas fa-heartbeat"></i> Keluhan Pasien</h5>
                <p class="mb-0" style="white-space: pre-line;"><?= $data['keluhan'] ?></p>
            </div>

            <?php if($data['diagnosa']): ?>
            <div class="medical-record mb-3">
                <h5><i class="fas fa-notes-medical"></i> Diagnosa Dokter</h5>
                <p class="mb-0" style="white-space: pre-line;"><?= $data['diagnosa'] ?></p>
            </div>
            <?php endif; ?>

            <?php if($data['resep_obat']): ?>
            <div class="medical-record">
                <h5><i class="fas fa-prescription"></i> Resep Obat</h5>
                <p class="mb-0" style="white-space: pre-line;"><?= $data['resep_obat'] ?></p>
            </div>
            <?php endif; ?>

            <?php if(!$data['diagnosa'] && !$data['resep_obat']): ?>
            <div class="alert alert-warning">
                <i class="fas fa-info-circle"></i> 
                Diagnosa dan resep obat belum tersedia. Status konsultasi masih <strong><?= $data['status_konsul'] ?></strong>
            </div>
            <?php endif; ?>
        </div>

        <!-- Action Buttons -->
        <div class="text-center mb-4 no-print">
            <a href="index.php" class="btn btn-secondary btn-lg" style="border-radius: 25px; padding: 12px 40px;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="update.php?id=<?= $data['id_konsultasi'] ?>" class="btn btn-warning btn-lg" style="border-radius: 25px; padding: 12px 40px;">
                <i class="fas fa-edit"></i> Edit Data
            </a>
        </div>
    </div>

    <!-- Print Button -->
    <button class="print-btn no-print" onclick="window.print()" title="Cetak">
        <i class="fas fa-print"></i>
    </button>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
