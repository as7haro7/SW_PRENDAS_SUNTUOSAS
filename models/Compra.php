<?php

require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/DetalleCompra.php';
require_once __DIR__ . '/Prenda.php';

class Compra extends Model {
    
    public function __construct() {
        parent::__construct();
        $this->table = 'compras';
    }
    

    public function getComprasCompletas() {
        $query = "SELECT c.*, p.nombre as proveedor_nombre 
                  FROM {$this->table} c
                  LEFT JOIN proveedores p ON c.proveedor_id = p.id
                  ORDER BY c.fecha DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }


    public function getCompraCompletaById($id) {
        $query = "SELECT c.*, p.nombre as proveedor_nombre 
                  FROM {$this->table} c
                  LEFT JOIN proveedores p ON c.proveedor_id = p.id
                  WHERE c.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }
    
 
    public function crearCompraConDetalle($data) {
        // Modelos necesarios
        $detalleCompraModel = new DetalleCompra();
        $prendaModel = new Prenda();
        
        // 1. Calcular el total
        $total = 0;
        foreach ($data['detalles'] as $detalle) {
            $total += $detalle['cantidad'] * $detalle['precio_compra'];
        }

        try {
            // Iniciar la transacción
            $this->db->beginTransaction();
            
            // 2. Insertar en la tabla 'compras' (la cabecera)
            $query_compra = "INSERT INTO {$this->table} (proveedor_id, total) 
                             VALUES (:proveedor_id, :total)";
            $stmt_compra = $this->db->prepare($query_compra);
            $stmt_compra->bindParam(':proveedor_id', $data['proveedor_id'], PDO::PARAM_INT);
            $stmt_compra->bindParam(':total', $total);
            $stmt_compra->execute();
            
            // 3. Obtener el ID de la compra recién creada
            $compra_id = $this->db->lastInsertId();
            
            // 4. Insertar cada detalle y actualizar stock
            foreach ($data['detalles'] as $detalle) {
                // Preparar datos del detalle
                $detalle_data = [
                    'compra_id' => $compra_id,
                    'prenda_id' => $detalle['prenda_id'],
                    'cantidad' => $detalle['cantidad'],
                    'precio_compra' => $detalle['precio_compra']
                ];

                // 4a. Insertar en 'detalle_compras'
                if (!$detalleCompraModel->create($detalle_data)) {
                    // Si falla un detalle, revertir todo
                    throw new Exception("Error al guardar el detalle de la compra.");
                }
                
                // 4b. Actualizar el stock de la prenda
                // Usamos la función que ya existe en tu modelo Prenda.php
                // (stock = stock + :cantidad)
                if (!$prendaModel->actualizarStock($detalle['prenda_id'], $detalle['cantidad'])) {
                    throw new Exception("Error al actualizar el stock de la prenda.");
                }
            }
            
            // 5. Si todo fue exitoso, confirmar la transacción
            $this->db->commit();
            return $compra_id; // Devolver el ID de la compra creada
            
        } catch (Exception $e) {
            // 6. Si algo falló, revertir todos los cambios
            $this->db->rollBack();
            error_log("Error en crearCompraConDetalle: " . $e->getMessage());
            return false;
        }
    }
}
?>