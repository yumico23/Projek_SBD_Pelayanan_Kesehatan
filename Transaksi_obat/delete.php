<?php
include '../koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data transaksi
$query = "SELECT t.*, p.nama_pasien, o.nama_obat 
          FROM transaksi_obat t 
          JOIN pasien p ON t.id_pasien = p.id_pasien 
          JOIN obat o ON t.id_obat = o.id_obat 
          WHERE t.id_transaksi='$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if(!$data) {
    echo "<script>
            alert('Data transaksi tidak ditemukan!');
            window.location.href='index.php';
          </script>";
    exit;
}

// Jika status transaksi adalah Selesai, kembalikan stok
if($data['status_transaksi'] == 'Selesai') {
    $update_stok = "UPDATE obat SET stok = stok + {$data['jumlah_obat']} WHERE id_obat='{$data['id_obat']}'";
    mysqli_query($koneksi, $update_stok);
}

// Hapus transaksi
$delete_query = "DELETE FROM transaksi_obat WHERE id_transaksi='$id'";

if(mysqli_query($koneksi, $delete_query)) {
    $message = "Transaksi {$data['id_transaksi']} berhasil dihapus";
    if($data['status_transaksi'] == 'Selesai') {
        $message .= ". Stok {$data['nama_obat']} dikembalikan: +{$data['jumlah_obat']}";
    }
    
    echo "<script>
            alert('Data transaksi berhasil dihapus!');
            window.location.href='index.php?status_msg=success&message=$message';
          </script>";
} else {
    echo "<script>
            alert('Gagal menghapus data: " . mysqli_error($koneksi) . "');
            window.location.href='index.php?status_msg=error&message=Gagal menghapus transaksi';
          </script>";
}
?>