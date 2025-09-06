<?php
include "auth.php";
include "koneksi.php";

if (!isset($_GET['id'])) {
    die("Error: ID berita tidak ditemukan.");
}

$id = (int) $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM berita WHERE id=$id");
if (!$query) {
    die("Query error: " . mysqli_error($koneksi));
}
if (mysqli_num_rows($query) == 0) {
    die("Error: Data berita dengan ID $id tidak ditemukan.");
}
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Berita - TK PKK Gedongkiwo</title>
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

        /* Forms */
        .form-container {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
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

        .btn-warning {
            background: #ffc107;
            color: #212529;
        }

        .btn-warning:hover {
            background: #e0a800;
        }

        /* Image Preview */
        .image-preview {
            margin-top: 10px;
            max-width: 200px;
        }

        .image-preview img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            border: 2px solid #e0e0e0;
        }

        .form-text {
            color: #666;
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }

        /* File Input Styling */
        input[type="file"] {
            padding: 8px;
            border: 2px dashed #e0e0e0;
            border-radius: 8px;
            background: #f8f9fa;
            cursor: pointer;
        }

        input[type="file"]:hover {
            border-color: #667eea;
            background: #f0f2ff;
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
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
        <!-- Main Content -->
        <div class="main-content">
            <div class="content-header">
                <h1>Edit</h1>
                <p>Edit berita dan informasi terbaru TK PKK Gedongkiwo</p>
            </div>

            <div class="content-body">
                <div class="card">
                    <div class="card-header">
                        <h3>Form Edit Berita</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-container">
                            <form id="beritaForm" action="proses_edit_berita.php" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="id" value="<?= $data['id']; ?>">
                                <input type="hidden" name="gambar_lama" value="<?= $data['gambar']; ?>">
                                <div class="form-group">
                                    <label for="judul">Judul Berita *</label>
                                    <input type="text" id="judul" name="judul" value="<?= htmlspecialchars($data['judul']); ?>" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="tanggal">Tanggal Berita *</label>
                                    <input type="date" name="tanggal" value="<?= $data['tanggal']; ?>" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="isi">Isi Berita *</label>
                                     <textarea name="isi" rows="5" required><?= htmlspecialchars($data['isi']); ?></textarea>
                                    
                                </div>
                                
                                <div class="form-group">

                                    <label for="foto">Foto Berita</label>
                                    <?php if (!empty($data['gambar'])): ?>
                                        <img src="uploads/<?= $data['gambar']; ?>" width="100"><br>
                                    <?php endif; ?>
                                    <input type="file" id="foto" name="gambar" accept="image/*">
                                    <div id="fotoPreview" class="image-preview"></div>
                                    <small class="form-text">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                                </div>
                                
                                <div class="form-actions">
                                    <a href="berita.php" class="btn btn-warning">
                                        <i class="fas fa-times"></i> Keluar
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>