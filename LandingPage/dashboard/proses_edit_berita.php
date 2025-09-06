
<?php
include "auth.php"; 
include "koneksi.php";

$id      = $_POST['id'];
$judul   = mysqli_real_escape_string($koneksi, $_POST['judul']);
$tanggal = $_POST['tanggal'];
$isi     = mysqli_real_escape_string($koneksi, $_POST['isi']); 
$gambarLama = $_POST['gambar_lama'];


if (!empty($_FILES['gambar']['name'])) {
    $namaFile = time() . '_' . basename($_FILES['gambar']['name']);
    $tmpName  = $_FILES['gambar']['tmp_name'];

    if (move_uploaded_file($tmpName, "uploads/" . $namaFile)) {
        // hapus foto lama kalau ada
        if (!empty($gambarLama) && file_exists("uploads/" . $gambarLama)) {
            unlink("uploads/" . $gambarLama);
        }

        // update dengan foto baru
        $query = "UPDATE berita 
                  SET judul='$judul', tanggal='$tanggal', isi='$isi', gambar='$namaFile' 
                  WHERE id=$id";
                
    } else {
        die("Gagal mengupload foto baru.");
    }
} else {
    // tanpa ganti foto
    $query = "UPDATE berita
              SET judul='$judul', tanggal='$tanggal', isi='$isi' 
              WHERE id=$id";
}

if (mysqli_query($koneksi, $query)) {
    header("Location: berita.php");
    exit;
} else {
    echo "Error: " . mysqli_error($koneksi);
}


