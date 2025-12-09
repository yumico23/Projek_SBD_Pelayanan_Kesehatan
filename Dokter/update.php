<?php
include '../koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data dokter berdasarkan ID
$query = "SELECT * FROM dokter WHERE id_dokter='$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan
if(!$data) {
    echo "<script>
            alert('Data tidak ditemukan!');
            window.location.href='index.php';
          </script>";
    exit;
}

// Daftar spesialisasi dokter
$spesialisasi_list = [
    'Penyakit Dalam',
    'Anak',
    'Bedah',
    'Kandungan',
    'Mata',
    'THT',
    'Kulit dan Kelamin',
    'Jantung',
    'Paru',
    'Saraf',
    'Jiwa',
    'Gigi',
    'Orthopedi',
    'Radiologi',
    'Anestesi',
    'Umum'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dokter</title>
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
            max-width: 800px;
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
        
        .icon-input {
            position: relative;
        }
        
        .icon-input i {
            position: absolute;
            left: 15px;
            top: 12px;
            color: #f6c23e;
        }
        
        .icon-input input,
        .icon-input select {
            padding-left: 45px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h2><i class="fas fa-user-edit text-warning"></i> Edit Data Dokter</h2>
                <p class="text-muted mb-0">Perbarui informasi dokter</p>
            </div>

            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">ID Dokter</label>
                            <div class="icon-input">
                                <i class="fas fa-id-card"></i>
                                <input type="text" class="form-control" name="id_dokter" 
                                       value="<?= $data['id_dokter'] ?>" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Nama Lengkap</label>
                            <div class="icon-input">
                                <i class="fas fa-user"></i>
                                <input type="text" class="form-control" name="nama_dokter" 
                                       value="<?= $data['nama_dokter'] ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Email</label>
                            <div class="icon-input">
                                <i class="fas fa-envelope"></i>
                                <input type="email" class="form-control" name="email" 
                                       value="<?= $data['email'] ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Password Baru</label>
                            <div class="icon-input">
                                <i class="fas fa-lock"></i>
                                <input type="password" class="form-control" name="password" 
                                       placeholder="Kosongkan jika tidak ingin mengubah" minlength="6" id="password">
                            </div>
                            <small class="text-muted">Isi hanya jika ingin mengubah password</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">No. HP</label>
                            <div class="icon-input">
                                <i class="fas fa-phone"></i>
                                <input type="text" class="form-control" name="no_hp" 
                                       value="<?= $data['no_hp'] ?>" required pattern="[0-9]{10,13}">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Spesialisasi</label>
                            <div class="icon-input">
                                <i class="fas fa-stethoscope"></i>
                                <select class="form-control custom-select" name="spesialisasi" required>
                                    <option value="">-- Pilih Spesialisasi --</option>
                                    <?php foreach($spesialisasi_list as $spes): ?>
                                        <option value="<?= $spes ?>" <?= ($data['spesialisasi'] == $spes) ? 'selected' : '' ?>>
                                            <?= $spes ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> 
                    <strong>Perhatian:</strong> Perubahan data akan mempengaruhi riwayat konsultasi yang terkait.
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary btn-custom">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                    <button type="submit" name="update" class="btn btn-warning btn-custom">
                        <i class="fas fa-save"></i> Update Data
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
    $id_dokter = $_POST['id_dokter'];
    $nama_dokter = mysqli_real_escape_string($koneksi, $_POST['nama_dokter']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $spesialisasi = mysqli_real_escape_string($koneksi, $_POST['spesialisasi']);
    
    // Cek email sudah digunakan dokter lain atau belum
    $cek_email = mysqli_query($koneksi, "SELECT * FROM dokter WHERE email='$email' AND id_dokter!='$id_dokter'");
    if(mysqli_num_rows($cek_email) > 0) {
        echo "<script>
                alert('Email sudah digunakan dokter lain!');
                window.location.href='update.php?id=$id_dokter';
              </script>";
        exit;
    }
    
    // Cek apakah password diubah
    if(!empty($_POST['password'])) {
        $password = md5($_POST['password']);
        $query = "UPDATE dokter SET 
                    nama_dokter='$nama_dokter',
                    email='$email',
                    password='$password',
                    no_hp='$no_hp',
                    spesialisasi='$spesialisasi'
                  WHERE id_dokter='$id_dokter'";
    } else {
        $query = "UPDATE dokter SET 
                    nama_dokter='$nama_dokter',
                    email='$email',
                    no_hp='$no_hp',
                    spesialisasi='$spesialisasi'
                  WHERE id_dokter='$id_dokter'";
    }
    
    if(mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Data dokter berhasil diupdate!');
                window.location.href='index.php?status=success&message=Data dokter berhasil diperbarui';
              </script>";
    } else {
        echo "<script>
                alert('Gagal mengupdate data: " . mysqli_error($koneksi) . "');
                window.location.href='update.php?id=$id_dokter';
              </script>";
    }
}
?>