<?php
include '../koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data pasien berdasarkan ID
$query = "SELECT * FROM pasien WHERE id_pasien='$id'";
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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pasien</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        
        .form-control:focus {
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
    </style>
</head>
<body>
    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h2><i class="fas fa-user-edit text-warning"></i> Edit Data Pasien</h2>
                <p class="text-muted mb-0">Perbarui informasi pasien</p>
            </div>

            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">ID Pasien</label>
                            <input type="text" class="form-control" name="id_pasien" 
                                   value="<?= $data['id_pasien'] ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Nama Lengkap</label>
                            <input type="text" class="form-control" name="nama_pasien" 
                                   value="<?= $data['nama_pasien'] ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Email</label>
                            <input type="email" class="form-control" name="email" 
                                   value="<?= $data['email'] ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Password Baru</label>
                            <input type="password" class="form-control" name="password" 
                                   placeholder="Kosongkan jika tidak ingin mengubah" minlength="6">
                            <small class="text-muted">Isi hanya jika ingin mengubah password</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">No. HP</label>
                            <input type="text" class="form-control" name="no_hp" 
                                   value="<?= $data['no_hp'] ?>" required pattern="[0-9]{10,13}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Tanggal Lahir</label>
                            <input type="date" class="form-control" name="tgl_lahir" 
                                   value="<?= $data['tgl_lahir'] ?>" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="required">Alamat</label>
                    <textarea class="form-control" name="alamat" rows="3" required><?= $data['alamat'] ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Jenis Kelamin</label>
                            <select class="form-control" name="jenis_kelamin" required>
                                <option value="Laki-laki" <?= $data['jenis_kelamin']=='Laki-laki'?'selected':'' ?>>Laki-laki</option>
                                <option value="Perempuan" <?= $data['jenis_kelamin']=='Perempuan'?'selected':'' ?>>Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Golongan Darah</label>
                            <select class="form-control" name="gol_darah" required>
                                <?php
                                $gol_darah = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
                                foreach($gol_darah as $gol) {
                                    $selected = ($gol == $data['gol_darah']) ? 'selected' : '';
                                    echo "<option value='$gol' $selected>$gol</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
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
    $id_pasien = $_POST['id_pasien'];
    $nama_pasien = mysqli_real_escape_string($koneksi, $_POST['nama_pasien']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $tgl_lahir = $_POST['tgl_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $gol_darah = $_POST['gol_darah'];
    
    // Cek email sudah digunakan pasien lain atau belum
    $cek_email = mysqli_query($koneksi, "SELECT * FROM pasien WHERE email='$email' AND id_pasien!='$id_pasien'");
    if(mysqli_num_rows($cek_email) > 0) {
        echo "<script>
                alert('Email sudah digunakan pasien lain!');
                window.location.href='update.php?id=$id_pasien';
              </script>";
        exit;
    }
    
    // Cek apakah password diubah
    if(!empty($_POST['password'])) {
        $password = md5($_POST['password']);
        $query = "UPDATE pasien SET 
                    nama_pasien='$nama_pasien',
                    email='$email',
                    password='$password',
                    no_hp='$no_hp',
                    alamat='$alamat',
                    tgl_lahir='$tgl_lahir',
                    jenis_kelamin='$jenis_kelamin',
                    gol_darah='$gol_darah'
                  WHERE id_pasien='$id_pasien'";
    } else {
        $query = "UPDATE pasien SET 
                    nama_pasien='$nama_pasien',
                    email='$email',
                    no_hp='$no_hp',
                    alamat='$alamat',
                    tgl_lahir='$tgl_lahir',
                    jenis_kelamin='$jenis_kelamin',
                    gol_darah='$gol_darah'
                  WHERE id_pasien='$id_pasien'";
    }
    
    if(mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Data berhasil diupdate!');
                window.location.href='index.php?status=success&message=Data pasien berhasil diperbarui';
              </script>";
    } else {
        echo "<script>
                alert('Gagal mengupdate data: " . mysqli_error($koneksi) . "');
                window.location.href='update.php?id=$id_pasien';
              </script>";
    }
}
?>
