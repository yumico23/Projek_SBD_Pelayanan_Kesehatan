<?php
include '../koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data pasien
$query = "SELECT * FROM pasien WHERE id_pasien='$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if(!$data) {
    echo "<script>
            alert('Data tidak ditemukan!');
            window.location.href='index.php';
          </script>";
    exit;
}

// Hitung umur
$tgl_lahir = new DateTime($data['tgl_lahir']);
$today = new DateTime();
$umur = $today->diff($tgl_lahir)->y;

// Ambil riwayat konsultasi
$konsultasi = mysqli_query($koneksi, "SELECT k.*, d.nama_dokter, d.spesialisasi 
                                       FROM konsultasi k 
                                       JOIN dokter d ON k.id_dokter = d.id_dokter 
                                       WHERE k.id_pasien='$id' 
                                       ORDER BY k.tgl_konsultasi DESC LIMIT 5");

// Ambil riwayat transaksi obat
$transaksi = mysqli_query($koneksi, "SELECT t.*, o.nama_obat 
                                      FROM transaksi_obat t 
                                      JOIN obat o ON t.id_obat = o.id_obat 
                                      WHERE t.id_pasien='$id' 
                                      ORDER BY t.datetime_transaksi DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pasien</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            color: #667eea;
            margin: 0 auto 20px;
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
    </style>
</head>
<body>
    <div class="container">
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-avatar">
                <i class="fas fa-user"></i>
            </div>
            <h2 class="text-center mb-2"><?= $data['nama_pasien'] ?></h2>
            <p class="text-center mb-0">
                <span class="badge badge-light badge-lg"><?= $data['id_pasien'] ?></span>
            </p>
        </div>

        <!-- Informasi Pribadi -->
        <div class="detail-card">
            <h4 class="mb-4"><i class="fas fa-user-circle text-primary"></i> Informasi Pribadi</h4>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="info-row">
                        <div class="info-label">Email</div>
                        <div><i class="fas fa-envelope text-muted"></i> <?= $data['email'] ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">No. HP</div>
                        <div><i class="fas fa-phone text-muted"></i> <?= $data['no_hp'] ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Tanggal Lahir</div>
                        <div><i class="fas fa-calendar text-muted"></i> <?= formatTanggalIndo($data['tgl_lahir']) ?> (<?= $umur ?> tahun)</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-row">
                        <div class="info-label">Jenis Kelamin</div>
                        <div>
                            <?php if($data['jenis_kelamin'] == 'Laki-laki'): ?>
                                <span class="badge badge-primary"><i class="fas fa-mars"></i> Laki-laki</span>
                            <?php else: ?>
                                <span class="badge badge-danger"><i class="fas fa-venus"></i> Perempuan</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Golongan Darah</div>
                        <div><span class="badge badge-warning"><?= $data['gol_darah'] ?></span></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Alamat</div>
                        <div><i class="fas fa-map-marker-alt text-muted"></i> <?= $data['alamat'] ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Riwayat Konsultasi -->
        <div class="detail-card">
            <h4 class="mb-4"><i class="fas fa-stethoscope text-success"></i> Riwayat Konsultasi (5 Terakhir)</h4>
            <?php if(mysqli_num_rows($konsultasi) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Dokter</th>
                                <th>Keluhan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($k = mysqli_fetch_assoc($konsultasi)): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($k['tgl_konsultasi'])) ?></td>
                                <td><?= $k['nama_dokter'] ?><br><small class="text-muted"><?= $k['spesialisasi'] ?></small></td>
                                <td><?= substr($k['keluhan'], 0, 50) ?>...</td>
                                <td>
                                    <?php
                                    $badge_class = [
                                        'Pending' => 'warning',
                                        'Selesai' => 'success',
                                        'Batal' => 'danger'
                                    ];
                                    echo "<span class='badge badge-".$badge_class[$k['status_konsul']]."'>".$k['status_konsul']."</span>";
                                    ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted text-center py-4">Belum ada riwayat konsultasi</p>
            <?php endif; ?>
        </div>

        <!-- Riwayat Transaksi -->
        <div class="detail-card">
            <h4 class="mb-4"><i class="fas fa-shopping-cart text-info"></i> Riwayat Transaksi Obat (5 Terakhir)</h4>
            <?php if(mysqli_num_rows($transaksi) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Obat</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($t = mysqli_fetch_assoc($transaksi)): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($t['datetime_transaksi'])) ?></td>
                                <td><?= $t['nama_obat'] ?></td>
                                <td><?= $t['jumlah_obat'] ?></td>
                                <td><?= formatRupiah($t['total_harga']) ?></td>
                                <td>
                                    <?php
                                    $badge_class = [
                                        'Pending' => 'warning',
                                        'Selesai' => 'success',
                                        'Batal' => 'danger'
                                    ];
                                    echo "<span class='badge badge-".$badge_class[$t['status_transaksi']]."'>".$t['status_transaksi']."</span>";
                                    ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted text-center py-4">Belum ada riwayat transaksi</p>
            <?php endif; ?>
        </div>

        <!-- Action Buttons -->
        <div class="text-center mb-4">
            <a href="index.php" class="btn btn-secondary btn-lg" style="border-radius: 25px; padding: 12px 40px;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="update.php?id=<?= $data['id_pasien'] ?>" class="btn btn-warning btn-lg" style="border-radius: 25px; padding: 12px 40px;">
                <i class="fas fa-edit"></i> Edit Data
            </a>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>