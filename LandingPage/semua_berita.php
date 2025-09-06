<?php
include "dashboard/koneksi.php";

// jumlah berita per halaman (misalnya 9 per halaman = 3 kolom x 3 baris)
$perPage = 9;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$offset = ($page - 1) * $perPage;

// hitung total berita
$totalQuery = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM berita");
$totalRow   = mysqli_fetch_assoc($totalQuery);
$totalBerita = $totalRow['total'];
$totalPages  = ceil($totalBerita / $perPage);

// ambil berita sesuai halaman
$query = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal DESC LIMIT $offset, $perPage");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Semua Berita - TK PKK Gedongkiwo</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f9f9f9;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 1100px;
      margin: auto;
      padding: 20px;
    }
    h1 {
      text-align: center;
      margin-bottom: 20px;
    }

    /* Grid layout 3 kolom */
    .news-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* 3 kolom */
    gap: 16px; /* jarak antar kotak */
    }

    .news-card {
    background: #fff;
    border-radius: 10px;
    padding: 12px;                 /* lebih kecil dari 16px */
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    transition: transform 0.2s ease;
    }

    .news-card:hover {
      transform: translateY(-3px);
    }
    .news-image img {
      width: 100%;
      height: 150px; /* lebih kecil */
      object-fit: cover;
      display: block;
    }
    .news-content {
      padding: 10px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }
    .news-meta {
      font-size: 0.75rem;
      color: #666;
      margin-bottom: 6px;
    }
    .news-title {
      font-size: 0.95rem;
      margin: 0 0 8px;
      color: #333;
      line-height: 1.2;
    }
    .news-excerpt {
      font-size: 0.8rem;
      color: #555;
      flex: 1;
      line-height: 1.3;
    }
    .news-link {
      margin-top: 8px;
      text-decoration: none;
      font-weight: bold;
      font-size: 0.8rem;
      color: #007bff;
    }

    /* Pagination */
    .pagination {
      margin-top: 25px;
      text-align: center;
    }
    .pagination a {
      display: inline-block;
      margin: 0 3px;
      padding: 6px 10px;
      border: 1px solid #ddd;
      border-radius: 4px;
      text-decoration: none;
      font-size: 0.85rem;
      color: #007bff;
    }
    .pagination a.active {
      background-color: #007bff;
      color: white;
      border-color: #007bff;
    }
    .pagination a:hover {
      background-color: #0056b3;
      color: white;
    }

    /* Header dengan judul sticky */
    .page-header {
    position: sticky;
    top: 0;
    background: #f9f9f9;
    z-index: 100;
    padding: 16px 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #eee;
    }



    .page-header h1 {
    margin: 0;
    font-size: 1.5rem;
    text-align: center;
    }

    /* Tombol back */
    .back-btn {
    display: inline-block;
    padding: 6px 12px;
    background: #007bff;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: bold;
    }

    .back-btn:hover {
    background: #0056b3;
    }

    /* Responsive */
    @media (max-width: 992px) {
      .news-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }
    @media (max-width: 600px) {
      .news-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="page-header">
        <a href="webkkn.php#berita" class="back-btn">← Kembali</a>
        <h1>Semua Berita</h1>
    </div>
    
    <div class="news-grid">
      <?php while ($row = mysqli_fetch_assoc($query)) : ?>
        <article class="news-card">
          <div class="news-image">
            <?php if (!empty($row['gambar'])): ?>
              <img src="dashboard/uploads/<?= $row['gambar']; ?>" alt="<?= htmlspecialchars($row['judul']); ?>">
            <?php else: ?>
              <img src="https://via.placeholder.com/400x200/cccccc/333333?text=No+Image" alt="No image">
            <?php endif; ?>
          </div>
          <div class="news-content">
            <div class="news-meta">
              <span class="news-date"><?= date('d F Y', strtotime($row['tanggal'])); ?></span>
            </div>
            <h3 class="news-title"><?= htmlspecialchars($row['judul']); ?></h3>
            <p class="news-excerpt"><?= substr(strip_tags($row['isi']), 0, 80); ?>...</p>
            <a href="detail_berita.php?id=<?= $row['id']; ?>" class="news-link">Baca Selengkapnya →</a>
          </div>
        </article>
      <?php endwhile; ?>
    </div>

    <!-- Pagination -->
    <div class="pagination">
      <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1; ?>">&laquo; Prev</a>
      <?php endif; ?>

      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i; ?>" class="<?= ($i == $page) ? 'active' : ''; ?>"><?= $i; ?></a>
      <?php endfor; ?>

      <?php if ($page < $totalPages): ?>
        <a href="?page=<?= $page + 1; ?>">Next &raquo;</a>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
