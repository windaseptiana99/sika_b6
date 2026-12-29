
<?php

require_once __DIR__ . '/../app/Entities/CivitasAkademika.php';
require_once __DIR__ . '/../app/Entities/Mahasiswa.php';
require_once __DIR__ . '/../app/Entities/Dosen.php';

// Membuat objek mahasiswa
$m1 = new Mahasiswa(
    "Andi Saputra",
    "andi@gmail.com",
    "2026001",
    2026
);

$m2 = new Mahasiswa(
    "Siti Aminah",
    "siti@gmail.com",
    "2026002",
    2026
);

// Membuat objek dosen
$d1 = new Dosen(
    "Budi Santoso",
    "budi@gmail.com",
    "0123456789"
);

$d2 = new Dosen(
    "Dewi Lestari",
    "dewi@gmail.com",
    "0987654321"
);

// Menjalankan pengujian
$hasil = [];

$hasil['OOP-01'] = class_exists('CivitasAkademika')
    && class_exists('Mahasiswa')
    && class_exists('Dosen');

$hasil['OOP-02'] = is_subclass_of('Mahasiswa', 'CivitasAkademika')
    && is_subclass_of('Dosen', 'CivitasAkademika');

$hasil['OOP-03'] = $m1->getNama() === "Andi Saputra"
    && $m1->getNim() === "2026001"
    && $d1->getNama() === "Budi Santoso"
    && $d1->getNidn() === "0123456789";

$namaProperty = new ReflectionProperty(
    'CivitasAkademika',
    'nama'
);

$nimProperty = new ReflectionProperty(
    'Mahasiswa',
    'nim'
);

$hasil['OOP-04'] = $namaProperty->isProtected()
    && $nimProperty->isPrivate();

$methodMahasiswa = new ReflectionMethod(
    'Mahasiswa',
    'tampilkanInfo'
);

$methodDosen = new ReflectionMethod(
    'Dosen',
    'tampilkanInfo'
);

$hasil['OOP-05'] = $methodMahasiswa->getDeclaringClass()->getName() === 'Mahasiswa'
    && $methodDosen->getDeclaringClass()->getName() === 'Dosen';

$hasil['OOP-06'] = $m1->statusMahasiswa() === "Mahasiswa aktif"
    && $d1->jabatan() === "Tenaga Pendidik";

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengujian OOP | SIKA</title>
    <link rel="stylesheet" href="/sika_b6/assets/style.css">
</head>
<body>

<div class="container">

    <header class="header">
        <div>
            <h1>SIKA</h1>
            <p>Sistem Informasi Akademik</p>
        </div>
        <span class="header-label">Pengujian OOP</span>
    </header>

    <main class="content">

        <h2>Hasil Pengujian OOP Bab 7</h2>
        <p class="description">
            Pengujian konsep Object Oriented Programming pada aplikasi SIKA.
        </p>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pengujian</th>
                        <th>Hasil</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $namaTes = [
                        'OOP-01' => 'Pemeriksaan keberadaan kelas',
                        'OOP-02' => 'Inheritance atau pewarisan',
                        'OOP-03' => 'Constructor dan atribut objek',
                        'OOP-04' => 'Encapsulation atau enkapsulasi',
                        'OOP-05' => 'Method overriding',
                        'OOP-06' => 'Custom method'
                    ];
                    ?>

                    <?php foreach ($hasil as $kode => $status): ?>
                    <tr>
                        <td><?= $kode ?></td>
                        <td><?= $namaTes[$kode] ?></td>
                        <td>
                            <?= $status
                                ? '<strong style="color:green">LULUS</strong>'
                                : '<strong style="color:red">GAGAL</strong>' ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <h2>Data Objek Mahasiswa</h2>

        <?php
        $m1->tampilkanInfo();
        echo "<hr>";
        $m2->tampilkanInfo();
        ?>

        <h2>Data Objek Dosen</h2>

        <?php
        $d1->tampilkanInfo();
        echo "<hr>";
        $d2->tampilkanInfo();
        ?>

        <p>
            <a href="index.php" class="btn-back">
                Kembali ke SIKA
            </a>
        </p>

    </main>

    <footer>Sistem Informasi Akademik SIKA</footer>

</div>

</body>
</html>
