<?php
include "auth.php";
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id      = (int) $_POST['id'];
    $alamat  = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $email   = mysqli_real_escape_string($koneksi, $_POST['email']);

    $query = "UPDATE kontak 
              SET alamat='$alamat', telepon='$telepon', email='$email' 
              WHERE id=$id";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Kontak berhasil diperbarui');window.location='kontak.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
