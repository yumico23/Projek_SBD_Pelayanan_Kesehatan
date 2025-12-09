<?php
include '../koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data dokter
$query = "SELECT * FROM dokter WHERE id_dokter='$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if(!$data) {
    echo "<script>
            alert('Data tidak ditemukan!');
            window.location.href='index.php';
          </script>";
    exit;
}

// Ambil riwayat konsultasi
$konsultasi = mysqli_query($koneksi, "SELECT k.*, p.nama_pasien, p.gol_darah 
                                       FROM konsultasi k 
                                       JOIN pasien p ON k.id_pasien = p.id_pasien 
                                       WHERE k.id_dokter='$id' 
                                       ORDER BY k.tgl_konsultasi DESC LIMIT 10");

// Hitung statistik
$total_konsultasi = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM konsultasi WHERE id_dokter='$id'"));
$konsultasi_selesai = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM konsultasi WHERE id_dokter='$id' AND status_konsul='Selesai'"));
$konsultasi_pending = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM konsultasi WHERE id_dokter='$id' AND status_konsul='Pending'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Dokter</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1cc88a 0%, #36b9cc 100%);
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
        
        .profile-header {
            background: linear-gradient(135deg, #1cc88a 0%, #36b9cc 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: #1cc88a;
            margin: 0 auto 20px;
            border: 5px solid rgba(255,255,255,0.3);
        }
        
        .info-row {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #666;
        }
        
        .badge-lg {
            padding: 10px 20px;
            font-size: 1rem;
        }
        
        .stats-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 15px;
        }
        
        .stats-box h3 {
            font-size: 2.5rem;
            margin: 10px 0;
        }
        
        .stats-box.success {
            background: linear-gradient(135deg, #1cc88a 0%, #36b9cc 100%);
        }
        
        .stats-box.warning {
            background: linear-gradient(135deg, #f6c23e 0%, #f4b619 100%);
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-avatar">
                <i class="fas fa-user-md"></i>
            </div>
            <h2 class="text-center mb-2"><?= $data['nama_dokter'] ?></h2>
            <p class="text-center mb-3">
                <span class="badge badge-light badge-lg">
                    <i class="fas fa-stethoscope"></i> <?= $data['spesialisasi'] ?>
                </span>
            </p>
            <p class="text-center mb-0">
                <span class="badge badge-info badge-lg"><?= $data['id_dokter'] ?></span>
            </p>
        </div>

        <!-- Statistik Konsultasi -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stats-box">
                    <i class="fas fa-clipboard-list fa-2x mb-2"></i>
                    <h3><?= $total_konsultasi ?></h3>
                    <p class="mb-0">Total Konsultasi</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-box success">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <h3><?= $konsultasi_selesai ?></h3>
                    <p class="mb-0">Konsultasi Selesai</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-box warning">
                    <i class="fas fa-clock fa-2x mb-2"></i>
                    <h3><?= $konsultasi_pending ?></h3>
                    <p class="mb-0">Konsultasi Pending</p>
                </div>
            </div>
        </div>

        <!-- Informasi Kontak -->
        <div class="detail-card">
            <h4 class="mb-4"><i class="fas fa-address-card text-success"></i> Informasi Kontak</h4>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="info-row">
                        <div class="info-label">Email</div>
                        <div><i class="fas fa-envelope text-muted"></i> <?= $data['email'] ?></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-row">
                        <div class="info-label">No. HP</div>
                        <div><i class="fas fa-phone text-muted"></i> <?= $data['no_hp'] ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Riwayat Konsultasi -->
        <div class="detail-card">
            <h4 class="mb-4"><i class="fas fa-history text-info"></i> Riwayat Konsultasi (10 Terakhir)</h4>
            <?php if(mysqli_num_rows($konsultasi) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Pasien</th>
                                <th>Keluhan</th>
                                <th>Diagnosa</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($k = mysqli_fetch_assoc($konsultasi)): ?>
                            <tr>
                                <td>
                                    <?= date('d/m/Y', strtotime($k['tgl_konsultasi'])) ?>
                                    <br>
                                    <small class="text-muted"><?= date('H:i', strtotime($k['tgl_konsultasi'])) ?> WIB</small>
                                </td>
                                <td>
                                    <?= $k['nama_pasien'] ?>
                                    <br>
                                    <small class="text-muted">
                                        <span class="badge badge-warning"><?= $k['gol_darah'] ?></span>
                                    </small>
                                </td>
                                <td><?= strlen($k['keluhan']) > 50 ? substr($k['keluhan'], 0, 50) . '...' : $k['keluhan'] ?></td>
                                <td>
                                    <?php if($k['diagnosa']): ?>
                                        <?= strlen($k['diagnosa']) > 50 ? substr($k['diagnosa'], 0, 50) . '...' : $k['diagnosa'] ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $badge_class = [
                                        'Pending' => 'warning',
                                        'Selesai' => 'success',
                                        'Batal' => 'danger'
                                    ];
                                    ?>
                                    <span class="badge badge-<?= $badge_class[$k['status_konsul']] ?>">
                                        <?= $k['status_konsul'] ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada riwayat konsultasi</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Action Buttons -->
        <div class="text-center mb-4">
            <a href="index.php" class="btn btn-secondary btn-lg" style="border-radius: 25px; padding: 12px 40px;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="update.php?id=<?= $data['id_dokter'] ?>" class="btn btn-warning btn-lg" style="border-radius: 25px; padding: 12px 40px;">
                <i class="fas fa-edit"></i> Edit Data
            </a>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>