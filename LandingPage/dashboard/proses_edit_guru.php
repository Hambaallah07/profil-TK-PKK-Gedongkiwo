<?php
include "auth.php";
include "koneksi.php";

$id          = $_POST['id'];
$namaLengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
$jabatan     = $_POST['jabatan'];
$fotoLama    = $_POST['foto_lama'];

if (!empty($_FILES['foto']['name'])) {
    $namaFile = time() . '_' . basename($_FILES['foto']['name']);
    $tmpName  = $_FILES['foto']['tmp_name'];

    if (move_uploaded_file($tmpName, "uploads/" . $namaFile)) {
        // hapus foto lama kalau ada
        if (!empty($fotoLama) && file_exists("uploads/" . $fotoLama)) {
            unlink("uploads/" . $fotoLama);
        }

        // update dengan foto baru
        $query = "UPDATE guru_staf 
                  SET nama_lengkap='$namaLengkap', jabatan='$jabatan', foto='$namaFile' 
                  WHERE id=$id";
    } else {
        die("Gagal mengupload foto baru.");
    }
} else {
    // tanpa ganti foto
    $query = "UPDATE guru_staf 
              SET nama_lengkap='$namaLengkap', jabatan='$jabatan' 
              WHERE id=$id";
}

if (mysqli_query($koneksi, $query)) {
    header("Location: guru.php");
    exit;
} else {
    echo "Error: " . mysqli_error($koneksi);
}
