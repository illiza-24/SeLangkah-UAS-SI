<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand" href="/selangkah/">
            <span class="logo-icon">🌿</span>
            <span class="logo-text">Se<span class="logo-highlight">Langkah</span></span>
        </a>

        <!-- Hamburger -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item">
                    <a class="nav-link" href="/selangkah/">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/selangkah/pages/jelajah.php">Jelajah</a>
                </li>
                <?php if(isset($_SESSION['user_id'])): ?>
                <li class="nav-item">
                    <span class="nav-link" style="color: var(--primary) !important; font-weight:600">
                        <i class="fas fa-user-circle me-1"></i>Halo, <?= $_SESSION['user_nama'] ?>!
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/selangkah/pages/favorit.php">
                        <i class="fas fa-heart"></i> Favorit
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/selangkah/pages/submission.php">
                        <i class="fas fa-plus-circle"></i> Ajukan Destinasi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-outline-logout" href="/selangkah/pages/logout.php">Keluar</a>
                </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/selangkah/pages/login.php">Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-daftar" href="/selangkah/pages/register.php">Daftar</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>