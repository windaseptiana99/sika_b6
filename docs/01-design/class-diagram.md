
# CLASS DIAGRAM SIKA

## 1. Deskripsi

Class Diagram menggambarkan struktur kelas pada sistem SIKA (Sistem Informasi Akademik), yang menerapkan konsep Object Oriented Programming (OOP).

Sistem memiliki satu kelas induk, yaitu `CivitasAkademika`, dan dua kelas turunan, yaitu `Mahasiswa` dan `Dosen`.

## 2. Class Diagram

```mermaid
classDiagram
    class CivitasAkademika {
        #nama
        #email
        +__construct(nama, email)
        +getNama()
        +getEmail()
        +tampilkanInfo()
    }

    class Mahasiswa {
        -nim
        -angkatan
        +__construct(nama, email, nim, angkatan)
        +getNim()
        +getAngkatan()
        +tampilkanInfo()
        +statusMahasiswa()
    }

    class Dosen {
        -nidn
        +__construct(nama, email, nidn)
        +getNidn()
        +tampilkanInfo()
        +jabatan()
    }

    CivitasAkademika <|-- Mahasiswa
    CivitasAkademika <|-- Dosen
```

## 3. Penjelasan Class

### A. CivitasAkademika
Merupakan kelas induk yang menyimpan atribut umum berupa nama dan email. Kelas ini memiliki constructor, getter, serta method untuk menampilkan informasi.

### B. Mahasiswa
Merupakan kelas turunan dari CivitasAkademika. Kelas ini memiliki atribut tambahan berupa NIM dan angkatan. Mahasiswa juga memiliki method untuk menampilkan informasi dan mengetahui status mahasiswa.

### C. Dosen
Merupakan kelas turunan dari CivitasAkademika. Kelas ini memiliki atribut tambahan berupa NIDN serta method untuk menampilkan informasi dan jabatan.

## 4. Konsep OOP yang Digunakan

1. **Inheritance (Pewarisan):** Mahasiswa dan Dosen mewarisi atribut serta method dari CivitasAkademika.
2. **Encapsulation (Enkapsulasi):** Penggunaan akses public, protected, dan private untuk mengatur akses atribut dan method.
3. **Constructor:** Digunakan untuk menginisialisasi atribut ketika objek dibuat.
4. **Method Overriding:** Kelas Mahasiswa dan Dosen mendefinisikan ulang method tampilkanInfo() dari kelas induk.
5. **Polymorphism:** Method tampilkanInfo() memiliki implementasi berbeda pada kelas turunannya.

## 5. Kesimpulan

Class Diagram menunjukkan penerapan konsep OOP dalam sistem SIKA melalui hubungan pewarisan antara CivitasAkademika, Mahasiswa, dan Dosen.
