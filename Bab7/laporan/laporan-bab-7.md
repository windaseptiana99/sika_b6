
# LAPORAN PRAKTIKUM BAB 7
# PENERAPAN OOP DAN ARSITEKTUR MVC PADA SISTEM INFORMASI AKADEMIK (SIKA)

## HALAMAN IDENTITAS

Nama: WINDA SEPTIANA FEBRIANTI
NIM: TI22250045
Kelas: TI A
Program Studi: Teknik Informatika
Mata Kuliah: Aplikasi Berbasis Platform
Dosen Pengampu: JIHADUL AKBAR, S.Kom., M.Kom., 
Institusi: STMIK Lombok
Tahun: 2026

---

# BAB I PENDAHULUAN

## 1.1 Latar Belakang

Perkembangan teknologi informasi mendorong penggunaan aplikasi berbasis web dalam pengelolaan data akademik. Salah satu contohnya adalah Sistem Informasi Akademik (SIKA).

Dalam pengembangan aplikasi, konsep Object Oriented Programming (OOP) dan arsitektur Model-View-Controller (MVC) digunakan untuk menghasilkan struktur program yang lebih terorganisasi.

Praktikum Bab 7 dilakukan untuk mengembangkan aplikasi SIKA dengan menerapkan konsep OOP dan pola arsitektur MVC menggunakan bahasa pemrograman PHP serta database MariaDB.

## 1.2 Tujuan Praktikum

1. Memahami konsep Object Oriented Programming.
2. Menerapkan konsep class dan object.
3. Memahami inheritance dan encapsulation.
4. Menerapkan method overriding.
5. Memahami arsitektur MVC.
6. Menghubungkan aplikasi PHP dengan database MariaDB.
7. Mengimplementasikan fitur CRUD data mahasiswa.

# BAB II LANDASAN TEORI

## 2.1 Object Oriented Programming

Object Oriented Programming merupakan paradigma pemrograman yang menggunakan objek sebagai dasar penyusunan program.

Konsep OOP yang diterapkan meliputi:

- Class: cetak biru untuk membuat objek.
- Object: hasil instansiasi dari class.
- Inheritance: pewarisan atribut dan method dari kelas induk.
- Encapsulation: pengaturan akses terhadap atribut dan method.
- Polymorphism: kemampuan method memiliki perilaku berbeda.
- Constructor: method yang dijalankan ketika objek dibuat.

## 2.2 Model-View-Controller

MVC merupakan pola arsitektur yang memisahkan aplikasi menjadi tiga komponen:

1. Model mengelola data.
2. View mengelola tampilan.
3. Controller mengatur alur aplikasi.

## 2.3 Database dan PDO

MariaDB digunakan sebagai sistem pengelolaan database. PDO digunakan oleh PHP untuk menghubungkan aplikasi dengan database dan menjalankan query.

# BAB III IMPLEMENTASI

## 3.1 Lingkungan Pengembangan

Perangkat dan teknologi yang digunakan:

- Sistem operasi Windows.
- Visual Studio Code.
- XAMPP.
- PHP.
- MariaDB.
- phpMyAdmin.
- Browser web.

## 3.2 Implementasi OOP

Aplikasi memiliki tiga class utama:

### A. CivitasAkademika

Merupakan kelas induk yang mempunyai atribut nama dan email.

### B. Mahasiswa

Merupakan kelas turunan dari CivitasAkademika dengan atribut tambahan berupa NIM dan angkatan.

### C. Dosen

Merupakan kelas turunan dari CivitasAkademika dengan atribut tambahan berupa NIDN.

Ketiga class digunakan untuk menerapkan konsep pewarisan, enkapsulasi, constructor, dan method overriding.

## 3.3 Implementasi MVC

Struktur MVC pada aplikasi terdiri atas:

- Model: MahasiswaModel.php
- View: halaman index.php, create.php, dan edit.php.
- Controller: MahasiswaController.php.
- Router: public/index.php.

## 3.4 Implementasi Database

Database yang digunakan bernama sika_db.

Koneksi database dilakukan menggunakan PDO melalui file konfigurasi database.php.

## 3.5 Implementasi CRUD

Aplikasi menyediakan fitur:

1. Create: menambahkan data mahasiswa.
2. Read: menampilkan data mahasiswa.
3. Update: mengubah data mahasiswa.
4. Delete: menghapus data mahasiswa.

# BAB IV PENGUJIAN

## 4.1 Pengujian OOP

Pengujian dilakukan melalui halaman:

`http://localhost/sika_b6/public/pengujian_oop.php`

Pengujian mencakup keberadaan class, inheritance, encapsulation, dan method overriding.

## 4.2 Pengujian CRUD

Pengujian dilakukan melalui aplikasi SIKA dengan menjalankan proses menampilkan, menambahkan, mengubah, dan menghapus data mahasiswa.

Hasil pengujian CRUD yang telah dilakukan menunjukkan bahwa fitur utama dapat berjalan pada lingkungan lokal.

## 4.3 Dokumentasi Pengujian

Tambahkan screenshot berikut pada laporan:

1. Tampilan halaman utama SIKA.
2. Tampilan daftar mahasiswa.
3. Tampilan formulir tambah mahasiswa.
4. Tampilan proses edit mahasiswa.
5. Tampilan setelah data berhasil dihapus.
6. Tampilan halaman pengujian OOP.

# BAB V PENUTUP

## 5.1 Kesimpulan

Berdasarkan praktikum Bab 7, aplikasi Sistem Informasi Akademik (SIKA) telah dikembangkan dengan menerapkan konsep Object Oriented Programming dan arsitektur Model-View-Controller.

Penerapan OOP dilakukan melalui pembuatan class CivitasAkademika, Mahasiswa, dan Dosen. Sementara itu, arsitektur MVC diterapkan dengan memisahkan Model, View, dan Controller.

Aplikasi juga telah memiliki fitur CRUD untuk pengelolaan data mahasiswa yang terhubung dengan database MariaDB menggunakan PDO.

## 5.2 Saran

Pengembangan aplikasi selanjutnya dapat menambahkan fitur autentikasi pengguna, pengaturan hak akses, perlindungan CSRF, serta peningkatan validasi data agar aplikasi menjadi lebih aman dan lengkap.

---

# DAFTAR DOKUMENTASI

1. class-diagram.md
2. class-responsibility.md
3. mvc-request-trace.md
4. adr-mvc-manual.md
5. security-responsibility.md
6. configuration-note.md
7. regression-test.md

