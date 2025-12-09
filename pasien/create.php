<?php
include '../koneksi.php';

// Generate ID otomatis
$new_id = generateID($koneksi, 'pasien', 'id_pasien', 'P');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pasien</title>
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
            border-bottom: 3px solid #667eea;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        
        .form-group label {
            font-weight: 600;
            color: #333;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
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
                <h2><i class="fas fa-user-plus text-primary"></i> Tambah Pasien Baru</h2>
                <p class="text-muted mb-0">Lengkapi formulir di bawah ini dengan data yang benar</p>
            </div>

            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">ID Pasien</label>
                            <input type="text" class="form-control" name="id_pasien" 
                                   value="<?= $new_id ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Nama Lengkap</label>
                            <input type="text" class="form-control" name="nama_pasien" 
                                   placeholder="Masukkan nama lengkap" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Email</label>
                            <input type="email" class="form-control" name="email" 
                                   placeholder="contoh@email.com" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Password</label>
                            <input type="password" class="form-control" name="password" 
                                   placeholder="Minimal 6 karakter" required minlength="6">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">No. HP</label>
                            <input type="text" class="form-control" name="no_hp" 
                                   placeholder="08xxxxxxxxxx" required pattern="[0-9]{10,13}">
                            <small class="text-muted">Format: 08xxxxxxxxxx (10-13 digit)</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Tanggal Lahir</label>
                            <input type="date" class="form-control" name="tgl_lahir" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="required">Alamat</label>
                    <textarea class="form-control" name="alamat" rows="3" 
                              placeholder="Masukkan alamat lengkap" required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Jenis Kelamin</label>
                            <select class="form-control" name="jenis_kelamin" required>
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Golongan Darah</label>
                            <select class="form-control" name="gol_darah" required>
                                <option value="">-- Pilih Golongan Darah --</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                            </select>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary btn-custom">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                    <button type="submit" name="simpan" class="btn btn-primary btn-custom">
                        <i class="fas fa-save"></i> Simpan Data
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
if(isset($_POST['simpan'])) {
    $id_pasien = $_POST['id_pasien'];
    $nama_pasien = mysqli_real_escape_string($koneksi, $_POST['nama_pasien']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = md5($_POST['password']); // Enkripsi password
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $tgl_lahir = $_POST['tgl_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $gol_darah = $_POST['gol_darah'];
    
    // Cek email sudah terdaftar atau belum
    $cek_email = mysqli_query($koneksi, "SELECT * FROM pasien WHERE email='$email'");
    if(mysqli_num_rows($cek_email) > 0) {
        echo "<script>
                alert('Email sudah terdaftar! Gunakan email lain.');
                window.location.href='create.php';
              </script>";
        exit;
    }
    
    $query = "INSERT INTO pasien VALUES (
        '$id_pasien',
        '$nama_pasien',
        '$email',
        '$password',
        '$no_hp',
        '$alamat',
        '$tgl_lahir',
        '$jenis_kelamin',
        '$gol_darah'
    )";
    
    if(mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Data berhasil disimpan!');
                window.location.href='index.php?status=success&message=Data pasien berhasil ditambahkan';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');
                window.location.href='create.php';
              </script>";
    }
}
?>