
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
    <title>Tambah Mahasiswa | SIKA</title>
    <link rel="stylesheet" href="/sika_b6/assets/style.css">
</head>
<body>

<div class="container">

    <header class="header">
        <div>
            <h1>SIKA</h1>
            <p>Sistem Informasi Akademik</p>
        </div>
        <span class="header-label">Tambah Data</span>
    </header>

    <main class="form-card">

        <h2>Tambah Mahasiswa</h2>
        <p class="description">
            Silakan masukkan informasi mahasiswa baru.
        </p>

        <form action="index.php?action=store" method="POST">

            <div class="form-group">
                <label>NIM</label>
                <input type="text" name="nim"
                       placeholder="Masukkan NIM" required>
            </div>

            <div class="form-group">
                <label>Nama Mahasiswa</label>
                <input type="text" name="nama"
                       placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       placeholder="Masukkan alamat email" required>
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

            <div class="form-actions">
                <a href="index.php" class="btn-back">Kembali</a>
                <button type="submit" class="btn">Simpan Data</button>
            </div>

        </form>

    </main>

    <footer>Sistem Informasi Akademik SIKA</footer>

</div>

</body>
</html>
