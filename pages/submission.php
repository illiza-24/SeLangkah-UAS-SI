<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: /selangkah/pages/login.php');
    exit;
}

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $kategori_id = $_POST['kategori_id'];
    $kabupaten = trim($_POST['kabupaten']);
    $deskripsi = trim($_POST['deskripsi']);
    $koordinat_lat = $_POST['koordinat_lat'];
    $koordinat_lng = $_POST['koordinat_lng'];
    $cara_akses = trim($_POST['cara_akses']);
    $waktu_terbaik = trim($_POST['waktu_terbaik']);
    $tips_lokal = trim($_POST['tips_lokal']);
    $foto = null;

    if(empty($nama) || empty($kategori_id) || empty($kabupaten) || empty($deskripsi)) {
        $error = 'Nama, kategori, kabupaten, dan deskripsi wajib diisi!';
    } else {
        if(!empty($_FILES['foto']['name'])) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            if(!in_array($ext, $allowed)) {
                $error = 'Format foto tidak didukung! Gunakan JPG, PNG, atau WEBP.';
            } else {
                $nama_file = uniqid() . '.' . $ext;
                $target = $_SERVER['DOCUMENT_ROOT'] . '/selangkah/assets/img/' . $nama_file;
                if(move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
                    $foto = $nama_file;
                }
            }
        }

        if(empty($error)) {
            $pdo->prepare("
                INSERT INTO submission (user_id, nama, kategori_id, kabupaten, deskripsi, koordinat_lat, koordinat_lng, cara_akses, waktu_terbaik, tips_lokal, foto)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ")->execute([$_SESSION['user_id'], $nama, $kategori_id, $kabupaten, $deskripsi, $koordinat_lat, $koordinat_lng, $cara_akses, $waktu_terbaik, $tips_lokal, $foto]);
            $success = 'Destinasi berhasil diajukan! Tim kami akan meninjau pengajuanmu dalam waktu dekat.';
        }
    }
}

$kategori = $pdo->query("SELECT * FROM kategori")->fetchAll();
$title = 'Ajukan Destinasi';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<section style="padding-top: 100px; background: var(--cream); min-height: 100vh">
    <div class="container py-5">

        <div class="mb-5">
            <h2 class="section-title">
                <i class="fas fa-map-marker-alt me-2"></i>Ajukan Destinasi
            </h2>
            <p class="section-subtitle mb-0">
                Kamu tahu tempat tersembunyi yang belum banyak orang tahu? Bagikan ke komunitas SeLangkah!
            </p>
        </div>

        <?php if($success): ?>
        <div class="alert alert-success rounded-3 mb-4">
            <i class="fas fa-check-circle me-2"></i><?= $success ?>
        </div>
        <?php endif; ?>

        <?php if($error): ?>
        <div class="alert alert-danger rounded-3 mb-4">
            <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
        </div>
        <?php endif; ?>

        <div class="admin-card">
            <form method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Destinasi *</label>
                        <input type="text" name="nama" class="form-control"
                               placeholder="Nama tempat yang ingin kamu ajukan" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kategori *</label>
                        <select name="kategori_id" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            <?php foreach($kategori as $k): ?>
                            <option value="<?= $k['id'] ?>"><?= $k['nama'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kabupaten/Kota *</label>
                        <input type="text" name="kabupaten" class="form-control"
                               placeholder="contoh: Aceh Besar" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Latitude</label>
                        <input type="text" name="koordinat_lat" class="form-control"
                               placeholder="contoh: 5.5483">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Longitude</label>
                        <input type="text" name="koordinat_lng" class="form-control"
                               placeholder="contoh: 95.3238">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Deskripsi *</label>
                        <textarea name="deskripsi" class="form-control" rows="4" required
                                  placeholder="Ceritakan keindahan dan keunikan tempat ini..."></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Cara Akses</label>
                        <textarea name="cara_akses" class="form-control" rows="3"
                                  placeholder="Bagaimana cara menuju ke tempat ini..."></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tips Lokal</label>
                        <textarea name="tips_lokal" class="form-control" rows="3"
                                  placeholder="Tips yang perlu diketahui pengunjung..."></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Waktu Terbaik Berkunjung</label>
                        <input type="text" name="waktu_terbaik" class="form-control"
                               placeholder="contoh: Pagi hari pukul 07.00-10.00">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Foto Destinasi</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                        <small style="color:var(--gray); font-size:0.8rem">Format: JPG, PNG, WEBP</small>
                    </div>
                    <div class="col-12 mt-2">
                        <button type="submit" class="btn-primary-custom" style="width:auto; padding:12px 32px">
                            <i class="fas fa-paper-plane me-2"></i>Kirim Pengajuan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>