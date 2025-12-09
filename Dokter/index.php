<?php
include '../koneksi.php';

// Ambil data dokter
$query = "SELECT * FROM dokter ORDER BY id_dokter DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dokter</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1cc88a 0%, #36b9cc 100%);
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
            border-bottom: 3px solid #1cc88a;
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
        
        .doctor-card {
            border-left: 5px solid #1cc88a;
            transition: all 0.3s ease;
        }
        
        .doctor-card:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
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
                        <h2><i class="fas fa-user-md text-success"></i> Data Dokter</h2>
                        <p class="text-muted mb-0">Kelola informasi dokter dan spesialisasi</p>
                    </div>
                    <a href="../index.php" class="btn btn-secondary btn-custom">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <!-- Button Tambah -->
            <div class="mb-4">
                <a href="create.php" class="btn btn-success btn-custom">
                    <i class="fas fa-plus-circle"></i> Tambah Dokter Baru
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
                            <th width="12%">ID Dokter</th>
                            <th width="20%">Nama Dokter</th>
                            <th width="18%">Email</th>
                            <th width="15%">No. HP</th>
                            <th width="18%">Spesialisasi</th>
                            <th width="12%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($row = mysqli_fetch_assoc($result)): 
                        ?>
                        <tr class="doctor-card">
                            <td class="text-center"><?= $no++ ?></td>
                            <td><span class="badge badge-success badge-custom"><?= $row['id_dokter'] ?></span></td>
                            <td>
                                <strong><?= $row['nama_dokter'] ?></strong>
                            </td>
                            <td><i class="fas fa-envelope text-muted"></i> <?= $row['email'] ?></td>
                            <td><i class="fas fa-phone text-muted"></i> <?= $row['no_hp'] ?></td>
                            <td>
                                <span class="badge badge-info badge-custom">
                                    <i class="fas fa-stethoscope"></i> <?= $row['spesialisasi'] ?>
                                </span>
                            </td>
                            <td class="action-buttons">
                                <a href="detail.php?id=<?= $row['id_dokter'] ?>" 
                                   class="btn btn-info btn-sm" 
                                   title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="update.php?id=<?= $row['id_dokter'] ?>" 
                                   class="btn btn-warning btn-sm" 
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete.php?id=<?= $row['id_dokter'] ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Yakin ingin menghapus data dokter ini?')"
                                   title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        
                        <?php if(mysqli_num_rows($result) == 0): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-user-md fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada data dokter</p>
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
                    Total: <strong><?= mysqli_num_rows($result) ?></strong> dokter terdaftar
                </p>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>