
# REGRESSION TEST SIKA

## 1. Tujuan Pengujian

Regression Test dilakukan untuk memastikan fitur-fitur aplikasi SIKA tetap berjalan setelah dilakukan perubahan atau pengembangan kode program.

Pengujian mencakup fitur pengelolaan data mahasiswa dan penerapan konsep Object Oriented Programming (OOP).

## 2. Pengujian Fitur CRUD

| No | Kode | Fitur yang Diuji | Hasil yang Diharapkan | Status |
|---|---|---|---|---|
| 1 | CRUD-01 | Menampilkan data mahasiswa | Data mahasiswa tampil pada halaman utama | Berhasil |
| 2 | CRUD-02 | Menambahkan mahasiswa | Data baru tersimpan ke database | Berhasil |
| 3 | CRUD-03 | Mengubah data mahasiswa | Perubahan data tersimpan | Berhasil |
| 4 | CRUD-04 | Menghapus mahasiswa | Data terhapus dari database | Berhasil |

## 3. Pengujian Konsep OOP

| No | Kode | Pengujian | Tujuan |
|---|---|---|---|
| 1 | OOP-01 | Class CivitasAkademika | Memastikan kelas induk tersedia |
| 2 | OOP-02 | Class Mahasiswa | Memastikan kelas Mahasiswa tersedia |
| 3 | OOP-03 | Class Dosen | Memastikan kelas Dosen tersedia |
| 4 | OOP-04 | Inheritance | Memastikan kelas turunan mewarisi kelas induk |
| 5 | OOP-05 | Encapsulation | Memastikan akses atribut sesuai ketentuan |
| 6 | OOP-06 | Method Overriding | Memastikan method dapat didefinisikan ulang |

## 4. Hasil Pengujian

Pengujian fitur CRUD telah dilakukan melalui aplikasi SIKA pada lingkungan lokal menggunakan XAMPP.

Pengujian OOP dilakukan melalui halaman `public/pengujian_oop.php`.

Hasil pengujian dicatat berdasarkan fitur yang telah dijalankan.

## 5. Kesimpulan

Berdasarkan pengujian yang dilakukan, fitur utama pengelolaan data mahasiswa dapat berjalan pada lingkungan lokal. Pengujian OOP juga dilakukan untuk memeriksa penerapan konsep pewarisan, enkapsulasi, dan method overriding.
