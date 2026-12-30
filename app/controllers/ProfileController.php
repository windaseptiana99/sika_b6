
<?php

require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Core/Database.php';

class ProfileController
{
    public function index()
    {
        Auth::requireRole(['mahasiswa']);

        $user = Auth::user();
        $db = Database::getConnection();

        $query = $db->prepare(
            "SELECT * FROM mahasiswa WHERE nim = ? LIMIT 1"
        );

        $query->execute([$user['nim']]);
        $mahasiswa = $query->fetch(PDO::FETCH_ASSOC);

        if (!$mahasiswa) {
            http_response_code(404);
            exit('Data mahasiswa tidak ditemukan.');
        }

        require __DIR__ . '/../Views/dashboard/profil.php';
    }
}
