<?php
include "dashboard/koneksi.php";

if (!isset($_GET['id'])) {
    die("Error: ID berita tidak ditemukan.");
}

$id = (int) $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM berita WHERE id=$id");
if (!$query) {
    die("Query error: " . mysqli_error($koneksi));
}
if (mysqli_num_rows($query) == 0) {
    die("Error: Berita dengan ID $id tidak ditemukan.");
}
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($data['judul']); ?> - TK PKK Gedongkiwo</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 0;
      color: #333;
    }
    .container {
      max-width: 900px;
      margin: 40px auto;
      padding: 20px;
    }
    .news-detail {
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      padding: 30px;
    }
    .news-detail img {
      width: 100%;
      height: auto;
      border-radius: 8px;
      margin: 20px 0;
    }
    .news-title {
      font-size: 1.8rem;
      margin-bottom: 10px;
      color: #222;
    }
    .news-meta {
      font-size: 0.9rem;
      color: #777;
      margin-bottom: 20px;
    }
    .news-content {
      font-size: 1rem;
      line-height: 1.6;
      color: #444;
    }
    .btn-back {
      display: inline-block;
      margin-top: 30px;
      background: #667eea;
      color: #fff;
      text-decoration: none;
      padding: 10px 20px;
      border-radius: 8px;
      font-weight: 600;
      transition: background 0.3s;
    }
    .btn-back:hover {
      background: #5a6fd8;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="news-detail">
      <h1 class="news-title"><?= htmlspecialchars($data['judul']); ?></h1>
      <div class="news-meta">
        Dipublikasikan pada <?= date('d F Y', strtotime($data['tanggal'])); ?>
      </div>

      <?php if (!empty($data['gambar'])): ?>
        <img src="dashboard/uploads/<?= $data['gambar']; ?>" alt="<?= htmlspecialchars($data['judul']); ?>">
      <?php endif; ?>

      <div class="news-content">
        <?= nl2br($data['isi']); ?>
      </div>

      <a href="webkkn.php#berita" class="btn-back">← Kembali ke Berita</a>
    </div>
  </div>
</body>
</html>
