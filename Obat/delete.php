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
            alert('Data obat tidak ditemukan!');
            window.location.href='index.php';
          </script>";
    exit;
}

// Cek apakah obat masih ada di transaksi
$cek_transaksi = mysqli_query($koneksi, "SELECT * FROM transaksi_obat WHERE id_obat='$id'");

if(mysqli_num_rows($cek_transaksi) > 0) {
    $total_transaksi = mysqli_num_rows($cek_transaksi);
    echo "<script>
            alert('Data obat tidak dapat dihapus karena masih ada di riwayat transaksi!\\n\\nTotal transaksi: $total_transaksi transaksi\\n\\nObat: {$data['nama_obat']}\\n\\nSilakan hapus transaksi terkait terlebih dahulu atau nonaktifkan obat.');
            window.location.href='index.php';
          </script>";
    exit;
}

// Hapus data obat
$delete_query = "DELETE FROM obat WHERE id_obat='$id'";

if(mysqli_query($koneksi, $delete_query)) {
    $message = "Obat {$data['nama_obat']} berhasil dihapus";
    echo "<script>
            alert('Data obat berhasil dihapus!');
            window.location.href='index.php?status=success&message=$message';
          </script>";
} else {
    echo "<script>
            alert('Gagal menghapus data: " . mysqli_error($koneksi) . "');
            window.location.href='index.php?status=error&message=Gagal menghapus obat';
          </script>";
}
?>