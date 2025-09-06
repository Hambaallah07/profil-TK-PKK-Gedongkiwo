<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $alamat  = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $email   = mysqli_real_escape_string($koneksi, $_POST['email']);

    if (!empty($alamat) && !empty($telepon) && !empty($email)) {
        $query = "INSERT INTO kontak (alamat, telepon, email) VALUES ('$alamat', '$telepon', '$email')";
        if (mysqli_query($koneksi, $query)) {
            header("Location: kontak.php");
            exit;
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    } else {
        echo "Semua field wajib diisi.";
    }
}
?>
