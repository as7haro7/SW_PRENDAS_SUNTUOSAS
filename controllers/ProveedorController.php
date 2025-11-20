<?php
/**
 * Controlador Proveedores
 * SW Prendas Suntuosas
 */

require_once __DIR__ . '/../models/Proveedor.php';

class ProveedorController {
    
    private $model;

    public function __construct() {
        $this->model = new Proveedor();
    }

    /**
     * R: Leer (Listar todos)
     */
    public function index() {
        $proveedores = $this->model->getAll();
        
        // Incluir la vista del listado
        $title = "Proveedores";
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/proveedores/index.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * C: Crear (Mostrar formulario)
     */
    public function create() {
        $title = "Crear Proveedor";
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/proveedores/create.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * C: Crear (Procesar formulario)
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validación simple
            if (empty($_POST['nombre'])) {
                Session::set('error', 'El nombre es obligatorio.');
                header('Location: ' . BASE_URL . '?page=proveedores&action=crear');
                exit;
            }
            
            $data = [
                'nombre' => $_POST['nombre'],
                'telefono' => $_POST['telefono'] ?? null,
                'direccion' => $_POST['direccion'] ?? null
            ];

            if ($this->model->create($data)) {
                Session::set('success', 'Proveedor creado exitosamente.');
            } else {
                Session::set('error', 'Error al crear el proveedor.');
            }
            
            header('Location: ' . BASE_URL . '?page=proveedores');
            exit;
        }
    }

    /**
     * U: Actualizar (Mostrar formulario de edición)
     */
    public function edit($id) {
        $proveedor = $this->model->getById($id);

        if (!$proveedor) {
            http_response_code(404);
            echo "<h1>404 - Proveedor no encontrado</h1>";
            exit;
        }

        $title = "Editar Proveedor";
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/proveedores/edit.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * U: Actualizar (Procesar formulario de edición)
     */
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            if (empty($_POST['nombre'])) {
                Session::set('error', 'El nombre es obligatorio.');
                header('Location: ' . BASE_URL . '?page=proveedores&action=editar&id=' . $id);
                exit;
            }
            
            $data = [
                'nombre' => $_POST['nombre'],
                'telefono' => $_POST['telefono'] ?? null,
                'direccion' => $_POST['direccion'] ?? null
            ];

            if ($this->model->update($id, $data)) {
                Session::set('success', 'Proveedor actualizado exitosamente.');
            } else {
                Session::set('error', 'Error al actualizar el proveedor.');
            }
            
            header('Location: ' . BASE_URL . '?page=proveedores');
            exit;
        }
    }

    /**
     * D: Eliminar
     */
    public function delete($id) {
        if ($this->model->delete($id)) {
            Session::set('success', 'Proveedor eliminado exitosamente.');
        } else {
            Session::set('error', 'No se pudo eliminar el proveedor. Es posible que esté asociado a una compra.');
        }
        
        header('Location: ' . BASE_URL . '?page=proveedores');
        exit;
    }
}
?>