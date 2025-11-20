<?php

require_once __DIR__ . '/Model.php';

class Proveedor extends Model {
    
    // El nombre de la tabla
    protected $table = 'proveedores';

    public function __construct() {
        // Llama al constructor del padre para inicializar la conexión
        parent::__construct();
    }

    /**
     * Obtiene todos los proveedores.
     */
    public function getAll() {
        try {
            $stmt = $this->db->query("SELECT * FROM " . $this->table . " ORDER BY nombre ASC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Manejar error
            error_log("Error en Proveedor::getAll(): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene un proveedor por su ID.
     */
    public function getById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM " . $this->table . " WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en Proveedor::getById(): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Crea un nuevo proveedor.
     */
    public function create($data) {
        try {
            $sql = "INSERT INTO " . $this->table . " (nombre, telefono, direccion) VALUES (?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                $data['nombre'],
                $data['telefono'],
                $data['direccion']
            ]);
        } catch (PDOException $e) {
            error_log("Error en Proveedor::create(): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualiza un proveedor existente.
     */
    public function update($id, $data) {
        try {
            $sql = "UPDATE " . $this->table . " SET nombre = ?, telefono = ?, direccion = ? WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                $data['nombre'],
                $data['telefono'],
                $data['direccion'],
                $id
            ]);
        } catch (PDOException $e) {
            error_log("Error en Proveedor::update(): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Elimina un proveedor por su ID.
     */
    public function delete($id) {
        try {
            // Verificación: No se puede eliminar si está en uso en 'compras'
            $stmt_check = $this->db->prepare("SELECT COUNT(*) FROM compras WHERE proveedor_id = ?");
            $stmt_check->execute([$id]);
            if ($stmt_check->fetchColumn() > 0) {
                // No se puede eliminar, está referenciado
                return false;
            }

            // Si no está referenciado, eliminar
            $stmt = $this->db->prepare("DELETE FROM " . $this->table . " WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            // Manejar error (ej. restricción de FK si no se hizo la verificación)
            error_log("Error en Proveedor::delete(): " . $e->getMessage());
            return false;
        }
    }
}
?>