<?php
session_start();
require_once '../config/database.php';

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

if(empty($slug)) {
    header('Location: /selangkah/');
    exit;
}

// Ambil data destinasi
$stmt = $pdo->prepare("
    SELECT d.*, k.nama as kategori_nama, k.slug as kategori_slug 
    FROM destinasi d 
    JOIN kategori k ON d.kategori_id = k.id 
    WHERE d.slug = ? AND d.status = 'aktif'
");
$stmt->execute([$slug]);
$d = $stmt->fetch();

if(!$d) {
    header('Location: /selangkah/');
    exit;
}

// Ambil UMKM sekitar
$umkm = $pdo->prepare("SELECT * FROM umkm WHERE destinasi_id = ?");
$umkm->execute([$d['id']]);
$umkm_list = $umkm->fetchAll();

// Cek apakah sudah difavoritkan
$is_favorit = false;
if(isset($_SESSION['user_id'])) {
    $cek = $pdo->prepare("SELECT id FROM favorit WHERE user_id = ? AND destinasi_id = ?");
    $cek->execute([$_SESSION['user_id'], $d['id']]);
    $is_favorit = $cek->fetch() ? true : false;
}

$title        = htmlspecialchars($d['nama']);
$meta_desc    = htmlspecialchars(substr(strip_tags($d['deskripsi']), 0, 160));
$meta_keywords = 'wisata ' . strtolower($d['nama']) . ', hidden gem ' . strtolower($d['kabupaten']) 
               . ', ' . strtolower($d['kategori_nama']) . ', wisata Aceh, SeLangkah';

// OG Image — pakai foto destinasi kalau ada
$meta_image = !empty($d['foto_utama'])
    ? 'http://' . $_SERVER['HTTP_HOST'] . '/selangkah/assets/img/' . $d['foto_utama']
    : 'http://' . $_SERVER['HTTP_HOST'] . '/selangkah/assets/img/placeholder.png';

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div style="padding-top: 80px">

    <!-- Hero Image -->
    <div class="container py-4">
        <img src="<?= $d['foto_utama'] ? '/selangkah/assets/img/' . $d['foto_utama'] : '/selangkah/assets/img/placeholder.png' ?>"
             alt="<?= $d['nama'] ?>" class="detail-hero">
    </div>

    <div class="container pb-5">
        <div class="row g-5">

            <!-- Konten Utama -->
            <div class="col-lg-8">
                <span class="detail-badge"><?= $d['kategori_nama'] ?></span>
                <h1 class="detail-title"><?= $d['nama'] ?></h1>
                <p class="detail-location">
                    <i class="fas fa-map-marker-alt me-2"></i><?= $d['kabupaten'] ?>, Aceh
                </p>

                <!-- Tombol Aksi -->
                <div class="d-flex gap-3 mb-4">
                    <button onclick="simpanFavorit(<?= $d['id'] ?>, this)"
                            id="btnFavorit"
                            style="background: <?= $is_favorit ? '#EF4444' : 'var(--primary)' ?>; 
                                   color: white; border: none; padding: 10px 20px; 
                                   border-radius: 10px; font-family: var(--font); 
                                   font-weight: 600; cursor: pointer; display:flex; 
                                   align-items:center; gap:8px">
                        <i class="<?= $is_favorit ? 'fas' : 'far' ?> fa-heart"></i>
                        <?= $is_favorit ? 'Tersimpan' : 'Simpan' ?>
                    </button>
                    <button onclick="shareDestiasi('<?= $d['nama'] ?>', window.location.href)"
                            style="background: white; color: var(--primary); border: 1.5px solid var(--primary); 
                                   padding: 10px 20px; border-radius: 10px; font-family: var(--font); 
                                   font-weight: 600; cursor: pointer; display:flex; align-items:center; gap:8px">
                        <i class="fas fa-share-alt"></i> Bagikan
                    </button>
                </div>

                <!-- Deskripsi -->
                <div class="mb-4">
                    <h5 style="font-weight:700; color:var(--primary); margin-bottom:12px">Tentang Tempat Ini</h5>
                    <p style="line-height:1.8; color: #374151"><?= nl2br($d['deskripsi']) ?></p>
                </div>

                <!-- Heritage Storytelling -->
                <div class="storytelling-card">
                    <h5><i class="fas fa-book-open me-2"></i>Kisah & Budaya</h5>
                    <div id="storytelling-content">
                        <div class="d-flex align-items-center gap-3">
                            <div class="spinner-border spinner-border-sm text-light" role="status"></div>
                            <span style="opacity:0.8">AI sedang merangkai kisah tempat ini...</span>
                        </div>
                    </div>
                </div>

                <!-- UMKM Sekitar -->
                <?php if(!empty($umkm_list)): ?>
                <div class="mt-4">
                    <h5 style="font-weight:700; color:var(--primary); margin-bottom:16px">
                        <i class="fas fa-store me-2"></i>UMKM Sekitar
                    </h5>
                    <div class="row g-3">
                        <?php foreach($umkm_list as $u): ?>
                        <div class="col-md-6">
                            <div class="info-card">
                                <h6><?= $u['nama'] ?></h6>
                                <p style="font-size:0.85rem; color:var(--gray); margin-bottom:4px">
                                    <i class="fas fa-tag me-1"></i><?= $u['jenis'] ?>
                                </p>
                                <p style="font-size:0.85rem; color:#374151; margin-bottom:4px"><?= $u['deskripsi'] ?></p>
                                <?php if($u['kontak']): ?>
                                <p style="font-size:0.85rem; color:var(--primary-lighter); margin:0">
                                    <i class="fas fa-phone me-1"></i><?= $u['kontak'] ?>
                                </p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar Info -->
            <div class="col-lg-4">
                <div style="position: sticky; top: 100px">

                    <!-- Cara Akses -->
                    <?php if($d['cara_akses']): ?>
                    <div class="info-card mb-3">
                        <h6><i class="fas fa-route me-2" style="color:var(--primary-lighter)"></i>Cara Akses</h6>
                        <p style="font-size:0.9rem; color:#374151; margin:0; line-height:1.7"><?= nl2br($d['cara_akses']) ?></p>
                    </div>
                    <?php endif; ?>

                    <!-- Waktu Terbaik -->
                    <?php if($d['waktu_terbaik']): ?>
                    <div class="info-card mb-3">
                        <h6><i class="fas fa-clock me-2" style="color:var(--primary-lighter)"></i>Waktu Terbaik</h6>
                        <p style="font-size:0.9rem; color:#374151; margin:0"><?= $d['waktu_terbaik'] ?></p>
                    </div>
                    <?php endif; ?>

                    <!-- Tips Lokal -->
                    <?php if($d['tips_lokal']): ?>
                    <div class="info-card mb-3">
                        <h6><i class="fas fa-lightbulb me-2" style="color:var(--primary-lighter)"></i>Tips Lokal</h6>
                        <p style="font-size:0.9rem; color:#374151; margin:0; line-height:1.7"><?= nl2br($d['tips_lokal']) ?></p>
                    </div>
                    <?php endif; ?>

                    <!-- Koordinat -->
                    <?php if($d['koordinat_lat'] && $d['koordinat_lng']): ?>
                    <div class="info-card">
                        <h6><i class="fas fa-map-pin me-2" style="color:var(--primary-lighter)"></i>Koordinat</h6>
                        <p style="font-size:0.9rem; color:#374151; margin-bottom:8px">
                            <?= $d['koordinat_lat'] ?>, <?= $d['koordinat_lng'] ?>
                        </p>
                        <a href="https://maps.google.com/?q=<?= $d['koordinat_lat'] ?>,<?= $d['koordinat_lng'] ?>" 
                           target="_blank"
                           style="color:var(--primary-lighter); font-size:0.85rem; font-weight:600">
                            <i class="fas fa-external-link-alt me-1"></i>Buka di Google Maps
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script Heritage Storytelling -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nama = <?= json_encode($d['nama']) ?>;
    const kabupaten = <?= json_encode($d['kabupaten']) ?>;
    const deskripsi = <?= json_encode($d['deskripsi']) ?>;
    const kategori = <?= json_encode($d['kategori_nama']) ?>;

    fetch('/selangkah/includes/storytelling.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ nama, kabupaten, deskripsi, kategori })
    })
    .then(res => res.json())
.then(data => {
    const el = document.getElementById('storytelling-content');
    const paragraphs = data.cerita.split('\n\n').filter(p => p.trim() !== '');
    el.innerHTML = '';
    
    function typeParagraph(index) {
        if (index >= paragraphs.length) return;
        
        const p = document.createElement('p');
        p.style.cssText = 'line-height:1.8; margin-bottom:16px';
        el.appendChild(p);
        
        let i = 0;
        const text = paragraphs[index].trim();
        
        function type() {
            if (i < text.length) {
                p.innerHTML += text.charAt(i);
                i++;
                setTimeout(type, 15);
            } else {
                // Paragraf selesai, lanjut ke paragraf berikutnya
                setTimeout(() => typeParagraph(index + 1), 300);
            }
        }
        type();
    }
    
    typeParagraph(0);
    })
    .catch(() => {
        document.getElementById('storytelling-content').innerHTML = 
            '<p style="opacity:0.7; margin:0">Kisah sedang disiapkan. Coba refresh halaman.</p>';
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>