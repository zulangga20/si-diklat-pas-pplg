<?php
// Pengaturan server database lokal (bawaan Laragon)
$host     = "localhost";
$username = "root";
$password = ""; // Password default MySQL di Laragon adalah kosong
$database = "sidiklat";

// Membuat koneksi ke MySQL
$koneksi = mysqli_connect($host, $username, $password, $database);

// Mengecek apakah koneksi berhasil atau gagal
if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>