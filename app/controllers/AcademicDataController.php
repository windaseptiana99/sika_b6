
<?php

require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Core/Auth.php';

class AcademicDataController
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function show($table, $title)
    {
        Auth::requireRole(['admin', 'dosen', 'mahasiswa']);

        // Daftar tabel yang boleh diakses
        $allowed = ['dosen', 'mata_kuliah', 'krs'];

        if (!in_array($table, $allowed, true)) {
            http_response_code(404);
            exit('Data tidak ditemukan.');
        }

        $role = Auth::role();

        // Mahasiswa hanya boleh mengakses data KRS miliknya
        if ($role === 'mahasiswa') {

            if ($table !== 'krs') {
                http_response_code(403);
                exit('403 - Akses ditolak.');
            }

            $user = Auth::user();

            if (empty($user['nim'])) {
                http_response_code(403);
                exit('NIM pengguna tidak ditemukan.');
            }

            $query = $this->db->prepare(
                "SELECT * FROM krs WHERE nim = ?"
            );

            $query->execute([$user['nim']]);

            $data = $query->fetchAll(PDO::FETCH_ASSOC);

        } else {

            // Admin dan dosen dapat melihat data akademik
            $query = $this->db->query(
                "SELECT * FROM `$table`"
            );

            $data = $query->fetchAll(PDO::FETCH_ASSOC);
        }

        require __DIR__ . '/../Views/akademik/index.php';
    }
}
