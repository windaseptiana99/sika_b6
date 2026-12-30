
# CONFIGURATION NOTE SIKA

## 1. Pendahuluan

Configuration Note merupakan dokumentasi mengenai pengaturan konfigurasi yang digunakan dalam aplikasi SIKA.

Konfigurasi diperlukan agar aplikasi dapat terhubung dengan database dan menjalankan proses pengolahan data.

## 2. Lokasi File Konfigurasi

File konfigurasi database berada pada:

`config/database.php`

File tersebut terletak di luar folder `public` sehingga tidak menjadi bagian dari direktori publik aplikasi.

## 3. Koneksi Database

Aplikasi SIKA menggunakan:
- Database Management System: MariaDB
- Nama database: sika_db
- Bahasa pemrograman: PHP
- Database connection: PDO

Koneksi database digunakan untuk menjalankan proses pengambilan, penambahan, perubahan, dan penghapusan data mahasiswa.

## 4. Penggunaan PDO

PDO digunakan sebagai penghubung antara aplikasi PHP dengan database MariaDB.

Melalui PDO, aplikasi dapat menjalankan query database menggunakan prepared statement.

## 5. Keamanan Konfigurasi

Beberapa hal yang perlu diperhatikan:

1. File konfigurasi database tidak ditempatkan di dalam folder public.
2. Informasi koneksi database tidak boleh dibagikan secara sembarangan.
3. File konfigurasi tidak boleh diunggah ke repositori publik apabila berisi informasi rahasia.
4. Pengaturan username dan password database harus disesuaikan dengan lingkungan server.

## 6. Kesimpulan

Konfigurasi database merupakan bagian penting dalam aplikasi SIKA. Penggunaan PDO dan pemisahan file konfigurasi membantu menjaga pengelolaan koneksi database agar lebih terstruktur.
