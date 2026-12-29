
# ARCHITECTURE DECISION RECORD (ADR)

## 1. Judul

Keputusan Penggunaan Arsitektur MVC Manual pada Sistem SIKA.

## 2. Status

Diterapkan.

## 3. Konteks

Sistem Informasi Akademik (SIKA) merupakan aplikasi berbasis web yang digunakan untuk mengelola data mahasiswa.

Agar kode program lebih terstruktur dan mudah dikembangkan, diperlukan pemisahan antara pengolahan data, pengaturan proses aplikasi, dan tampilan antarmuka.

## 4. Keputusan

Pengembangan aplikasi SIKA menggunakan pola arsitektur Model-View-Controller (MVC) secara manual tanpa menggunakan framework PHP.

Struktur MVC diterapkan melalui tiga komponen utama:

1. Model: mengelola data dan komunikasi dengan database.
2. View: menampilkan halaman aplikasi kepada pengguna.
3. Controller: mengatur alur proses dan menghubungkan Model dengan View.

Router dibuat pada file `public/index.php` untuk mengarahkan permintaan berdasarkan parameter action.

## 5. Alasan Pemilihan

Beberapa alasan penggunaan MVC manual adalah:

- Memahami konsep dasar arsitektur MVC.
- Memahami pemisahan tanggung jawab setiap komponen.
- Mengembangkan kemampuan pemrograman PHP OOP.
- Tidak bergantung pada framework tertentu.
- Memudahkan pemeliharaan dan pengembangan kode.

## 6. Konsekuensi

### Keuntungan
- Struktur program lebih terorganisasi.
- Kode lebih mudah dipahami.
- Proses pengembangan dapat dilakukan secara bertahap.
- Konsep MVC dapat dipelajari secara langsung.

### Kekurangan
- Pengembang harus membuat mekanisme routing sendiri.
- Beberapa fitur keamanan harus diterapkan secara manual.
- Pengelolaan kode membutuhkan kedisiplinan agar tetap konsisten.

## 7. Kesimpulan

Penggunaan MVC manual dipilih karena sesuai dengan tujuan praktikum, yaitu memahami penerapan konsep OOP dan arsitektur MVC dalam pengembangan aplikasi berbasis PHP.
