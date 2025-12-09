<?php
include '../koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data obat
$query = "SELECT * FROM obat WHERE id_obat='$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if(!$data) {
    echo "<script>
            alert('Data tidak ditemukan!');
            window.location.href='index.php';
          </script>";
    exit;
}

// Ambil riwayat transaksi obat ini
$transaksi = mysqli_query($koneksi, "SELECT t.*, p.nama_pasien 
                                      FROM transaksi_obat t 
                                      JOIN pasien p ON t.id_pasien = p.id_pasien 
                                      WHERE t.id_obat='$id' 
                                      ORDER BY t.datetime_transaksi DESC 
                                      LIMIT 10");

// Hitung statistik
$total_transaksi = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM transaksi_obat WHERE id_obat='$id'"));
$total_terjual = 0;
$total_pendapatan = 0;

$stats_query = mysqli_query($koneksi, "SELECT SUM(jumlah_obat) as total_qty, SUM(total_harga) as total_income 
                                        FROM transaksi_obat 
                                        WHERE id_obat='$id' AND status_transaksi='Selesai'");
$stats = mysqli_fetch_assoc($stats_query);
$total_terjual = $stats['total_qty'] ?? 0;
$total_pendapatan = $stats['total_income'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Obat</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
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
        
        .header-obat {
            background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        
        .obat-icon {
            width: 120px;
            height: 120px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: #36b9cc;
            margin: 0 auto 20px;
            border: 5px solid rgba(255,255,255,0.3);
        }
        
        .info-section {
            background: #f8f9fc;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .info-row {
            padding: 12px 0;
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
        
        .stats-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 15px;
        }
        
        .stats-box h3 {
            font-size: 2rem;
            margin: 10px 0;
        }
        
        .stats-box.success {
            background: linear-gradient(135deg, #1cc88a 0%, #17a673 100%);
        }
        
        .stats-box.warning {
            background: linear-gradient(135deg, #f6c23e 0%, #f4b619 100%);
        }
        
        .stok-indicator {
            font-size: 3rem;
            font-weight: 700;
            text-align: center;
            padding: 30px;
            border-radius: 15px;
            margin: 20px 0;
        }
        
        .stok-critical {
            background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%);
            color: white;
        }
        
        .stok-low {
            background: linear-gradient(135deg, #f6c23e 0%, #f4b619 100%);
            color: white;
        }
        
        .stok-safe {
            background: linear-gradient(135deg, #1cc88a 0%, #17a673 100%);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Obat -->
        <div class="header-obat">
            <div class="obat-icon">
                <i class="fas fa-pills"></i>
            </div>
            <h2 class="text-center mb-2"><?= $data['nama_obat'] ?></h2>
            <p class="text-center mb-3">
                <span class="badge badge-light" style="font-size: 1.1rem; padding: 10px 20px;">
                    <i class="fas fa-tag"></i> <?= $data['kategori_obat'] ?>
                </span>
            </p>
            <p class="text-center mb-0">
                <span class="badge badge-info" style="font-size: 1rem; padding: 8px 15px;">
                    <?= $data['id_obat'] ?>
                </span>
            </p>
        </div>

        <div class="row">
            <!-- Informasi Obat -->
            <div class="col-md-8">
                <div class="detail-card">
                    <h4 class="mb-4"><i class="fas fa-info-circle text-info"></i> Informasi Obat</h4>
                    
                    <div class="info-section">
                        <div class="info-row">
                            <span class="info-label">Nama Obat</span>
                            <strong><?= $data['nama_obat'] ?></strong>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Kategori</span>
                            <span class="badge badge-secondary badge-pill"><?= $data['kategori_obat'] ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Harga per Unit</span>
                            <strong class="text-success"><?= formatRupiah($data['harga']) ?></strong>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Nilai Stok Total</span>
                            <strong class="text-primary">
                                <?= formatRupiah($data['stok'] * $data['harga']) ?>
                            </strong>
                        </div>
                    </div>

                    <h5 class="mt-4 mb-3"><i class="fas fa-file-medical-alt"></i> Deskripsi</h5>
                    <div class="alert alert-info">
                        <?= nl2br($data['deskripsi_obat']) ?>
                    </div>
                </div>

                <!-- Riwayat Transaksi -->
                <div class="detail-card">
                    <h4 class="mb-4"><i class="fas fa-history text-success"></i> Riwayat Transaksi (10 Terakhir)</h4>
                    <?php if(mysqli_num_rows($transaksi) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Pasien</th>
                                        <th>Jumlah</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($t = mysqli_fetch_assoc($transaksi)): ?>
                                    <tr>
                                        <td><?= date('d/m/Y H:i', strtotime($t['datetime_transaksi'])) ?></td>
                                        <td><?= $t['nama_pasien'] ?></td>
                                        <td><?= $t['jumlah_obat'] ?> unit</td>
                                        <td><?= formatRupiah($t['total_harga']) ?></td>
                                        <td>
                                            <?php
                                            $badge_class = [
                                                'Pending' => 'warning',
                                                'Selesai' => 'success',
                                                'Batal' => 'danger'
                                            ];
                                            ?>
                                            <span class="badge badge-<?= $badge_class[$t['status_transaksi']] ?>">
                                                <?= $t['status_transaksi'] ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada transaksi</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Stok & Statistik -->
            <div class="col-md-4">
                <!-- Indikator Stok -->
                <div class="detail-card">
                    <h5 class="text-center mb-3"><i class="fas fa-warehouse"></i> Status Stok</h5>
                    <div class="stok-indicator <?= $data['stok'] <= 10 ? 'stok-critical' : ($data['stok'] <= 20 ? 'stok-low' : 'stok-safe') ?>">
                        <div><?= $data['stok'] ?></div>
                        <small style="font-size: 1rem;">UNIT</small>
                        <hr style="border-color: rgba(255,255,255,0.3); margin: 15px 0;">
                        <div style="font-size: 1.2rem;">
                            <?php if($data['stok'] <= 10): ?>
                                <i class="fas fa-exclamation-circle"></i> KRITIS
                            <?php elseif($data['stok'] <= 20): ?>
                                <i class="fas fa-exclamation-triangle"></i> MENIPIS
                            <?php else: ?>
                                <i class="fas fa-check-circle"></i> AMAN
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if($data['stok'] <= 20): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-bell"></i> 
                            <strong>Peringatan!</strong> Segera lakukan pengadaan ulang!
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Statistik Penjualan -->
                <div class="detail-card">
                    <h5 class="mb-3"><i class="fas fa-chart-line"></i> Statistik</h5>
                    
                    <div class="stats-box">
                        <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                        <h3><?= $total_transaksi ?></h3>
                        <p class="mb-0">Total Transaksi</p>
                    </div>
                    
                    <div class="stats-box success">
                        <i class="fas fa-box fa-2x mb-2"></i>
                        <h3><?= $total_terjual ?></h3>
                        <p class="mb-0">Unit Terjual</p>
                    </div>
                    
                    <div class="stats-box warning">
                        <i class="fas fa-money-bill-wave fa-2x mb-2"></i>
                        <h3 style="font-size: 1.3rem;"><?= formatRupiah($total_pendapatan) ?></h3>
                        <p class="mb-0">Total Pendapatan</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="text-center mb-4">
            <a href="index.php" class="btn btn-secondary btn-lg" style="border-radius: 25px; padding: 12px 40px;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="update.php?id=<?= $data['id_obat'] ?>" class="btn btn-warning btn-lg" style="border-radius: 25px; padding: 12px 40px;">
                <i class="fas fa-edit"></i> Edit Data
            </a>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>