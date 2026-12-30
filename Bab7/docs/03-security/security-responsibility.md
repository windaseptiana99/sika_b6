
# SECURITY RESPONSIBILITY SIKA

## 1. Pendahuluan

Keamanan merupakan salah satu aspek penting dalam pengembangan aplikasi berbasis web.

Pada sistem SIKA, keamanan diterapkan untuk membantu melindungi data mahasiswa dan menjaga proses pengolahan data agar berjalan dengan baik.

## 2. Tanggung Jawab Keamanan

| No | Komponen | Tanggung Jawab |
|---|---|---|
| 1 | Router | Membatasi action yang dapat diakses melalui daftar route yang diizinkan. |
| 2 | Controller | Memeriksa data masukan dan mengatur proses permintaan pengguna. |
| 3 | Model | Menggunakan prepared statement untuk menjalankan query database. |
| 4 | Database | Menyimpan data aplikasi pada database MariaDB. |
| 5 | Konfigurasi | Menyimpan pengaturan koneksi database di luar folder public. |

## 3. Penerapan Keamanan

### A. Prepared Statement

Aplikasi menggunakan PDO prepared statement pada proses pengolahan database untuk membantu mencegah SQL Injection.

### B. Validasi Input

Controller melakukan pemeriksaan terhadap data yang dikirimkan pengguna, seperti memastikan kolom penting tidak kosong.

### C. Pembatasan Routing

Router menggunakan daftar action yang diizinkan agar pengguna tidak dapat memanggil sembarang method Controller melalui parameter URL.

### D. Pemisahan Konfigurasi

File konfigurasi database ditempatkan pada folder `config`, di luar folder `public`.

## 4. Hal yang Masih Perlu Ditingkatkan

Beberapa aspek keamanan yang masih perlu dikembangkan:

1. Validasi format email secara konsisten.
2. Perlindungan CSRF pada formulir.
3. Sistem autentikasi dan otorisasi pengguna.
4. Pengaturan hak akses database.
5. Pengamanan output untuk mencegah Cross-Site Scripting (XSS).

## 5. Kesimpulan

Sistem SIKA telah menerapkan beberapa dasar keamanan melalui prepared statement, pemeriksaan input, pembatasan routing, dan pemisahan konfigurasi. Namun, sistem masih membutuhkan pengembangan keamanan lebih lanjut agar perlindungan data menjadi lebih baik.
