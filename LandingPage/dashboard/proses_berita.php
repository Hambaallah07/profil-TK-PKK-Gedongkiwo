<?php
include "auth.php";
include "koneksi.php";

$judul   = mysqli_real_escape_string($koneksi, $_POST['judul']);
$tanggal = $_POST['tanggal'];
$isi     = mysqli_real_escape_string($koneksi, $_POST['isi']);
$gambar  = null;

// Pastikan folder uploads ada
$targetDir = "uploads/";
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

// Proses upload gambar
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
    $fileName   = time() . "_" . basename($_FILES["gambar"]["name"]);
    $targetFile = $targetDir . $fileName;

    // Validasi ukuran (maks 2MB)
    if ($_FILES["gambar"]["size"] > 2 * 1024 * 1024) {
        die("Ukuran file terlalu besar. Maksimal 2MB.");
    }

    // Validasi tipe file
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($_FILES["gambar"]["type"], $allowedTypes)) {
        die("Format file tidak diperbolehkan. Hanya JPG, PNG, GIF.");
    }

    // Upload file
    if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFile)) {
        $gambar = $fileName;
    } else {
        die("Gagal mengupload gambar.");
    }
}

// Simpan data ke database
$query = "INSERT INTO berita (judul, tanggal, isi, gambar) 
          VALUES ('$judul', '$tanggal', '$isi', '$gambar')";

if (mysqli_query($koneksi, $query)) {
    header("Location: berita.php?pesan=sukses");
    exit;
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
