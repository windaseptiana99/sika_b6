
<?php
require_once '../config/database.php';

function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

$data = $pdo->query("
    SELECT m.*, p.kode_prodi, p.nama_prodi
    FROM mahasiswa m
    JOIN prodi p ON m.id_prodi = p.id_prodi
    ORDER BY m.nim
")->fetchAll();

echo '<!DOCTYPE html>';
echo '<html lang="id"><head><meta charset="UTF-8">';
echo '<title>Data Mahasiswa SIKA</title>';
echo '<link rel="stylesheet" href="../assets/style.css">';
echo '</head><body><div class="container">';

echo '<h1>Data Mahasiswa SIKA</h1>';
echo '<a class="btn btn-primary" href="tambah.php">Tambah Mahasiswa</a>';

if ($data) {
    echo '<table><tr>
        <th>NIM</th><th>Nama</th><th>Email</th>
        <th>Angkatan</th><th>Prodi</th><th>Aksi</th>
    </tr>';

    foreach ($data as $m) {
        echo '<tr>
            <td>'.e($m['nim']).'</td>
            <td>'.e($m['nama']).'</td>
            <td>'.e($m['email']).'</td>
            <td>'.e($m['angkatan']).'</td>
            <td>'.e($m['nama_prodi']).'</td>
            <td>
                <a class="btn btn-warning" href="edit.php?nim='.urlencode($m['nim']).'">Edit</a>
                <form method="POST" action="hapus.php" style="display:inline"
                onsubmit="return confirm(\'Hapus data ini?\')">
                    <input type="hidden" name="nim" value="'.e($m['nim']).'">
                    <button class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>';
    }

    echo '</table>';
} else {
    echo '<p>Belum ada data mahasiswa.</p>';
}

echo '</div></body></html>';
?>
