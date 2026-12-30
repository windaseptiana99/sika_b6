
<?php
$user = Auth::user();

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa | SIKA</title>
    <link rel="stylesheet" href="/sika_b6/assets/style.css">
</head>
<body>

<div class="app-layout">

    <aside class="sidebar">
        <h2>SIKA</h2>
        <p>Sistem Informasi Akademik</p>

        <nav class="navigation">
            <a href="index.php?action=dashboard">Dashboard</a>
            <a href="index.php?action=profil">Profil Saya</a>
            <a href="index.php?action=krs">KRS Saya</a>
        </nav>

        <form action="index.php?action=logout" method="POST">
            <input type="hidden" name="csrf_token"
                   value="<?= e(Auth::csrfToken()) ?>">
            <button type="submit" class="btn btn-delete">
                Keluar
            </button>
        </form>
    </aside>

    <main class="main-content">

        <div class="page-heading">
            <h1>Dashboard Mahasiswa</h1>
            <p>Selamat datang di Sistem Informasi Akademik SIKA.</p>
        </div>

        <section class="content-card">
            <h2>Halo, <?= e($user['nama']) ?>!</h2>
            <p>Selamat datang di halaman akademik mahasiswa.</p>

            <hr>

            <h3>Informasi Akun</h3>

            <p><strong>Nama:</strong> <?= e($user['nama']) ?></p>
            <p><strong>NIM:</strong> <?= e($user['nim'] ?? '-') ?></p>
            <p><strong>Username:</strong> <?= e($user['username']) ?></p>
            <p><strong>Role:</strong> Mahasiswa</p>
        </section>

        <section class="content-card">
            <h2>Layanan Akademik</h2>
            <p>
                Gunakan menu di sebelah kiri untuk melihat
                informasi profil dan Kartu Rencana Studi.
            </p>
        </section>

    </main>
</div>

</body>
</html>
