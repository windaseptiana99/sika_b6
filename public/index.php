
<?php

require_once __DIR__ . '/../app/Controllers/MahasiswaController.php';

$controller = new MahasiswaController();

$action = $_GET['action'] ?? 'index';

$routes = [
    'index'  => 'index',
    'create' => 'create',
    'store'  => 'store',
    'edit'   => 'edit',
    'update' => 'update',
    'delete' => 'delete'
];

if (array_key_exists($action, $routes)) {
    $method = $routes[$action];
    $controller->$method();
} else {
    http_response_code(404);
    echo "Halaman tidak ditemukan.";
}
