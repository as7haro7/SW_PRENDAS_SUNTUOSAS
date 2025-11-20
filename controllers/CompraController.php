<?php
/**
 * Controlador Compras
 * SW Prendas Suntuosas
 */

require_once __DIR__ . '/../models/Compra.php';
require_once __DIR__ . '/../models/DetalleCompra.php';
require_once __DIR__ . '/../models/Proveedor.php';
require_once __DIR__ . '/../models/Prenda.php';
require_once __DIR__ . '/../helpers/Session.php';

class CompraController {
    
    private $compraModel;

    public function __construct() {
        $this->compraModel = new Compra();
    }

    /**
     * R: Leer (Listar todas las compras)
     */
    public function index() {
        $compras = $this->compraModel->getComprasCompletas();
        
        $title = "Historial de Compras";
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/compras/index.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * C: Crear (Mostrar formulario de nueva compra)
     */
    public function create() {
        // Necesitamos la lista de proveedores y prendas para los selectores
        $proveedorModel = new Proveedor();
        $prendaModel = new Prenda();
        
        $proveedores = $proveedorModel->getAll();
        // Usamos la función que ya tenías para obtener prendas con stock > 0
        // O podrías usar getAll() si quieres poder comprar cualquier prenda
        $prendas = $prendaModel->getAll(); 
        
        $title = "Registrar Nueva Compra";
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/compras/crear.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * C: Crear (Procesar formulario y guardar)
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Validación básica
            if (empty($_POST['proveedor_id']) || empty($_POST['prenda_id'])) {
                Session::set('error', 'Debe seleccionar un proveedor y al menos una prenda.');
                header('Location: ' . BASE_URL . '?page=compras&action=crear');
                exit;
            }

            // 1. Preparar los detalles de la compra
            $detalles = [];
            $prenda_ids = $_POST['prenda_id'];
            $cantidades = $_POST['cantidad'];
            $precios = $_POST['precio_compra'];

            for ($i = 0; $i < count($prenda_ids); $i++) {
                if (!empty($prenda_ids[$i]) && $cantidades[$i] > 0 && $precios[$i] > 0) {
                    $detalles[] = [
                        'prenda_id' => (int)$prenda_ids[$i],
                        'cantidad' => (int)$cantidades[$i],
                        'precio_compra' => (float)$precios[$i]
                    ];
                }
            }

            if (empty($detalles)) {
                Session::set('error', 'No se agregaron detalles válidos a la compra.');
                header('Location: ' . BASE_URL . '?page=compras&action=crear');
                exit;
            }
            
            // 2. Preparar el paquete de datos para el modelo
            $data = [
                'proveedor_id' => (int)$_POST['proveedor_id'],
                'detalles' => $detalles
            ];

            // 3. Llamar a la función transaccional
            $compra_id = $this->compraModel->crearCompraConDetalle($data);

            if ($compra_id) {
                Session::set('success', 'Compra registrada exitosamente con ID: ' . $compra_id);
                header('Location: ' . BASE_URL . '?page=compras&action=ver&id=' . $compra_id);
            } else {
                Session::set('error', 'Error al registrar la compra. La operación fue revertida.');
                header('Location: ' . BASE_URL . '?page=compras&action=crear');
            }
            exit;
        }
    }

    /**
     * R: Ver (Mostrar detalle de una compra)
     */
    public function show($id) {
        $compra = $this->compraModel->getCompraCompletaById($id);

        if (!$compra) {
            http_response_code(404);
            echo "<h1>404 - Compra no encontrada</h1>";
            exit;
        }
        
        $detalleModel = new DetalleCompra();
        $detalles = $detalleModel->getByCompraId($id);

        $title = "Detalle de Compra #" . $compra['id'];
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/compras/ver.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }
}
?>