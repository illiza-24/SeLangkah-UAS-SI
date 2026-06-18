<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['admin_id'])) {
    header('Location: /selangkah/admin/login.php');
    exit;
}

$success = '';

// Approve submission → pindah ke tabel destinasi
if(isset($_GET['approve'])) {
    $id = $_GET['approve'];
    $sub = $pdo->prepare("SELECT * FROM submission WHERE id = ?");
    $sub->execute([$id]);
    $data = $sub->fetch();

    if($data) {
        $slug = strtolower(str_replace(' ', '-', $data['nama']));
        $slug = preg_replace('/[^a-z0-9-]/', '', $slug);
        
        // Cek duplikat slug
        $cek = $pdo->prepare("SELECT id FROM destinasi WHERE slug = ?");
        $cek->execute([$slug]);
        if($cek->fetch()) $slug = $slug . '-' . time();

        $pdo->prepare("
            INSERT INTO destinasi (nama, slug, deskripsi, kategori_id, kabupaten, koordinat_lat, koordinat_lng, cara_akses, waktu_terbaik, tips_lokal, foto_utama, status)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,'aktif')
        ")->execute([
            $data['nama'], $slug, $data['deskripsi'], $data['kategori_id'],
            $data['kabupaten'], $data['koordinat_lat'], $data['koordinat_lng'],
            $data['cara_akses'], $data['waktu_terbaik'], $data['tips_lokal'], $data['foto']
        ]);

        $pdo->prepare("UPDATE submission SET status = 'disetujui' WHERE id = ?")->execute([$id]);
        $success = 'Pengajuan disetujui dan destinasi berhasil ditambahkan!';
    }
}

// Tolak submission
if(isset($_POST['tolak'])) {
    $id = $_POST['submission_id'];
    $catatan = trim($_POST['catatan_admin']);
    $pdo->prepare("UPDATE submission SET status = 'ditolak', catatan_admin = ? WHERE id = ?")->execute([$catatan, $id]);
    $success = 'Pengajuan berhasil ditolak!';
}

$submissions = $pdo->query("
    SELECT s.*, u.nama as user_nama, u.email as user_email, k.nama as kategori_nama
    FROM submission s
    JOIN users u ON s.user_id = u.id
    LEFT JOIN kategori k ON s.kategori_id = k.id
    ORDER BY s.created_at DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Submission - SeLangkah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="/selangkah/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="d-flex">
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
            <a href="/selangkah/admin/users.php" class="admin-nav-link">
                <i class="fas fa-users"></i> Pengguna
            </a>
            <a href="/selangkah/admin/submission.php" class="admin-nav-link active">
                <i class="fas fa-inbox"></i> Pengajuan
            </a>
            <hr style="border-color:rgba(255,255,255,0.1); margin:16px 24px">
            <a href="/selangkah/" class="admin-nav-link">
                <i class="fas fa-globe"></i> Lihat Website
            </a>
            <a href="/selangkah/admin/logout.php" class="admin-nav-link">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </a>
        </nav>
    </div>

    <div class="admin-content flex-grow-1">
        <h4 style="font-weight:800; color:var(--primary); margin-bottom:24px">
            Kelola Pengajuan Destinasi
        </h4>

        <?php if($success): ?>
        <div class="alert alert-success rounded-3 mb-4"><?= $success ?></div>
        <?php endif; ?>

        <!-- Filter Status -->
        <div class="d-flex gap-2 mb-4">
            <a href="?status=semua" class="pill <?= !isset($_GET['status']) || $_GET['status'] === 'semua' ? 'active' : '' ?>" style="text-decoration:none">Semua</a>
            <a href="?status=menunggu" class="pill <?= isset($_GET['status']) && $_GET['status'] === 'menunggu' ? 'active' : '' ?>" style="text-decoration:none">Menunggu</a>
            <a href="?status=disetujui" class="pill <?= isset($_GET['status']) && $_GET['status'] === 'disetujui' ? 'active' : '' ?>" style="text-decoration:none">Disetujui</a>
            <a href="?status=ditolak" class="pill <?= isset($_GET['status']) && $_GET['status'] === 'ditolak' ? 'active' : '' ?>" style="text-decoration:none">Ditolak</a>
        </div>

        <?php
        $filter = isset($_GET['status']) && $_GET['status'] !== 'semua' ? $_GET['status'] : null;
        $filtered = $filter ? array_filter($submissions, fn($s) => $s['status'] === $filter) : $submissions;
        ?>

        <?php if(empty($filtered)): ?>
        <div class="admin-card text-center py-5">
            <i class="fas fa-inbox fa-3x mb-3" style="color:#D1FAE5"></i>
            <p style="color:var(--gray)">Belum ada pengajuan destinasi</p>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach($filtered as $s): ?>
            <div class="col-12">
                <div class="admin-card">
                    <div class="row g-3">
                        <!-- Foto -->
                        <div class="col-md-2">
                            <img src="<?= $s['foto'] ? '/selangkah/assets/img/' . $s['foto'] : '/selangkah/assets/img/placeholder.jpg' ?>"
                                 style="width:100%; height:120px; object-fit:cover; border-radius:10px">
                        </div>

                        <!-- Info -->
                        <div class="col-md-7">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <h5 style="font-weight:700; color:var(--primary); margin:0; cursor:pointer; text-decoration:underline"
                                    onclick="document.getElementById('detail-<?= $s['id'] ?>').style.display='flex'">
                                    <?= $s['nama'] ?>
                                </h5>
                                <span class="badge" style="background:<?= $s['status'] === 'menunggu' ? '#D97706' : ($s['status'] === 'disetujui' ? 'var(--primary-lighter)' : '#EF4444') ?>">
                                    <?= ucfirst($s['status']) ?>
                                </span>
                            </div>
                            <p style="font-size:0.85rem; color:var(--gray); margin-bottom:6px">
                                <i class="fas fa-map-marker-alt me-1"></i><?= $s['kabupaten'] ?>
                                <span class="mx-2">|</span>
                                <i class="fas fa-tag me-1"></i><?= $s['kategori_nama'] ?>
                                <span class="mx-2">|</span>
                                <i class="fas fa-user me-1"></i><?= $s['user_nama'] ?> (<?= $s['user_email'] ?>)
                            </p>
                            <p style="font-size:0.88rem; color:#374151; line-height:1.6; margin:0">
                                <?= substr($s['deskripsi'], 0, 200) ?>...
                                <a href="javascript:void(0)" onclick="document.getElementById('detail-<?= $s['id'] ?>').style.display='flex'"
                                   style="color:var(--primary-lighter); font-weight:600; font-size:0.85rem">
                                    Lihat detail
                                </a>
                            </p>
                            <?php if($s['catatan_admin']): ?>
                            <p style="font-size:0.85rem; color:#EF4444; margin-top:8px">
                                <i class="fas fa-comment me-1"></i>Catatan admin: <?= $s['catatan_admin'] ?>
                            </p>
                            <?php endif; ?>
                        </div>

                        <!-- Aksi -->
                        <div class="col-md-3 d-flex flex-column gap-2 justify-content-center">
                            <?php if($s['status'] === 'menunggu'): ?>
                            <a href="?approve=<?= $s['id'] ?>"
                               class="btn-edit text-center"
                               onclick="return confirm('Setujui pengajuan <?= $s['nama'] ?> dan tambahkan ke destinasi?')"
                               style="padding:10px; border-radius:8px; text-decoration:none">
                                <i class="fas fa-check me-1"></i>Setujui
                            </a>

                            <button onclick="document.getElementById('tolak-<?= $s['id'] ?>').style.display='block'"
                                    class="btn-hapus" style="padding:10px; border-radius:8px">
                                <i class="fas fa-times me-1"></i>Tolak
                            </button>

                            <div id="tolak-<?= $s['id'] ?>" style="display:none">
                                <form method="POST">
                                    <input type="hidden" name="submission_id" value="<?= $s['id'] ?>">
                                    <textarea name="catatan_admin" class="form-control mb-2"
                                              rows="2" placeholder="Alasan penolakan..."
                                              style="font-size:0.85rem"></textarea>
                                    <button type="submit" name="tolak"
                                            class="btn-hapus w-100" style="padding:8px; border-radius:8px">
                                        Konfirmasi Tolak
                                    </button>
                                </form>
                            </div>
                            <?php else: ?>
                            <span style="color:var(--gray); font-size:0.85rem; text-align:center">
                                <?= $s['status'] === 'disetujui' ? '✓ Sudah disetujui' : '✗ Sudah ditolak' ?>
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Modal Detail Pengajuan -->
                <div id="detail-<?= $s['id'] ?>" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1050; align-items:center; justify-content:center"
                     onclick="if(event.target === this) this.style.display='none'">
                    <div style="background:white; border-radius:16px; max-width:600px; width:90%; max-height:85vh; overflow-y:auto; padding:28px">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h4 style="font-weight:700; color:var(--primary); margin:0"><?= $s['nama'] ?></h4>
                            <button onclick="document.getElementById('detail-<?= $s['id'] ?>').style.display='none'"
                                    style="background:none; border:none; font-size:1.4rem; cursor:pointer; color:var(--gray)">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>

                        <img src="<?= $s['foto'] ? '/selangkah/assets/img/' . $s['foto'] : '/selangkah/assets/img/placeholder.jpg' ?>"
                             style="width:100%; height:220px; object-fit:cover; border-radius:10px; margin-bottom:16px">

                        <p style="font-size:0.9rem; color:var(--gray); margin-bottom:16px">
                            <i class="fas fa-map-marker-alt me-1"></i><?= $s['kabupaten'] ?>
                            <span class="mx-2">|</span>
                            <i class="fas fa-tag me-1"></i><?= $s['kategori_nama'] ?>
                            <span class="mx-2">|</span>
                            <i class="fas fa-user me-1"></i><?= $s['user_nama'] ?> (<?= $s['user_email'] ?>)
                        </p>

                        <h6 style="font-weight:700; color:var(--primary)">Deskripsi</h6>
                        <p style="font-size:0.9rem; color:#374151; line-height:1.7; margin-bottom:16px">
                            <?= nl2br($s['deskripsi']) ?>
                        </p>

                        <?php if(!empty($s['cara_akses'])): ?>
                        <h6 style="font-weight:700; color:var(--primary)">Cara Akses</h6>
                        <p style="font-size:0.9rem; color:#374151; line-height:1.7; margin-bottom:16px">
                            <?= nl2br($s['cara_akses']) ?>
                        </p>
                        <?php endif; ?>

                        <?php if(!empty($s['waktu_terbaik'])): ?>
                        <h6 style="font-weight:700; color:var(--primary)">Waktu Terbaik Berkunjung</h6>
                        <p style="font-size:0.9rem; color:#374151; margin-bottom:16px">
                            <?= $s['waktu_terbaik'] ?>
                        </p>
                        <?php endif; ?>

                        <?php if(!empty($s['tips_lokal'])): ?>
                        <h6 style="font-weight:700; color:var(--primary)">Tips Lokal</h6>
                        <p style="font-size:0.9rem; color:#374151; line-height:1.7; margin-bottom:16px">
                            <?= nl2br($s['tips_lokal']) ?>
                        </p>
                        <?php endif; ?>

                        <?php if(!empty($s['koordinat_lat']) && !empty($s['koordinat_lng'])): ?>
                        <h6 style="font-weight:700; color:var(--primary)">Koordinat</h6>
                        <p style="font-size:0.9rem; color:#374151; margin-bottom:0">
                            <?= $s['koordinat_lat'] ?>, <?= $s['koordinat_lng'] ?>
                            <a href="https://maps.google.com/?q=<?= $s['koordinat_lat'] ?>,<?= $s['koordinat_lng'] ?>"
                               target="_blank" class="ms-2" style="color:var(--primary-lighter); font-size:0.85rem">
                                <i class="fas fa-external-link-alt me-1"></i>Buka di Maps
                            </a>
                        </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>