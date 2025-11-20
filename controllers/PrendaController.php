<?php
require_once __DIR__ . '/../models/Prenda.php';
require_once __DIR__ . '/../helpers/Session.php';

// 1. DEFINICIÓN DE RUTAS 
define('PRENDAS_IMG_PATH', __DIR__ . '/../public/img/prendas/');

$baseScriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
define('PRENDAS_IMG_URL', rtrim($baseScriptDir, '/') . '/img/prendas/');

class PrendaController {
    
    private $prendaModel;

    public function __construct() {
        $this->prendaModel = new Prenda();
        
        // Crear carpeta si no existe
        if (!is_dir(PRENDAS_IMG_PATH)) {
            mkdir(PRENDAS_IMG_PATH, 0755, true);
        }
    }

    public function index() {
        $prendas = $this->prendaModel->getAll();
        $title = "Gestión de Prendas";
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/prendas/index.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function create() {
        $title = "Crear Nueva Prenda";
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/prendas/crear.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function store() {
        $data = $_POST;
        $data['foto'] = null;

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $uploaded = $this->handleImageUpload($_FILES['foto']);
            if ($uploaded) {
                $data['foto'] = $uploaded;
            } else {
                Session::set('error', 'Error: Imagen inválida o muy pesada.');
                header('Location: index.php?page=prendas&action=crear');
                exit;
            }
        }
        
        if ($this->prendaModel->create($data)) {
            Session::set('success', 'Prenda creada exitosamente.');
        } else {
            Session::set('error', 'Error al crear la prenda.');
        }
        
        header('Location: index.php?page=prendas');
        exit;
    }

    public function edit($id) {
        $prenda = $this->prendaModel->getById($id);
        if (!$prenda) {
            header('Location: index.php?page=prendas');
            exit;
        }
        $title = "Editar Prenda";
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/prendas/editar.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    public function update($id) {
        $data = $_POST;
        $prenda = $this->prendaModel->getById($id);
        $data['foto'] = $prenda['foto']; 

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $uploaded = $this->handleImageUpload($_FILES['foto']);
            if ($uploaded) {
                // Borrar foto anterior
                if ($prenda['foto'] && file_exists(PRENDAS_IMG_PATH . $prenda['foto'])) {
                    unlink(PRENDAS_IMG_PATH . $prenda['foto']);
                }
                $data['foto'] = $uploaded;
            }
        }
        
        if ($this->prendaModel->update($id, $data)) {
            Session::set('success', 'Prenda actualizada exitosamente.');
        } else {
            Session::set('error', 'Error al actualizar.');
        }
        
        header('Location: index.php?page=prendas');
        exit;
    }

    public function delete($id) {
        $prenda = $this->prendaModel->getById($id);
        
        if ($prenda) {
            if ($prenda['foto'] && file_exists(PRENDAS_IMG_PATH . $prenda['foto'])) {
                unlink(PRENDAS_IMG_PATH . $prenda['foto']);
            }
            $this->prendaModel->delete($id);
            Session::set('success', 'Prenda eliminada.');
        }
        
        header('Location: index.php?page=prendas');
        exit;
    }

    /**
     * Helper simple para validar y subir
     */
    private function handleImageUpload($file) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];
        
        // Validaciones básicas: Extensión, Tamaño (5MB) y si es imagen real
        if (!in_array($ext, $allowed)) return false;
        if ($file['size'] > 5000000) return false;
        if (getimagesize($file['tmp_name']) === false) return false;

        // Generar nombre único
        $fileName = uniqid('img_') . '.' . $ext;
        $targetPath = PRENDAS_IMG_PATH . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return $fileName;
        }
        
        return false;
    }
}