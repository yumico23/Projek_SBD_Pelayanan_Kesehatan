<?php
include '../koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data konsultasi untuk konfirmasi
$query = "SELECT k.*, p.nama_pasien, d.nama_dokter 
          FROM konsultasi k 
          JOIN pasien p ON k.id_pasien = p.id_pasien 
          JOIN dokter d ON k.id_dokter = d.id_dokter 
          WHERE k.id_konsultasi='$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if(!$data) {
    echo "<script>
            alert('Data konsultasi tidak ditemukan!');
            window.location.href='index.php';
          </script>";
    exit;
}

// Hapus data konsultasi
$delete_query = "DELETE FROM konsultasi WHERE id_konsultasi='$id'";

if(mysqli_query($koneksi, $delete_query)) {
    echo "<script>
            alert('Data konsultasi berhasil dihapus!\\n\\nPasien: " . $data['nama_pasien'] . "\\nDokter: " . $data['nama_dokter'] . "');
            window.location.href='index.php?status_msg=success&message=Konsultasi berhasil dihapus';
          </script>";
} else {
    echo "<script>
            alert('Gagal menghapus data: " . mysqli_error($koneksi) . "');
            window.location.href='index.php?status_msg=error&message=Gagal menghapus konsultasi';
          </script>";
}
?>
