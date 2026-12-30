
<?php

require_once __DIR__ . '/CivitasAkademika.php';

class Mahasiswa extends CivitasAkademika
{
    private $nim;
    private $angkatan;

    public function __construct($nama, $email, $nim, $angkatan)
    {
        parent::__construct($nama, $email);

        $this->nim = $nim;
        $this->angkatan = $angkatan;
    }

    public function getNim()
    {
        return $this->nim;
    }

    public function getAngkatan()
    {
        return $this->angkatan;
    }

    public function tampilkanInfo()
    {
        echo "<h3>Data Mahasiswa</h3>";
        parent::tampilkanInfo();
        echo "NIM: " . $this->nim . "<br>";
        echo "Angkatan: " . $this->angkatan . "<br>";
    }

    public function statusMahasiswa()
    {
        return "Mahasiswa aktif";
    }
}
