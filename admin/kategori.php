<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['admin_id'])) {
    header('Location: /selangkah/admin/login.php');
    exit;
}

$success = '';
$error = '';

// Tambah kategori
if(isset($_POST['aksi']) && $_POST['aksi'] === 'tambah') {
    $nama = trim($_POST['nama']);
    $slug = strtolower(str_replace(' ', '-', $nama));
    $deskripsi = trim($_POST['deskripsi']);
    $icon = trim($_POST['icon']);

    $cek = $pdo->prepare("SELECT id FROM kategori WHERE slug = ?");
    $cek->execute([$slug]);

    if($cek->fetch()) {
        $error = 'Kategori sudah ada!';
    } else {
        $pdo->prepare("INSERT INTO kategori (nama, slug, deskripsi, icon) VALUES (?,?,?,?)")
            ->execute([$nama, $slug, $deskripsi, $icon]);
        $success = 'Kategori berhasil ditambahkan!';
    }
}

// Hapus kategori
if(isset($_GET['hapus'])) {
    $pdo->prepare("DELETE FROM kategori WHERE id = ?")->execute([$_GET['hapus']]);
    $success = 'Kategori berhasil dihapus!';
}

$kategori = $pdo->query("SELECT * FROM kategori ORDER BY nama ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - SeLangkah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="/selangkah/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="d-flex">

    <!-- Sidebar -->
    <div class="admin-sidebar" style="width:260px; min-width:260px">
        <div class="px-4 mb-4">
            <a href="/selangkah/" class="navbar-brand">
                <span class="logo-icon">🌿</span>
                <span class="logo-text">Se<span class="logo-highlight">Langkah</span></span>
            </a>
        </div>
        <nav>
            <a href="/selangkah/admin/index.php" class="admin-nav-link">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            <a href="/selangkah/admin/destinasi.php" class="admin-nav-link">
                <i class="fas fa-map-marked-alt"></i> Destinasi
            </a>
            <a href="/selangkah/admin/kategori.php" class="admin-nav-link active">
                <i class="fas fa-tags"></i> Kategori
            </a>
            <a href="/selangkah/admin/users.php" class="admin-nav-link">
                <i class="fas fa-users"></i> Pengguna
            </a>
            <hr style="border-color:rgba(255,255,255,0.1); margin:16px 24px">
            <a href="/selangkah/" class="admin-nav-link">
                <i class="fas fa-globe"></i> Lihat Website
            </a>
            <a href="/selangkah/admin/logout.php" class="admin-nav-link">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </a>
            <a href="/selangkah/admin/submission.php" class="admin-nav-link">
                <i class="fas fa-inbox"></i> Pengajuan
            </a>
        </nav>
    </div>

    <!-- Konten -->
    <div class="admin-content flex-grow-1">
        <h4 style="font-weight:800; color:var(--primary); margin-bottom:24px">Kelola Kategori</h4>

        <?php if($success): ?>
        <div class="alert alert-success rounded-3 mb-4"><?= $success ?></div>
        <?php endif; ?>
        <?php if($error): ?>
        <div class="alert alert-danger rounded-3 mb-4"><?= $error ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Form Tambah -->
            <div class="col-lg-4">
                <div class="admin-card">
                    <h5>Tambah Kategori</h5>
                    <form method="POST">
                        <input type="hidden" name="aksi" value="tambah">
                        <div class="mb-3">
                            <label class="form-label">Nama Kategori</label>
                            <input type="text" name="nama" class="form-control" 
                                   placeholder="contoh: Wisata Alam" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3"
                                      placeholder="Deskripsi singkat kategori"></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Icon (Font Awesome)</label>
                            <input type="text" name="icon" class="form-control"
                                   placeholder="contoh: fa-mountain">
                            <small style="color:var(--gray); font-size:0.8rem">
                                Cari icon di fontawesome.com
                            </small>
                        </div>
                        <button type="submit" class="btn-primary-custom">
                            Tambah Kategori
                        </button>
                    </form>
                </div>
            </div>

            <!-- Tabel Kategori -->
            <div class="col-lg-8">
                <div class="admin-card">
                    <h5>Daftar Kategori</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Slug</th>
                                    <th>Icon</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($kategori as $k): ?>
                                <tr>
                                    <td style="font-weight:600"><?= $k['nama'] ?></td>
                                    <td style="font-size:0.85rem; color:var(--gray)"><?= $k['slug'] ?></td>
                                    <td><i class="fas <?= $k['icon'] ?>" style="color:var(--primary-lighter)"></i></td>
                                    <td>
                                        <a href="?hapus=<?= $k['id'] ?>" class="btn-hapus"
                                           onclick="return confirm('Hapus kategori ini?')">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>