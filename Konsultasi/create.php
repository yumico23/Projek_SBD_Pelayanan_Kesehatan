<?php
include '../koneksi.php';

// Generate ID otomatis
$new_id = generateID($koneksi, 'konsultasi', 'id_konsultasi', 'K');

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
    <title>Buat Konsultasi</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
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
            border-bottom: 3px solid #4e73df;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        
        .form-group label {
            font-weight: 600;
            color: #333;
        }
        
        .form-control:focus, .custom-select:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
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
            background: #f8f9fc;
            padding: 10px 15px;
            border-left: 4px solid #4e73df;
            margin: 25px 0 15px 0;
            font-weight: 600;
        }
        
        .patient-info, .doctor-info {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 10px;
            display: none;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h2><i class="fas fa-clipboard-list text-primary"></i> Buat Konsultasi Baru</h2>
                <p class="text-muted mb-0">Isi form konsultasi pasien dengan dokter</p>
            </div>

            <form method="POST" action="">
                <!-- ID Konsultasi -->
                <div class="form-group">
                    <label class="required">ID Konsultasi</label>
                    <input type="text" class="form-control" name="id_konsultasi" 
                           value="<?= $new_id ?>" readonly>
                </div>

                <!-- Pilih Pasien -->
                <div class="section-title">
                    <i class="fas fa-user-injured"></i> Data Pasien
                </div>

                <div class="form-group">
                    <label class="required">Pilih Pasien</label>
                    <select class="form-control custom-select" name="id_pasien" id="pasien" required>
                        <option value="">-- Pilih Pasien --</option>
                        <?php while($p = mysqli_fetch_assoc($pasien)): ?>
                            <option value="<?= $p['id_pasien'] ?>" 
                                    data-nama="<?= $p['nama_pasien'] ?>" 
                                    data-goldarah="<?= $p['gol_darah'] ?>">
                                <?= $p['id_pasien'] ?> - <?= $p['nama_pasien'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="patient-info" id="patient-info">
                    <strong>Informasi Pasien:</strong><br>
                    <i class="fas fa-user"></i> <span id="patient-name"></span><br>
                    <i class="fas fa-tint"></i> Gol. Darah: <span id="patient-blood"></span>
                </div>

                <!-- Pilih Dokter -->
                <div class="section-title">
                    <i class="fas fa-user-md"></i> Data Dokter
                </div>

                <div class="form-group">
                    <label class="required">Pilih Dokter</label>
                    <select class="form-control custom-select" name="id_dokter" id="dokter" required>
                        <option value="">-- Pilih Dokter --</option>
                        <?php while($d = mysqli_fetch_assoc($dokter)): ?>
                            <option value="<?= $d['id_dokter'] ?>" 
                                    data-nama="<?= $d['nama_dokter'] ?>" 
                                    data-spesialisasi="<?= $d['spesialisasi'] ?>">
                                <?= $d['nama_dokter'] ?> - <?= $d['spesialisasi'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="doctor-info" id="doctor-info">
                    <strong>Informasi Dokter:</strong><br>
                    <i class="fas fa-user-md"></i> <span id="doctor-name"></span><br>
                    <i class="fas fa-stethoscope"></i> Spesialisasi: <span id="doctor-spec"></span>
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
                                   value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Waktu Konsultasi</label>
                            <input type="time" class="form-control" name="waktu_konsultasi" 
                                   value="<?= date('H:i') ?>" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="required">Keluhan Pasien</label>
                    <textarea class="form-control" name="keluhan" rows="4" 
                              placeholder="Deskripsikan keluhan pasien secara detail..." required></textarea>
                </div>

                <div class="form-group">
                    <label>Diagnosa</label>
                    <textarea class="form-control" name="diagnosa" rows="3" 
                              placeholder="Diagnosa dokter (opsional, bisa diisi kemudian)"></textarea>
                    <small class="text-muted">Diagnosa bisa diisi saat update jika belum tersedia</small>
                </div>

                <div class="form-group">
                    <label>Resep Obat</label>
                    <textarea class="form-control" name="resep_obat" rows="3" 
                              placeholder="Resep obat dari dokter (opsional)"></textarea>
                </div>

                <div class="form-group">
                    <label class="required">Status Konsultasi</label>
                    <select class="form-control custom-select" name="status_konsul" required>
                        <option value="Pending">Pending - Menunggu</option>
                        <option value="Selesai">Selesai - Konsultasi Selesai</option>
                        <option value="Batal">Batal - Dibatalkan</option>
                    </select>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Informasi:</strong> Konsultasi akan tercatat dalam riwayat pasien dan dokter.
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary btn-custom">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                    <button type="submit" name="simpan" class="btn btn-primary btn-custom">
                        <i class="fas fa-save"></i> Simpan Konsultasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Show patient info
        $('#pasien').change(function() {
            var selected = $(this).find(':selected');
            if($(this).val()) {
                $('#patient-name').text(selected.data('nama'));
                $('#patient-blood').text(selected.data('goldarah'));
                $('#patient-info').slideDown();
            } else {
                $('#patient-info').slideUp();
            }
        });
        
        // Show doctor info
        $('#dokter').change(function() {
            var selected = $(this).find(':selected');
            if($(this).val()) {
                $('#doctor-name').text(selected.data('nama'));
                $('#doctor-spec').text(selected.data('spesialisasi'));
                $('#doctor-info').slideDown();
            } else {
                $('#doctor-info').slideUp();
            }
        });
    </script>
</body>
</html>

<?php
if(isset($_POST['simpan'])) {
    $id_konsultasi = $_POST['id_konsultasi'];
    $id_pasien = $_POST['id_pasien'];
    $id_dokter = $_POST['id_dokter'];
    $tgl_konsultasi = $_POST['tgl_konsultasi'] . ' ' . $_POST['waktu_konsultasi'] . ':00';
    $keluhan = mysqli_real_escape_string($koneksi, $_POST['keluhan']);
    $diagnosa = mysqli_real_escape_string($koneksi, $_POST['diagnosa']);
    $resep_obat = mysqli_real_escape_string($koneksi, $_POST['resep_obat']);
    $status_konsul = $_POST['status_konsul'];
    
    $query = "INSERT INTO konsultasi VALUES (
        '$id_konsultasi',
        '$id_pasien',
        '$id_dokter',
        '$tgl_konsultasi',
        '$keluhan',
        " . ($diagnosa ? "'$diagnosa'" : "NULL") . ",
        " . ($resep_obat ? "'$resep_obat'" : "NULL") . ",
        '$status_konsul'
    )";
    
    if(mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Data konsultasi berhasil disimpan!');
                window.location.href='index.php?status_msg=success&message=Konsultasi berhasil dibuat';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');
                window.location.href='create.php';
              </script>";
    }
}
?>