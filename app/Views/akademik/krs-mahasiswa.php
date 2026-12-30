
<?php
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$jumlahSks = 0;
foreach ($krsSaya as $item) {
    $jumlahSks += (int) ($item['sks'] ?? 0);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KRS Mahasiswa | SIKA</title>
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
            <h1>Pengisian KRS</h1>
            <p>Pilih mata kuliah yang ingin kamu ambil.</p>
        </div>

        <section class="content-card">
            <h2>Informasi Mahasiswa</h2>
            <p><strong>Nama:</strong> <?= e(Auth::user()['nama']) ?></p>
            <p><strong>NIM:</strong> <?= e(Auth::user()['nim']) ?></p>
            <p><strong>Tahun Akademik:</strong> 2026/2027</p>
            <p><strong>Semester:</strong> Ganjil</p>
        </section>

        <section class="content-card">
            <h2>Mata Kuliah Tersedia</h2>
            <p>Centang mata kuliah yang ingin kamu ambil.</p>

            <form action="index.php?action=simpan-krs" method="POST">

                <input type="hidden" name="csrf_token"
                    value="<?= e(Auth::csrfToken()) ?>">

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Pilih</th>
                                <th>Kode</th>
                                <th>Nama Mata Kuliah</th>
                                <th>SKS</th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php foreach ($matakuliah as $mk): ?>
                            <tr>
                                <td>
                                    <input type="checkbox"
                                        name="kode_mk[]"
                                        value="<?= e($mk['kode_mk']) ?>"
                                        class="pilihan-mk"
                                        data-sks="<?= (int) $mk['sks'] ?>">
                                </td>
                                <td><?= e($mk['kode_mk']) ?></td>
                                <td><?= e($mk['nama_mk']) ?></td>
                                <td><?= e($mk['sks']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <p style="margin-top:20px">
                    Total SKS dipilih:
                    <strong id="total-sks">0</strong> SKS
                </p>

                <button type="submit" class="btn">
                    Simpan KRS
                </button>

            </form>
        </section>

        <section class="content-card">
            <h2>KRS Saya</h2>

            <p>Total SKS tersimpan: <strong><?= $jumlahSks ?> SKS</strong></p>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Kode MK</th>
                            <th>Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Tahun Akademik</th>
                            <th>Semester</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (empty($krsSaya)): ?>
                        <tr>
                            <td colspan="5">Belum ada KRS yang diambil.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($krsSaya as $item): ?>
                            <tr>
                                <td><?= e($item['kode_mk']) ?></td>
                                <td><?= e($item['nama_mk'] ?? '-') ?></td>
                                <td><?= e($item['sks'] ?? 0) ?></td>
                                <td><?= e($item['tahun_akademik']) ?></td>
                                <td><?= e($item['semester_ambil']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</div>

<script>
const pilihan = document.querySelectorAll('.pilihan-mk');
const total = document.getElementById('total-sks');

pilihan.forEach(function(item) {
    item.addEventListener('change', hitungSKS);
});

function hitungSKS() {
    let jumlah = 0;

    pilihan.forEach(function(item) {
        if (item.checked) {
            jumlah += Number(item.dataset.sks);
        }
    });

    total.textContent = jumlah;
}
</script>

</body>
</html>
