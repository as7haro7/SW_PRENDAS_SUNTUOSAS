<?php
/**
 * Punto de Entrada Principal (SIN .htaccess)
 * SW Prendas Suntuosas
 * 
 * Uso: index.php?page=dashboard&action=index&id=1
 */

// Configuración de errores (desarrollo)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cargar helpers
require_once __DIR__ . '/../helpers/Session.php';

// Iniciar sesión
Session::start();

// Definir la URL base del proyecto
define('BASE_URL', '/sw_prendas_suntuosas/public/index.php');

// Obtener parámetros de la URL
$page = $_GET['page'] ?? 'login';
$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

// Enrutamiento simple
switch ($page) {
    case 'login':
        require_once __DIR__ . '/../controllers/AuthController.php';
        $controller = new AuthController();
        
        if ($action === 'process' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->processLogin();
        } else {
            $controller->showLogin();
        }
        break;
    
    case 'logout':
        require_once __DIR__ . '/../controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;
    
    case 'dashboard':
        require_once __DIR__ . '/../controllers/AuthController.php';
        AuthController::requireLogin();
        require_once __DIR__ . '/../controllers/DashboardController.php';
        $controller = new DashboardController();
        $controller->index();
        break;
    
    // Módulo Usuarios (Solo Admin)
    case 'usuarios':
        require_once __DIR__ . '/../controllers/AuthController.php';
        AuthController::requireAdmin();
        require_once __DIR__ . '/../controllers/UsuarioController.php';
        $controller = new UsuarioController();
        
        switch ($action) {
            case 'index':
                $controller->index();
                break;
            case 'crear':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->store();
                } else {
                    $controller->create();
                }
                break;
            case 'editar':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->update($id);
                } else {
                    $controller->edit($id);
                }
                break;
            case 'eliminar':
                $controller->delete($id);
                break;
            default:
                $controller->index();
        }
        break;
    
    // Módulo Clientes
    case 'clientes':
        require_once __DIR__ . '/../controllers/AuthController.php';
        AuthController::requireLogin();
        require_once __DIR__ . '/../controllers/ClienteController.php';
        $controller = new ClienteController();
        
        switch ($action) {
            case 'index':
                $controller->index();
                break;
            case 'crear':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->store();
                } else {
                    $controller->create();
                }
                break;
            case 'editar':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->update($id);
                } else {
                    $controller->edit($id);
                }
                break;
            case 'eliminar':
                $controller->delete($id);
                break;
            default:
                $controller->index();
        }
        break;
    
    // Módulo Prendas
    case 'prendas':
        require_once __DIR__ . '/../controllers/AuthController.php';
        AuthController::requireLogin();
        require_once __DIR__ . '/../controllers/PrendaController.php';
        $controller = new PrendaController();
        
        switch ($action) {
            case 'index':
                $controller->index();
                break;
            case 'crear':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->store();
                } else {
                    $controller->create();
                }
                break;
            case 'editar':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->update($id);
                } else {
                    $controller->edit($id);
                }
                break;
            case 'eliminar':
                $controller->delete($id);
                break;
            default:
                $controller->index();
        }
        break;
    
    // Módulo Ventas
    case 'ventas':
        require_once __DIR__ . '/../controllers/AuthController.php';
        AuthController::requireLogin();
        require_once __DIR__ . '/../controllers/VentaController.php';
        $controller = new VentaController();
        
        switch ($action) {
            case 'index':
                $controller->index();
                break;

            case 'crear':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->store();
                } else {
                    $controller->create();
                }
                break;

            case 'guardar': // opcional, si algún formulario usa action=guardar
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->store();
                } else {
                    header('Location: index.php?page=ventas&action=crear');
                }
                break;

            case 'ver':
                $controller->ver($id);
                break;

            case 'anular':
                $controller->anular($id);
                break;

            default:
                $controller->index();
                break;
        }
        break;
    
    // Módulo Compras (Solo Admin)
    case 'compras':
        require_once __DIR__ . '/../controllers/AuthController.php';
        AuthController::requireAdmin();
        require_once __DIR__ . '/../controllers/CompraController.php';
        $controller = new CompraController();
        
        switch ($action) {
            case 'index':
                $controller->index();
                break;
            case 'crear':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->store();
                } else {
                    $controller->create();
                }
                break;
            case 'ver':
                $controller->show($id);
                break;
            default:
                $controller->index();
        }
        break;
    
    // Módulo Proveedores (Solo Admin)
    case 'proveedores':
        require_once __DIR__ . '/../controllers/AuthController.php';
        AuthController::requireAdmin();
        require_once __DIR__ . '/../controllers/ProveedorController.php';
        $controller = new ProveedorController();
        
        switch ($action) {
            case 'index':
                $controller->index();
                break;
            case 'crear':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->store();
                } else {
                    $controller->create();
                }
                break;
            case 'editar':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->update($id);
                } else {
                    $controller->edit($id);
                }
                break;
            case 'eliminar':
                $controller->delete($id);
                break;
            default:
                $controller->index();
        }
        break;
    
    // Ruta 404
    default:
        http_response_code(404);
        echo "<h1>404 - Página no encontrada</h1>";
        echo "<p>La página que buscas no existe.</p>";
        echo '<a href="index.php?page=dashboard">Volver al Dashboard</a>';
        break;
}
?>