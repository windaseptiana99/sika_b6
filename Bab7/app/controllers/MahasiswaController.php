
<?php

require_once __DIR__ . '/../Models/MahasiswaModel.php';

class MahasiswaController
{
    private $model;

    public function __construct()
    {
        $this->model = new MahasiswaModel();
    }

    public function index()
    {
        $mahasiswa = $this->model->getAll();

        require __DIR__ . '/../Views/mahasiswa/index.php';
    }

    public function create()
    {
        $prodi = $this->model->getAllProdi();

        require __DIR__ . '/../Views/mahasiswa/create.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            exit('Akses tidak diizinkan.');
        }

        $data = [
            'nim'      => trim($_POST['nim'] ?? ''),
            'nama'     => trim($_POST['nama'] ?? ''),
            'email'    => trim($_POST['email'] ?? ''),
            'id_prodi' => trim($_POST['id_prodi'] ?? '')
        ];

        if (
            empty($data['nim']) ||
            empty($data['nama']) ||
            empty($data['email']) ||
            empty($data['id_prodi'])
        ) {
            exit('Semua data wajib diisi.');
        }

        try {
            $this->model->insert($data);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            exit('Gagal menyimpan data: ' . htmlspecialchars($e->getMessage()));
        }
    }

    public function edit()
    {
        $nim = $_GET['nim'] ?? '';

        $data = $this->model->getByNim($nim);

        if (!$data) {
            exit('Data mahasiswa tidak ditemukan.');
        }

        $prodi = $this->model->getAllProdi();

        require __DIR__ . '/../Views/mahasiswa/edit.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            exit('Akses tidak diizinkan.');
        }

        $nim = trim($_POST['nim'] ?? '');

        $data = [
            'nama'     => trim($_POST['nama'] ?? ''),
            'email'    => trim($_POST['email'] ?? ''),
            'id_prodi' => trim($_POST['id_prodi'] ?? '')
        ];

        if (
            empty($nim) ||
            empty($data['nama']) ||
            empty($data['email']) ||
            empty($data['id_prodi'])
        ) {
            exit('Semua data wajib diisi.');
        }

        try {
            $this->model->update($nim, $data);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            exit('Gagal memperbarui data: ' . htmlspecialchars($e->getMessage()));
        }
    }

    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            exit('Akses tidak diizinkan.');
        }

        $nim = trim($_POST['nim'] ?? '');

        if ($nim !== '') {
            $this->model->delete($nim);
        }

        header('Location: index.php');
        exit;
    }
}
