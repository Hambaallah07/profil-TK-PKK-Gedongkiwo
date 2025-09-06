<?php
include "auth.php";
include "koneksi.php"; // koneksi ke database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jabatan = mysqli_real_escape_string($koneksi, $_POST['jabatan']);

    // Handle upload foto
    $foto = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $targetDir = "uploads/"; // buat folder uploads di projectmu
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES["foto"]["name"]);
        $targetFile = $targetDir . $fileName;

        // cek ukuran file (maks 2MB)
        if ($_FILES["foto"]["size"] > 2 * 1024 * 1024) {
            die("Ukuran file terlalu besar. Maksimal 2MB.");
        }

        // cek format file
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($_FILES["foto"]["type"], $allowedTypes)) {
            die("Format file tidak diperbolehkan. Hanya JPG, PNG, GIF.");
        }

        // upload file
        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFile)) {
            $foto = $fileName;
        } else {
            die("Gagal mengupload foto.");
        }
    }

    // simpan ke database
    $query = "INSERT INTO guru_staf (nama_lengkap, jabatan, foto) VALUES ('$nama', '$jabatan', '$foto')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: guru.php?success=1");
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>
