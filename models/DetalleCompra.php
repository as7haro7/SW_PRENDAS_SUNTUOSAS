<?php

require_once __DIR__ . '/Model.php';

class DetalleCompra extends Model {
    
    public function __construct() {
        parent::__construct();
        $this->table = 'detalle_compras';
    }

    /**
     * Crea un nuevo registro de detalle de compra.
     * Es llamado dentro de la transacción de Compra.php
     */
    public function create($data) {
        try {
            $query = "INSERT INTO {$this->table} (compra_id, prenda_id, cantidad, precio_compra, subtotal) 
                      VALUES (:compra_id, :prenda_id, :cantidad, :precio_compra, :subtotal)";
            
            $stmt = $this->db->prepare($query);
            
            $subtotal = $data['cantidad'] * $data['precio_compra'];
            
            $stmt->bindParam(':compra_id', $data['compra_id'], PDO::PARAM_INT);
            $stmt->bindParam(':prenda_id', $data['prenda_id'], PDO::PARAM_INT);
            $stmt->bindParam(':cantidad', $data['cantidad'], PDO::PARAM_INT);
            $stmt->bindParam(':precio_compra', $data['precio_compra']);
            $stmt->bindParam(':subtotal', $subtotal);
            
            return $stmt->execute();

        } catch (PDOException $e) {
            error_log("Error en DetalleCompra::create(): " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obtener todos los detalles de una compra específica (para la vista 'ver')
     */
    public function getByCompraId($compra_id) {
        $query = "SELECT dc.*, p.nombre as prenda_nombre, p.talla, p.color 
                  FROM {$this->table} dc
                  JOIN prendas p ON dc.prenda_id = p.id
                  WHERE dc.compra_id = :compra_id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':compra_id', $compra_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>