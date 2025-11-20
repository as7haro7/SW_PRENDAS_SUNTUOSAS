<?php
/**
 * Controlador Ventas
 * SW Prendas Suntuosas
 */

require_once __DIR__ . '/../models/Venta.php';
require_once __DIR__ . '/../models/Cliente.php';
require_once __DIR__ . '/../models/Prenda.php';
require_once __DIR__ . '/../models/DetalleVenta.php';
require_once __DIR__ . '/../helpers/Session.php';

class VentaController {
    
    private $ventaModel;
    private $clienteModel;
    private $prendaModel;
    private $detalleModel;

    public function __construct() {
        $this->ventaModel = new Venta();
        $this->clienteModel = new Cliente();
        $this->prendaModel = new Prenda();
        $this->detalleModel = new DetalleVenta();
    }

    /**
     * R: Read (Listar todas las ventas)
     */
    public function index() {
        $ventas = $this->ventaModel->getVentasCompletas();
        
        require_once __DIR__ . '/../views/ventas/index.php';
    }

    /**
     * C: Create (Mostrar formulario de nueva venta)
     */
 

    public function create() {
    // Obtener clientes y prendas disponibles
    $clientes = $this->clienteModel->all();
    $prendas = $this->prendaModel->getAll();
    
    require_once __DIR__ . '/../views/ventas/crear.php';
}

    /**
     * C: Create (Procesar formulario de nueva venta)
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=ventas');
            exit;
        }

        // 1. Recoger datos del formulario
        $cliente_id = (int)($_POST['cliente_id'] ?? 0);
        $metodo_pago = trim($_POST['metodo_pago'] ?? 'efectivo');
        $usuario_id = Session::getUserId();
        
        // 2. Recoger prendas seleccionadas (arrays paralelos)
        $prenda_ids = $_POST['prenda_id'] ?? [];
        $cantidades = $_POST['cantidad'] ?? [];
        $precios = $_POST['precio'] ?? [];

        // 3. Validaciones básicas
        if (empty($cliente_id)) {
            Session::setFlash('error', 'Debe seleccionar un cliente.');
            header('Location: index.php?page=ventas&action=crear');
            exit;
        }

        if (empty($prenda_ids) || count($prenda_ids) === 0) {
            Session::setFlash('error', 'Debe agregar al menos una prenda a la venta.');
            header('Location: index.php?page=ventas&action=crear');
            exit;
        }

        // 4. Construir array de prendas para el modelo
        $prendas = [];
        for ($i = 0; $i < count($prenda_ids); $i++) {
            if (!empty($prenda_ids[$i]) && !empty($cantidades[$i]) && $cantidades[$i] > 0) {
                $prendas[] = [
                    'id' => (int)$prenda_ids[$i],
                    'cantidad' => (int)$cantidades[$i],
                    'precio' => (float)$precios[$i]
                ];
            }
        }

        if (empty($prendas)) {
            Session::setFlash('error', 'No hay prendas válidas en la venta.');
            header('Location: index.php?page=ventas&action=crear');
            exit;
        }

        // 5. Crear venta completa (transacción)
        $resultado = $this->ventaModel->crearVentaCompleta(
            $cliente_id, 
            $usuario_id, 
            $metodo_pago, 
            $prendas
        );

        // 6. Verificar resultado
        if (is_numeric($resultado)) {
            // Éxito - $resultado es el ID de la venta
            Session::setFlash('success', 'Venta registrada exitosamente. ID: ' . $resultado);
            header('Location: index.php?page=ventas&action=ver&id=' . $resultado);
        } else {
            // Error - $resultado es un mensaje de error
            Session::setFlash('error', $resultado);
            header('Location: index.php?page=ventas&action=crear');
        }
        exit;
    }

    /**
     * Ver detalle de una venta
     */
    public function ver($id) {
        if (!$id) {
            Session::setFlash('error', 'ID de venta no especificado.');
            header('Location: index.php?page=ventas');
            exit;
        }

        // Obtener información de la venta
        $venta = $this->ventaModel->getVentaInfo($id);
        
        if (!$venta) {
            Session::setFlash('error', 'Venta no encontrada.');
            header('Location: index.php?page=ventas');
            exit;
        }

        // Obtener detalles de la venta
        $detalles = $this->detalleModel->getDetallesPorVentaId($id);
        
        require_once __DIR__ . '/../views/ventas/ver.php';
    }

    /**
     * Anular una venta (cambiar estado)
     * Solo administradores pueden anular ventas
     */
    public function anular($id) {
        // Verificar permisos
        if (!Session::isAdmin()) {
            Session::setFlash('error', 'No tiene permisos para anular ventas.');
            header('Location: index.php?page=ventas');
            exit;
        }

        if (!$id) {
            Session::setFlash('error', 'ID de venta no especificado.');
            header('Location: index.php?page=ventas');
            exit;
        }

        // Obtener venta
        $venta = $this->ventaModel->getVentaInfo($id);
        
        if (!$venta) {
            Session::setFlash('error', 'Venta no encontrada.');
            header('Location: index.php?page=ventas');
            exit;
        }

        // Verificar que no esté ya anulada
        if ($venta['estado'] === 'anulada') {
            Session::setFlash('error', 'La venta ya está anulada.');
            header('Location: index.php?page=ventas&action=ver&id=' . $id);
            exit;
        }

        // Anular venta (cambiar estado)
        $data = ['estado' => 'anulada'];
        
        if ($this->ventaModel->update($id, $data)) {
            // También deberíamos restaurar el stock (opcional)
            // Por ahora solo cambiamos el estado
            Session::setFlash('success', 'Venta anulada exitosamente.');
        } else {
            Session::setFlash('error', 'Error al anular la venta.');
        }

        header('Location: index.php?page=ventas&action=ver&id=' . $id);
        exit;
    }

    /**
     * API: Obtener precio de una prenda (para AJAX)
     */
    public function getPrecioPrenda() {
        header('Content-Type: application/json');
        
        $prenda_id = (int)($_GET['id'] ?? 0);
        
        if (!$prenda_id) {
            echo json_encode(['error' => 'ID no válido']);
            exit;
        }

        $prenda = $this->prendaModel->getById($prenda_id);
        
        if ($prenda) {
            echo json_encode([
                'precio' => (float)$prenda['precio'],
                'stock' => (int)$prenda['stock'],
                'nombre' => $prenda['nombre']
            ]);
        } else {
            echo json_encode(['error' => 'Prenda no encontrada']);
        }
        exit;
    }
}
?>