
<?php

require_once __DIR__ . '/../Models/AuthModel.php';
require_once __DIR__ . '/../Core/Auth.php';

class AuthController
{
    private $model;

    private $maxAttempts = 5;
    private $lockDuration = 900; // 15 menit

    public function __construct()
    {
        $this->model = new AuthModel();
    }

    public function login()
    {
        Auth::start();

        $error = '';

        // Identitas pembatasan berdasarkan username dan IP
        $username = trim($_POST['username'] ?? '');
        $key = hash(
            'sha256',
            strtolower($username) . '|' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown')
        );

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!Auth::verifyCsrf($_POST['csrf_token'] ?? '')) {
                http_response_code(403);
                exit('Token CSRF tidak valid.');
            }

            $now = time();

            if (!isset($_SESSION['login_attempts'])) {
                $_SESSION['login_attempts'] = [];
            }

            $attempt = $_SESSION['login_attempts'][$key] ?? [
                'count' => 0,
                'locked_until' => 0
            ];

            // Periksa apakah akun sedang dikunci
            if ($attempt['locked_until'] > $now) {

                $remaining = ceil(
                    ($attempt['locked_until'] - $now) / 60
                );

                $error = 'Terlalu banyak percobaan login. Coba lagi dalam '
                    . $remaining . ' menit.';

            } else {

                // Reset jika masa penguncian sudah selesai
                if ($attempt['locked_until'] > 0) {
                    $attempt = [
                        'count' => 0,
                        'locked_until' => 0
                    ];
                }

                $password = $_POST['password'] ?? '';

                $user = $this->model->login($username);

                if (
                    $user &&
                    password_verify($password, $user['password'])
                ) {

                    unset($_SESSION['login_attempts'][$key]);

                    Auth::login($user);

                    header('Location: index.php?action=dashboard');
                    exit;

                } else {

                    $attempt['count']++;

                    if ($attempt['count'] >= $this->maxAttempts) {

                        $attempt['locked_until'] =
                            $now + $this->lockDuration;

                        $error = 'Terlalu banyak percobaan login. '
                            . 'Akses dikunci selama 15 menit.';

                    } else {

                        $sisa = $this->maxAttempts - $attempt['count'];

                        $error = 'Username atau password salah. '
                            . 'Sisa percobaan: ' . $sisa . '.';
                    }

                    $_SESSION['login_attempts'][$key] = $attempt;
                }
            }
        }

        require __DIR__ . '/../Views/auth/login.php';
    }

    public function logout()
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Metode tidak diizinkan.');
        }

        if (!Auth::verifyCsrf($_POST['csrf_token'] ?? '')) {
            http_response_code(403);
            exit('Token CSRF tidak valid.');
        }

        Auth::logout();

        header('Location: index.php?action=login');
        exit;
    }
}
