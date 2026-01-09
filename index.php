<?php
require_once __DIR__ . '/vendor/autoload.php';

session_start();

// Simple routing
$url = $_GET['url'] ?? 'dashboard';
$urlParts = explode('/', $url);

$controllerName = $urlParts[0];
$action = $urlParts[1] ?? 'index';
$id = $urlParts[2] ?? null;

// Check if user is logged in for protected routes
$protectedRoutes = ['dashboard', 'expenses'];
if (in_array($controllerName, $protectedRoutes) && !isset($_SESSION['user_id'])) {
    header('Location: /login');
    exit;
}

switch($controllerName) {
    case 'login':
        $controller = new App\Controllers\AuthController();
        $controller->login();
        break;
        
    case 'register':
        $controller = new App\Controllers\AuthController();
        $controller->register();
        break;
        
    case 'logout':
        $controller = new App\Controllers\AuthController();
        $controller->logout();
        break;
        
    case 'dashboard':
        $controller = new App\Controllers\DashboardController();
        $controller->index();
        break;
        
    case 'expenses':
        $controller = new App\Controllers\ExpenseController();
        if ($action === 'delete' && $id) {
            $controller->delete($id);
        } else {
            $controller->index();
        }
        break;
        
    default:
        http_response_code(404);
        if (file_exists(__DIR__ . '/views/errors/404.php')) {
            require_once __DIR__ . '/views/errors/404.php';
        } else {
            echo '<h1>404 - Page non trouvée</h1>';
        }
}