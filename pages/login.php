<?php
session_start();
require_once '../config/database.php';

if(isset($_SESSION['user_id']) || isset($_SESSION['admin_id'])) {
    header('Location: /selangkah/');
    exit;
}

$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if(empty($email) || empty($password)) {
        $error = 'Email dan password wajib diisi!';
    } else {
        // Cek di tabel admin dulu
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nama'] = $admin['nama'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_role'] = $admin['role'];
            header('Location: /selangkah/admin/index.php');
            exit;
        }

        // Kalau bukan admin, cek di tabel users
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nama'] = $user['nama'];
            $_SESSION['user_email'] = $user['email'];
            header('Location: /selangkah/');
            exit;
        }

        $error = 'Email atau password salah!';
    }
}

$title = 'Masuk';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<section class="section" style="min-height: 100vh; padding-top: 120px; background: var(--cream)">
    <div class="container">
        <div class="form-card">
            <h2>Selamat Datang</h2>
            <p>Masuk ke akun kamu untuk mulai menjelajah</p>

            <?php if($error): ?>
            <div class="alert alert-danger rounded-3 mb-4" style="font-size:0.9rem">
                <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
            </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           placeholder="contoh@email.com"
                           value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control"
                           placeholder="Masukkan password">
                </div>
                <button type="submit" class="btn-primary-custom">
                    Masuk <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </form>

            <p class="text-center mt-4 mb-0" style="font-size:0.9rem; color: var(--gray)">
                Belum punya akun?
                <a href="/selangkah/pages/register.php" style="color: var(--primary-lighter); font-weight: 600">
                    Daftar di sini
                </a>
            </p>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>