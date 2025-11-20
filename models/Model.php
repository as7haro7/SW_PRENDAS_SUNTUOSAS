<?php
/**
 * Clase Base para todos los Modelos
 * SW Prendas Suntuosas
 */

require_once __DIR__ . '/../config/database.php';

class Model {
    protected $db;
    protected $table;
    
    public function __construct() {
        // Usamos tu método de conexión
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Obtener todos los registros (Método original)
     */
    public function getAll() {
        $query = "SELECT * FROM {$this->table} ORDER BY id DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Alias para getAll() (Usado en ClienteController)
     */
    public function all() {
        return $this->getAll();
    }

    /**
     * Obtener un registro por ID (Método original)
     */
    public function getById($id) {
        $query = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    /**
     * Alias para getById() (Usado en ClienteController)
     */
    public function find($id) {
        return $this->getById($id);
    }
    
    /**
     * Crear un nuevo registro
     */
    public function create($data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $query = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($query);
        
        // bindValue es correcto aquí
        foreach ($data as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        
        return $stmt->execute();
    }
    
    /**
     * Actualizar un registro
     */
    public function update($id, $data) {
        $setParts = [];
        foreach (array_keys($data) as $key) {
            $setParts[] = "{$key} = :{$key}";
        }
        $setClause = implode(', ', $setParts);
        
        $query = "UPDATE {$this->table} SET {$setClause} WHERE id = :id";
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        foreach ($data as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        
        return $stmt->execute();
    }
    
    /**
     * Eliminar un registro
     */
    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
    
    /**
     * Contar registros
     */
    public function count() {
        $query = "SELECT COUNT(*) as total FROM {$this->table}";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch();
        
        // Añadimos ?? 0 para asegurar que siempre devuelva un número
        return $result['total'] ?? 0;
    }
    
    /**
     * Buscar registros con WHERE personalizado
     * (Lo mantenemos, es muy útil)
     */
    public function where($conditions, $params = []) {
        $query = "SELECT * FROM {$this->table} WHERE {$conditions}";
        $stmt = $this->db->prepare($query);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Obtener el último ID insertado
     * (Lo mantenemos)
     */
    public function lastInsertId() {
        return $this->db->lastInsertId();
    }
}
?>