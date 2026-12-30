
<?php

require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Core/Database.php';

class KRSController
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function index()
    {
        Auth::requireRole(['mahasiswa']);

        $user = Auth::user();

        // Ambil daftar mata kuliah
        $query = $this->db->query(
            "SELECT kode_mk, nama_mk, sks
             FROM mata_kuliah
             ORDER BY kode_mk"
        );

        $matakuliah = $query->fetchAll(PDO::FETCH_ASSOC);

        // Ambil KRS milik mahasiswa yang login
        $query = $this->db->prepare(
            "SELECT k.*, m.nama_mk, m.sks
             FROM krs k
             LEFT JOIN mata_kuliah m
             ON k.kode_mk = m.kode_mk
             WHERE k.nim = ?
             ORDER BY k.id_krs DESC"
        );

        $query->execute([$user['nim']]);
        $krsSaya = $query->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../Views/akademik/krs-mahasiswa.php';
    }

    public function store()
    {
        Auth::requireRole(['mahasiswa']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        if (!Auth::verifyCsrf($_POST['csrf_token'] ?? '')) {
            http_response_code(403);
            exit('Token CSRF tidak valid.');
        }

        $user = Auth::user();
        $pilihan = $_POST['kode_mk'] ?? [];

        if (!is_array($pilihan) || empty($pilihan)) {
            exit('Pilih minimal satu mata kuliah.');
        }

        $pilihan = array_unique($pilihan);

        try {
            $this->db->beginTransaction();

            foreach ($pilihan as $kode) {

                $cek = $this->db->prepare(
                    "SELECT kode_mk FROM mata_kuliah
                     WHERE kode_mk = ?"
                );

                $cek->execute([$kode]);

                if (!$cek->fetch()) {
                    throw new Exception('Mata kuliah tidak ditemukan.');
                }

                // Cegah pengambilan mata kuliah yang sama
                $cekKrs = $this->db->prepare(
                    "SELECT id_krs FROM krs
                     WHERE nim = ?
                     AND kode_mk = ?
                     AND tahun_akademik = ?
                     AND semester_ambil = ?
                ");

                $cekKrs->execute([
                    $user['nim'],
                    $kode,
                    '2026/2027',
                    'Ganjil'
                ]);

                if ($cekKrs->fetch()) {
                    continue;
                }

                $insert = $this->db->prepare(
                    "INSERT INTO krs
                    (nim, kode_mk, tahun_akademik, semester_ambil)
                    VALUES (?, ?, ?, ?)"
                );

                $insert->execute([
                    $user['nim'],
                    $kode,
                    '2026/2027',
                    'Ganjil'
                ]);
            }

            $this->db->commit();

            header('Location: index.php?action=krs');
            exit;

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            http_response_code(400);
            exit('Gagal menyimpan KRS. ' .
                htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
        }
    }
}
