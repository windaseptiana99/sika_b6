
<?php

require_once __DIR__ . '/CivitasAkademika.php';

class Dosen extends CivitasAkademika
{
    private $nidn;

    public function __construct($nama, $email, $nidn)
    {
        parent::__construct($nama, $email);

        $this->nidn = $nidn;
    }

    public function getNidn()
    {
        return $this->nidn;
    }

    public function tampilkanInfo()
    {
        echo "<h3>Data Dosen</h3>";
        parent::tampilkanInfo();
        echo "NIDN: " . $this->nidn . "<br>";
    }

    public function jabatan()
    {
        return "Tenaga Pendidik";
    }
}
