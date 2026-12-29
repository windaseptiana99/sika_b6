
<?php
require_once '../config/database.php';

function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

$error = '';
$prodi = $pdo->query("SELECT * FROM prodi ORDER BY nama_prodi")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = trim($_POST['nim'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $angkatan = trim($_POST['angkatan'] ?? '');
    $id = $_POST['id_prodi'] ?? '';

    if ($nim === '' || strlen($nama) < 3 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !filter_var($angkatan, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 2000, 'max_range' => 2100]
        ]) || !ctype_digit((string)$id)) {
        $error = 'Data tidak valid. Periksa kembali isian.';
    } else {
        try {
            $cek = $pdo->prepare("SELECT COUNT(*) FROM prodi WHERE id_prodi=?");
            $cek->execute([$id]);

            if (!$cek->fetchColumn()) {
                $error = 'Program studi tidak ditemukan.';
            } else {
                $stmt = $pdo->prepare(
                    "INSERT INTO mahasiswa (nim,nama,email,angkatan,id_prodi)
                     VALUES (?,?,?,?,?)"
                );
                $stmt->execute([$nim,$nama,$email,$angkatan,$id]);

                header('Location: index.php');
                exit;
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = $e->getCode() === '23000'
                ? 'NIM atau email sudah digunakan.'
                : 'Gagal menyimpan data.';
        }
    }
}

echo '<!DOCTYPE html><html lang="id"><head>';
echo '<meta charset="UTF-8">';
echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
echo '<title>Tambah Mahasiswa</title>';
echo '<link rel="stylesheet" href="../assets/style.css">';
echo '</head><body><div class="container">';

echo '<h1>Tambah Mahasiswa</h1>';
echo '<a href="index.php" class="btn btn-secondary">Kembali</a>';

if ($error) {
    echo '<p class="alert error">'.e($error).'</p>';
}

echo '<form method="POST">';

foreach (['nim'=>'NIM','nama'=>'Nama','email'=>'Email','angkatan'=>'Angkatan'] as $key=>$label) {
    $type = $key === 'email' ? 'email' : ($key === 'angkatan' ? 'number' : 'text');

    echo '<div class="form-group">';
    echo '<label>'.$label.'</label>';
    echo '<input type="'.$type.'" name="'.$key.'" value="'.e($_POST[$key] ?? '').'" required>';
    echo '</div>';
}

echo '<div class="form-group">';
echo '<label>Program Studi</label>';
echo '<select name="id_prodi" required>';
echo '<option value="">Pilih Program Studi</option>';

foreach ($prodi as $p) {
    $selected = ($_POST['id_prodi'] ?? '') == $p['id_prodi'] ? 'selected' : '';
    echo '<option value="'.e($p['id_prodi']).'" '.$selected.'>';
    echo e($p['nama_prodi']).'</option>';
}

echo '</select></div>';
echo '<button type="submit" class="btn btn-primary">Simpan</button>';

echo '</form></div></body></html>';
?>
