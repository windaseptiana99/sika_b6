
<?php

require_once __DIR__ . '/../Core/Database.php';

class MahasiswaModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll()
    {
        $sql = "SELECT mahasiswa.*, prodi.nama_prodi
                FROM mahasiswa
                LEFT JOIN prodi
                ON mahasiswa.id_prodi = prodi.id_prodi";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllProdi()
    {
        $sql = "SELECT * FROM prodi";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByNim($nim)
    {
        $sql = "SELECT * FROM mahasiswa WHERE nim = ?";
        $query = $this->db->prepare($sql);
        $query->execute([$nim]);

        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public function insert($data)
    {
        $sql = "INSERT INTO mahasiswa
                (nim, nama, email, id_prodi)
                VALUES (?, ?, ?, ?)";

        $query = $this->db->prepare($sql);

        return $query->execute([
            $data['nim'],
            $data['nama'],
            $data['email'],
            $data['id_prodi']
        ]);
    }

    public function update($nim, $data)
    {
        $sql = "UPDATE mahasiswa
                SET nama = ?, email = ?, id_prodi = ?
                WHERE nim = ?";

        $query = $this->db->prepare($sql);

        return $query->execute([
            $data['nama'],
            $data['email'],
            $data['id_prodi'],
            $nim
        ]);
    }

    public function delete($nim)
    {
        $sql = "DELETE FROM mahasiswa WHERE nim = ?";
        $query = $this->db->prepare($sql);

        return $query->execute([$nim]);
    }
}
