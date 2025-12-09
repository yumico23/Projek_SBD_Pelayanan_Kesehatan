<?php
include '../koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data konsultasi
$query = "SELECT k.*, p.nama_pasien, d.nama_dokter 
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

// Pisahkan tanggal dan waktu
$datetime = explode(' ', $data['tgl_konsultasi']);
$tanggal = $datetime[0];
$waktu = substr($datetime[1], 0, 5); // Ambil HH:mm saja

// Ambil data pasien
$pasien = mysqli_query($koneksi, "SELECT id_pasien, nama_pasien, gol_darah FROM pasien ORDER BY nama_pasien");

// Ambil data dokter
$dokter = mysqli_query($koneksi, "SELECT id_dokter, nama_dokter, spesialisasi FROM dokter ORDER BY nama_dokter");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Konsultasi</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f6c23e 0%, #f4b619 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        
        .form-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            max-width: 900px;
            margin: 0 auto;
        }
        
        .form-header {
            border-bottom: 3px solid #f6c23e;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        
        .form-group label {
            font-weight: 600;
            color: #333;
        }
        
        .form-control:focus, .custom-select:focus {
            border-color: #f6c23e;
            box-shadow: 0 0 0 0.2rem rgba(246, 194, 62, 0.25);
        }
        
        .btn-custom {
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
        }
        
        .required:after {
            content: " *";
            color: red;
        }
        
        .section-title {
            background: #fff3cd;
            padding: 10px 15px;
            border-left: 4px solid #f6c23e;
            margin: 25px 0 15px 0;
            font-weight: 600;
        }
        
        .current-info {
            background: #fff3cd;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h2><i class="fas fa-edit text-warning"></i> Edit Data Konsultasi</h2>
                <p class="text-muted mb-0">Perbarui informasi konsultasi</p>
            </div>

            <form method="POST" action="">
                <!-- ID Konsultasi -->
                <div class="form-group">
                    <label class="required">ID Konsultasi</label>
                    <input type="text" class="form-control" name="id_konsultasi" 
                           value="<?= $data['id_konsultasi'] ?>" readonly>
                </div>

                <!-- Pilih Pasien -->
                <div class="section-title">
                    <i class="fas fa-user-injured"></i> Data Pasien
                </div>

                <div class="current-info">
                    <strong>Pasien Saat Ini:</strong> <?= $data['nama_pasien'] ?> (<?= $data['id_pasien'] ?>)
                </div>

                <div class="form-group">
                    <label class="required">Pilih Pasien</label>
                    <select class="form-control custom-select" name="id_pasien" required>
                        <option value="">-- Pilih Pasien --</option>
                        <?php while($p = mysqli_fetch_assoc($pasien)): ?>
                            <option value="<?= $p['id_pasien'] ?>" 
                                    <?= $data['id_pasien'] == $p['id_pasien'] ? 'selected' : '' ?>>
                                <?= $p['id_pasien'] ?> - <?= $p['nama_pasien'] ?> (<?= $p['gol_darah'] ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Pilih Dokter -->
                <div class="section-title">
                    <i class="fas fa-user-md"></i> Data Dokter
                </div>

                <div class="current-info">
                    <strong>Dokter Saat Ini:</strong> <?= $data['nama_dokter'] ?> (<?= $data['id_dokter'] ?>)
                </div>

                <div class="form-group">
                    <label class="required">Pilih Dokter</label>
                    <select class="form-control custom-select" name="id_dokter" required>
                        <option value="">-- Pilih Dokter --</option>
                        <?php while($d = mysqli_fetch_assoc($dokter)): ?>
                            <option value="<?= $d['id_dokter'] ?>" 
                                    <?= $data['id_dokter'] == $d['id_dokter'] ? 'selected' : '' ?>>
                                <?= $d['nama_dokter'] ?> - <?= $d['spesialisasi'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Data Konsultasi -->
                <div class="section-title">
                    <i class="fas fa-notes-medical"></i> Detail Konsultasi
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Tanggal Konsultasi</label>
                            <input type="date" class="form-control" name="tgl_konsultasi" 
                                   value="<?= $tanggal ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Waktu Konsultasi</label>
                            <input type="time" class="form-control" name="waktu_konsultasi" 
                                   value="<?= $waktu ?>" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="required">Keluhan Pasien</label>
                    <textarea class="form-control" name="keluhan" rows="4" required><?= $data['keluhan'] ?></textarea>
                </div>

                <div class="form-group">
                    <label>Diagnosa</label>
                    <textarea class="form-control" name="diagnosa" rows="3" 
                              placeholder="Diagnosa dokter"><?= $data['diagnosa'] ?></textarea>
                </div>

                <div class="form-group">
                    <label>Resep Obat</label>
                    <textarea class="form-control" name="resep_obat" rows="3" 
                              placeholder="Resep obat dari dokter"><?= $data['resep_obat'] ?></textarea>
                </div>

                <div class="form-group">
                    <label class="required">Status Konsultasi</label>
                    <select class="form-control custom-select" name="status_konsul" required>
                        <option value="Pending" <?= $data['status_konsul']=='Pending'?'selected':'' ?>>
                            Pending - Menunggu
                        </option>
                        <option value="Selesai" <?= $data['status_konsul']=='Selesai'?'selected':'' ?>>
                            Selesai - Konsultasi Selesai
                        </option>
                        <option value="Batal" <?= $data['status_konsul']=='Batal'?'selected':'' ?>>
                            Batal - Dibatalkan
                        </option>
                    </select>
                </div>

                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> 
                    <strong>Perhatian:</strong> Perubahan data konsultasi akan mempengaruhi riwayat pasien dan dokter.
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary btn-custom">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                    <button type="submit" name="update" class="btn btn-warning btn-custom">
                        <i class="fas fa-save"></i> Update Konsultasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
if(isset($_POST['update'])) {
    $id_konsultasi = $_POST['id_konsultasi'];
    $id_pasien = $_POST['id_pasien'];
    $id_dokter = $_POST['id_dokter'];
    $tgl_konsultasi = $_POST['tgl_konsultasi'] . ' ' . $_POST['waktu_konsultasi'] . ':00';
    $keluhan = mysqli_real_escape_string($koneksi, $_POST['keluhan']);
    $diagnosa = mysqli_real_escape_string($koneksi, $_POST['diagnosa']);
    $resep_obat = mysqli_real_escape_string($koneksi, $_POST['resep_obat']);
    $status_konsul = $_POST['status_konsul'];
    
    $query = "UPDATE konsultasi SET 
                id_pasien='$id_pasien',
                id_dokter='$id_dokter',
                tgl_konsultasi='$tgl_konsultasi',
                keluhan='$keluhan',
                diagnosa=" . ($diagnosa ? "'$diagnosa'" : "NULL") . ",
                resep_obat=" . ($resep_obat ? "'$resep_obat'" : "NULL") . ",
                status_konsul='$status_konsul'
              WHERE id_konsultasi='$id_konsultasi'";
    
    if(mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Data konsultasi berhasil diupdate!');
                window.location.href='index.php?status_msg=success&message=Konsultasi berhasil diperbarui';
              </script>";
    } else {
        echo "<script>
                alert('Gagal mengupdate data: " . mysqli_error($koneksi) . "');
                window.location.href='update.php?id=$id_konsultasi';
              </script>";
    }
}
?>