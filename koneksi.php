<?php
// Pastikan tidak ada spasi, baris kosong, atau karakter lain sebelum tag PHP ini.
// koneksi.php
$servername = "localhost";
$username = "root";
$password = ""; // SESUAIKAN DENGAN PASSWORD DATABASE ANDA (kosong jika tidak ada)
$dbname = "tiket_wisata"; // Nama database Anda

// Buat koneksi menggunakan gaya object-oriented
$koneksi = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($koneksi->connect_error) {
    // hentikan eksekusi jika koneksi gagal dan tampilkan pesan error
    die("Koneksi Database Gagal: " . $koneksi->connect_error);
}
?>