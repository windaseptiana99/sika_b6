
<?php
require_once __DIR__ . '/../../Core/Auth.php';
$user = Auth::user();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SIKA</title>
    <link rel="stylesheet" href="/sika_b6/assets/style.css">
</head>
<body>

<div class="app-layout">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-logo">S</div>
            <div>
                <h2>SIKA</h2>
                <small>Academic System</small>
            </div>
        </div>

        <p class="menu-label">MENU UTAMA</p>

        <nav class="navigation">
            <a class="active" href="index.php?action=dashboard">▦ Dashboard</a>
            <a href="index.php?action=index">♙ Mahasiswa</a>
            <a href="index.php?action=dosen">♧ Dosen</a>
            <a href="index.php?action=matakuliah">▤ Mata Kuliah</a>
            <a href="index.php?action=krs">▣ KRS</a>
        </nav>

        <div class="sidebar-bottom">
            <div class="profile">
                <div class="avatar">A</div>
                <div>
                    <strong><?= htmlspecialchars($user['nama']) ?></strong>
                    <small><?= htmlspecialchars($user['role']) ?></small>
                </div>
            </div>

            <form action="index.php?action=logout" method="POST">
                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars(Auth::csrfToken()) ?>">
                <button class="logout-button" type="submit">↪ Keluar</button>
            </form>
        </div>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Selamat datang di Sistem Informasi Akademik.</p>
            </div>
            <div class="admin-badge">Administrator</div>
        </header>

        <section class="welcome-card">
            <div>
                <span>SELAMAT DATANG</span>
                <h2>Halo, <?= htmlspecialchars($user['nama']) ?>!</h2>
                <p>Kelola informasi akademik dengan mudah melalui SIKA.</p>
            </div>
            <div class="welcome-icon">🎓</div>
        </section>

        <section class="section-heading">
            <div>
                <h2>Ringkasan Akademik</h2>
                <p>Informasi data yang tersimpan dalam sistem.</p>
            </div>
        </section>

        <section class="dashboard-cards">

            <div class="stat-card">
                <div class="stat-icon blue">♙</div>
                <p>Total Mahasiswa</p>
                <h2><?= $statistics['mahasiswa'] ?></h2>
                <small>Data mahasiswa terdaftar</small>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple">♧</div>
                <p>Total Dosen</p>
                <h2><?= $statistics['dosen'] ?></h2>
                <small>Data dosen terdaftar</small>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">▤</div>
                <p>Mata Kuliah</p>
                <h2><?= $statistics['mata_kuliah'] ?></h2>
                <small>Mata kuliah tersedia</small>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">▣</div>
                <p>Total KRS</p>
                <h2><?= $statistics['krs'] ?></h2>
                <small>Data KRS tersimpan</small>
            </div>

        </section>

        <section class="content-card">
            <h2>Akses Menu Akademik</h2>
            <p>Pilih menu untuk mengelola informasi akademik.</p>

            <div class="quick-menu">
                <a href="index.php?action=index">
                    <span>♙</span>
                    <strong>Mahasiswa</strong>
                    <small>Kelola data mahasiswa</small>
                </a>

                <a href="index.php?action=dosen">
                    <span>♧</span>
                    <strong>Dosen</strong>
                    <small>Lihat data dosen</small>
                </a>

                <a href="index.php?action=matakuliah">
                    <span>▤</span>
                    <strong>Mata Kuliah</strong>
                    <small>Lihat mata kuliah</small>
                </a>

                <a href="index.php?action=krs">
                    <span>▣</span>
                    <strong>KRS</strong>
                    <small>Lihat data KRS</small>
                </a>
            </div>
        </section>

        <footer>
            © 2026 SIKA | Sistem Informasi Akademik
        </footer>

    </main>
</div>

</body>
</html>
