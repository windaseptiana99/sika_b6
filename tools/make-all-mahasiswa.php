
<?php

require_once __DIR__ . '/../app/Core/Database.php';

if (PHP_SAPI !== 'cli') {
    exit("Jalankan melalui terminal VS Code.");
}

try {
    $db = Database::getConnection();

    $passwordAwal = 'Sika@2026!';
    $passwordHash = password_hash($passwordAwal, PASSWORD_DEFAULT);

    $mahasiswa = $db->query(
        "SELECT nim, nama FROM mahasiswa"
    )->fetchAll(PDO::FETCH_ASSOC);

    $berhasil = 0;
    $dilewati = 0;

    foreach ($mahasiswa as $mhs) {

        $nim = trim($mhs['nim']);
        $nama = trim($mhs['nama']);

        $cek = $db->prepare(
            "SELECT id FROM users
             WHERE username = ? OR nim = ?
             LIMIT 1"
        );

        $cek->execute([$nim, $nim]);

        if ($cek->fetch()) {
            $dilewati++;
            continue;
        }

        $insert = $db->prepare(
            "INSERT INTO users
             (nama, username, password, role, nim)
             VALUES (?, ?, ?, 'mahasiswa', ?)"
        );

        $insert->execute([
            $nama,
            $nim,
            $passwordHash,
            $nim
        ]);

        $berhasil++;
    }

    echo "PROSES SELESAI!\n";
    echo "Akun berhasil dibuat: $berhasil\n";
    echo "Akun dilewati: $dilewati\n";
    echo "Password awal: $passwordAwal\n";

} catch (Throwable $e) {
    echo "Terjadi kesalahan: " . $e->getMessage() . "\n";
}
