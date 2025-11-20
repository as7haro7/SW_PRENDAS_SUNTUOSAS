<?php
/**
 * Controlador Usuario
 */

require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../helpers/Session.php';

class UsuarioController {
    
    private $model;

    public function __construct() {
        $this->model = new Usuario();
    }

    /**
     * R: Read (Listar todos los usuarios)
     */
    public function index() {
        // Obtenemos todos los usuarios del modelo
        $usuarios = $this->model->all(); // Asumimos que Model.php tiene el método all()
        
        // Cargar la vista del listado
        require_once __DIR__ . '/../views/usuarios/index.php';
    }

    /**
     * C: Create (Mostrar formulario de creación)
     */
    public function create() {
        // Solo muestra el formulario
        require_once __DIR__ . '/../views/usuarios/crear.php';
    }

    /**
     * C: Create (Procesar formulario de creación)
     */
    public function store() {
        // Validar datos del POST
        $nombre = $_POST['nombre'] ?? null;
        $usuario = $_POST['usuario'] ?? null;
        $contrasena = $_POST['contrasena'] ?? null;
        $rol = $_POST['rol'] ?? 'vendedor';

        // Validación simple
        if (empty($nombre) || empty($usuario) || empty($contrasena) || empty($rol)) {
            Session::setFlash('error', 'Todos los campos son obligatorios.');
            header('Location: index.php?page=usuarios&action=crear');
            exit;
        }

        // Verificar si el usuario ya existe
        if ($this->model->existeUsuario($usuario)) {
            Session::setFlash('error', 'El nombre de usuario ya está en uso.');
            header('Location: index.php?page=usuarios&action=crear');
            exit;
        }
        
        // Crear usuario 
        $this->model->createUser($nombre, $usuario, $contrasena, $rol);
        
        Session::setFlash('success', 'Usuario creado exitosamente.');
        header('Location: index.php?page=usuarios');
    }

    /**
     * U: Update (Mostrar formulario de edición)
     */
    public function edit($id) {
        if ($id === null) {
            http_response_code(404);
            echo "Error: ID de usuario no proporcionado.";
            return;
        }
        
        // Buscar usuario
        $usuario = $this->model->find($id); // Asumimos que Model.php tiene el método find()

        if (!$usuario) {
            http_response_code(404);
            echo "Error: Usuario no encontrado.";
            return;
        }
        
        // Cargar la vista de edición
        require_once __DIR__ . '/../views/usuarios/editar.php';
    }

    /**
     * U: Update (Procesar formulario de edición)
     */
    public function update($id) {
        if ($id === null) {
            http_response_code(400);
            echo "Error: ID de usuario no proporcionado.";
            return;
        }

        // Validar datos del POST
        $nombre = $_POST['nombre'] ?? null;
        $usuario = $_POST['usuario'] ?? null;
        $rol = $_POST['rol'] ?? 'vendedor';
        $nuevaContrasena = $_POST['contrasena'] ?? null; // Es opcional

        if (empty($nombre) || empty($usuario) || empty($rol)) {
            Session::setFlash('error', 'Los campos Nombre, Usuario y Rol son obligatorios.');
            header('Location: index.php?page=usuarios&action=editar&id=' . $id);
            exit;
        }

        // Verificar si el usuario ya existe (excluyendo el ID actual)
        if ($this->model->existeUsuario($usuario, $id)) {
            Session::setFlash('error', 'El nombre de usuario ya está en uso.');
            header('Location: index.php?page=usuarios&action=editar&id=' . $id);
            exit;
        }

        // Actualizar usuario
        $this->model->updateUser($id, $nombre, $usuario, $rol, $nuevaContrasena);
        
        Session::setFlash('success', 'Usuario actualizado exitosamente.');
        header('Location: index.php?page=usuarios');
    }

    /**
     * D: Delete (Eliminar un usuario)
     */
    public function delete($id) {
        if ($id === null) {
            http_response_code(400);
            echo "Error: ID de usuario no proporcionado.";
            return;
        }

        // Evitar que el admin principal (ID 1) se elimine a sí mismo
        if ($id == 1) {
            Session::setFlash('error', 'No se puede eliminar al administrador principal.');
            header('Location: index.php?page=usuarios');
            exit;
        }

        // Evitar que un usuario se elimine a sí mismo (si no es el ID 1)
        if ($id == Session::getUserId()) {
             Session::setFlash('error', 'No puedes eliminar tu propia cuenta.');
            header('Location: index.php?page=usuarios');
            exit;
        }
        
        $this->model->delete($id); // Asumimos que Model.php tiene el método delete()
        
        Session::setFlash('success', 'Usuario eliminado exitosamente.');
        header('Location: index.php?page=usuarios');
    }
}
?>