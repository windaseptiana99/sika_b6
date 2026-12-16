
<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

$nim = trim($_POST['nim'] ?? '');

if ($nim === '') {
    exit('NIM tidak valid.');
}

try {
    $stmt = $pdo->prepare("DELETE FROM mahasiswa WHERE nim = ?");
    $stmt->execute([$nim]);

    header('Location: index.php?status=hapus');
    exit;

} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('Gagal menghapus data mahasiswa.');
}
?>
