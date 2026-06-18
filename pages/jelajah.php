<?php
session_start();
require_once '../config/database.php';

$title = 'Jelajah Destinasi';
$meta_desc = 'Jelajahi dan temukan hidden gem wisata Aceh sesuai keinginanmu';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$kategori_filter = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';

// Ambil semua kategori
$kategori = $pdo->query("SELECT * FROM kategori")->fetchAll();

// Query destinasi dengan filter
if(!empty($q)) {
    $stmt = $pdo->prepare("
        SELECT d.*, k.nama as kategori_nama, k.slug as kategori_slug 
        FROM destinasi d 
        JOIN kategori k ON d.kategori_id = k.id 
        WHERE d.status = 'aktif' 
        AND (d.nama LIKE ? OR d.deskripsi LIKE ? OR d.kabupaten LIKE ? OR d.tips_lokal LIKE ?)
        ORDER BY d.created_at DESC
    ");
    $like = "%$q%";
    $stmt->execute([$like, $like, $like, $like]);
} elseif(!empty($kategori_filter)) {
    $stmt = $pdo->prepare("
        SELECT d.*, k.nama as kategori_nama, k.slug as kategori_slug 
        FROM destinasi d 
        JOIN kategori k ON d.kategori_id = k.id 
        WHERE d.status = 'aktif' AND k.slug = ?
        ORDER BY d.created_at DESC
    ");
    $stmt->execute([$kategori_filter]);
} else {
    $stmt = $pdo->query("
        SELECT d.*, k.nama as kategori_nama, k.slug as kategori_slug 
        FROM destinasi d 
        JOIN kategori k ON d.kategori_id = k.id 
        WHERE d.status = 'aktif'
        ORDER BY d.created_at DESC
    ");
}

$destinasi = $stmt->fetchAll();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<section style="padding-top: 100px; background: var(--cream); min-height: 100vh">
    <div class="container py-5">

        <!-- Header -->
        <div class="mb-5">
            <h2 class="section-title">Jelajah Destinasi</h2>
            <p class="section-subtitle mb-0">Temukan hidden gem Aceh yang belum banyak orang tahu</p>
        </div>

        <!-- Search Bar -->
        <form method="GET" id="searchForm" class="mb-4">
            <div class="hero-search" style="max-width: 100%; background: white; box-shadow: var(--shadow)">
                <i class="fas fa-search" style="color: #9CA3AF"></i>
                <input type="text" name="q" placeholder="Ketik nama tempat, kabupaten, atau deskripsi..." 
                       value="<?= htmlspecialchars($q) ?>">
                <button type="submit">Cari <i class="fas fa-arrow-right ms-1"></i></button>
            </div>
        </form>

        <!-- Filter Kategori -->
        <div class="kategori-pills mb-4">
            <a href="/selangkah/pages/jelajah.php" class="pill <?= empty($kategori_filter) ? 'active' : '' ?>">
                <i class="fas fa-globe"></i> Semua
            </a>
            <?php foreach($kategori as $k): ?>
            <a href="/selangkah/pages/jelajah.php?kategori=<?= $k['slug'] ?>" 
               class="pill <?= $kategori_filter === $k['slug'] ? 'active' : '' ?>">
                <i class="fas <?= $k['icon'] ?>"></i> <?= $k['nama'] ?>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Hasil -->
        <?php if(!empty($q)): ?>
        <p class="mb-4" style="color: var(--gray); font-size: 0.95rem">
            Menampilkan <strong><?= count($destinasi) ?> hasil</strong> untuk 
            "<strong><?= htmlspecialchars($q) ?></strong>"
        </p>
        <?php endif; ?>

        <?php if(empty($destinasi)): ?>
        <div class="text-center py-5">
            <i class="fas fa-map-marked-alt fa-3x mb-3" style="color: #D1FAE5"></i>
            <h5 style="color: var(--gray)">Destinasi tidak ditemukan</h5>
            <p style="color: var(--gray); font-size: 0.9rem">Coba kata kunci lain atau pilih kategori berbeda</p>
            <a href="/selangkah/pages/jelajah.php" class="btn-detail mt-2" style="display:inline-flex">
                Lihat semua destinasi <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach($destinasi as $d): ?>
            <div class="col-lg-4 col-md-6 dest-card-wrapper" data-kategori="<?= $d['kategori_slug'] ?>">
                <div class="dest-card">
                    <div class="dest-card-img-wrapper">
                        <img src="<?= $d['foto_utama'] ? '/selangkah/assets/img/' . $d['foto_utama'] : '/selangkah/assets/img/placeholder.png' ?>" 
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
                                style="background:none; border:none; cursor:pointer; font-size:1.2rem; color: #9CA3AF">
                            <i class="far fa-heart"></i>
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