<?php
include "auth.php";
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($koneksi, "SELECT * FROM kontak WHERE id=$id");

    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
    } else {
        $data = null;
    }
} else {
    $data = null;
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kontak - TK PKK Gedongkiwo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            color: #333;
            margin: 0;
        }
        .main-content {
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
        .content-body {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-container { padding: 30px; }
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }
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
        .btn-primary { background: #667eea; color: white; }
        .btn-primary:hover { background: #5a6fd8; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-warning:hover { background: #e0a800; }
    </style>
</head>
<body>

    <div class="main-content">
        <div class="content-header">
            <h1>Edit Kontak</h1>
            <p>Edit data kontak TK PKK Gedongkiwo (alamat, telepon, email)</p>
        </div>

        <div class="content-body">
            <div class="card">
                <div class="card-header">
                    <h3>Form Edit Kontak</h3>
                </div>
                <div class="card-body">
                    <div class="form-container">
                        <form id="kontakForm" action="proses_edit_kontak.php" method="post">
                             <input type="hidden" name="id" value="<?= $data['id']; ?>">

                            
                            <div class="form-group">
                                <label for="alamat">Alamat *</label>
                                <textarea id="alamat" name="alamat" rows="3"  required><?php echo $data ? $data['alamat'] : ''; ?></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="telepon">Telepon / WA *</label>
                                <textarea id="telepon" name="telepon" rows="3" required><?php echo $data ? $data['telepon'] : ''; ?></textarea>
                                <small class="form-text">Bisa lebih dari satu, pisahkan dengan enter.</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" name="email" value="<?php echo $data ? $data['email'] : ''; ?>" required>
                            </div>
                            
                            <div class="form-actions">
                                <a href="kontak.php" class="btn btn-warning">
                                    <i class="fas fa-times"></i> Kembali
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

</body>
</html>
