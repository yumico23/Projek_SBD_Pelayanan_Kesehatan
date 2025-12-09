<?php
include '../koneksi.php';

// Ambil data pasien
$query = "SELECT * FROM pasien ORDER BY id_pasien DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            border-bottom: 3px solid #667eea;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="container-card">
            <!-- Header -->
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2><i class="fas fa-user-injured text-primary"></i> Data Pasien</h2>
                        <p class="text-muted mb-0">Kelola informasi pasien terdaftar</p>
                    </div>
                    <a href="../index.php" class="btn btn-secondary btn-custom">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <!-- Button Tambah -->
            <div class="mb-4">
                <a href="create.php" class="btn btn-primary btn-custom">
                    <i class="fas fa-plus-circle"></i> Tambah Pasien Baru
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

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">ID Pasien</th>
                            <th width="15%">Nama</th>
                            <th width="15%">Email</th>
                            <th width="12%">No. HP</th>
                            <th width="10%">Tgl Lahir</th>
                            <th width="10%">Jenis Kelamin</th>
                            <th width="8%">Gol. Darah</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($row = mysqli_fetch_assoc($result)): 
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><span class="badge badge-info badge-custom"><?= $row['id_pasien'] ?></span></td>
                            <td><?= $row['nama_pasien'] ?></td>
                            <td><i class="fas fa-envelope text-muted"></i> <?= $row['email'] ?></td>
                            <td><i class="fas fa-phone text-muted"></i> <?= $row['no_hp'] ?></td>
                            <td><?= formatTanggalIndo($row['tgl_lahir']) ?></td>
                            <td>
                                <?php if($row['jenis_kelamin'] == 'Laki-laki'): ?>
                                    <span class="badge badge-primary badge-custom">
                                        <i class="fas fa-mars"></i> Laki-laki
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-danger badge-custom">
                                        <i class="fas fa-venus"></i> Perempuan
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge badge-warning badge-custom"><?= $row['gol_darah'] ?></span></td>
                            <td class="action-buttons">
                                <a href="detail.php?id=<?= $row['id_pasien'] ?>" 
                                   class="btn btn-info btn-sm" 
                                   title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="update.php?id=<?= $row['id_pasien'] ?>" 
                                   class="btn btn-warning btn-sm" 
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete.php?id=<?= $row['id_pasien'] ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Yakin ingin menghapus data ini?')"
                                   title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        
                        <?php if(mysqli_num_rows($result) == 0): ?>
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada data pasien</p>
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
                    Total: <strong><?= mysqli_num_rows($result) ?></strong> pasien terdaftar
                </p>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>