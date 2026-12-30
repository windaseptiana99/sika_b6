
# SIKA
## Sistem Informasi Akademik

SIKA merupakan aplikasi Sistem Informasi Akademik berbasis web yang dikembangkan menggunakan PHP, MySQL, HTML, CSS, dan JavaScript dengan konsep pemrograman berorientasi objek dan arsitektur MVC.

## Fitur Aplikasi

1. Login dan logout pengguna.
2. Dashboard berdasarkan pengguna.
3. Pengelolaan data mahasiswa.
4. Menampilkan data dosen.
5. Menampilkan data mata kuliah.
6. Pengelolaan Kartu Rencana Studi (KRS).
7. Halaman profil mahasiswa.
8. Pencarian data.
9. Pembatasan akses berdasarkan role pengguna.

## Teknologi

- PHP
- MySQL / MariaDB
- PDO
- HTML5
- CSS3
- JavaScript
- XAMPP
- Git dan GitHub

## Struktur Folder

```text
sika_b6/
├── app/
│   ├── Controllers/
│   ├── Core/
│   ├── Models/
│   └── Views/
├── assets/
├── config/
├── database/
├── docs/
├── laporan/
├── mahasiswa/
├── public/
├── tools/
└── README.md
```

## Instalasi

1. Instal XAMPP.
2. Jalankan Apache dan MySQL.
3. Salin folder proyek ke dalam `htdocs`.
4. Buka phpMyAdmin.
5. Buat database dengan nama `sika_db`.
6. Impor file database SQL yang disediakan.
7. Periksa konfigurasi koneksi database.
8. Buka aplikasi melalui browser:

```text
http://localhost/sika_b6/public/index.php
```

## Keamanan

Aplikasi menerapkan beberapa mekanisme keamanan:

- Password diverifikasi menggunakan password_verify.
- Penggunaan PDO prepared statements.
- Validasi input pada sisi server.
- Output encoding menggunakan htmlspecialchars.
- Pembatasan akses berdasarkan role.
- Perlindungan CSRF pada form tertentu.
- Pengelolaan session pengguna.
- Pembatasan percobaan login sederhana.

## Pengembang

Proyek Praktikum Aplikasi Berbasis Platform.

Sistem Informasi Akademik (SIKA).
## Update Bab 8
Finalisasi pengembangan sistem SIKA, dokumentasi, pengujian, dan pembaruan tampilan aplikasi.
Tanggal: 30 Desember 2026.
