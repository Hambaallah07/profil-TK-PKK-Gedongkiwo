<?php
include "auth.php";
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Cek dulu apakah ada foto untuk dihapus dari folder
    $result = mysqli_query($koneksi, "SELECT foto FROM guru_staf WHERE id=$id");
    $data = mysqli_fetch_assoc($result);
    if ($data['foto'] != "" && file_exists("uploads/" . $data['foto'])) {
        unlink("uploads/" . $data['foto']); // hapus file foto
    }

    // Hapus data dari database
    $query = "DELETE FROM guru_staf WHERE id=$id";
    if (mysqli_query($koneksi, $query)) {
        header("Location: guru.php?pesan=hapus_berhasil");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: guru.php");
}
