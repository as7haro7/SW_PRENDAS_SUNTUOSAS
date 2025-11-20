<?php

require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../helpers/Session.php';

class AuthController {
    
    private $usuarioModel;
    private $baseUrl;
    
    public function __construct() {
        $this->usuarioModel = new Usuario();
        $this->baseUrl = defined('BASE_URL') ? BASE_URL : 'index.php';
    }
    
   
    public function showLogin() {
        // Si ya está logueado, redirigir al dashboard
        if (Session::isLoggedIn()) {
            header('Location: ' . $this->baseUrl . '?page=dashboard');
            exit;
        }
        
        require_once __DIR__ . '/../views/auth/login.php';
    }
    
    /**
     * Procesar login
     */
    public function processLogin() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $this->baseUrl . '?page=login');
            exit;
        }
        
        $usuario = trim($_POST['usuario'] ?? '');
        $contrasena = $_POST['contrasena'] ?? '';
        
        // Validaciones
        if (empty($usuario) || empty($contrasena)) {
            Session::setFlash('error', 'Por favor, complete todos los campos.');
            header('Location: ' . $this->baseUrl . '?page=login');
            exit;
        }
        
        // Intentar login
        $user = $this->usuarioModel->login($usuario, $contrasena);
        
        if ($user) {
            // Login exitoso - crear sesión
            Session::set('usuario_id', $user['id']);
            Session::set('usuario_nombre', $user['nombre']);
            Session::set('usuario_usuario', $user['usuario']);
            Session::set('usuario_rol', $user['rol']);


            Session::setFlash('success', '¡Bienvenido, ' . $user['nombre'] . '!');
            header('Location: ' . $this->baseUrl . '?page=dashboard');
            exit;
        } else {
            // Login fallido
            Session::setFlash('error', 'Usuario o contraseña incorrectos.');
            header('Location: ' . $this->baseUrl . '?page=login');
            exit;
        }
    }
    
    /**
     * Cerrar sesión
     */
    public function logout() {
        Session::destroy();
        Session::setFlash('success', 'Sesión cerrada exitosamente.');
        header('Location: ' . (defined('BASE_URL') ? BASE_URL : 'index.php') . '?page=login');
        exit;
    }
    
    /**
     * verificar autenticación
     */
    public static function requireLogin() {
        if (!Session::isLoggedIn()) {
            Session::setFlash('error', 'Debe iniciar sesión para acceder.');
            $baseUrl = defined('BASE_URL') ? BASE_URL : 'index.php';
            header('Location: ' . $baseUrl . '?page=login');
            exit;
        }
    }
    
    /**
     * verificar rol de administrador
     */
    public static function requireAdmin() {
        self::requireLogin();
        
        if (!Session::isAdmin()) {
            Session::setFlash('error', 'No tiene permisos para acceder a esta sección.');
            $baseUrl = defined('BASE_URL') ? BASE_URL : 'index.php';
            header('Location: ' . $baseUrl . '?page=dashboard');
            exit;
        }
    }
    
    /**
     * Verificar si el usuario actual puede acceder
     */
    public static function checkAccess($requiredRole = null) {
        self::requireLogin();
        
        if ($requiredRole === 'administrador' && !Session::isAdmin()) {
            return false;
        }
        
        return true;
    }
}
?>