<?php
include '../koneksi.php';

// Ambil data konsultasi dengan join ke pasien dan dokter
$query = "SELECT k.*, p.nama_pasien, p.gol_darah, d.nama_dokter, d.spesialisasi 
          FROM konsultasi k 
          JOIN pasien p ON k.id_pasien = p.id_pasien 
          JOIN dokter d ON k.id_dokter = d.id_dokter 
          ORDER BY k.tgl_konsul DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Konsultasi</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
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
            border-bottom: 3px solid #4e73df;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        
        .btn-custom {
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 600;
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
        
        .status-pending {
            background: #f6c23e;
            color: white;
        }
        
        .status-selesai {
            background: #1cc88a;
            color: white;
        }
        
        .status-batal {
            background: #e74a3b;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="container-card">
            <!-- Header -->
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2><i class="fas fa-stethoscope text-primary"></i> Data Konsultasi</h2>
                        <p class="text-muted mb-0">Kelola konsultasi pasien dengan dokter</p>
                    </div>
                    <a href="../index.php" class="btn btn-secondary btn-custom">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <!-- Filter Box -->
            <div class="filter-box">
                <form method="GET" action="">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label><i class="fas fa-filter"></i> Filter Status</label>
                                <select class="form-control" name="status" onchange="this.form.submit()">
                                    <option value="">Semua Status</option>
                                    <option value="Pending" <?= isset($_GET['status']) && $_GET['status']=='Pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="Selesai" <?= isset($_GET['status']) && $_GET['status']=='Selesai' ? 'selected' : '' ?>>Selesai</option>
                                    <option value="Batal" <?= isset($_GET['status']) && $_GET['status']=='Batal' ? 'selected' : '' ?>>Batal</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label><i class="fas fa-calendar"></i> Dari Tanggal</label>
                                <input type="date" class="form-control" name="dari" value="<?= $_GET['dari'] ?? '' ?>" onchange="this.form.submit()">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label><i class="fas fa-calendar"></i> Sampai Tanggal</label>
                                <input type="date" class="form-control" name="sampai" value="<?= $_GET['sampai'] ?? '' ?>" onchange="this.form.submit()">
                            </div>
                        </div>
                    </div>
                    <?php if(isset($_GET['status']) || isset($_GET['dari']) || isset($_GET['sampai'])): ?>
                        <a href="index.php" class="btn btn-sm btn-secondary">
                            <i class="fas fa-redo"></i> Reset Filter
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Button Tambah -->
            <div class="mb-4">
                <a href="create.php" class="btn btn-primary btn-custom">
                    <i class="fas fa-plus-circle"></i> Buat Konsultasi Baru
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
                            <th width="5%">No</th>
                            <th width="10%">ID</th>
                            <th width="12%">Tanggal</th>
                            <th width="15%">Pasien</th>
                            <th width="15%">Dokter</th>
                            <th width="20%">Keluhan</th>
                            <th width="10%">Status</th>
                            <th width="13%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Apply filter
                        $where = [];
                        if(isset($_GET['status']) && $_GET['status'] != '') {
                            $where[] = "k.status_konsul = '".$_GET['status']."'";
                        }
                        if(isset($_GET['dari']) && $_GET['dari'] != '') {
                            $where[] = "DATE(k.tgl_konsultasi) >= '".$_GET['dari']."'";
                        }
                        if(isset($_GET['sampai']) && $_GET['sampai'] != '') {
                            $where[] = "DATE(k.tgl_konsul) <= '".$_GET['sampai']."'";
                        }
                        
                        $where_clause = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";
                        
                        $query = "SELECT k.*, p.nama_pasien, p.gol_darah, d.nama_dokter, d.spesialisasi 
                                  FROM konsultasi k 
                                  JOIN pasien p ON k.id_pasien = p.id_pasien 
                                  JOIN dokter d ON k.id_dokter = d.id_dokter 
                                  $where_clause
                                  ORDER BY k.tgl_konsul DESC";
                        $result = mysqli_query($koneksi, $query);
                        
                        $no = 1;
                        while($row = mysqli_fetch_assoc($result)): 
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><span class="badge badge-primary badge-custom"><?= $row['id_konsultasi'] ?></span></td>
                            <td>
                                <?= date('d/m/Y', strtotime($row['tgl_konsul'])) ?>
                                <br>
                                <small class="text-muted"><?= date('H:i', strtotime($row['tgl_konsul'])) ?> WIB</small>
                            </td>
                            <td>
                                <strong><?= $row['nama_pasien'] ?></strong>
                                <br>
                                <small><span class="badge badge-warning"><?= $row['gol_darah'] ?></span></small>
                            </td>
                            <td>
                                <?= $row['nama_dokter'] ?>
                                <br>
                                <small class="text-muted"><?= $row['spesialisasi'] ?></small>
                            </td>
                            <td><?= strlen($row['keluhan']) > 50 ? substr($row['keluhan'], 0, 50) . '...' : $row['keluhan'] ?></td>
                            <td>
                                <?php
                                $status_class = [
                                    'Pending' => 'warning',
                                    'Selesai' => 'success',
                                    'Batal' => 'danger'
                                ];
                                ?>
                                <span class="badge badge-<?= $status_class[$row['status_konsul']] ?> badge-custom">
                                    <?= $row['status_konsul'] ?>
                                </span>
                            </td>
                            <td class="action-buttons">
                                <a href="detail.php?id=<?= $row['id_konsultasi'] ?>" 
                                   class="btn btn-info btn-sm" 
                                   title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="update.php?id=<?= $row['id_konsultasi'] ?>" 
                                   class="btn btn-warning btn-sm" 
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete.php?id=<?= $row['id_konsultasi'] ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Yakin ingin menghapus data konsultasi ini?')"
                                   title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        
                        <?php if(mysqli_num_rows($result) == 0): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada data konsultasi</p>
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
                    Total: <strong><?= mysqli_num_rows($result) ?></strong> konsultasi
                </p>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
