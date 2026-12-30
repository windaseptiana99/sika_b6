
<?php

require_once __DIR__ . '/../app/Core/Database.php';

if (PHP_SAPI !== 'cli') {
    exit("File ini hanya boleh dijalankan melalui terminal.");
}

if ($argc < 5) {
    exit(
        "Format:\n" .
        "php tools/make-user.php nama username password role [nim]\n"
    );
}

$nama = trim($argv[1]);
$username = trim($argv[2]);
$password = $argv[3];
$role = strtolower(trim($argv[4]));
$nim = $argv[5] ?? null;

$roles = ['admin', 'dosen', 'mahasiswa'];

if (
    $nama === '' ||
    $username === '' ||
    strlen($password) < 8 ||
    !in_array($role, $roles, true)
) {
    exit("Data tidak valid. Password minimal 8 karakter.\n");
}

if ($role === 'mahasiswa' && empty($nim)) {
    exit("Akun mahasiswa wajib memiliki NIM.\n");
}

$db = Database::getConnection();

$sql = "INSERT INTO users
        (nama, username, password, role, nim)
        VALUES (?, ?, ?, ?, ?)";

$query = $db->prepare($sql);

try {
    $query->execute([
        $nama,
        $username,
        password_hash($password, PASSWORD_DEFAULT),
        $role,
        $nim
    ]);

    echo "Akun berhasil dibuat!\n";

} catch (PDOException $e) {
    echo "Gagal membuat akun. Periksa username dan database.\n";
}
