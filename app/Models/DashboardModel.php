
<?php

require_once __DIR__ . '/../Core/Database.php';

class DashboardModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getStatistics()
    {
        return [
            'mahasiswa' => $this->countData('mahasiswa'),
            'dosen' => $this->countData('dosen'),
            'mata_kuliah' => $this->countData('mata_kuliah'),
            'krs' => $this->countData('krs')
        ];
    }

    private function countData($table)
    {
        $allowedTables = [
            'mahasiswa',
            'dosen',
            'mata_kuliah',
            'krs'
        ];

        if (!in_array($table, $allowedTables, true)) {
            return 0;
        }

        $query = $this->db->query("SELECT COUNT(*) FROM $table");

        return (int) $query->fetchColumn();
    }
}
