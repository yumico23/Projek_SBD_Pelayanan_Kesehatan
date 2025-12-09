<?php
include '../koneksi.php';

// Generate ID otomatis
$new_id = generateID($koneksi, 'transaksi_obat', 'id_transaksi', 'T');

// Ambil data pasien
$pasien = mysqli_query($koneksi, "SELECT id_pasien, nama_pasien FROM pasien ORDER BY nama_pasien");

// Ambil data obat dengan stok > 0
$obat = mysqli_query($koneksi, "SELECT id_obat, nama_obat, stok, harga FROM obat WHERE stok > 0 ORDER BY nama_obat");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Baru</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%);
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
            border-bottom: 3px solid #e74a3b;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        
        .form-group label {
            font-weight: 600;
            color: #333;
        }
        
        .form-control:focus, .custom-select:focus {
            border-color: #e74a3b;
            box-shadow: 0 0 0 0.2rem rgba(231, 74, 59, 0.25);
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
            border-left: 4px solid #e74a3b;
            margin: 25px 0 15px 0;
            font-weight: 600;
        }
        
        .info-box {
            background: #fff3cd;
            padding: 15px;
            border-radius: 10px;
            margin-top: 10px;
            display: none;
        }
        
        .price-summary {
            background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin: 20px 0;
        }
        
        .price-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.3);
        }
        
        .price-row:last-child {
            border-bottom: none;
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .stok-warning {
            background: #f8d7da;
            padding: 10px;
            border-radius: 5px;
            color: #721c24;
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h2><i class="fas fa-cash-register text-danger"></i> Transaksi Obat Baru</h2>
                <p class="text-muted mb-0">Buat transaksi penjualan obat</p>
            </div>

            <form method="POST" action="" id="transaksiForm">
                <!-- ID Transaksi -->
                <div class="form-group">
                    <label class="required">ID Transaksi</label>
                    <input type="text" class="form-control" name="id_transaksi" 
                           value="<?= $new_id ?>" readonly>
                </div>

                <!-- Pilih Pasien -->
                <div class="section-title">
                    <i class="fas fa-user-injured"></i> Data Pembeli
                </div>

                <div class="form-group">
                    <label class="required">Pilih Pasien</label>
                    <select class="form-control custom-select" name="id_pasien" id="pasien" required>
                        <option value="">-- Pilih Pasien --</option>
                        <?php while($p = mysqli_fetch_assoc($pasien)): ?>
                            <option value="<?= $p['id_pasien'] ?>" data-nama="<?= $p['nama_pasien'] ?>">
                                <?= $p['id_pasien'] ?> - <?= $p['nama_pasien'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="info-box" id="patient-info">
                    <strong><i class="fas fa-user"></i> Pembeli:</strong> <span id="patient-name"></span>
                </div>

                <!-- Pilih Obat -->
                <div class="section-title">
                    <i class="fas fa-pills"></i> Data Obat
                </div>

                <div class="form-group">
                    <label class="required">Pilih Obat</label>
                    <select class="form-control custom-select" name="id_obat" id="obat" required>
                        <option value="">-- Pilih Obat --</option>
                        <?php while($o = mysqli_fetch_assoc($obat)): ?>
                            <option value="<?= $o['id_obat'] ?>" 
                                    data-nama="<?= $o['nama_obat'] ?>"
                                    data-stok="<?= $o['stok'] ?>"
                                    data-harga="<?= $o['harga'] ?>">
                                <?= $o['nama_obat'] ?> (Stok: <?= $o['stok'] ?>) - <?= formatRupiah($o['harga']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="info-box" id="obat-info">
                    <div class="row">
                        <div class="col-md-6">
                            <strong><i class="fas fa-capsules"></i> Obat:</strong> <span id="obat-name"></span>
                        </div>
                        <div class="col-md-3">
                            <strong><i class="fas fa-boxes"></i> Stok:</strong> <span id="obat-stok"></span>
                        </div>
                        <div class="col-md-3">
                            <strong><i class="fas fa-tag"></i> Harga:</strong> <span id="obat-harga"></span>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="required">Jumlah Beli</label>
                    <input type="number" class="form-control" name="jumlah_obat" id="jumlah" 
                           placeholder="Masukkan jumlah" min="1" required>
                    <small class="text-muted">Jumlah obat yang dibeli</small>
                    <div class="stok-warning mt-2" id="stok-warning">
                        <i class="fas fa-exclamation-triangle"></i> Jumlah melebihi stok yang tersedia!
                    </div>
                </div>

                <!-- Detail Transaksi -->
                <div class="section-title">
                    <i class="fas fa-file-invoice-dollar"></i> Detail Transaksi
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Tanggal Transaksi</label>
                            <input type="date" class="form-control" name="tgl_transaksi" 
                                   value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Waktu Transaksi</label>
                            <input type="time" class="form-control" name="waktu_transaksi" 
                                   value="<?= date('H:i') ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Metode Pembayaran</label>
                            <select class="form-control custom-select" name="metode_bayar" required>
                                <option value="">-- Pilih Metode --</option>
                                <option value="Cash">💵 Cash</option>
                                <option value="Transfer">🏦 Transfer Bank</option>
                                <option value="Debit">💳 Kartu Debit</option>
                                <option value="E-Wallet">📱 E-Wallet (OVO/GoPay/Dana)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="required">Status Transaksi</label>
                            <select class="form-control custom-select" name="status_transaksi" required>
                                <option value="Pending">⏳ Pending - Menunggu Pembayaran</option>
                                <option value="Selesai" selected>✅ Selesai - Pembayaran Lunas</option>
                                <option value="Batal">❌ Batal - Transaksi Dibatalkan</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Summary Harga -->
                <div class="price-summary" id="price-summary" style="display:none;">
                    <h5><i class="fas fa-calculator"></i> Ringkasan Pembayaran</h5>
                    <div class="price-row">
                        <span>Harga per Unit:</span>
                        <span id="unit-price">Rp 0</span>
                    </div>
                    <div class="price-row">
                        <span>Jumlah:</span>
                        <span id="qty-display">0 unit</span>
                    </div>
                    <div class="price-row">
                        <span>TOTAL BAYAR:</span>
                        <span id="total-price">Rp 0</span>
                    </div>
                </div>

                <input type="hidden" name="total_harga" id="total_harga" value="0">

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Informasi:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Pastikan stok obat mencukupi sebelum transaksi</li>
                        <li>Total harga akan dihitung otomatis</li>
                        <li>Stok obat akan berkurang otomatis setelah transaksi selesai</li>
                    </ul>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary btn-custom">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                    <button type="submit" name="simpan" class="btn btn-danger btn-custom" id="submitBtn" disabled>
                        <i class="fas fa-save"></i> Proses Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <script>
        var stokTersedia = 0;
        var hargaSatuan = 0;
        
        // Show patient info
        $('#pasien').change(function() {
            var selected = $(this).find(':selected');
            if($(this).val()) {
                $('#patient-name').text(selected.data('nama'));
                $('#patient-info').slideDown();
            } else {
                $('#patient-info').slideUp();
            }
            checkForm();
        });
        
        // Show obat info
        $('#obat').change(function() {
            var selected = $(this).find(':selected');
            if($(this).val()) {
                stokTersedia = parseInt(selected.data('stok'));
                hargaSatuan = parseFloat(selected.data('harga'));
                
                $('#obat-name').text(selected.data('nama'));
                $('#obat-stok').text(stokTersedia + ' unit');
                $('#obat-harga').text(formatRupiah(hargaSatuan));
                $('#obat-info').slideDown();
                
                $('#jumlah').attr('max', stokTersedia);
            } else {
                $('#obat-info').slideUp();
                $('#price-summary').slideUp();
            }
            calculateTotal();
            checkForm();
        });
        
        // Calculate total
        $('#jumlah').on('input', function() {
            calculateTotal();
            checkForm();
        });
        
        function calculateTotal() {
            var jumlah = parseInt($('#jumlah').val()) || 0;
            
            if(jumlah > 0 && hargaSatuan > 0) {
                var total = jumlah * hargaSatuan;
                
                $('#unit-price').text(formatRupiah(hargaSatuan));
                $('#qty-display').text(jumlah + ' unit');
                $('#total-price').text(formatRupiah(total));
                $('#total_harga').val(total);
                $('#price-summary').slideDown();
                
                // Check stok
                if(jumlah > stokTersedia) {
                    $('#stok-warning').slideDown();
                    $('#submitBtn').prop('disabled', true);
                } else {
                    $('#stok-warning').slideUp();
                }
            } else {
                $('#price-summary').slideUp();
            }
        }
        
        function checkForm() {
            var pasien = $('#pasien').val();
            var obat = $('#obat').val();
            var jumlah = parseInt($('#jumlah').val()) || 0;
            
            if(pasien && obat && jumlah > 0 && jumlah <= stokTersedia) {
                $('#submitBtn').prop('disabled', false);
            } else {
                $('#submitBtn').prop('disabled', true);
            }
        }
        
        function formatRupiah(angka) {
            return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
    </script>
</body>
</html>

<?php
if(isset($_POST['simpan'])) {
    $id_transaksi = $_POST['id_transaksi'];
    $id_pasien = $_POST['id_pasien'];
    $id_obat = $_POST['id_obat'];
    $datetime_transaksi = $_POST['tgl_transaksi'] . ' ' . $_POST['waktu_transaksi'] . ':00';
    $jumlah_obat = (int)$_POST['jumlah_obat'];
    $total_harga = (float)$_POST['total_harga'];
    $metode_bayar = $_POST['metode_bayar'];
    $status_transaksi = $_POST['status_transaksi'];
    
    // Cek stok obat
    $cek_stok = mysqli_query($koneksi, "SELECT stok, nama_obat FROM obat WHERE id_obat='$id_obat'");
    $obat_data = mysqli_fetch_assoc($cek_stok);
    
    if($jumlah_obat > $obat_data['stok']) {
        echo "<script>
                alert('Stok tidak mencukupi!\\nStok tersedia: {$obat_data['stok']}\\nJumlah yang diminta: $jumlah_obat');
                window.location.href='create.php';
              </script>";
        exit;
    }
    
    // Insert transaksi
    $query = "INSERT INTO transaksi_obat VALUES (
        '$id_transaksi',
        '$id_pasien',
        '$id_obat',
        '$datetime_transaksi',
        $jumlah_obat,
        $total_harga,
        '$metode_bayar',
        '$status_transaksi'
    )";
    
    if(mysqli_query($koneksi, $query)) {
        // Update stok obat jika status Selesai
        if($status_transaksi == 'Selesai') {
            $update_stok = "UPDATE obat SET stok = stok - $jumlah_obat WHERE id_obat='$id_obat'";
            mysqli_query($koneksi, $update_stok);
        }
        
        $message = "Transaksi berhasil. Total: " . formatRupiah($total_harga);
        echo "<script>
                alert('Transaksi berhasil diproses!');
                window.location.href='index.php?status_msg=success&message=$message';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menyimpan transaksi: " . mysqli_error($koneksi) . "');
                window.location.href='create.php';
              </script>";
    }
}
?>
