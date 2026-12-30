
<?php

require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Models/DashboardModel.php';

class DashboardController
{
    public function index()
    {
        Auth::requireLogin();

        // Dashboard khusus mahasiswa
        if (Auth::role() === 'mahasiswa') {
            require __DIR__ . '/../Views/dashboard/mahasiswa.php';
            return;
        }

        // Ambil statistik akademik
        $model = new DashboardModel();
        $statistics = $model->getStatistics();

        // Tampilkan dashboard admin
        require __DIR__ . '/../Views/dashboard/index.php';
    }
}
