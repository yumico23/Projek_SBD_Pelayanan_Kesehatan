<?php
include '../koneksi.php';

// Generate ID otomatis
$new_id = generateID($koneksi, 'dokter', 'id_dokter', 'D');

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
    <title>Tambah Dokter</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1cc88a 0%, #36b9cc 100%);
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
            border-bottom: 3px solid #1cc88a;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        
        .form-group label {
            font-weight: 600;
            color: #333;
        }
        
        .form-control:focus, .custom-select:focus {
            border-color: #1cc88a;
            box-shadow: 0 0 0 0.2rem rgba(28, 200, 138, 0.25);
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
            color: #1cc88a;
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
                <h2><i class="fas fa-user-md text-success"></i> Tambah Dokter Baru</h2>
                <p class="text-muted mb-0">Lengkapi formulir pendaftaran dokter</p>
            </div>

            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">ID Dokter</label>
                            <div class="icon-input">
                                <i class="fas fa-id-card"></i>
                                <input type="text" class="form-control" name="id_dokter" 
                                       value="<?= $new_id ?>" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Nama Lengkap</label>
                            <div class="icon-input">
                                <i class="fas fa-user"></i>
                                <input type="text" class="form-control" name="nama_dokter" 
                                       placeholder="Dr. Nama Lengkap, Sp.XX" required>
                            </div>
                            <small class="text-muted">Contoh: Dr. Ahmad Rifai, Sp.PD</small>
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
                                       placeholder="dokter@email.com" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Password</label>
                            <div class="icon-input">
                                <i class="fas fa-lock"></i>
                                <input type="password" class="form-control" name="password" 
                                       placeholder="Minimal 6 karakter" required minlength="6" id="password">
                            </div>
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
                                       placeholder="08xxxxxxxxxx" required pattern="[0-9]{10,13}">
                            </div>
                            <small class="text-muted">Format: 08xxxxxxxxxx (10-13 digit)</small>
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
                                        <option value="<?= $spes ?>"><?= $spes ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Informasi:</strong> Data dokter akan digunakan untuk sistem konsultasi pasien.
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary btn-custom">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                    <button type="submit" name="simpan" class="btn btn-success btn-custom">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Show/hide password
        $('#password').after('<i class="fas fa-eye toggle-password" style="position: absolute; right: 15px; top: 12px; cursor: pointer;"></i>');
        
        $(document).on('click', '.toggle-password', function() {
            var input = $(this).prev('input');
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                $(this).removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                input.attr('type', 'password');
                $(this).removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });
    </script>
</body>
</html>

<?php
if(isset($_POST['simpan'])) {
    $id_dokter = $_POST['id_dokter'];
    $nama_dokter = mysqli_real_escape_string($koneksi, $_POST['nama_dokter']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = md5($_POST['password']); // Enkripsi password
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $spesialisasi = mysqli_real_escape_string($koneksi, $_POST['spesialisasi']);
    
    // Cek email sudah terdaftar atau belum
    $cek_email = mysqli_query($koneksi, "SELECT * FROM dokter WHERE email='$email'");
    if(mysqli_num_rows($cek_email) > 0) {
        echo "<script>
                alert('Email sudah terdaftar! Gunakan email lain.');
                window.location.href='create.php';
              </script>";
        exit;
    }
    
    $query = "INSERT INTO dokter VALUES (
        '$id_dokter',
        '$nama_dokter',
        '$email',
        '$password',
        '$no_hp',
        '$spesialisasi'
    )";
    
    if(mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Data dokter berhasil disimpan!');
                window.location.href='index.php?status=success&message=Data dokter berhasil ditambahkan';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');
                window.location.href='create.php';
              </script>";
    }
}
?>