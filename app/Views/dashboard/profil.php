
<?php
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | SIKA</title>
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
            <button type="submit" class="btn btn-delete">Keluar</button>
        </form>
    </aside>

    <main class="main-content">

        <div class="page-heading">
            <h1>Profil Saya</h1>
            <p>Informasi identitas mahasiswa SIKA.</p>
        </div>

        <section class="content-card">
            <h2>Data Pribadi Mahasiswa</h2>

            <div class="profile-info">
                <strong>Nomor Induk Mahasiswa</strong>
                <span><?= e($mahasiswa['nim'] ?? '-') ?></span>

                <strong>Nama Lengkap</strong>
                <span><?= e($mahasiswa['nama'] ?? '-') ?></span>

                <strong>Email</strong>
                <span><?= e($mahasiswa['email'] ?? '-') ?></span>

                <strong>Username</strong>
                <span><?= e(Auth::user()['username'] ?? '-') ?></span>

                <strong>Status Akun</strong>
                <span>Mahasiswa</span>
            </div>
        </section>

    </main>
</div>

</body>
</html>
