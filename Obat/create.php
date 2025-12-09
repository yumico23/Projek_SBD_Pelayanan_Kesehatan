<?php
include '../koneksi.php';

// Generate ID otomatis
$new_id = generateID($koneksi, 'obat', 'id_obat', 'O');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Obat</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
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
            border-bottom: 3px solid #36b9cc;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        
        .form-group label {
            font-weight: 600;
            color: #333;
        }
        
        .form-control:focus, .custom-select:focus {
            border-color: #36b9cc;
            box-shadow: 0 0 0 0.2rem rgba(54, 185, 204, 0.25);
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
            color: #36b9cc;
        }
        
        .icon-input input,
        .icon-input select,
        .icon-input textarea {
            padding-left: 45px;
        }
        
        .price-preview {
            background: #e7f9fc;
            padding: 15px;
            border-radius: 10px;
            margin-top: 10px;
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h2><i class="fas fa-pills text-info"></i> Tambah Obat Baru</h2>
                <p class="text-muted mb-0">Lengkapi form untuk menambahkan obat ke inventori</p>
            </div>

            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">ID Obat</label>
                            <div class="icon-input">
                                <i class="fas fa-barcode"></i>
                                <input type="text" class="form-control" name="id_obat" 
                                       value="<?= $new_id ?>" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Nama Obat</label>
                            <div class="icon-input">
                                <i class="fas fa-capsules"></i>
                                <input type="text" class="form-control" name="nama_obat" 
                                       placeholder="Contoh: Paracetamol 500mg" required>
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
                                    <option value="Analgesik">Analgesik (Pereda Nyeri)</option>
                                    <option value="Antibiotik">Antibiotik</option>
                                    <option value="Antipiretik">Antipiretik (Penurun Panas)</option>
                                    <option value="Antihistamin">Antihistamin (Anti Alergi)</option>
                                    <option value="Antasida">Antasida (Maag)</option>
                                    <option value="Vitamin">Vitamin</option>
                                    <option value="Suplemen">Suplemen</option>
                                    <option value="Antidiabetes">Antidiabetes</option>
                                    <option value="Antihipertensi">Antihipertensi</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Stok Awal</label>
                            <div class="icon-input">
                                <i class="fas fa-boxes"></i>
                                <input type="number" class="form-control" name="stok" 
                                       placeholder="Jumlah stok" min="0" required>
                            </div>
                            <small class="text-muted">Masukkan jumlah stok dalam satuan box/strip</small>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="required">Harga per Unit</label>
                    <div class="icon-input">
                        <i class="fas fa-money-bill-wave"></i>
                        <input type="number" class="form-control" name="harga" id="harga"
                               placeholder="Harga dalam Rupiah" min="0" step="100" required>
                    </div>
                    <div class="price-preview" id="price-preview">
                        <strong>Preview Harga:</strong> <span id="price-text">Rp 0</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="required">Deskripsi Obat</label>
                    <div class="icon-input">
                        <i class="fas fa-file-medical-alt"></i>
                        <textarea class="form-control" name="deskripsi_obat" rows="4" 
                                  placeholder="Masukkan deskripsi obat: kegunaan, dosis, efek samping, dll..." required></textarea>
                    </div>
                    <small class="text-muted">Jelaskan kegunaan, dosis anjuran, dan efek samping obat</small>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Informasi:</strong> 
                    <ul class="mb-0 mt-2">
                        <li>Pastikan nama obat sesuai dengan kemasan</li>
                        <li>Stok akan terpantau otomatis, sistem akan memberi peringatan jika stok ≤ 20</li>
                        <li>Harga yang dimasukkan adalah harga per unit (box/strip)</li>
                    </ul>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary btn-custom">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                    <button type="submit" name="simpan" class="btn btn-info btn-custom">
                        <i class="fas fa-save"></i> Simpan Obat
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Format harga preview
        $('#harga').on('input', function() {
            var harga = $(this).val();
            if(harga > 0) {
                var formatted = new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(harga);
                $('#price-text').text(formatted);
                $('#price-preview').slideDown();
            } else {
                $('#price-preview').slideUp();
            }
        });
    </script>
</body>
</html>

<?php
if(isset($_POST['simpan'])) {
    $id_obat = $_POST['id_obat'];
    $nama_obat = mysqli_real_escape_string($koneksi, $_POST['nama_obat']);
    $kategori_obat = $_POST['kategori_obat'];
    $stok = (int)$_POST['stok'];
    $harga = (float)$_POST['harga'];
    $deskripsi_obat = mysqli_real_escape_string($koneksi, $_POST['deskripsi_obat']);
    
    // Validasi stok dan harga
    if($stok < 0 || $harga < 0) {
        echo "<script>
                alert('Stok dan harga tidak boleh negatif!');
                window.location.href='create.php';
              </script>";
        exit;
    }
    
    $query = "INSERT INTO obat VALUES (
        '$id_obat',
        '$nama_obat',
        '$deskripsi_obat',
        '$kategori_obat',
        $stok,
        $harga
    )";
    
    if(mysqli_query($koneksi, $query)) {
        $message = "Obat $nama_obat berhasil ditambahkan dengan stok $stok";
        echo "<script>
                alert('Data obat berhasil disimpan!');
                window.location.href='index.php?status=success&message=$message';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');
                window.location.href='create.php';
              </script>";
    }
}
?>