<?php
include '../koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Cek apakah pasien memiliki data terkait di tabel lain
$cek_konsultasi = mysqli_query($koneksi, "SELECT * FROM konsultasi WHERE id_pasien='$id'");
$cek_transaksi = mysqli_query($koneksi, "SELECT * FROM transaksi_obat WHERE id_pasien='$id'");
$cek_permintaan = mysqli_query($koneksi, "SELECT * FROM permintaan_donor WHERE id_pasien='$id'");

if(mysqli_num_rows($cek_konsultasi) > 0 || mysqli_num_rows($cek_transaksi) > 0 || mysqli_num_rows($cek_permintaan) > 0) {
    echo "<script>
            alert('Data pasien tidak dapat dihapus karena masih memiliki riwayat konsultasi, transaksi, atau permintaan donor!\\n\\nSilakan hapus data terkait terlebih dahulu.');
            window.location.href='index.php';
          </script>";
    exit;
}

// Hapus data pasien
$query = "DELETE FROM pasien WHERE id_pasien='$id'";

if(mysqli_query($koneksi, $query)) {
    echo "<script>
            alert('Data berhasil dihapus!');
            window.location.href='index.php?status=success&message=Data pasien berhasil dihapus';
          </script>";
} else {
    echo "<script>
            alert('Gagal menghapus data: " . mysqli_error($koneksi) . "');
            window.location.href='index.php?status=error&message=Gagal menghapus data';
          </script>";
}
?>