<?php
include "auth.php";
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $query = "DELETE FROM kontak WHERE id=$id";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Kontak berhasil dihapus');window.location='kontak.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    header("Location: kontak.php");
    exit;
}
