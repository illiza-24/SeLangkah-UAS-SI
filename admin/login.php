<?php
session_start();
require_once '../config/database.php';

if(isset($_SESSION['admin_id'])) {
    header('Location: /selangkah/admin/index.php');
    exit;
}

$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if(empty($email) || empty($password)) {
        $error = 'Email dan password wajib diisi!';
    } else {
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
        } else {
            $error = 'Email atau password salah!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SeLangkah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="/selangkah/assets/css/style.css" rel="stylesheet">
</head>
<body style="background: var(--cream); min-height: 100vh; display:flex; align-items:center">

<div class="container">
    <div class="form-card">
        <!-- Logo -->
        <div class="text-center mb-4">
            <span style="font-size:2rem">🌿</span>
            <h2 class="mt-2">Admin SeLangkah</h2>
            <p>Masuk ke panel pengelola</p>
        </div>

        <?php if($error): ?>
        <div class="alert alert-danger rounded-3 mb-4" style="font-size:0.9rem">
            <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
        </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Email Admin</label>
                <input type="email" name="email" class="form-control"
                       placeholder="admin@selangkah.id"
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

        <p class="text-center mt-4 mb-0" style="font-size:0.85rem; color:var(--gray)">
            <a href="/selangkah/" style="color:var(--primary-lighter); font-weight:600">
                <i class="fas fa-arrow-left me-1"></i>Kembali ke Website
            </a>
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>