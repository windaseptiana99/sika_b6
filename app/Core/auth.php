
<?php

class Auth
{
    public static function start()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'secure' => !empty($_SERVER['HTTPS']),
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            session_start();
        }
    }

    public static function login($user)
    {
        self::start();

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'nama' => $user['nama'],
            'username' => $user['username'],
            'role' => $user['role'],
            'nim' => $user['nim'] ?? null
        ];
    }

    public static function check()
    {
        self::start();

        return isset($_SESSION['user']);
    }

    public static function user()
    {
        self::start();

        return $_SESSION['user'] ?? null;
    }

    public static function role()
    {
        $user = self::user();

        return $user['role'] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            header('Location: index.php?action=login');
            exit;
        }
    }

    public static function requireRole($roles)
    {
        self::requireLogin();

        if (!in_array(self::role(), (array) $roles, true)) {
            http_response_code(403);
            exit('403 - Akses ditolak.');
        }
    }

    public static function logout()
    {
        self::start();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax'
            ]);
        }

        session_destroy();
    }

    public static function csrfToken()
    {
        self::start();

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrf($token)
    {
        self::start();

        return isset($_SESSION['csrf_token'])
            && is_string($token)
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}
