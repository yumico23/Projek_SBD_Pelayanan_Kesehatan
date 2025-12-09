<?php
include '../koneksi.php';

// Ambil data transaksi dengan join
$query = "SELECT t.*, p.nama_pasien, o.nama_obat 
          FROM transaksi_obat t 
          JOIN pasien p ON t.id_pasien = p.id_pasien 
          JOIN obat o ON t.id_obat = o.id_obat 
          ORDER BY t.tanggal_transaksi DESC";
$result = mysqli_query($koneksi, $query);

// Hitung statistik
$stats_query = mysqli_query($koneksi, "SELECT 
    COUNT(*) as total_transaksi,
    SUM(CASE WHEN status_transaksi='Selesai' THEN total_harga ELSE 0 END) as total_pendapatan,
    SUM(CASE WHEN status_transaksi='Pending' THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN status_transaksi='Selesai' THEN 1 ELSE 0 END) as selesai
    FROM transaksi_obat");
$stats = mysqli_fetch_assoc($stats_query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Obat</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        
        .container-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }
        
        .page-header {
            border-bottom: 3px solid #e74a3b;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        
        .btn-custom {
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 600;
        }
        
        .stats-box {
            background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            text-align: center;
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
        
        .stats-box.info {
            background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
        }
        
        .table-hover tbody tr:hover {
            background-color: #f8f9fc;
            transform: scale(1.01);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .badge-custom {
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .action-buttons .btn {
            margin: 0 2px;
            border-radius: 20px;
        }
        
        .filter-box {
            background: #f8f9fc;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container-fluid" style="max-width: 1400px;">
        <div class="container-card">
            <!-- Header -->
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2><i class="fas fa-shopping-cart text-danger"></i> Transaksi Obat</h2>
                        <p class="text-muted mb-0">Kelola penjualan dan pembelian obat</p>
                    </div>
                    <a href="../index.php" class="btn btn-secondary btn-custom">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <!-- Statistik -->
            <div class="row">
                <div class="col-md-3">
                    <div class="stats-box">
                        <i class="fas fa-receipt fa-2x mb-2"></i>
                        <h3><?= $stats['total_transaksi'] ?></h3>
                        <p class="mb-0">Total Transaksi</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-box success">
                        <i class="fas fa-money-bill-wave fa-2x mb-2"></i>
                        <h3 style="font-size: 1.3rem;"><?= formatRupiah($stats['total_pendapatan']) ?></h3>
                        <p class="mb-0">Total Pendapatan</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-box warning">
                        <i class="fas fa-clock fa-2x mb-2"></i>
                        <h3><?= $stats['pending'] ?></h3>
                        <p class="mb-0">Pending</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-box info">
                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                        <h3><?= $stats['selesai'] ?></h3>
                        <p class="mb-0">Selesai</p>
                    </div>
                </div>
            </div>

            <!-- Filter Box -->
            <div class="filter-box">
                <form method="GET" action="">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group mb-2">
                                <label><i class="fas fa-filter"></i> Status</label>
                                <select class="form-control" name="status" onchange="this.form.submit()">
                                    <option value="">Semua Status</option>
                                    <option value="Pending" <?= (isset($_GET['status']) && $_GET['status']=='Pending') ? 'selected' : '' ?>>Pending</option>
                                    <option value="Selesai" <?= (isset($_GET['status']) && $_GET['status']=='Selesai') ? 'selected' : '' ?>>Selesai</option>
                                    <option value="Batal" <?= (isset($_GET['status']) && $_GET['status']=='Batal') ? 'selected' : '' ?>>Batal</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-2">
                                <label><i class="fas fa-calendar"></i> Dari Tanggal</label>
                                <input type="date" class="form-control" name="dari" value="<?= $_GET['dari'] ?? '' ?>" onchange="this.form.submit()">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-2">
                                <label><i class="fas fa-calendar"></i> Sampai Tanggal</label>
                                <input type="date" class="form-control" name="sampai" value="<?= $_GET['sampai'] ?? '' ?>" onchange="this.form.submit()">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-2">
                                <label><i class="fas fa-credit-card"></i> Metode Bayar</label>
                                <select class="form-control" name="metode" onchange="this.form.submit()">
                                    <option value="">Semua Metode</option>
                                    <option value="Cash" <?= (isset($_GET['metode']) && $_GET['metode']=='Cash') ? 'selected' : '' ?>>Cash</option>
                                    <option value="Transfer" <?= (isset($_GET['metode']) && $_GET['metode']=='Transfer') ? 'selected' : '' ?>>Transfer</option>
                                    <option value="Debit" <?= (isset($_GET['metode']) && $_GET['metode']=='Debit') ? 'selected' : '' ?>>Debit</option>
                                    <option value="E-Wallet" <?= (isset($_GET['metode']) && $_GET['metode']=='E-Wallet') ? 'selected' : '' ?>>E-Wallet</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <?php if(isset($_GET['status']) || isset($_GET['dari']) || isset($_GET['sampai']) || isset($_GET['metode'])): ?>
                        <a href="index.php" class="btn btn-sm btn-secondary">
                            <i class="fas fa-redo"></i> Reset Filter
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Button Tambah -->
            <div class="mb-4">
                <a href="create.php" class="btn btn-danger btn-custom">
                    <i class="fas fa-plus-circle"></i> Transaksi Baru
                </a>
            </div>

            <!-- Alert -->
            <?php if(isset($_GET['status_msg'])): ?>
                <?php if($_GET['status_msg'] == 'success'): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> 
                        <strong>Berhasil!</strong> <?= $_GET['message'] ?? 'Operasi berhasil dilakukan.' ?>
                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                <?php elseif($_GET['status_msg'] == 'error'): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> 
                        <strong>Gagal!</strong> <?= $_GET['message'] ?? 'Terjadi kesalahan.' ?>
                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th width="4%">No</th>
                            <th width="9%">ID Transaksi</th>
                            <th width="11%">Tanggal</th>
                            <th width="13%">Pasien</th>
                            <th width="15%">Obat</th>
                            <th width="7%">Jumlah</th>
                            <th width="11%">Total Harga</th>
                            <th width="10%">Metode</th>
                            <th width="9%">Status</th>
                            <th width="11%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Apply filter
                        $where = [];
                        if(isset($_GET['status']) && $_GET['status'] != '') {
                            $where[] = "t.status_transaksi = '".$_GET['status']."'";
                        }
                        if(isset($_GET['dari']) && $_GET['dari'] != '') {
                            $where[] = "DATE(t.tanggal_transaksi) >= '".$_GET['dari']."'";
                        }
                        if(isset($_GET['sampai']) && $_GET['sampai'] != '') {
                            $where[] = "DATE(t.tanggal_transaksi) <= '".$_GET['sampai']."'";
                        }
                        if(isset($_GET['metode']) && $_GET['metode'] != '') {
                            $where[] = "t.metode_bayar = '".$_GET['metode']."'";
                        }
                        
                        $where_clause = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";
                        
                        $query = "SELECT t.*, p.nama_pasien, o.nama_obat 
                                  FROM transaksi_obat t 
                                  JOIN pasien p ON t.id_pasien = p.id_pasien 
                                  JOIN obat o ON t.id_obat = o.id_obat 
                                  $where_clause
                                  ORDER BY t.tanggal_transaksi DESC";
                        $result = mysqli_query($koneksi, $query);
                        
                        $no = 1;
                        while($row = mysqli_fetch_assoc($result)): 
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><span class="badge badge-danger badge-custom"><?= $row['id_transaksi'] ?></span></td>
                            <td>
                                <?= date('d/m/Y', strtotime($row['tanggal_transaksi'])) ?>
                                <br>
                                <small class="text-muted"><?= date('H:i', strtotime($row['tanggal_transaksi'])) ?> WIB</small>
                            </td>
                            <td><strong><?= $row['nama_pasien'] ?></strong></td>
                            <td><?= $row['nama_obat'] ?></td>
                            <td class="text-center">
                                <span class="badge badge-info badge-custom"><?= $row['jumlah_obat'] ?></span>
                            </td>
                            <td><strong><?= formatRupiah($row['total_harga']) ?></strong></td>
                            <td>
                                <?php
                                $metode_icon = [
                                    'Cash' => 'money-bill-wave',
                                    'Transfer' => 'exchange-alt',
                                    'Debit' => 'credit-card',
                                    'E-Wallet' => 'mobile-alt'
                                ];
                                ?>
                                <i class="fas fa-<?= $metode_icon[$row['metode_bayar']] ?>"></i> 
                                <?= $row['metode_bayar'] ?>
                            </td>
                            <td>
                                <?php
                                $status_class = [
                                    'Pending' => 'warning',
                                    'Selesai' => 'success',
                                    'Batal' => 'danger'
                                ];
                                ?>
                                <span class="badge badge-<?= $status_class[$row['status_transaksi']] ?> badge-custom">
                                    <?= $row['status_transaksi'] ?>
                                </span>
                            </td>
                            <td class="action-buttons">
                                <a href="detail.php?id=<?= $row['id_transaksi'] ?>" 
                                   class="btn btn-info btn-sm" 
                                   title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="update.php?id=<?= $row['id_transaksi'] ?>" 
                                   class="btn btn-warning btn-sm" 
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete.php?id=<?= $row['id_transaksi'] ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Yakin ingin menghapus transaksi ini?')"
                                   title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        
                        <?php if(mysqli_num_rows($result) == 0): ?>
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada data transaksi</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Info -->
            <div class="mt-3">
                <p class="text-muted mb-0">
                    <i class="fas fa-info-circle"></i> 
                    Total: <strong><?= mysqli_num_rows($result) ?></strong> transaksi ditampilkan
                </p>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>