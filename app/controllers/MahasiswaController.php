
<?php

require_once __DIR__ . '/../Models/MahasiswaModel.php';
require_once __DIR__ . '/../Core/Auth.php';

class MahasiswaController
{
    private $model;

    public function __construct()
    {
        $this->model = new MahasiswaModel();
    }

    // Menampilkan seluruh mahasiswa
    public function index()
    {
        Auth::requireRole(['admin']);

        $mahasiswa = $this->model->getAll();

        require __DIR__ . '/../Views/mahasiswa/index.php';
    }

    // Form tambah mahasiswa
    public function create()
    {
        Auth::requireRole(['admin']);

        $prodi = $this->model->getAllProdi();

        require __DIR__ . '/../Views/mahasiswa/create.php';
    }

    // Menyimpan mahasiswa baru
    public function store()
    {
        Auth::requireRole(['admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        if (!Auth::verifyCsrf($_POST['csrf_token'] ?? '')) {
            http_response_code(403);
            exit('Token CSRF tidak valid.');
        }

        $data = [
            'nim'      => trim($_POST['nim'] ?? ''),
            'nama'     => trim($_POST['nama'] ?? ''),
            'email'    => trim($_POST['email'] ?? ''),
            'id_prodi' => trim($_POST['id_prodi'] ?? '')
        ];

        if (
            $data['nim'] === '' ||
            $data['nama'] === '' ||
            $data['email'] === '' ||
            $data['id_prodi'] === ''
        ) {
            exit('Semua data wajib diisi.');
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            exit('Format email tidak valid.');
        }

        if (!ctype_digit($data['id_prodi']) || (int)$data['id_prodi'] < 1) {
            exit('Program studi tidak valid.');
        }

        try {
            $this->model->insert($data);

            header('Location: index.php?action=index');
            exit;

        } catch (Throwable $e) {
            error_log($e->getMessage());
            http_response_code(400);
            exit('Gagal menyimpan data mahasiswa. Periksa kembali data yang dimasukkan.');
        }
    }

    // Form edit mahasiswa
    public function edit()
    {
        Auth::requireRole(['admin']);

        $nim = trim($_GET['nim'] ?? '');

        if ($nim === '') {
            http_response_code(400);
            exit('NIM tidak valid.');
        }

        $data = $this->model->getByNim($nim);

        if (!$data) {
            http_response_code(404);
            exit('Data mahasiswa tidak ditemukan.');
        }

        $prodi = $this->model->getAllProdi();

        require __DIR__ . '/../Views/mahasiswa/edit.php';
    }

    // Memperbarui data mahasiswa
    public function update()
    {
        Auth::requireRole(['admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        if (!Auth::verifyCsrf($_POST['csrf_token'] ?? '')) {
            http_response_code(403);
            exit('Token CSRF tidak valid.');
        }

        $nim = trim($_POST['nim'] ?? '');

        $data = [
            'nama'     => trim($_POST['nama'] ?? ''),
            'email'    => trim($_POST['email'] ?? ''),
            'id_prodi' => trim($_POST['id_prodi'] ?? '')
        ];

        if (
            $nim === '' ||
            $data['nama'] === '' ||
            $data['email'] === '' ||
            $data['id_prodi'] === ''
        ) {
            exit('Semua data wajib diisi.');
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            exit('Format email tidak valid.');
        }

        if (!ctype_digit($data['id_prodi']) || (int)$data['id_prodi'] < 1) {
            exit('Program studi tidak valid.');
        }

        try {
            $this->model->update($nim, $data);

            header('Location: index.php?action=index');
            exit;

        } catch (Throwable $e) {
            error_log($e->getMessage());
            http_response_code(400);
            exit('Gagal memperbarui data mahasiswa.');
        }
    }

    // Menghapus mahasiswa
    public function delete()
    {
        Auth::requireRole(['admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        if (!Auth::verifyCsrf($_POST['csrf_token'] ?? '')) {
            http_response_code(403);
            exit('Token CSRF tidak valid.');
        }

        $nim = trim($_POST['nim'] ?? '');

        if ($nim === '') {
            http_response_code(400);
            exit('NIM tidak valid.');
        }

        try {
            $this->model->delete($nim);

            header('Location: index.php?action=index');
            exit;

        } catch (Throwable $e) {
            error_log($e->getMessage());
            http_response_code(400);
            exit('Gagal menghapus data mahasiswa.');
        }
    }
}
