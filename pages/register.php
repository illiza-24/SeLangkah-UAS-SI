<?php
session_start();
require_once '../config/database.php';

// Kalau sudah login, redirect ke beranda
if(isset($_SESSION['user_id'])) {
    header('Location: /selangkah/');
    exit;
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if(empty($nama) || empty($email) || empty($password)) {
        $error = 'Semua kolom wajib diisi!';
    } elseif($password !== $konfirmasi) {
        $error = 'Password dan konfirmasi password tidak cocok!';
    } elseif(strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } else {
        // Cek email sudah ada belum
        $cek = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $cek->execute([$email]);
        
        if($cek->fetch()) {
            $error = 'Email sudah terdaftar, gunakan email lain!';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$nama, $email, $hash]);
            $success = 'Akun berhasil dibuat! Silakan masuk.';
        }
    }
}

$title = 'Daftar Akun';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<section class="section" style="min-height: 100vh; padding-top: 120px; background: var(--cream)">
    <div class="container">
        <div class="form-card">
            <h2>Buat Akun</h2>
            <p>Daftar untuk menyimpan destinasi favorit kamu</p>

            <?php if($error): ?>
            <div class="alert alert-danger rounded-3 mb-4" style="font-size:0.9rem">
                <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
            </div>
            <?php endif; ?>

            <?php if($success): ?>
            <div class="alert alert-success rounded-3 mb-4" style="font-size:0.9rem">
                <i class="fas fa-check-circle me-2"></i><?= $success ?>
                <a href="/selangkah/pages/login.php" class="fw-bold ms-1">Masuk sekarang</a>
            </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" 
                           placeholder="Masukkan nama lengkap"
                           value="<?= isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" 
                           placeholder="contoh@email.com"
                           value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" 
                           placeholder="Minimal 6 karakter">
                </div>
                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="konfirmasi" class="form-control" 
                           placeholder="Ulangi password">
                </div>
                <button type="submit" class="btn-primary-custom">
                    Buat Akun <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </form>

            <p class="text-center mt-4 mb-0" style="font-size:0.9rem; color: var(--gray)">
                Sudah punya akun? 
                <a href="/selangkah/pages/login.php" style="color: var(--primary-lighter); font-weight: 600">
                    Masuk di sini
                </a>
            </p>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>