<?php
include '../koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data obat
$query = "SELECT * FROM obat WHERE id_obat='$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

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
    <title>Edit Obat</title>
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
        .icon-input select,
        .icon-input textarea {
            padding-left: 45px;
        }
        
        .stok-info {
            background: #fff3cd;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        
        .stok-adjustment {
            background: #e7f9fc;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h2><i class="fas fa-edit text-warning"></i> Edit Data Obat</h2>
                <p class="text-muted mb-0">Perbarui informasi obat</p>
            </div>

            <!-- Info Stok Saat Ini -->
            <div class="stok-info">
                <strong><i class="fas fa-info-circle"></i> Stok Saat Ini:</strong> 
                <span class="badge badge-<?= $data['stok'] <= 10 ? 'danger' : ($data['stok'] <= 20 ? 'warning' : 'success') ?>" style="font-size: 1rem; padding: 8px 15px;">
                    <?= $data['stok'] ?> Unit
                </span>
            </div>

            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">ID Obat</label>
                            <div class="icon-input">
                                <i class="fas fa-barcode"></i>
                                <input type="text" class="form-control" name="id_obat" 
                                       value="<?= $data['id_obat'] ?>" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Nama Obat</label>
                            <div class="icon-input">
                                <i class="fas fa-capsules"></i>
                                <input type="text" class="form-control" name="nama_obat" 
                                       value="<?= $data['nama_obat'] ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Kategori Obat</label>
                            <div class="icon-input">
                                <i class="fas fa-tag"></i>
                                <select class="form-control custom-select" name="kategori_obat" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php
                                    $kategori_list = ['Analgesik', 'Antibiotik', 'Antipiretik', 'Antihistamin', 'Antasida', 'Vitamin', 'Suplemen', 'Antidiabetes', 'Antihipertensi', 'Lainnya'];
                                    foreach($kategori_list as $kat) {
                                        $selected = ($data['kategori_obat'] == $kat) ? 'selected' : '';
                                        echo "<option value='$kat' $selected>$kat</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Harga per Unit</label>
                            <div class="icon-input">
                                <i class="fas fa-money-bill-wave"></i>
                                <input type="number" class="form-control" name="harga" 
                                       value="<?= $data['harga'] ?>" min="0" step="100" required>
                            </div>
                            <small class="text-muted">Harga saat ini: <?= formatRupiah($data['harga']) ?></small>
                        </div>
                    </div>
                </div>

                <!-- Stok Adjustment -->
                <div class="stok-adjustment">
                    <h5><i class="fas fa-warehouse"></i> Penyesuaian Stok</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="required">Tipe Penyesuaian</label>
                                <select class="form-control" name="adjustment_type" id="adjustment_type">
                                    <option value="set">Set Stok Baru (Ganti Total)</option>
                                    <option value="add">Tambah Stok (Stock In)</option>
                                    <option value="reduce">Kurangi Stok (Stock Out)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="required">Jumlah</label>
                                <input type="number" class="form-control" name="stok_adjustment" 
                                       id="stok_adjustment" value="<?= $data['stok'] ?>" min="0" required>
                                <small class="text-muted" id="stok_hint">Stok akan diset menjadi nilai ini</small>
                            </div>
                        </div>
                    </div>
                    <div class="alert alert-info mb-0">
                        <strong>Preview Stok Baru:</strong> 
                        <span id="new_stok_preview"><?= $data['stok'] ?></span> unit
                    </div>
                </div>

                <div class="form-group">
                    <label class="required">Deskripsi Obat</label>
                    <div class="icon-input">
                        <i class="fas fa-file-medical-alt"></i>
                        <textarea class="form-control" name="deskripsi_obat" rows="4" required><?= $data['deskripsi_obat'] ?></textarea>
                    </div>
                </div>

                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> 
                    <strong>Perhatian:</strong> Perubahan data obat akan mempengaruhi transaksi yang terkait.
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary btn-custom">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                    <button type="submit" name="update" class="btn btn-warning btn-custom">
                        <i class="fas fa-save"></i> Update Obat
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <script>
        var currentStok = <?= $data['stok'] ?>;
        
        function updateStokPreview() {
            var type = $('#adjustment_type').val();
            var value = parseInt($('#stok_adjustment').val()) || 0;
            var newStok = currentStok;
            
            if(type == 'set') {
                newStok = value;
                $('#stok_hint').text('Stok akan diset menjadi nilai ini');
            } else if(type == 'add') {
                newStok = currentStok + value;
                $('#stok_hint').text('Akan ditambahkan ke stok saat ini');
            } else if(type == 'reduce') {
                newStok = currentStok - value;
                $('#stok_hint').text('Akan dikurangi dari stok saat ini');
                if(newStok < 0) {
                    $('#stok_hint').text('⚠️ Stok tidak boleh negatif!').css('color', 'red');
                }
            }
            
            $('#new_stok_preview').text(newStok);
        }
        
        $('#adjustment_type, #stok_adjustment').on('change input', updateStokPreview);
    </script>
</body>
</html>

<?php
if(isset($_POST['update'])) {
    $id_obat = $_POST['id_obat'];
    $nama_obat = mysqli_real_escape_string($koneksi, $_POST['nama_obat']);
    $kategori_obat = $_POST['kategori_obat'];
    $harga = (float)$_POST['harga'];
    $deskripsi_obat = mysqli_real_escape_string($koneksi, $_POST['deskripsi_obat']);
    
    // Hitung stok baru berdasarkan tipe adjustment
    $adjustment_type = $_POST['adjustment_type'];
    $adjustment_value = (int)$_POST['stok_adjustment'];
    $current_stok = $data['stok'];
    
    if($adjustment_type == 'set') {
        $new_stok = $adjustment_value;
    } elseif($adjustment_type == 'add') {
        $new_stok = $current_stok + $adjustment_value;
    } else { // reduce
        $new_stok = $current_stok - $adjustment_value;
    }
    
    // Validasi stok tidak boleh negatif
    if($new_stok < 0) {
        echo "<script>
                alert('Stok tidak boleh negatif! Stok saat ini: $current_stok');
                window.location.href='update.php?id=$id_obat';
              </script>";
        exit;
    }
    
    $query = "UPDATE obat SET 
                nama_obat='$nama_obat',
                deskripsi_obat='$deskripsi_obat',
                kategori_obat='$kategori_obat',
                stok=$new_stok,
                harga=$harga
              WHERE id_obat='$id_obat'";
    
    if(mysqli_query($koneksi, $query)) {
        $message = "Obat berhasil diupdate. Stok: $current_stok → $new_stok";
        echo "<script>
                alert('Data obat berhasil diupdate!');
                window.location.href='index.php?status=success&message=$message';
              </script>";
    } else {
        echo "<script>
                alert('Gagal mengupdate data: " . mysqli_error($koneksi) . "');
                window.location.href='update.php?id=$id_obat';
              </script>";
    }
}
?>