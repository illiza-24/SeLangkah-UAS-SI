<?php
session_start();
require_once '../config/database.php';

// Cek login admin
if(!isset($_SESSION['admin_id'])) {
    header('Location: /selangkah/admin/login.php');
    exit;
}

// Hitung statistik
$total_destinasi = $pdo->query("SELECT COUNT(*) FROM destinasi")->fetchColumn();
$total_kategori = $pdo->query("SELECT COUNT(*) FROM kategori")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_favorit = $pdo->query("SELECT COUNT(*) FROM favorit")->fetchColumn();

// Destinasi terbaru
$destinasi_terbaru = $pdo->query("
    SELECT d.*, k.nama as kategori_nama 
    FROM destinasi d 
    JOIN kategori k ON d.kategori_id = k.id 
    ORDER BY d.created_at DESC LIMIT 5
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SeLangkah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="/selangkah/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="d-flex">

    <!-- Sidebar -->
    <div class="admin-sidebar" style="width: 260px; min-width: 260px">
        <div class="px-4 mb-4">
            <a href="/selangkah/" class="navbar-brand">
                <span class="logo-icon">🌿</span>
                <span class="logo-text">Se<span class="logo-highlight">Langkah</span></span>
            </a>
        </div>
        <nav>
            <a href="/selangkah/admin/index.php" class="admin-nav-link active">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            <a href="/selangkah/admin/destinasi.php" class="admin-nav-link">
                <i class="fas fa-map-marked-alt"></i> Destinasi
            </a>
            <a href="/selangkah/admin/kategori.php" class="admin-nav-link">
                <i class="fas fa-tags"></i> Kategori
            </a>
            <a href="/selangkah/admin/users.php" class="admin-nav-link">
                <i class="fas fa-users"></i> Pengguna
            </a>
            <hr style="border-color: rgba(255,255,255,0.1); margin: 16px 24px">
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

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 style="font-weight:800; color:var(--primary); margin:0">Dashboard</h4>
                <p style="color:var(--gray); font-size:0.9rem; margin:0">
                    Selamat datang, <?= $_SESSION['admin_nama'] ?>!
                </p>
            </div>
        </div>

        <!-- Statistik -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="admin-card text-center">
                    <i class="fas fa-map-marked-alt fa-2x mb-3" style="color:var(--primary-lighter)"></i>
                    <h3 style="font-weight:800; color:var(--primary)"><?= $total_destinasi ?></h3>
                    <p style="color:var(--gray); margin:0; font-size:0.9rem">Total Destinasi</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="admin-card text-center">
                    <i class="fas fa-tags fa-2x mb-3" style="color:var(--primary-lighter)"></i>
                    <h3 style="font-weight:800; color:var(--primary)"><?= $total_kategori ?></h3>
                    <p style="color:var(--gray); margin:0; font-size:0.9rem">Total Kategori</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="admin-card text-center">
                    <i class="fas fa-users fa-2x mb-3" style="color:var(--primary-lighter)"></i>
                    <h3 style="font-weight:800; color:var(--primary)"><?= $total_users ?></h3>
                    <p style="color:var(--gray); margin:0; font-size:0.9rem">Total Pengguna</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="admin-card text-center">
                    <i class="fas fa-heart fa-2x mb-3" style="color:#EF4444"></i>
                    <h3 style="font-weight:800; color:var(--primary)"><?= $total_favorit ?></h3>
                    <p style="color:var(--gray); margin:0; font-size:0.9rem">Total Favorit</p>
                </div>
            </div>
        </div>

        <!-- Destinasi Terbaru -->
        <div class="admin-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5>Destinasi Terbaru</h5>
                <a href="/selangkah/admin/destinasi.php" 
                   style="color:var(--primary-lighter); font-size:0.9rem; font-weight:600">
                    Lihat Semua
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Kabupaten</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($destinasi_terbaru)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4" style="color:var(--gray)">
                                Belum ada destinasi
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach($destinasi_terbaru as $d): ?>
                        <tr>
                            <td style="font-weight:600"><?= $d['nama'] ?></td>
                            <td><?= $d['kategori_nama'] ?></td>
                            <td><?= $d['kabupaten'] ?></td>
                            <td>
                                <span class="badge" style="background: <?= $d['status'] === 'aktif' ? 'var(--primary-lighter)' : '#9CA3AF' ?>">
                                    <?= $d['status'] ?>
                                </span>
                            </td>
                            <td>
                                <a href="/selangkah/admin/destinasi.php?edit=<?= $d['id'] ?>" class="btn-edit me-1">Edit</a>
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