
<?php

require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/MahasiswaController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';
require_once __DIR__ . '/../app/Controllers/AcademicDataController.php';
require_once __DIR__ . '/../app/Controllers/ProfileController.php';
require_once __DIR__ . '/../app/Controllers/KRSController.php';

$action = $_GET['action'] ?? 'login';

try {

    switch ($action) {

        case 'login':
            (new AuthController())->login();
            break;

        case 'logout':
            (new AuthController())->logout();
            break;

        case 'dashboard':
            Auth::requireRole(['admin', 'dosen', 'mahasiswa']);
            (new DashboardController())->index();
            break;

        case 'profil':
            Auth::requireRole(['mahasiswa']);
            (new ProfileController())->index();
            break;

        case 'krs':
            Auth::requireRole(['admin', 'dosen', 'mahasiswa']);

            if (Auth::role() === 'mahasiswa') {
                (new KRSController())->index();
            } else {
                (new AcademicDataController())->show(
                    'krs',
                    'Data KRS Mahasiswa'
                );
            }
            break;

        case 'simpan-krs':
            Auth::requireRole(['mahasiswa']);
            (new KRSController())->store();
            break;

        // CRUD MAHASISWA
        case 'index':
            Auth::requireRole(['admin']);
            (new MahasiswaController())->index();
            break;

        case 'create':
            Auth::requireRole(['admin']);
            (new MahasiswaController())->create();
            break;

        case 'store':
            Auth::requireRole(['admin']);
            (new MahasiswaController())->store();
            break;

        case 'edit':
            Auth::requireRole(['admin']);
            (new MahasiswaController())->edit();
            break;

        case 'update':
            Auth::requireRole(['admin']);
            (new MahasiswaController())->update();
            break;

        case 'delete':
            Auth::requireRole(['admin']);
            (new MahasiswaController())->delete();
            break;

        // DATA DOSEN
        case 'dosen':
            Auth::requireRole(['admin', 'dosen']);
            (new AcademicDataController())->show(
                'dosen',
                'Data Dosen'
            );
            break;

        // DATA MATA KULIAH
        case 'matakuliah':
            Auth::requireRole(['admin', 'dosen']);
            (new AcademicDataController())->show(
                'mata_kuliah',
                'Data Mata Kuliah'
            );
            break;

        default:
            http_response_code(404);
            echo '<h1>404</h1>';
            echo '<p>Halaman tidak ditemukan.</p>';
            break;
    }

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo '<h2>Terjadi kesalahan pada sistem SIKA.</h2>';
    echo '<p>Silakan periksa konfigurasi aplikasi.</p>';
}
