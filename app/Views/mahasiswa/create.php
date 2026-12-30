
<?php
require_once __DIR__ . '/../../Core/Auth.php';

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
    <title>Tambah Mahasiswa | SIKA</title>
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
            <a href="index.php?action=dashboard">▦ Dashboard</a>
            <a class="active" href="index.php?action=index">♙ Mahasiswa</a>
            <a href="index.php?action=dosen">♧ Dosen</a>
            <a href="index.php?action=matakuliah">▤ Mata Kuliah</a>
            <a href="index.php?action=krs">▣ KRS</a>
        </nav>

        <div class="sidebar-bottom">

            <div class="profile">
                <div class="avatar">A</div>
                <div>
                    <strong><?= e($user['nama']) ?></strong>
                    <small><?= e($user['role']) ?></small>
                </div>
            </div>

            <form action="index.php?action=logout" method="POST">
                <input type="hidden" name="csrf_token"
                    value="<?= e(Auth::csrfToken()) ?>">

                <button class="logout-button" type="submit">
                    ↪ Keluar
                </button>
            </form>

        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h1>Tambah Mahasiswa</h1>
                <p>Tambahkan informasi mahasiswa baru ke dalam SIKA.</p>
            </div>

            <div class="admin-badge">Administrator</div>
        </header>

        <section class="content-card" style="max-width:850px; margin:auto;">

            <h2>Formulir Mahasiswa</h2>

            <p style="color:#8993a5; margin:8px 0 25px;">
                Lengkapi informasi berikut untuk mendaftarkan mahasiswa baru.
            </p>

            <form action="index.php?action=store" method="POST">

                <input type="hidden" name="csrf_token"
                    value="<?= e(Auth::csrfToken()) ?>">

                <div class="form-group">
                    <label>NIM</label>
                    <input
                        type="text"
                        name="nim"
                        placeholder="Contoh: 24010001"
                        maxlength="30"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Nama Mahasiswa</label>
                    <input
                        type="text"
                        name="nama"
                        placeholder="Masukkan nama lengkap mahasiswa"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Masukkan alamat email"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Program Studi</label>

                    <select name="id_prodi" required>
                        <option value="">-- Pilih Program Studi --</option>

                        <?php foreach ($prodi as $p): ?>
                            <option value="<?= e($p['id_prodi']) ?>">
                                <?= e($p['nama_prodi']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:25px;">

                    <a href="index.php?action=index"
                       class="btn-back">
                        Kembali
                    </a>

                    <button type="submit" class="btn">
                        Simpan Data
                    </button>

                </div>

            </form>

        </section>

        <footer>
            © 2026 SIKA | Sistem Informasi Akademik
        </footer>

    </main>

</div>

</body>
</html>
