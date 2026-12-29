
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
    <title>Data Mahasiswa | SIKA</title>
    <link rel="stylesheet" href="/sika_b6/assets/style.css">
</head>
<body>

<div class="container">

    <header class="header">
        <div>
            <h1>SIKA</h1>
            <p>Sistem Informasi Akademik</p>
        </div>
        <span class="header-label">Data Mahasiswa</span>
    </header>

    <main class="content">

        <div class="page-heading">
            <div>
                <h2>Daftar Mahasiswa</h2>
                <p>Kelola informasi mahasiswa yang terdaftar.</p>
            </div>

            <a href="index.php?action=create" class="btn">
                + Tambah Mahasiswa
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Email</th>
                        <th>Program Studi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($mahasiswa)): ?>

                        <?php foreach ($mahasiswa as $i => $m): ?>

                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= e($m['nim']) ?></td>
                                <td><?= e($m['nama']) ?></td>
                                <td><?= e($m['email']) ?></td>
                                <td><?= e($m['nama_prodi'] ?? '-') ?></td>

                                <td>
                                    <div class="action-group">

                                        <a class="btn-edit"
                                           href="index.php?action=edit&nim=<?= urlencode($m['nim']) ?>">
                                            Edit
                                        </a>

                                        <form action="index.php?action=delete"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                            <input type="hidden"
                                                   name="nim"
                                                   value="<?= e($m['nim']) ?>">

                                            <button class="btn-delete" type="submit">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada data mahasiswa.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>
        </div>

    </main>

    <footer>Sistem Informasi Akademik SIKA</footer>

</div>

</body>
</html>
