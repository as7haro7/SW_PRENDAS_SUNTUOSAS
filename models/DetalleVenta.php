<?php
// models/DetalleVenta.php

require_once __DIR__ . '/Model.php';

class DetalleVenta extends Model {
    
    public function __construct() {
        parent::__construct();
        $this->table = 'detalle_ventas';
    }
    
    /**
     * Crear un nuevo detalle de venta.
     * Se asume que este método será llamado dentro de una transacción.
     */
    public function crearDetalle($venta_id, $prenda_id, $cantidad, $precio_unitario, $subtotal) {
        $data = [
            'venta_id' => $venta_id,
            'prenda_id' => $prenda_id,
            'cantidad' => $cantidad,
            'precio_unitario' => $precio_unitario,
            'subtotal' => $subtotal
        ];
        
        // Usamos el método create de la clase padre (Model.php)
        return $this->create($data);
    }
    
    /**
     * Obtener todos los detalles (líneas) de una venta específica
     */
    public function getDetallesPorVentaId($venta_id) {
        $query = "SELECT dv.*, p.nombre as prenda_nombre, p.talla, p.color
                  FROM {$this->table} dv
                  LEFT JOIN prendas p ON dv.prenda_id = p.id
                  WHERE dv.venta_id = :venta_id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':venta_id', $venta_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>