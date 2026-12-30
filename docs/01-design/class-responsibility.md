
# CLASS RESPONSIBILITY MATRIX SIKA

## 1. Pengertian

Class Responsibility Matrix (CRM) merupakan dokumentasi yang menjelaskan tanggung jawab masing-masing kelas dalam sistem SIKA (Sistem Informasi Akademik).

Dokumen ini digunakan untuk mengetahui fungsi dan peran setiap kelas agar sistem memiliki struktur yang terorganisasi.

## 2. Tabel Tanggung Jawab Kelas

| No | Class | Tanggung Jawab |
|---|---|---|
| 1 | CivitasAkademika | Menyimpan data umum berupa nama dan email serta menampilkan informasi. |
| 2 | Mahasiswa | Mengelola informasi khusus mahasiswa seperti NIM dan angkatan. |
| 3 | Dosen | Mengelola informasi khusus dosen seperti NIDN. |
| 4 | Database | Menyediakan koneksi ke database menggunakan PDO. |
| 5 | MahasiswaModel | Mengelola proses pengambilan, penambahan, perubahan, dan penghapusan data mahasiswa. |
| 6 | MahasiswaController | Mengatur alur permintaan pengguna dan menghubungkan Model dengan View. |
| 7 | View | Menampilkan halaman dan formulir kepada pengguna. |
| 8 | Router | Mengarahkan permintaan pengguna ke method Controller yang sesuai. |

## 3. Penjelasan Tanggung Jawab

### A. CivitasAkademika
Menjadi kelas induk yang menyimpan atribut nama dan email. Kelas ini juga menyediakan method untuk mengambil dan menampilkan informasi.

### B. Mahasiswa
Mewarisi kelas CivitasAkademika dan menambahkan atribut NIM serta angkatan. Kelas ini bertanggung jawab terhadap informasi khusus mahasiswa.

### C. Dosen
Mewarisi kelas CivitasAkademika dan menambahkan atribut NIDN. Kelas ini bertanggung jawab terhadap informasi khusus dosen.

### D. Database
Bertanggung jawab menyediakan koneksi database menggunakan PDO agar aplikasi dapat berkomunikasi dengan database MariaDB.

### E. MahasiswaModel
Bertanggung jawab menjalankan operasi database mahasiswa, meliputi:
- Mengambil seluruh data mahasiswa.
- Mengambil data program studi.
- Mencari mahasiswa berdasarkan NIM.
- Menambahkan data mahasiswa.
- Mengubah data mahasiswa.
- Menghapus data mahasiswa.

### F. MahasiswaController
Bertanggung jawab mengatur proses aplikasi, menerima permintaan pengguna, memanggil Model, dan menentukan View yang ditampilkan.

### G. View
Bertanggung jawab menampilkan informasi dan antarmuka aplikasi kepada pengguna, seperti halaman daftar mahasiswa, tambah mahasiswa, dan edit mahasiswa.

### H. Router
Bertanggung jawab menentukan method Controller berdasarkan parameter action yang diterima melalui URL.

## 4. Kesimpulan

Setiap kelas memiliki tanggung jawab masing-masing. Pembagian tanggung jawab ini membantu sistem SIKA menjadi lebih terstruktur, mudah dipahami, dan lebih mudah dikembangkan.
