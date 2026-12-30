
# SECURITY REVIEW SIKA

## 1. Tujuan
Dokumen ini menjelaskan pemeriksaan keamanan pada Sistem Informasi Akademik (SIKA).

## 2. Pemeriksaan Keamanan

| No | Aspek Keamanan | Implementasi | Status |
|---|---|---|---|
| 1 | Password | password_verify | Perlu diuji |
| 2 | SQL Injection | PDO Prepared Statements | Perlu diuji |
| 3 | XSS | htmlspecialchars | Perlu diuji |
| 4 | CSRF | Token CSRF | Perlu diuji |
| 5 | Authentication | Login dan logout | Perlu diuji |
| 6 | Authorization | Role Admin, Dosen, Mahasiswa | Perlu diuji |
| 7 | Session | Session regeneration saat login | Perlu diuji |
| 8 | Login Throttling | Pembatasan percobaan login berbasis session | Perlu diuji |

## 3. Risiko yang Ditemukan

1. Pembatasan login berbasis session masih memiliki keterbatasan karena dapat dilewati menggunakan session baru.
2. Pengujian keamanan perlu dilakukan pada setiap fungsi yang mengubah data.
3. Kredensial database harus dijaga dan tidak disimpan dalam repository publik.

## 4. Rekomendasi

- Gunakan password yang kuat.
- Batasi hak akses pengguna sesuai role.
- Gunakan prepared statements.
- Validasi semua input dari pengguna.
- Lindungi setiap proses perubahan data dengan CSRF.
- Jangan mengunggah informasi rahasia ke GitHub.

## 5. Kesimpulan

SIKA telah menerapkan beberapa mekanisme keamanan dasar. Pengujian lanjutan diperlukan untuk memastikan seluruh mekanisme berjalan sesuai kebutuhan.
