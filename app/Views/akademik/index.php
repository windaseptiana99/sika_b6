
<?php
require_once __DIR__ . '/../../Core/Auth.php';

$user = Auth::user();

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$totalData = count($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> | SIKA</title>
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

            <?php if ($user['role'] === 'admin'): ?>
                <a href="index.php?action=index">♙ Mahasiswa</a>
            <?php endif; ?>

            <?php if (in_array($user['role'], ['admin', 'dosen'], true)): ?>
                <a class="<?= $table === 'dosen' ? 'active' : '' ?>"
                   href="index.php?action=dosen">♧ Dosen</a>

                <a class="<?= $table === 'mata_kuliah' ? 'active' : '' ?>"
                   href="index.php?action=matakuliah">▤ Mata Kuliah</a>
            <?php endif; ?>

            <a class="<?= $table === 'krs' ? 'active' : '' ?>"
               href="index.php?action=krs">▣ KRS</a>

            <?php if ($user['role'] === 'mahasiswa'): ?>
                <a href="index.php?action=profil">♙ Profil Saya</a>
            <?php endif; ?>

        </nav>

        <div class="sidebar-bottom">

            <div class="profile">
                <div class="avatar">A</div>
                <div>
                    <strong><?= e($user['nama'] ?? 'Pengguna') ?></strong>
                    <small><?= e($user['role'] ?? '') ?></small>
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
                <h1><?= e($title) ?></h1>
                <p>Informasi akademik Sistem Informasi Akademik SIKA.</p>
            </div>

            <div class="admin-badge">
                <?= e($user['role']) ?>
            </div>
        </header>

        <section class="content-card">

            <div class="page-heading">
                <div>
                    <h2><?= e($title) ?></h2>
                    <p>Data yang tersimpan dalam database akademik.</p>
                </div>
            </div>

            <div style="margin:20px 0;">

                <input
                    type="search"
                    id="searchData"
                    placeholder="Cari data..."
                    style="width:100%;max-width:400px;padding:12px;border:1px solid #ddd;border-radius:8px;"
                >

                <p id="jumlahData" style="margin-top:10px;color:#777;">
                    Menampilkan <?= $totalData ?> data.
                </p>

            </div>

            <div class="table-wrapper">

                <table id="tabelData">

                    <thead>
                        <tr>

                            <?php if (!empty($data)): ?>

                                <?php foreach (array_keys($data[0]) as $column): ?>
                                    <th>
                                        <?= e(ucwords(str_replace('_', ' ', $column))) ?>
                                    </th>
                                <?php endforeach; ?>

                            <?php else: ?>

                                <th>Informasi</th>

                            <?php endif; ?>

                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($data)): ?>

                            <?php foreach ($data as $row): ?>
                                <tr>
                                    <?php foreach ($row as $value): ?>
                                        <td><?= e($value ?? '-') ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td class="empty">
                                    Belum ada data yang tersedia.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

                <p id="dataKosong" style="display:none;padding:15px;">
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
const searchInput = document.getElementById('searchData');
const tableRows = document.querySelectorAll('#tabelData tbody tr');
const jumlahData = document.getElementById('jumlahData');
const dataKosong = document.getElementById('dataKosong');

searchInput.addEventListener('input', function () {

    const keyword = this.value.toLowerCase();
    let jumlah = 0;

    tableRows.forEach(function(row) {

        const isi = row.textContent.toLowerCase();
        const cocok = isi.includes(keyword);

        row.style.display = cocok ? '' : 'none';

        if (cocok) {
            jumlah++;
        }

    });

    jumlahData.textContent = 'Menampilkan ' + jumlah + ' data.';

    dataKosong.style.display = jumlah === 0 ? 'block' : 'none';

});
</script>

</body>
</html>
