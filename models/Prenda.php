<?php

require_once __DIR__ . '/Model.php';

class Prenda extends Model {
    
    public function __construct() {
        parent::__construct();
        $this->table = 'prendas';
    }
    
    /**
     * Obtener prendas con stock bajo
     */
    public function getPrendasConStockBajo($limite = 5) {
        $query = "SELECT * FROM {$this->table} WHERE stock <= :limite ORDER BY stock ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Actualizar stock (usado por compras y ventas)
     */
    public function actualizarStock($id, $cantidad) {
        $query = "UPDATE {$this->table} SET stock = stock + :cantidad WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':cantidad', $cantidad, PDO::PARAM_INT);
        return $stmt->execute();
    }
    
    /**
     * Verificar si hay stock suficiente
     */
    public function tieneStockSuficiente($id, $cantidad) {
        $prenda = $this->getById($id);
        return $prenda && $prenda['stock'] >= $cantidad;
    }

    public function getPrendasDisponibles() {
        $query = "SELECT * FROM {$this->table} WHERE stock > 0 ORDER BY nombre ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

?>