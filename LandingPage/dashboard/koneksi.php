<?php
$host     = "localhost";   // host server
$user     = "root";        // username MySQL
$password = "";            // password MySQL
$database = "tkpkkgedongkiwo";     // nama database Anda

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $password, $database);

// Mengecek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
} else {
    // echo "Koneksi berhasil"; // aktifkan untuk test
}
?>
