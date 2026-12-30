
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
    <title>Data Mahasiswa | SIKA</title>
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
                    <strong><?= e($user['nama'] ?? 'Administrator') ?></strong>
                    <small><?= e($user['role'] ?? '') ?></small>
                </div>
            </div>

            <form action="index.php?action=logout" method="POST">
                <input type="hidden" name="csrf_token"
                       value="<?= e(Auth::csrfToken()) ?>">
                <button class="logout-button" type="submit">↪ Keluar</button>
            </form>
        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h1>Data Mahasiswa</h1>
                <p>Kelola informasi mahasiswa yang terdaftar di SIKA.</p>
            </div>

            <div class="admin-badge"><?= e($user['role'] ?? '') ?></div>
        </header>

        <section class="content-card">

            <div class="page-heading">
                <div>
                    <h2>Daftar Mahasiswa</h2>
                    <p>Informasi seluruh mahasiswa dalam sistem akademik.</p>
                </div>

                <a href="index.php?action=create" class="btn">
                    + Tambah Mahasiswa
                </a>
            </div>

            <div style="margin:20px 0;">
                <input
                    type="search"
                    id="searchMahasiswa"
                    placeholder="Cari NIM atau nama mahasiswa..."
                    style="width:100%;max-width:400px;padding:12px;border:1px solid #ddd;border-radius:8px;"
                >
            </div>

            <div class="table-wrapper">

                <table id="tabelMahasiswa">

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

                                            <input type="hidden"
                                                   name="csrf_token"
                                                   value="<?= e(Auth::csrfToken()) ?>">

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

                <p id="hasilPencarian" style="display:none;padding:15px;">
                    Data tidak ditemukan.
                </p>

            </div>

        </section>

        <footer>
            © 2026 SIKA | Sistem Informasi Akademik
        </footer>

    </main>

</div>

<script>
const pencarian = document.getElementById('searchMahasiswa');
const baris = document.querySelectorAll('#tabelMahasiswa tbody tr');
const pesan = document.getElementById('hasilPencarian');

pencarian.addEventListener('input', function () {

    const keyword = this.value.toLowerCase();
    let ditemukan = 0;

    baris.forEach(function (row) {

        const cocok = row.textContent.toLowerCase().includes(keyword);

        row.style.display = cocok ? '' : 'none';

        if (cocok) {
            ditemukan++;
        }

    });

    pesan.style.display = ditemukan === 0 ? 'block' : 'none';

});
</script>

</body>
</html>
