<?php
// Konfigurasi koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db = "layanan_kesehatan";

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset ke utf8
mysqli_set_charset($koneksi, "utf8");

// Fungsi untuk generate ID otomatis
function generateID($koneksi, $table, $field, $prefix) {
    $query = "SELECT $field FROM $table ORDER BY $field DESC LIMIT 1";
    $result = mysqli_query($koneksi, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $lastID = $row[$field];
        $num = (int)substr($lastID, strlen($prefix)) + 1;
    } else {
        $num = 1;
    }
    
    return $prefix . str_pad($num, 3, '0', STR_PAD_LEFT);
}

// Fungsi untuk format tanggal Indonesia
function formatTanggalIndo($tanggal) {
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    
    $pecah = explode('-', $tanggal);
    return $pecah[2] . ' ' . $bulan[(int)$pecah[1]] . ' ' . $pecah[0];
}

// Fungsi untuk format rupiah
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>