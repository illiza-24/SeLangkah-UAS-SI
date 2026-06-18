<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['admin_id'])) {
    header('Location: /selangkah/admin/login.php');
    exit;
}

$success = '';

// Hapus user
if(isset($_GET['hapus'])) {
    // Hapus favorit user dulu
    $pdo->prepare("DELETE FROM favorit WHERE user_id = ?")->execute([$_GET['hapus']]);
    // Hapus user
    $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$_GET['hapus']]);
    $success = 'Pengguna berhasil dihapus!';
}

$users = $pdo->query("
    SELECT u.*, COUNT(f.id) as total_favorit 
    FROM users u 
    LEFT JOIN favorit f ON u.id = f.user_id 
    GROUP BY u.id 
    ORDER BY u.created_at DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - SeLangkah</title>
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
            <a href="/selangkah/admin/kategori.php" class="admin-nav-link">
                <i class="fas fa-tags"></i> Kategori
            </a>
            <a href="/selangkah/admin/users.php" class="admin-nav-link active">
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
        <h4 style="font-weight:800; color:var(--primary); margin-bottom:24px">Kelola Pengguna</h4>

        <?php if($success): ?>
        <div class="alert alert-success rounded-3 mb-4"><?= $success ?></div>
        <?php endif; ?>

        <div class="admin-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5>Daftar Pengguna</h5>
                <span style="color:var(--gray); font-size:0.9rem">
                    Total: <strong><?= count($users) ?></strong> pengguna
                </span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Favorit</th>
                            <th>Bergabung</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($users)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4" style="color:var(--gray)">
                                Belum ada pengguna terdaftar
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach($users as $u): ?>
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:10px">
                                    <div style="width:36px; height:36px; border-radius:50%; 
                                                background:var(--primary-lighter); display:flex; 
                                                align-items:center; justify-content:center; 
                                                color:white; font-weight:700; font-size:0.9rem">
                                        <?= strtoupper(substr($u['nama'], 0, 1)) ?>
                                    </div>
                                    <span style="font-weight:600"><?= $u['nama'] ?></span>
                                </div>
                            </td>
                            <td style="color:var(--gray); font-size:0.9rem"><?= $u['email'] ?></td>
                            <td>
                                <span style="background:var(--cream); padding:4px 10px; 
                                             border-radius:20px; font-size:0.85rem; font-weight:600;
                                             color:var(--primary)">
                                    <?= $u['total_favorit'] ?> destinasi
                                </span>
                            </td>
                            <td style="color:var(--gray); font-size:0.85rem">
                                <?= date('d M Y', strtotime($u['created_at'])) ?>
                            </td>
                            <td>
                                <a href="?hapus=<?= $u['id'] ?>" class="btn-hapus"
                                   onclick="return confirm('Hapus pengguna <?= $u['nama'] ?>?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>