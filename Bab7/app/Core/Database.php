
<?php

class Database
{
    public static function getConnection()
    {
        require_once __DIR__ . '/../../config/database.php';

        if (!isset($pdo) || !($pdo instanceof PDO)) {
            throw new Exception("Koneksi database tidak tersedia.");
        }

        return $pdo;
    }
}
