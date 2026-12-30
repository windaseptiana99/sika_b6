
<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Entities/Mahasiswa.php';
require_once __DIR__ . '/../app/Entities/Dosen.php';

$queryMahasiswa = $pdo->query(
    "SELECT nim, nama, email, angkatan
     FROM mahasiswa LIMIT 2"
);

$dataMahasiswa = $queryMahasiswa->fetchAll(PDO::FETCH_ASSOC);

try {
    $queryDosen = $pdo->query(
        "SELECT nidn, nama, email
         FROM dosen LIMIT 2"
    );

    $dataDosen = $queryDosen->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $dataDosen = [];
}

function aman($data)
{
    return htmlspecialchars((string) $data, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pengujian OOP | SIKA</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f3f6fb;
    color: #263449;
}

.container {
    width: 90%;
    max-width: 1100px;
    margin: 45px auto;
}

.header {
    background: #173b70;
    color: white;
    padding: 35px;
    border-radius: 12px;
    margin-bottom: 30px;
}

.header h1 {
    font-size: 27px;
    margin-bottom: 10px;
}

.header p {
    color: #d5e3f7;
    font-size: 14px;
}

.section-title {
    font-size: 21px;
    margin: 30px 0 18px;
    color: #173b70;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 23px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 3px 12px rgba(0,0,0,0.04);
}

.card h3 {
    color: #173b70;
    font-size: 17px;
    margin-bottom: 18px;
    padding-bottom: 12px;
    border-bottom: 1px solid #e8edf4;
}

.info {
    margin-bottom: 13px;
}

.info small {
    display: block;
    color: #8491a3;
    margin-bottom: 5px;
}

.info p {
    font-size: 14px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.status {
    display: inline-block;
    background: #e4f6ed;
    color: #16834e;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 12px;
    margin-top: 10px;
}

.empty {
    background: white;
    border: 1px dashed #b9c6d7;
    padding: 25px;
    border-radius: 10px;
    color: #758398;
    text-align: center;
}

.footer {
    text-align: center;
    color: #8793a3;
    font-size: 12px;
    margin: 40px 0 20px;
}

@media(max-width: 600px) {
    .container {
        width: 94%;
        margin: 20px auto;
    }

    .header {
        padding: 25px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Pengujian OOP SIKA</h1>
        <p>Sistem Informasi Akademik</p>
        <p>Implementasi Object-Oriented Programming pada PHP</p>
    </div>

    <h2 class="section-title">Data Mahasiswa</h2>

    <div class="cards">

        <?php if (!empty($dataMahasiswa)): ?>

            <?php foreach ($dataMahasiswa as $data): ?>

                <?php
                $mahasiswa = new Mahasiswa(
                    $data['nama'],
                    $data['email'],
                    $data['nim'],
                    $data['angkatan']
                );
                ?>

                <div class="card">
                    <h3>Mahasiswa</h3>

                    <div class="info">
                        <small>Nama Lengkap</small>
                        <p><?= aman($mahasiswa->getNama()) ?></p>
                    </div>

                    <div class="info">
                        <small>Email</small>
                        <p><?= aman($mahasiswa->getEmail()) ?></p>
                    </div>

                    <div class="info">
                        <small>NIM</small>
                        <p><?= aman($mahasiswa->getNim()) ?></p>
                    </div>

                    <div class="info">
                        <small>Angkatan</small>
                        <p><?= aman($mahasiswa->getAngkatan()) ?></p>
                    </div>

                    <span class="status">
                        <?= aman($mahasiswa->statusMahasiswa()) ?>
                    </span>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="empty">
                Belum ada data mahasiswa.
            </div>

        <?php endif; ?>

    </div>

    <h2 class="section-title">Data Dosen</h2>

    <div class="cards">

        <?php if (!empty($dataDosen)): ?>

            <?php foreach ($dataDosen as $data): ?>

                <?php
                $dosen = new Dosen(
                    $data['nama'],
                    $data['email'],
                    $data['nidn']
                );
                ?>

                <div class="card">
                    <h3>Dosen</h3>

                    <div class="info">
                        <small>Nama Lengkap</small>
                        <p><?= aman($dosen->getNama()) ?></p>
                    </div>

                    <div class="info">
                        <small>Email</small>
                        <p><?= aman($dosen->getEmail()) ?></p>
                    </div>

                    <div class="info">
                        <small>NIDN</small>
                        <p><?= aman($dosen->getNidn()) ?></p>
                    </div>

                    <span class="status">
                        <?= aman($dosen->jabatan()) ?>
                    </span>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="empty">
                Belum ada data dosen.
            </div>

        <?php endif; ?>

    </div>

    <div class="footer">
        Praktikum Aplikasi Berbasis Platform | Bab 7
        <br>SIKA - Sistem Informasi Akademik
    </div>

</div>

</body>
</html>
