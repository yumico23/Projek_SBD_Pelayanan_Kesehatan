<?php
include '../koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data transaksi lengkap
$query = "SELECT t.*, 
          p.nama_pasien, p.email as email_pasien, p.no_hp as hp_pasien, p.alamat,
          o.nama_obat, o.kategori_obat, o.deskripsi_obat, o.harga
          FROM transaksi_obat t 
          JOIN pasien p ON t.id_pasien = p.id_pasien 
          JOIN obat o ON t.id_obat = o.id_obat 
          WHERE t.id_transaksi='$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if(!$data) {
    echo "<script>
            alert('Data tidak ditemukan!');
            window.location.href='index.php';
          </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%);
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
        
        .header-transaksi {
            background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        
        .invoice-icon {
            width: 120px;
            height: 120px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: #e74a3b;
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
        
        .price-breakdown {
            background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
        }
        
        .price-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.3);
        }
        
        .price-row:last-child {
            border-bottom: none;
            font-size: 1.8rem;
            font-weight: 700;
            margin-top: 10px;
        }
        
        .status-badge-large {
            font-size: 1.2rem;
            padding: 12px 30px;
            border-radius: 30px;
        }
        
        .print-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #e74a3b;
            color: white;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            font-size: 1.5rem;
        }
        
        @media print {
            body { background: white; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Transaksi -->
        <div class="header-transaksi">
            <div class="invoice-icon">
                <i class="fas fa-receipt"></i>
            </div>
            <h1 class="text-center mb-3">INVOICE TRANSAKSI</h1>
            <h3 class="text-center mb-3"><?= $data['id_transaksi'] ?></h3>
            <p class="text-center mb-3">
                <?php
                $status_class = [
                    'Pending' => 'warning',
                    'Selesai' => 'success',
                    'Batal' => 'danger'
                ];
                ?>
                <span class="badge badge-<?= $status_class[$data['status_transaksi']] ?> status-badge-large">
                    <?= $data['status_transaksi'] ?>
                </span>
            </p>
            <p class="text-center mb-0">
                <i class="fas fa-calendar-alt"></i> 
                <?= formatTanggalIndo(date('Y-m-d', strtotime($data['datetime_transaksi']))) ?>
                <br>
                <i class="fas fa-clock"></i> 
                <?= date('H:i', strtotime($data['datetime_transaksi'])) ?> WIB
            </p>
        </div>

        <div class="row">
            <!-- Data Pembeli -->
            <div class="col-md-6">
                <div class="detail-card">
                    <h4 class="mb-4"><i class="fas fa-user-injured text-danger"></i> Data Pembeli</h4>
                    
                    <div class="info-section">
                        <div class="info-row">
                            <span class="info-label">ID Pasien</span>
                            <span class="badge badge-info"><?= $data['id_pasien'] ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Nama</span>
                            <strong><?= $data['nama_pasien'] ?></strong>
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

            <!-- Data Obat -->
            <div class="col-md-6">
                <div class="detail-card">
                    <h4 class="mb-4"><i class="fas fa-pills text-info"></i> Data Obat</h4>
                    
                    <div class="info-section">
                        <div class="info-row">
                            <span class="info-label">ID Obat</span>
                            <span class="badge badge-info"><?= $data['id_obat'] ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Nama Obat</span>
                            <strong><?= $data['nama_obat'] ?></strong>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Kategori</span>
                            <span class="badge badge-secondary"><?= $data['kategori_obat'] ?></span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Harga Satuan</span>
                            <strong><?= formatRupiah($data['harga']) ?></strong>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Deskripsi</span>
                            <?= $data['deskripsi_obat'] ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Transaksi -->
        <div class="detail-card">
            <h4 class="mb-4"><i class="fas fa-file-invoice-dollar text-success"></i> Rincian Transaksi</h4>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="info-section">
                        <div class="info-row">
                            <span class="info-label">Jumlah Pembelian</span>
                            <strong class="text-primary"><?= $data['jumlah_obat'] ?> unit</strong>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Metode Pembayaran</span>
                            <?php
                            $metode_icon = [
                                'Cash' => 'money-bill-wave',
                                'Transfer' => 'exchange-alt',
                                'Debit' => 'credit-card',
                                'E-Wallet' => 'mobile-alt'
                            ];
                            ?>
                            <span>
                                <i class="fas fa-<?= $metode_icon[$data['metode_bayar']] ?>"></i> 
                                <?= $data['metode_bayar'] ?>
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Status Pembayaran</span>
                            <span class="badge badge-<?= $status_class[$data['status_transaksi']] ?>" style="font-size: 1rem; padding: 5px 15px;">
                                <?= $data['status_transaksi'] ?>
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="price-breakdown">
                        <h5 class="mb-3"><i class="fas fa-calculator"></i> Perhitungan</h5>
                        <div class="price-row">
                            <span>Harga Satuan:</span>
                            <span><?= formatRupiah($data['harga']) ?></span>
                        </div>
                        <div class="price-row">
                            <span>Jumlah:</span>
                            <span>× <?= $data['jumlah_obat'] ?></span>
                        </div>
                        <div class="price-row">
                            <span>TOTAL:</span>
                            <span><?= formatRupiah($data['total_harga']) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="text-center mb-4 no-print">
            <a href="index.php" class="btn btn-secondary btn-lg" style="border-radius: 25px; padding: 12px 40px;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="update.php?id=<?= $data['id_transaksi'] ?>" class="btn btn-warning btn-lg" style="border-radius: 25px; padding: 12px 40px;">
                <i class="fas fa-edit"></i> Edit
            </a>
        </div>
    </div>

    <!-- Print Button -->
    <button class="print-btn no-print" onclick="window.print()" title="Cetak Invoice">
        <i class="fas fa-print"></i>
    </button>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
