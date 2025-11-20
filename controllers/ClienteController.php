<?php
/**
 * Controlador Clientes
 * SW Prendas Suntuosas
 */

require_once __DIR__ . '/../models/Cliente.php';
require_once __DIR__ . '/../helpers/Session.php'; // Para mensajes flash

class ClienteController {
    
    private $clienteModel;

    public function __construct() {
        $this->clienteModel = new Cliente();
    }

    /**
     * R: Read (Listar todos los clientes)
     */
    // public function index() {
    //     $clientes = $this->clienteModel->all();
        
    //     // Cargar la vista del listado
    //     require_once __DIR__ . '/../views/clientes/index.php';
    // }
/**
 * R: Read (Listar clientes con opción de búsqueda)
 */
    public function index() {
        // 1. Verificar si hay un término de búsqueda en la URL
        $busqueda = $_GET['q'] ?? null;

        if ($busqueda) {
            // Si hay búsqueda, usamos el nuevo método del modelo
            $clientes = $this->clienteModel->buscar($busqueda);
        } else {
            // Si no, traemos todos (comportamiento normal)
            $clientes = $this->clienteModel->all();
        }
        
        // Cargar la vista del listado (pasando $clientes y $busqueda para mantener el texto en el input)
        require_once __DIR__ . '/../views/clientes/index.php';
    }
    /**
     * C: Create (Mostrar formulario de creación)
     */
    public function create() {
        // Solo muestra el formulario
        require_once __DIR__ . '/../views/clientes/crear.php';
    }

    /**
     * C: Create (Procesar formulario de creación)
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 1. Recoger datos del formulario
            $nombre = trim($_POST['nombre'] ?? '');
            $ci = trim($_POST['ci'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');
            $direccion = trim($_POST['direccion'] ?? '');

            // 2. Validación simple
            if (empty($nombre) || empty($ci)) {
                Session::setFlash('error', 'El Nombre y el CI son obligatorios.');
                header('Location: index.php?page=clientes&action=crear');
                exit;
            }
            
            // 3. Verificar CI duplicado
            if ($this->clienteModel->findByCI($ci)) {
                Session::setFlash('error', 'El CI ingresado ya está registrado.');
                header('Location: index.php?page=clientes&action=crear');
                exit;
            }

            // 4. Preparar datos y guardar
            $data = [
                'nombre' => $nombre,
                'ci' => $ci,
                'telefono' => $telefono,
                'direccion' => $direccion
            ];
            
            if ($this->clienteModel->create($data)) {
                Session::setFlash('success', 'Cliente creado exitosamente.');
            } else {
                Session::setFlash('error', 'Error al crear el cliente.');
            }
            
            // 5. Redirigir al listado
            header('Location: index.php?page=clientes');
            exit;
        }
    }

    /**
     * U: Update (Mostrar formulario de edición)
     */
    public function edit($id) {
        if (!$id) {
            header('Location: index.php?page=clientes');
            exit;
        }
        
        $cliente = $this->clienteModel->find($id);
        
        if (!$cliente) {
            Session::setFlash('error', 'Cliente no encontrado.');
            header('Location: index.php?page=clientes');
            exit;
        }
        
        // Cargar la vista del formulario de edición
        require_once __DIR__ . '/../views/clientes/editar.php';
    }

    /**
     * U: Update (Procesar formulario de edición)
     */
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 1. Validar ID
            if (!$id) {
                header('Location: index.php?page=clientes');
                exit;
            }

            // 2. Recoger datos
            $nombre = trim($_POST['nombre'] ?? '');
            $ci = trim($_POST['ci'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');
            $direccion = trim($_POST['direccion'] ?? '');

            // 3. Validación
            if (empty($nombre) || empty($ci)) {
                Session::setFlash('error', 'El Nombre y el CI son obligatorios.');
                header('Location: index.php?page=clientes&action=editar&id=' . $id);
                exit;
            }
            
            // 4. Verificar CI duplicado (que no sea el del propio cliente)
            $clienteExistente = $this->clienteModel->findByCI($ci);
            if ($clienteExistente && $clienteExistente['id'] != $id) {
                Session::setFlash('error', 'El CI ingresado ya pertenece a otro cliente.');
                header('Location: index.php?page=clientes&action=editar&id=' . $id);
                exit;
            }
            
            // 5. Preparar datos y actualizar
            $data = [
                'nombre' => $nombre,
                'ci' => $ci,
                'telefono' => $telefono,
                'direccion' => $direccion
            ];

            if ($this->clienteModel->update($id, $data)) {
                Session::setFlash('success', 'Cliente actualizado exitosamente.');
            } else {
                Session::setFlash('error', 'Error al actualizar el cliente.');
            }
            
            // 6. Redirigir al listado
            header('Location: index.php?page=clientes');
            exit;
        }
    }

    /**
     * D: Delete (Eliminar un cliente)
     */
    public function delete($id) {
        if (!$id) {
            header('Location: index.php?page=clientes');
            exit;
        }
        
        // Aquí podrías añadir lógica para verificar si el cliente
        // tiene ventas asociadas antes de borrar (DELETE RESTRICT en tu DB)
        
        try {
            if ($this->clienteModel->delete($id)) {
                Session::setFlash('success', 'Cliente eliminado exitosamente.');
            } else {
                Session::setFlash('error', 'No se pudo eliminar el cliente.');
            }
        } catch (PDOException $e) {
            // Capturar error de restricción de clave foránea
            if ($e->getCode() == '23000') {
                Session::setFlash('error', 'No se puede eliminar el cliente porque tiene ventas asociadas.');
            } else {
                Session::setFlash('error', 'Error en la base de datos: ' . $e->getMessage());
            }
        }
        
        header('Location: index.php?page=clientes');
        exit;
    }


    
}
?>