<?php
include "auth.php";
include "koneksi.php";

if (!isset($_GET['id'])) {
    die("Error: ID berita tidak ditemukan.");
}

$id = (int) $_GET['id'];

// ambil data dulu (untuk tahu nama file gambar)
$result = mysqli_query($koneksi, "SELECT * FROM berita WHERE id=$id");
$data   = mysqli_fetch_assoc($result);

// kalau ada file gambar, hapus
if (!empty($data['gambar']) && file_exists("uploads/" . $data['gambar'])) {
    unlink("uploads/" . $data['gambar']);
}

// hapus data berita di database
mysqli_query($koneksi, "DELETE FROM berita WHERE id=$id");

// kembali ke halaman berita
header("Location: berita.php");
exit;
