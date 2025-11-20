<?php
// models/Venta.php

require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/DetalleVenta.php';
require_once __DIR__ . '/Prenda.php';

class Venta extends Model {
    
    
    public function __construct() {
        parent::__construct();
        $this->table = 'ventas';
    }
    
    /**
     * Obtener ventas con información relacionada (Listado principal)
     */
    public function getVentasCompletas() {
        $query = "SELECT v.*, c.nombre as cliente_nombre, u.nombre as usuario_nombre 
                  FROM {$this->table} v
                  LEFT JOIN clientes c ON v.cliente_id = c.id
                  LEFT JOIN usuarios u ON v.usuario_id = u.id
                  ORDER BY v.fecha DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Obtener la información de una venta (cabecera)
     */
    public function getVentaInfo($id) {
        $query = "SELECT v.*, c.nombre as cliente_nombre, c.ci as cliente_ci, 
                         u.nombre as usuario_nombre 
                  FROM {$this->table} v
                  LEFT JOIN clientes c ON v.cliente_id = c.id
                  LEFT JOIN usuarios u ON v.usuario_id = u.id
                  WHERE v.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Lógica Transaccional: Crear Venta, Detalles y Actualizar Stock
     *
     * @param int $cliente_id
     * @param int $usuario_id
     * @param string $metodo_pago
     * @param array $prendas (Ej: [ ['id' => 1, 'cantidad' => 2, 'precio' => 150], ... ])
     * @return int|string (ID de la venta si tiene éxito, Mensaje de error si falla)
     */
     public function crearVentaCompleta($cliente_id, $usuario_id, $metodo_pago, $prendas) {
        
        error_log("===== INICIO crearVentaCompleta() =====");
        error_log("Parámetros recibidos:");
        error_log("  cliente_id: " . var_export($cliente_id, true));
        error_log("  usuario_id: " . var_export($usuario_id, true));
        error_log("  metodo_pago: " . var_export($metodo_pago, true));
        error_log("  prendas: " . json_encode($prendas, JSON_PRETTY_PRINT));
        
        if (empty($cliente_id)) {
            error_log("ERROR: Cliente no especificado");
            return "Error: Cliente no especificado.";
        }
        
        if (empty($usuario_id)) {
            error_log("ERROR: Usuario no especificado");
            return "Error: Usuario no autenticado.";
        }

        // 1. Instanciar modelos necesarios
        $prendaModel = new Prenda();
        $detalleModel = new DetalleVenta();
        
        error_log("✓ Modelos instanciados");
        
        // 2. Validación de Stock y Cálculo de Total
        $total_venta = 0;
        $detalles_para_insertar = [];

        foreach ($prendas as $p) {
            error_log("Validando prenda: " . json_encode($p, JSON_PRETTY_PRINT));
            
            $prenda_id = (int)$p['id'];
            $cantidad = (int)$p['cantidad'];
            $precio = (float)$p['precio'];
            
            error_log("  ID: $prenda_id, Cantidad: $cantidad, Precio: $precio");
            
            // Verificar que la prenda existe
            $prenda = $prendaModel->getById($prenda_id);
            if (!$prenda) {
                error_log("ERROR: Prenda $prenda_id no existe");
                return "Error: La prenda con ID {$prenda_id} no existe.";
            }
            
            error_log("  ✓ Prenda existe: " . $prenda['nombre'] . ", Stock: " . $prenda['stock']);
            
            // Verificar stock
            if ($prenda['stock'] < $cantidad) {
                error_log("ERROR: Stock insuficiente para $prenda_id");
                return "Error: Stock insuficiente para '{$prenda['nombre']}'. Stock disponible: {$prenda['stock']}, solicitado: {$cantidad}.";
            }
            
            $subtotal = $cantidad * $precio;
            $total_venta += $subtotal;
            
            error_log("  ✓ Validación OK. Subtotal: $subtotal");
            
            $detalles_para_insertar[] = [
                'prenda_id' => $prenda_id,
                'cantidad' => $cantidad,
                'precio_unitario' => $precio,
                'subtotal' => $subtotal
            ];
        }
        
        error_log("✓ Total venta calculado: $total_venta");
        error_log("Detalles a insertar: " . json_encode($detalles_para_insertar, JSON_PRETTY_PRINT));

        // --- INICIO DE LA TRANSACCIÓN ---
        try {
            error_log("Iniciando transacción...");
            $this->db->beginTransaction();
            error_log("✓ Transacción iniciada");
            
            // 3. Crear la Venta (Cabecera)
            $dataVenta = [
                'cliente_id' => $cliente_id,
                'usuario_id' => $usuario_id,
                'total' => $total_venta,
                'metodo_pago' => $metodo_pago,
                'estado' => 'pagada'
            ];
            
            error_log("Insertando venta con datos: " . json_encode($dataVenta, JSON_PRETTY_PRINT));
            
            if (!$this->create($dataVenta)) {
                error_log("ERROR: No se pudo insertar la venta");
                throw new Exception("No se pudo crear el registro de venta.");
            }
            
            error_log("✓ Venta insertada");
            
            $venta_id = $this->db->lastInsertId();
            error_log("ID de venta generado: $venta_id");
            
            if (empty($venta_id)) {
                error_log("ERROR: No se obtuvo el ID de venta");
                throw new Exception("No se obtuvo el ID de la venta creada.");
            }
            
            // 4. Crear Detalles y Actualizar Stock
            foreach ($detalles_para_insertar as $detalle) {
                error_log("Insertando detalle: " . json_encode($detalle, JSON_PRETTY_PRINT));
                
                // Insertar en detalle_ventas
                if (!$detalleModel->crearDetalle(
                    $venta_id,
                    $detalle['prenda_id'],
                    $detalle['cantidad'],
                    $detalle['precio_unitario'],
                    $detalle['subtotal']
                )) {
                    error_log("ERROR: No se pudo insertar el detalle");
                    throw new Exception("No se pudo crear el detalle de venta.");
                }
                
                error_log("✓ Detalle insertado");
                
                // Actualizar Stock (Restar)
                error_log("Actualizando stock de prenda " . $detalle['prenda_id'] . " (-" . $detalle['cantidad'] . ")");
                
                if (!$prendaModel->actualizarStock($detalle['prenda_id'], -$detalle['cantidad'])) {
                    error_log("ERROR: No se pudo actualizar el stock");
                    throw new Exception("No se pudo actualizar el stock.");
                }
                
                error_log("✓ Stock actualizado");
            }
            
            // 5. Confirmar Transacción
            error_log("Confirmando transacción...");
            $this->db->commit();
            error_log("✓ ÉXITO: Transacción completada. ID Venta: $venta_id");
            error_log("===== FIN crearVentaCompleta() =====");
            return (int)$venta_id;
            
        } catch (Exception $e) {
            // 6. Revertir Transacción en caso de error
            error_log("EXCEPTION: " . $e->getMessage());
            error_log("Revirtiendo transacción...");
            $this->db->rollBack();
            error_log("✗ Transacción revertida");
            error_log("===== FIN crearVentaCompleta() (CON ERROR) =====");
            return "Error al procesar la venta: " . $e->getMessage();
        }
    }
}
?>