
<?php

require_once __DIR__ . '/../Core/Database.php';

class AuthModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function login($username)
    {
        $sql = "SELECT * FROM users WHERE username = ? LIMIT 1";

        $query = $this->db->prepare($sql);
        $query->execute([$username]);

        return $query->fetch(PDO::FETCH_ASSOC);
    }
}
