
<?php
require_once '../config/database.php';

function e($v) {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

$nim = trim($_GET['nim'] ?? '');
$error = '';

$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE nim=?");
$stmt->execute([$nim]);
$m = $stmt->fetch();

if (!$m) exit('Data mahasiswa tidak ditemukan.');

$prodi = $pdo->query("SELECT * FROM prodi ORDER BY nama_prodi")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $angkatan = trim($_POST['angkatan'] ?? '');
    $id = $_POST['id_prodi'] ?? '';

    if (strlen($nama) < 3) {
        $error = 'Nama minimal 3 karakter.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email tidak valid.';
    } elseif (!filter_var($angkatan, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 2000, 'max_range' => 2100]
    ])) {
        $error = 'Angkatan tidak valid.';
    } elseif (!ctype_digit((string)$id)) {
        $error = 'Program studi tidak valid.';
    } else {
        $cek = $pdo->prepare("SELECT COUNT(*) FROM prodi WHERE id_prodi=?");
        $cek->execute([$id]);

        if (!$cek->fetchColumn()) {
            $error = 'Program studi tidak ditemukan.';
        } else {
            try {
                $stmt = $pdo->prepare("
                    UPDATE mahasiswa
                    SET nama=?, email=?, angkatan=?, id_prodi=?
                    WHERE nim=?
                ");
                $stmt->execute([$nama, $email, $angkatan, $id, $nim]);

                header('Location: index.php?status=ubah');
                exit;
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $error = $e->getCode() === '23000'
                    ? 'Email sudah digunakan.'
                    : 'Gagal memperbarui data.';
            }
        }
    }

    $m['nama'] = $nama;
    $m['email'] = $email;
    $m['angkatan'] = $angkatan;
    $m['id_prodi'] = $id;
}

echo '<!DOCTYPE html><html lang="id"><head>';
echo '<meta charset="UTF-8"><title>Edit Mahasiswa</title>';
echo '<link rel="stylesheet" href="../assets/style.css">';
echo '</head><body><div class="container">';
echo '<h1>Edit Mahasiswa</h1>';
echo '<a href="index.php" class="btn btn-secondary">Kembali</a>';

if ($error) echo '<p class="alert error">'.e($error).'</p>';

echo '<form method="POST">';

echo '<div class="form-group"><label>NIM</label>';
echo '<input value="'.e($nim).'" readonly></div>';

foreach (['nama'=>'Nama','email'=>'Email','angkatan'=>'Angkatan'] as $key=>$label) {
    $type = $key === 'email' ? 'email' : ($key === 'angkatan' ? 'number' : 'text');
    echo '<div class="form-group"><label>'.e($label).'</label>';
    echo '<input type="'.$type.'" name="'.$key.'" value="'.e($m[$key]).'" required>';
    echo '</div>';
}

echo '<div class="form-group"><label>Program Studi</label>';
echo '<select name="id_prodi" required>';

foreach ($prodi as $p) {
    $selected = $m['id_prodi'] == $p['id_prodi'] ? 'selected' : '';
    echo '<option value="'.e($p['id_prodi']).'" '.$selected.'>';
    echo e($p['nama_prodi']).'</option>';
}

echo '</select></div>';
echo '<button class="btn btn-primary">Simpan Perubahan</button>';
echo '</form></div></body></html>';
?>
