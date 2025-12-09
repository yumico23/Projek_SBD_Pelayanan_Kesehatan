<?php
include '../koneksi.php';

// Ambil data obat
$query = "SELECT * FROM obat ORDER BY nama_obat ASC";
$result = mysqli_query($koneksi, $query);

// Hitung statistik
$total_jenis = mysqli_num_rows($result);
$total_stok = 0;
$obat_hampir_habis = 0;
mysqli_data_seek($result, 0);
while($row = mysqli_fetch_assoc($result)) {
    $total_stok += $row['stok'];
    if($row['stok'] <= 20) $obat_hampir_habis++;
}
mysqli_data_seek($result, 0);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Obat</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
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
            border-bottom: 3px solid #36b9cc;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        
        .btn-custom {
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 600;
        }
        
        .stats-box {
            background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .stats-box h3 {
            font-size: 2.5rem;
            margin: 10px 0;
        }
        
        .stats-box.warning {
            background: linear-gradient(135deg, #f6c23e 0%, #f4b619 100%);
        }
        
        .stats-box.success {
            background: linear-gradient(135deg, #1cc88a 0%, #17a673 100%);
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
        
        .stok-low {
            background-color: #fff3cd;
        }
        
        .stok-critical {
            background-color: #f8d7da;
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
    <div class="container">
        <div class="container-card">
            <!-- Header -->
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2><i class="fas fa-pills text-info"></i> Data Obat</h2>
                        <p class="text-muted mb-0">Kelola stok dan informasi obat</p>
                    </div>
                    <a href="../index.php" class="btn btn-secondary btn-custom">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <!-- Statistik -->
            <div class="row">
                <div class="col-md-4">
                    <div class="stats-box">
                        <i class="fas fa-capsules fa-2x mb-2"></i>
                        <h3><?= $total_jenis ?></h3>
                        <p class="mb-0">Jenis Obat</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-box success">
                        <i class="fas fa-boxes fa-2x mb-2"></i>
                        <h3><?= $total_stok ?></h3>
                        <p class="mb-0">Total Stok</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-box warning">
                        <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                        <h3><?= $obat_hampir_habis ?></h3>
                        <p class="mb-0">Stok Menipis</p>
                    </div>
                </div>
            </div>

            <!-- Filter Box -->
            <div class="filter-box">
                <form method="GET" action="">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label><i class="fas fa-search"></i> Cari Obat</label>
                                <input type="text" class="form-control" name="search" 
                                       placeholder="Nama obat..." value="<?= $_GET['search'] ?? '' ?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-2">
                                <label><i class="fas fa-filter"></i> Kategori</label>
                                <select class="form-control" name="kategori">
                                    <option value="">Semua Kategori</option>
                                    <option value="Analgesik" <?= (isset($_GET['kategori']) && $_GET['kategori']=='Analgesik') ? 'selected' : '' ?>>Analgesik</option>
                                    <option value="Antibiotik" <?= (isset($_GET['kategori']) && $_GET['kategori']=='Antibiotik') ? 'selected' : '' ?>>Antibiotik</option>
                                    <option value="Antipiretik" <?= (isset($_GET['kategori']) && $_GET['kategori']=='Antipiretik') ? 'selected' : '' ?>>Antipiretik</option>
                                    <option value="Antihistamin" <?= (isset($_GET['kategori']) && $_GET['kategori']=='Antihistamin') ? 'selected' : '' ?>>Antihistamin</option>
                                    <option value="Vitamin" <?= (isset($_GET['kategori']) && $_GET['kategori']=='Vitamin') ? 'selected' : '' ?>>Vitamin</option>
                                    <option value="Suplemen" <?= (isset($_GET['kategori']) && $_GET['kategori']=='Suplemen') ? 'selected' : '' ?>>Suplemen</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-2">
                                <label><i class="fas fa-sort-amount-down"></i> Stok</label>
                                <select class="form-control" name="stok_filter">
                                    <option value="">Semua Stok</option>
                                    <option value="low" <?= (isset($_GET['stok_filter']) && $_GET['stok_filter']=='low') ? 'selected' : '' ?>>Stok Menipis (≤20)</option>
                                    <option value="available" <?= (isset($_GET['stok_filter']) && $_GET['stok_filter']=='available') ? 'selected' : '' ?>>Stok Tersedia (>20)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-info btn-sm">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    <?php if(isset($_GET['search']) || isset($_GET['kategori']) || isset($_GET['stok_filter'])): ?>
                        <a href="index.php" class="btn btn-sm btn-secondary">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Button Tambah -->
            <div class="mb-4">
                <a href="create.php" class="btn btn-info btn-custom">
                    <i class="fas fa-plus-circle"></i> Tambah Obat Baru
                </a>
            </div>

            <!-- Alert -->
            <?php if(isset($_GET['status'])): ?>
                <?php if($_GET['status'] == 'success'): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> 
                        <strong>Berhasil!</strong> <?= $_GET['message'] ?? 'Operasi berhasil dilakukan.' ?>
                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                <?php elseif($_GET['status'] == 'error'): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> 
                        <strong>Gagal!</strong> <?= $_GET['message'] ?? 'Terjadi kesalahan.' ?>
                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <?php if($obat_hampir_habis > 0): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> 
                    <strong>Perhatian!</strong> Ada <?= $obat_hampir_habis ?> jenis obat dengan stok menipis (≤20). Segera lakukan pengadaan!
                </div>
            <?php endif; ?>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">ID Obat</th>
                            <th width="20%">Nama Obat</th>
                            <th width="15%">Kategori</th>
                            <th width="10%">Stok</th>
                            <th width="12%">Harga</th>
                            <th width="20%">Deskripsi</th>
                            <th width="8%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Apply filter
                        $where = [];
                        if(isset($_GET['search']) && $_GET['search'] != '') {
                            $search = mysqli_real_escape_string($koneksi, $_GET['search']);
                            $where[] = "nama_obat LIKE '%$search%'";
                        }
                        if(isset($_GET['kategori']) && $_GET['kategori'] != '') {
                            $where[] = "kategori_obat = '".$_GET['kategori']."'";
                        }
                        if(isset($_GET['stok_filter']) && $_GET['stok_filter'] == 'low') {
                            $where[] = "stok <= 20";
                        } elseif(isset($_GET['stok_filter']) && $_GET['stok_filter'] == 'available') {
                            $where[] = "stok > 20";
                        }
                        
                        $where_clause = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";
                        
                        $query = "SELECT * FROM obat $where_clause ORDER BY nama_obat ASC";
                        $result = mysqli_query($koneksi, $query);
                        
                        $no = 1;
                        while($row = mysqli_fetch_assoc($result)): 
                            $row_class = '';
                            if($row['stok'] <= 10) {
                                $row_class = 'stok-critical';
                            } elseif($row['stok'] <= 20) {
                                $row_class = 'stok-low';
                            }
                        ?>
                        <tr class="<?= $row_class ?>">
                            <td class="text-center"><?= $no++ ?></td>
                            <td><span class="badge badge-info badge-custom"><?= $row['id_obat'] ?></span></td>
                            <td><strong><?= $row['nama_obat'] ?></strong></td>
                            <td>
                                <span class="badge badge-secondary badge-custom">
                                    <?= $row['kategori_obat'] ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if($row['stok'] <= 10): ?>
                                    <span class="badge badge-danger badge-custom">
                                        <i class="fas fa-exclamation-circle"></i> <?= $row['stok'] ?>
                                    </span>
                                <?php elseif($row['stok'] <= 20): ?>
                                    <span class="badge badge-warning badge-custom">
                                        <i class="fas fa-exclamation-triangle"></i> <?= $row['stok'] ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-success badge-custom">
                                        <i class="fas fa-check-circle"></i> <?= $row['stok'] ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td><?= formatRupiah($row['harga']) ?></td>
                            <td>
                                <?= strlen($row['deskripsi_obat']) > 40 ? substr($row['deskripsi_obat'], 0, 40) . '...' : $row['deskripsi_obat'] ?>
                            </td>
                            <td class="action-buttons">
                                <a href="detail.php?id=<?= $row['id_obat'] ?>" 
                                   class="btn btn-info btn-sm" 
                                   title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="update.php?id=<?= $row['id_obat'] ?>" 
                                   class="btn btn-warning btn-sm" 
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete.php?id=<?= $row['id_obat'] ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Yakin ingin menghapus obat ini?')"
                                   title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        
                        <?php if(mysqli_num_rows($result) == 0): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-capsules fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada data obat</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Keterangan -->
            <div class="mt-3">
                <p class="text-muted mb-2">
                    <i class="fas fa-info-circle"></i> 
                    Total: <strong><?= mysqli_num_rows($result) ?></strong> obat ditampilkan
                </p>
                <p class="text-muted mb-0">
                    <strong>Keterangan Stok:</strong><br>
                    <span class="badge badge-danger">Kritis</span> Stok ≤ 10 | 
                    <span class="badge badge-warning">Menipis</span> Stok ≤ 20 | 
                    <span class="badge badge-success">Aman</span> Stok > 20
                </p>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>