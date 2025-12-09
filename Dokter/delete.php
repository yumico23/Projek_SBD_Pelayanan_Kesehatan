<?php
include '../koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Cek apakah dokter memiliki data konsultasi
$cek_konsultasi = mysqli_query($koneksi, "SELECT * FROM konsultasi WHERE id_dokter='$id'");

if(mysqli_num_rows($cek_konsultasi) > 0) {
    echo "<script>
            alert('Data dokter tidak dapat dihapus karena masih memiliki riwayat konsultasi!\\n\\nTotal konsultasi: " . mysqli_num_rows($cek_konsultasi) . " konsultasi\\n\\nSilakan hapus atau transfer konsultasi terlebih dahulu.');
            window.location.href='index.php';
          </script>";
    exit;
}

// Hapus data dokter
$query = "DELETE FROM dokter WHERE id_dokter='$id'";

if(mysqli_query($koneksi, $query)) {
    echo "<script>
            alert('Data dokter berhasil dihapus!');
            window.location.href='index.php?status=success&message=Data dokter berhasil dihapus';
          </script>";
} else {
    echo "<script>
            alert('Gagal menghapus data: " . mysqli_error($koneksi) . "');
            window.location.href='index.php?status=error&message=Gagal menghapus data';
          </script>";
}
?>