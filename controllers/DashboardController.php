<?php
/**
 * Controlador Dashboard
 */

require_once __DIR__ . '/../models/Cliente.php';
require_once __DIR__ . '/../models/Prenda.php';
require_once __DIR__ . '/../models/Venta.php';
require_once __DIR__ . '/../models/Compra.php';

class DashboardController {
    
    public function index() {
        // Obtener estadísticas básicas
        $clienteModel = new Cliente();
        $prendaModel = new Prenda();
        $ventaModel = new Venta();
        $compraModel = new Compra();
        
        $stats = [
            'total_clientes' => $clienteModel->count(),
            'total_prendas' => $prendaModel->count(),
            'total_ventas' => $ventaModel->count(),
            'total_compras' => $compraModel->count(),
            'stock_bajo' => $prendaModel->getPrendasConStockBajo(5),
        ];
        
        require_once __DIR__ . '/../views/dashboard/index.php';
    }
}
?>