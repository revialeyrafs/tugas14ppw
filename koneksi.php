<?php
// Membuat koneksi ke database MySQL
$koneksi = mysqli_connect("localhost", "root", "", "kampus");

// Memeriksa apakah koneksi berhasil atau gagal
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>