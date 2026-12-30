
<?php
require_once __DIR__ . '/../../Core/Auth.php';

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa | SIKA</title>
    <link rel="stylesheet" href="/sika_b6/assets/style.css">
</head>
<body>

<div class="container">

    <header class="header">
        <div>
            <h1>SIKA</h1>
            <p>Sistem Informasi Akademik</p>
        </div>
        <span class="header-label">Edit Data</span>
    </header>

    <main class="form-card">

        <h2>Edit Mahasiswa</h2>
        <p class="description">Perbarui informasi mahasiswa.</p>

        <form action="index.php?action=update" method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= e(Auth::csrfToken()) ?>">

            <input type="hidden" name="nim"
                   value="<?= e($data['nim']) ?>">

            <div class="form-group">
                <label>NIM</label>
                <input type="text"
                       value="<?= e($data['nim']) ?>"
                       disabled>
            </div>

            <div class="form-group">
                <label>Nama Mahasiswa</label>
                <input type="text"
                       name="nama"
                       value="<?= e($data['nama']) ?>"
                       maxlength="100"
                       required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email"
                       name="email"
                       value="<?= e($data['email']) ?>"
                       maxlength="100"
                       required>
            </div>

            <div class="form-group">
                <label>Program Studi</label>
                <select name="id_prodi" required>
                    <option value="">-- Pilih Program Studi --</option>

                    <?php foreach ($prodi as $p): ?>
                        <option
                            value="<?= e($p['id_prodi']) ?>"
                            <?= $data['id_prodi'] == $p['id_prodi'] ? 'selected' : '' ?>>
                            <?= e($p['nama_prodi']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-actions">
                <a href="index.php?action=index" class="btn-back">
                    Kembali
                </a>

                <button type="submit" class="btn">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </main>

    <footer>Sistem Informasi Akademik SIKA</footer>

</div>

</body>
</html>
