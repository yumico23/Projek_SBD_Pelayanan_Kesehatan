<?php
include '../koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data transaksi
$query = "SELECT t.*, p.nama_pasien, o.nama_obat, o.stok, o.harga 
          FROM transaksi_obat t 
          JOIN pasien p ON t.id_pasien = p.id_pasien 
          JOIN obat o ON t.id_obat = o.id_obat 
          WHERE t.id_transaksi='$id'";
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
$datetime = explode(' ', $data['datetime_transaksi']);
$tanggal = $datetime[0];
$waktu = substr($datetime[1], 0, 5);

// Ambil data pasien
$pasien = mysqli_query($koneksi, "SELECT id_pasien, nama_pasien FROM pasien ORDER BY nama_pasien");

// Ambil data obat
$obat = mysqli_query($koneksi, "SELECT id_obat, nama_obat, stok, harga FROM obat ORDER BY nama_obat");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi</title>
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
        
        .current-info {
            background: #fff3cd;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        
        .price-summary {
            background: linear-gradient(135deg, #f6c23e 0%, #f4b619 100%);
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
    </style>
</head>
<body>
    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h2><i class="fas fa-edit text-warning"></i> Edit Transaksi</h2>
                <p class="text-muted mb-0">Perbarui data transaksi</p>
            </div>

            <div class="current-info">
                <strong>Transaksi Saat Ini:</strong><br>
                Pasien: <?= $data['nama_pasien'] ?> | Obat: <?= $data['nama_obat'] ?> | 
                Jumlah: <?= $data['jumlah_obat'] ?> | Total: <?= formatRupiah($data['total_harga']) ?>
            </div>

            <form method="POST" action="">
                <div class="form-group">
                    <label>ID Transaksi</label>
                    <input type="text" class="form-control" name="id_transaksi" 
                           value="<?= $data['id_transaksi'] ?>" readonly>
                </div>

                <div class="form-group">
                    <label>Pilih Pasien</label>
                    <select class="form-control" name="id_pasien" required>
                        <?php while($p = mysqli_fetch_assoc($pasien)): ?>
                            <option value="<?= $p['id_pasien'] ?>" <?= $data['id_pasien']==$p['id_pasien']?'selected':'' ?>>
                                <?= $p['id_pasien'] ?> - <?= $p['nama_pasien'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Pilih Obat</label>
                    <select class="form-control" name="id_obat" id="obat" required>
                        <?php while($o = mysqli_fetch_assoc($obat)): ?>
                            <option value="<?= $o['id_obat'] ?>" 
                                    data-stok="<?= $o['stok'] ?>"
                                    data-harga="<?= $o['harga'] ?>"
                                    <?= $data['id_obat']==$o['id_obat']?'selected':'' ?>>
                                <?= $o['nama_obat'] ?> (Stok: <?= $o['stok'] ?>) - <?= formatRupiah($o['harga']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number" class="form-control" name="jumlah_obat" id="jumlah" 
                           value="<?= $data['jumlah_obat'] ?>" min="1" required>
                    <small class="text-muted">Jumlah saat ini: <?= $data['jumlah_obat'] ?></small>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tanggal</label>
                            <input type="date" class="form-control" name="tgl_transaksi" 
                                   value="<?= $tanggal ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Waktu</label>
                            <input type="time" class="form-control" name="waktu_transaksi" 
                                   value="<?= $waktu ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Metode Pembayaran</label>
                            <select class="form-control" name="metode_bayar" required>
                                <option value="Cash" <?= $data['metode_bayar']=='Cash'?'selected':'' ?>>Cash</option>
                                <option value="Transfer" <?= $data['metode_bayar']=='Transfer'?'selected':'' ?>>Transfer</option>
                                <option value="Debit" <?= $data['metode_bayar']=='Debit'?'selected':'' ?>>Debit</option>
                                <option value="E-Wallet" <?= $data['metode_bayar']=='E-Wallet'?'selected':'' ?>>E-Wallet</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Status</label>
                            <select class="form-control" name="status_transaksi" id="status" required>
                                <option value="Pending" <?= $data['status_transaksi']=='Pending'?'selected':'' ?>>Pending</option>
                                <option value="Selesai" <?= $data['status_transaksi']=='Selesai'?'selected':'' ?>>Selesai</option>
                                <option value="Batal" <?= $data['status_transaksi']=='Batal'?'selected':'' ?>>Batal</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="price-summary">
                    <h5><i class="fas fa-calculator"></i> Ringkasan Pembayaran</h5>
                    <div class="price-row">
                        <span>Harga per Unit:</span>
                        <span id="unit-price"><?= formatRupiah($data['harga']) ?></span>
                    </div>
                    <div class="price-row">
                        <span>Jumlah:</span>
                        <span id="qty-display"><?= $data['jumlah_obat'] ?> unit</span>
                    </div>
                    <div class="price-row">
                        <span>TOTAL BAYAR:</span>
                        <span id="total-price"><?= formatRupiah($data['total_harga']) ?></span>
                    </div>
                </div>

                <input type="hidden" name="total_harga" id="total_harga" value="<?= $data['total_harga'] ?>">
                <input type="hidden" name="old_status" value="<?= $data['status_transaksi'] ?>">
                <input type="hidden" name="old_jumlah" value="<?= $data['jumlah_obat'] ?>">

                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> 
                    <strong>Perhatian:</strong> Perubahan status ke "Selesai" akan mengurangi stok obat. Perubahan ke "Batal" akan mengembalikan stok.
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary btn-custom" style="border-radius: 25px; padding: 12px 30px;">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                    <button type="submit" name="update" class="btn btn-warning btn-custom" style="border-radius: 25px; padding: 12px 30px;">
                        <i class="fas fa-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function calculateTotal() {
            var selected = $('#obat').find(':selected');
            var harga = parseFloat(selected.data('harga'));
            var jumlah = parseInt($('#jumlah').val()) || 0;
            var total = harga * jumlah;
            
            $('#unit-price').text(formatRupiah(harga));
            $('#qty-display').text(jumlah + ' unit');
            $('#total-price').text(formatRupiah(total));
            $('#total_harga').val(total);
        }
        
        $('#obat, #jumlah').on('change input', calculateTotal);
        
        function formatRupiah(angka) {
            return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
    </script>
</body>
</html>

<?php
if(isset($_POST['update'])) {
    $id_transaksi = $_POST['id_transaksi'];
    $id_pasien = $_POST['id_pasien'];
    $id_obat = $_POST['id_obat'];
    $datetime_transaksi = $_POST['tgl_transaksi'] . ' ' . $_POST['waktu_transaksi'] . ':00';
    $jumlah_obat = (int)$_POST['jumlah_obat'];
    $total_harga = (float)$_POST['total_harga'];
    $metode_bayar = $_POST['metode_bayar'];
    $status_transaksi = $_POST['status_transaksi'];
    $old_status = $_POST['old_status'];
    $old_jumlah = (int)$_POST['old_jumlah'];
    
    // Handle stok berdasarkan perubahan status
    if($old_status != 'Selesai' && $status_transaksi == 'Selesai') {
        // Kurangi stok jika status berubah ke Selesai
        mysqli_query($koneksi, "UPDATE obat SET stok = stok - $jumlah_obat WHERE id_obat='$id_obat'");
    } elseif($old_status == 'Selesai' && $status_transaksi != 'Selesai') {
        // Kembalikan stok jika status berubah dari Selesai
        mysqli_query($koneksi, "UPDATE obat SET stok = stok + $old_jumlah WHERE id_obat='$id_obat'");
    } elseif($old_status == 'Selesai' && $status_transaksi == 'Selesai' && $jumlah_obat != $old_jumlah) {
        // Update stok jika jumlah berubah pada status Selesai
        $selisih = $jumlah_obat - $old_jumlah;
        mysqli_query($koneksi, "UPDATE obat SET stok = stok - $selisih WHERE id_obat='$id_obat'");
    }
    
    $query = "UPDATE transaksi_obat SET 
                id_pasien='$id_pasien',
                id_obat='$id_obat',
                datetime_transaksi='$datetime_transaksi',
                jumlah_obat=$jumlah_obat,
                total_harga=$total_harga,
                metode_bayar='$metode_bayar',
                status_transaksi='$status_transaksi'
              WHERE id_transaksi='$id_transaksi'";
    
    if(mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Transaksi berhasil diupdate!');
                window.location.href='index.php?status_msg=success&message=Transaksi berhasil diperbarui';
              </script>";
    } else {
        echo "<script>
                alert('Gagal mengupdate: " . mysqli_error($koneksi) . "');
                window.location.href='update.php?id=$id_transaksi';
              </script>";
    }
}
?>
