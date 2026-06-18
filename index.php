<?php
session_start();
require_once 'config/database.php';

$title = 'Beranda';
$meta_desc = 'SeLangkah - Temukan hidden gem wisata Aceh yang belum banyak dikenal dalam satu langkah';

// Ambil semua kategori
$kategori = $pdo->query("SELECT * FROM kategori")->fetchAll();

// Ambil destinasi aktif
$destinasi = $pdo->query("
    SELECT d.*, k.nama as kategori_nama, k.slug as kategori_slug 
    FROM destinasi d 
    JOIN kategori k ON d.kategori_id = k.id 
    WHERE d.status = 'aktif' 
    ORDER BY d.created_at DESC
")->fetchAll();

require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<!-- HERO -->
<section class="hero">
    <div class="container position-relative" style="z-index:1">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="hero-badge">
                    <i class="fas fa-map-marker-alt"></i>
                    Khusus Hidden Gem Aceh
                </div>
                <h1>Temukan <span>Keajaiban</span> Tersembunyi Aceh</h1>
                <p>Puluhan destinasi tersembunyi menunggu untuk ditemukan. Bukan tempat yang sama yang semua orang kunjungi, tapi permata yang belum banyak dikenal.</p>

                <!-- Search Form -->
                <form action="pages/jelajah.php" method="GET" id="searchForm">
                    <div class="hero-search">
                        <i class="fas fa-search" style="color: #9CA3AF"></i>
                        <input type="text" name="q" placeholder="Cari wisata alam, budaya, petualangan...">
                        <button type="submit">Jelajahi <i class="fas fa-arrow-right ms-1"></i></button>
                    </div>
                </form>

                <!-- Stats -->
                <div class="hero-stats">
                    <div class="hero-stat">
                        <span class="number"><?= count($destinasi) ?>+</span>
                        <span class="label">Hidden Gem</span>
                    </div>
                    <div class="hero-stat">
                        <span class="number"><?= count($kategori) ?></span>
                        <span class="label">Kategori</span>
                    </div>
                    <div class="hero-stat">
                        <span class="number">1</span>
                        <span class="label">Langkah</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- DESTINASI -->
<section class="section">
    <div class="container">
        <h2 class="section-title">Destinasi Tersembunyi</h2>
        <p class="section-subtitle">Tempat-tempat yang belum banyak orang tahu, tapi wajib kamu kunjungi</p>

        <!-- Filter Kategori -->
        <div class="kategori-pills">
            <div class="pill active" onclick="filterKategori('semua')">
                <i class="fas fa-globe"></i> Semua
            </div>
            <?php foreach($kategori as $k): ?>
            <div class="pill" onclick="filterKategori('<?= $k['slug'] ?>')">
                <i class="fas <?= $k['icon'] ?>"></i> <?= $k['nama'] ?>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Grid Destinasi -->
        <?php if(empty($destinasi)): ?>
        <div class="text-center py-5">
            <i class="fas fa-map-marked-alt fa-3x mb-3" style="color: #D1FAE5"></i>
            <p class="text-muted">Belum ada destinasi. Admin sedang menambahkan data!</p>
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

<?php require_once 'includes/footer.php'; ?>