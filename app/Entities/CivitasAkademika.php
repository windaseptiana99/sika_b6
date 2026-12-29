
<?php

if (!class_exists('CivitasAkademika', false)) {

    class CivitasAkademika
    {
        protected $nama;
        protected $email;

        public function __construct($nama, $email)
        {
            $this->nama = $nama;
            $this->email = $email;
        }

        public function getNama()
        {
            return $this->nama;
        }

        public function getEmail()
        {
            return $this->email;
        }

        public function tampilkanInfo()
        {
            echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
            echo "Email: " . htmlspecialchars($this->email) . "<br>";
        }
    }

}
