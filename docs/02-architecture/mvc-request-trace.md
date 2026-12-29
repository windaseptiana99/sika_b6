
# MVC REQUEST TRACE SIKA

## 1. Pengertian

MVC (Model-View-Controller) merupakan pola arsitektur aplikasi yang memisahkan proses pengolahan data, pengaturan alur aplikasi, dan tampilan antarmuka.

Pada sistem SIKA, MVC digunakan untuk mengatur proses pengelolaan data mahasiswa.

## 2. Komponen MVC

### A. Model

Model bertanggung jawab terhadap pengolahan data dan komunikasi dengan database.

File:
`app/Models/MahasiswaModel.php`

Method yang digunakan:
- getAll()
- getAllProdi()
- getByNim()
- insert()
- update()
- delete()

### B. View

View bertanggung jawab menampilkan informasi kepada pengguna.

File yang digunakan:
- app/Views/mahasiswa/index.php
- app/Views/mahasiswa/create.php
- app/Views/mahasiswa/edit.php

### C. Controller

Controller bertanggung jawab menerima permintaan pengguna dan menghubungkan Model dengan View.

File:
`app/Controllers/MahasiswaController.php`

Method yang digunakan:
- index()
- create()
- store()
- edit()
- update()
- delete()

## 3. Alur Kerja MVC

Contoh proses penambahan data mahasiswa:

1. Pengguna membuka halaman tambah mahasiswa.
2. Router pada `public/index.php` menerima parameter action.
3. Router mengarahkan permintaan ke MahasiswaController.
4. Controller menampilkan formulir melalui View.
5. Pengguna mengisi formulir dan mengirimkan data.
6. Controller menerima data melalui metode POST.
7. Controller memanggil MahasiswaModel.
8. Model menjalankan perintah SQL menggunakan PDO.
9. Data disimpan ke database MariaDB.
10. Pengguna diarahkan kembali ke halaman daftar mahasiswa.

## 4. Alur Sederhana

```text
Pengguna
   |
   v
Router (public/index.php)
   |
   v
MahasiswaController
   |
   +----------+
   |          |
   v          v
MahasiswaModel  View
   |
   v
Database MariaDB
```

## 5. Kesimpulan

Penerapan MVC pada SIKA membantu memisahkan tanggung jawab setiap bagian aplikasi. Model mengelola data, View menampilkan antarmuka, sedangkan Controller mengatur alur proses aplikasi.
