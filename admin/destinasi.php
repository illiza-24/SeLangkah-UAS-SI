<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['admin_id'])) {
    header('Location: /selangkah/admin/login.php');
    exit;
}

$success = '';
$error = '';
$edit_data = null;

// Fungsi buat slug
function makeSlug($text) {
    $text = strtolower($text);
    $text = str_replace(' ', '-', $text);
    $text = preg_replace('/[^a-z0-9-]/', '', $text);
    return $text;
}

// Upload foto
function uploadFoto($file) {
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if(!in_array($ext, $allowed)) return false;
    
    $nama_file = uniqid() . '.' . $ext;
    $target = $_SERVER['DOCUMENT_ROOT'] . '/selangkah/assets/img/' . $nama_file;
    
    if(move_uploaded_file($file['tmp_name'], $target)) {
        return $nama_file;
    }
    return false;
}

// TAMBAH destinasi
if(isset($_POST['aksi']) && $_POST['aksi'] === 'tambah') {
    $nama = trim($_POST['nama']);
    $slug = makeSlug($nama);
    $deskripsi = trim($_POST['deskripsi']);
    $kategori_id = $_POST['kategori_id'];
    $kabupaten = trim($_POST['kabupaten']);
    $koordinat_lat = $_POST['koordinat_lat'];
    $koordinat_lng = $_POST['koordinat_lng'];
    $cara_akses = trim($_POST['cara_akses']);
    $waktu_terbaik = trim($_POST['waktu_terbaik']);
    $tips_lokal = trim($_POST['tips_lokal']);
    $status = $_POST['status'];
    $foto_utama = null;

    if(!empty($_FILES['foto_utama']['name'])) {
        $foto_utama = uploadFoto($_FILES['foto_utama']);
        if(!$foto_utama) $error = 'Format foto tidak didukung! Gunakan JPG, PNG, atau WEBP.';
    }

    if(empty($error)) {
        // Cek slug duplikat
        $cek = $pdo->prepare("SELECT id FROM destinasi WHERE slug = ?");
        $cek->execute([$slug]);
        if($cek->fetch()) $slug = $slug . '-' . time();

        $pdo->prepare("
            INSERT INTO destinasi (nama, slug, deskripsi, kategori_id, kabupaten, koordinat_lat, koordinat_lng, cara_akses, waktu_terbaik, tips_lokal, foto_utama, status)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?)
        ")->execute([$nama, $slug, $deskripsi, $kategori_id, $kabupaten, $koordinat_lat, $koordinat_lng, $cara_akses, $waktu_terbaik, $tips_lokal, $foto_utama, $status]);
        $success = 'Destinasi berhasil ditambahkan!';
    }
}

// EDIT destinasi
if(isset($_POST['aksi']) && $_POST['aksi'] === 'edit') {
    $id = $_POST['id'];
    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $kategori_id = $_POST['kategori_id'];
    $kabupaten = trim($_POST['kabupaten']);
    $koordinat_lat = $_POST['koordinat_lat'];
    $koordinat_lng = $_POST['koordinat_lng'];
    $cara_akses = trim($_POST['cara_akses']);
    $waktu_terbaik = trim($_POST['waktu_terbaik']);
    $tips_lokal = trim($_POST['tips_lokal']);
    $status = $_POST['status'];
    $foto_utama = $_POST['foto_lama'];

    if(!empty($_FILES['foto_utama']['name'])) {
        $foto_baru = uploadFoto($_FILES['foto_utama']);
        if($foto_baru) $foto_utama = $foto_baru;
        else $error = 'Format foto tidak didukung!';
    }

    if(empty($error)) {
        $pdo->prepare("
            UPDATE destinasi SET nama=?, deskripsi=?, kategori_id=?, kabupaten=?, 
            koordinat_lat=?, koordinat_lng=?, cara_akses=?, waktu_terbaik=?, 
            tips_lokal=?, foto_utama=?, status=? WHERE id=?
        ")->execute([$nama, $deskripsi, $kategori_id, $kabupaten, $koordinat_lat, $koordinat_lng, $cara_akses, $waktu_terbaik, $tips_lokal, $foto_utama, $status, $id]);
        $success = 'Destinasi berhasil diperbarui!';
    }
}

// HAPUS destinasi
if(isset($_GET['hapus'])) {
    $pdo->prepare("DELETE FROM favorit WHERE destinasi_id = ?")->execute([$_GET['hapus']]);
    $pdo->prepare("DELETE FROM umkm WHERE destinasi_id = ?")->execute([$_GET['hapus']]);
    $pdo->prepare("DELETE FROM destinasi WHERE id = ?")->execute([$_GET['hapus']]);
    $success = 'Destinasi berhasil dihapus!';
}

// Ambil data edit
if(isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM destinasi WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_data = $stmt->fetch();
}

$destinasi = $pdo->query("
    SELECT d.*, k.nama as kategori_nama 
    FROM destinasi d 
    JOIN kategori k ON d.kategori_id = k.id 
    ORDER BY d.created_at DESC
")->fetchAll();

$kategori = $pdo->query("SELECT * FROM kategori")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Destinasi - SeLangkah</title>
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
            <a href="/selangkah/admin/destinasi.php" class="admin-nav-link active">
                <i class="fas fa-map-marked-alt"></i> Destinasi
            </a>
            <a href="/selangkah/admin/kategori.php" class="admin-nav-link">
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
        <h4 style="font-weight:800; color:var(--primary); margin-bottom:24px">
            <?= $edit_data ? 'Edit Destinasi' : 'Kelola Destinasi' ?>
        </h4>

        <?php if($success): ?>
        <div class="alert alert-success rounded-3 mb-4"><?= $success ?></div>
        <?php endif; ?>
        <?php if($error): ?>
        <div class="alert alert-danger rounded-3 mb-4"><?= $error ?></div>
        <?php endif; ?>

        <!-- Form Tambah/Edit -->
        <div class="admin-card mb-4">
            <h5><?= $edit_data ? 'Edit: ' . $edit_data['nama'] : 'Tambah Destinasi Baru' ?></h5>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="aksi" value="<?= $edit_data ? 'edit' : 'tambah' ?>">
                <?php if($edit_data): ?>
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                <input type="hidden" name="foto_lama" value="<?= $edit_data['foto_utama'] ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Destinasi *</label>
                        <input type="text" name="nama" class="form-control" required
                               placeholder="contoh: Pucok Krueng"
                               value="<?= $edit_data ? $edit_data['nama'] : '' ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kategori *</label>
                        <select name="kategori_id" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            <?php foreach($kategori as $k): ?>
                            <option value="<?= $k['id'] ?>" 
                                <?= $edit_data && $edit_data['kategori_id'] == $k['id'] ? 'selected' : '' ?>>
                                <?= $k['nama'] ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kabupaten/Kota *</label>
                        <input type="text" name="kabupaten" class="form-control" required
                               placeholder="contoh: Aceh Besar"
                               value="<?= $edit_data ? $edit_data['kabupaten'] : '' ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Latitude</label>
                        <input type="text" name="koordinat_lat" class="form-control"
                               placeholder="contoh: 5.5483"
                               value="<?= $edit_data ? $edit_data['koordinat_lat'] : '' ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Longitude</label>
                        <input type="text" name="koordinat_lng" class="form-control"
                               placeholder="contoh: 95.3238"
                               value="<?= $edit_data ? $edit_data['koordinat_lng'] : '' ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Deskripsi *</label>
                        <textarea name="deskripsi" class="form-control" rows="4" required
                                  placeholder="Deskripsikan keindahan dan keunikan destinasi ini..."><?= $edit_data ? $edit_data['deskripsi'] : '' ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Cara Akses</label>
                        <textarea name="cara_akses" class="form-control" rows="3"
                                  placeholder="Bagaimana cara menuju ke tempat ini..."><?= $edit_data ? $edit_data['cara_akses'] : '' ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tips Lokal</label>
                        <textarea name="tips_lokal" class="form-control" rows="3"
                                  placeholder="Tips dari warga lokal..."><?= $edit_data ? $edit_data['tips_lokal'] : '' ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Waktu Terbaik Berkunjung</label>
                        <input type="text" name="waktu_terbaik" class="form-control"
                               placeholder="contoh: Pagi hari pukul 06.00-09.00"
                               value="<?= $edit_data ? $edit_data['waktu_terbaik'] : '' ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Foto Utama</label>
                        <input type="file" name="foto_utama" class="form-control" accept="image/*">
                        <?php if($edit_data && $edit_data['foto_utama']): ?>
                        <small style="color:var(--gray); font-size:0.8rem">
                            Foto saat ini: <?= $edit_data['foto_utama'] ?>
                        </small>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="aktif" <?= $edit_data && $edit_data['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="nonaktif" <?= $edit_data && $edit_data['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-12 d-flex gap-3">
                        <button type="submit" class="btn-primary-custom" style="width:auto; padding:12px 28px">
                            <?= $edit_data ? 'Simpan Perubahan' : 'Tambah Destinasi' ?>
                        </button>
                        <?php if($edit_data): ?>
                        <a href="/selangkah/admin/destinasi.php"
                           style="background:var(--gray-light); color:var(--dark); border:none; 
                                  padding:12px 28px; border-radius:10px; font-family:var(--font); 
                                  font-weight:600; text-decoration:none; display:inline-flex; align-items:center">
                            Batal
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>

        <!-- Tabel Destinasi -->
        <div class="admin-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5>Daftar Destinasi</h5>
                <span style="color:var(--gray); font-size:0.9rem">
                    Total: <strong><?= count($destinasi) ?></strong> destinasi
                </span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Kabupaten</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($destinasi)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4" style="color:var(--gray)">
                                Belum ada destinasi. Tambahkan destinasi pertama!
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach($destinasi as $d): ?>
                        <tr>
                            <td>
                                <img src="<?= $d['foto_utama'] ? '/selangkah/assets/img/' . $d['foto_utama'] : '/selangkah/assets/img/placeholder.png' ?>"
                                     style="width:50px; height:50px; object-fit:cover; border-radius:8px">
                            </td>
                            <td style="font-weight:600"><?= $d['nama'] ?></td>
                            <td><?= $d['kategori_nama'] ?></td>
                            <td><?= $d['kabupaten'] ?></td>
                            <td>
                                <span class="badge" style="background:<?= $d['status'] === 'aktif' ? 'var(--primary-lighter)' : '#9CA3AF' ?>">
                                    <?= $d['status'] ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="?edit=<?= $d['id'] ?>" class="btn-edit">Edit</a>
                                    <a href="?hapus=<?= $d['id'] ?>" class="btn-hapus"
                                       onclick="return confirm('Hapus destinasi <?= $d['nama'] ?>?')">
                                        Hapus
                                    </a>
                                </div>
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