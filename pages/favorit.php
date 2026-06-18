<?php
session_start();
require_once '../config/database.php';

// Kalau belum login, redirect ke login
if(!isset($_SESSION['user_id'])) {
    header('Location: /selangkah/pages/login.php');
    exit;
}

$title = 'Favorit Saya';
$meta_desc = 'Daftar destinasi tersembunyi favorit kamu di SeLangkah';

// Ambil destinasi favorit user
$stmt = $pdo->prepare("
    SELECT d.*, k.nama as kategori_nama, k.slug as kategori_slug
    FROM favorit f
    JOIN destinasi d ON f.destinasi_id = d.id
    JOIN kategori k ON d.kategori_id = k.id
    WHERE f.user_id = ?
    ORDER BY f.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$favorit_list = $stmt->fetchAll();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<section style="padding-top: 100px; background: var(--cream); min-height: 100vh">
    <div class="container py-5">

        <!-- Header -->
        <div class="mb-5">
            <h2 class="section-title">
                <i class="fas fa-heart me-2" style="color:#EF4444"></i>Favorit Saya
            </h2>
            <p class="section-subtitle mb-0">
                Halo, <strong><?= $_SESSION['user_nama'] ?></strong>! 
                Kamu punya <?= count($favorit_list) ?> destinasi favorit
            </p>
        </div>

        <?php if(empty($favorit_list)): ?>
        <div class="text-center py-5">
            <i class="far fa-heart fa-3x mb-3" style="color: #D1FAE5"></i>
            <h5 style="color: var(--gray)">Belum ada destinasi favorit</h5>
            <p style="color: var(--gray); font-size: 0.9rem">
                Jelajahi destinasi tersembunyi dan simpan yang kamu suka!
            </p>
            <a href="/selangkah/pages/jelajah.php" 
               class="btn-primary-custom mt-3" 
               style="display:inline-block; width:auto; padding: 12px 28px; border-radius:10px; text-decoration:none">
                Mulai Jelajah
            </a>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach($favorit_list as $d): ?>
            <div class="col-lg-4 col-md-6 dest-card-wrapper" data-kategori="<?= $d['kategori_slug'] ?>">
                <div class="dest-card">
                    <div class="dest-card-img-wrapper">
                        <img src="<?= $d['foto_utama'] ? '/selangkah/assets/img/' . $d['foto_utama'] : '/selangkah/assets/img/placeholder.ong' ?>"
                             alt="<?= $d['nama'] ?>" class="dest-card-img">
                        <span class="dest-card-badge"><?= $d['kategori_nama'] ?></span>
                    </div>
                    <div class="dest-card-body">
                        <h5 class="dest-card-title"><?= $d['nama'] ?></h5>
                        <p class="dest-card-location">
                            <i class="fas fa-map-marker-alt"></i> <?= $d['kabupaten'] ?>
                        </p>
                        <p class="dest-card-desc"><?= $d['deskripsi'] ?></p>
                    </div>
                    <div class="dest-card-footer">
                        <a href="/selangkah/pages/detail.php?slug=<?= $d['slug'] ?>" class="btn-detail">
                            Lihat Detail <i class="fas fa-arrow-right"></i>
                        </a>
                        <button onclick="simpanFavorit(<?= $d['id'] ?>, this)"
                                style="background:none; border:none; cursor:pointer; font-size:1.2rem; color:#EF4444">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>