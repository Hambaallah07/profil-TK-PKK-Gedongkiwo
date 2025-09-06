<?php
include "auth.php";
include "koneksi.php";

// Ambil semua data kontak
$query = "SELECT * FROM kontak ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Berita - TK PKK Gedongkiwo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar-header {
            text-align: center;
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header h2 {
            font-size: 20px;
            margin-bottom: 5px;
        }

        .sidebar-header p {
            font-size: 12px;
            opacity: 0.8;
        }

        .nav-menu {
            padding: 20px 0;
        }

        .nav-item {
            padding: 15px 25px;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .nav-item a {
            color: white;
            text-decoration: none;
            display: block;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.1);
            border-left-color: #fff;
        }

        .nav-item.active {
            background: rgba(255,255,255,0.2);
            border-left-color: #fff;
        }

        .nav-item i {
            margin-right: 10px;
            width: 20px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 20px;
        }

        .content-header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .content-header h1 {
            color: #333;
            margin-bottom: 5px;
        }

        .content-header p {
            color: #666;
        }

        .content-body {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        /* Buttons */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #5a6fd8;
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
        }

        .btn-warning {
            background: #ffc107;
            color: #212529;
        }

        .btn-warning:hover {
            background: #e0a800;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }

        /* Cards */
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-header {
            padding: 20px;
            border-bottom: 1px solid #e1e8ed;
            background: #f8f9fa;
        }

        .card-header h3 {
            margin: 0;
            color: #333;
        }

        .card-body {
            padding: 20px;
        }

        /* Tables */
        .table-container {
            padding: 20px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .table th,
        .table td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid #e1e8ed;
        }

        .table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }

        .table tr:hover {
            background: #f8f9fa;
        }

        /* Status badges */
        .badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }

        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                order: 2;
            }
            
            .main-content {
                order: 1;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Admin Panel</h2>
                <p>TK PKK Gedongkiwo</p>
            </div>
            
            <nav class="nav-menu">
                <div class="nav-item">
                    <a href="berita.php">
                        <i class="fas fa-newspaper"></i>
                        <span>Kelola Berita</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="guru.php">
                        <i class="fas fa-users"></i>
                        <span>Guru & Staf</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="kontak.php">
                        <i class="fas fa-address-book"></i>
                        <span>kontak</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="proses_logout.php">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>logout</span>
                    </a>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="content-header">
                <h1>Selamat Datang di Admin Panel</h1>
                <p>Kelola berita, data guru & staf dan Kontak TK PKK Gedongkiwo</p>
            </div>

            <div class="content-body">
                <div class="card">
                    <div class="card-header">
                        <h3>Kelola Kontak</h3>
                    </div>
                    <div class="card-body">
                        <a href="form_tambah_kontak.php" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Kontak Baru
                        </a>
                        
                        <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Alamat</th>
                                        <th>Telepon/WA</th>
                                        <th>Email</th>
                                        <th>Aksi</th>

                                    </tr>
                                </thead>
                                <tbody> 
                                      <?php if (mysqli_num_rows($result) > 0): ?>
                                            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                                                <tr>
                                                <td><?= nl2br(htmlspecialchars($row['alamat'])); ?></td>
                                                <td><?= nl2br(htmlspecialchars($row['telepon'])); ?></td>
                                                <td><?= htmlspecialchars($row['email']); ?></td>
                                                <td>
                                                    <a href="form_edit_kontak.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <a href="proses_hapus_kontak.php?id=<?= $row['id']; ?>" 
                                                    onclick="return confirm('Yakin mau hapus data ini?');"
                                                    class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Hapus
                                                    </a>
                                                </td>
                                                </tr>
                                            <?php endwhile; ?>
                                            <?php else: ?>
                                            <tr><td colspan="4" style="text-align:center;">Belum ada data kontak.</td></tr>
                                        <?php endif; ?>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>