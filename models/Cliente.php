<?php

require_once __DIR__ . '/Model.php';

class Cliente extends Model {
    
    public function __construct() {
        parent::__construct();
        $this->table = 'clientes';
    }
    
    public function findByCI($ci) {
        $query = "SELECT * FROM {$this->table} WHERE ci = :ci LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':ci', $ci, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }


    public function buscar($termino) {

        $query = "SELECT * FROM {$this->table} 
                  WHERE nombre LIKE :nombre 
                  OR ci LIKE :ci 
                  ORDER BY id DESC";
        
        $stmt = $this->db->prepare($query);
        
        $terminoConComodines = "%" . $termino . "%";
        
        $stmt->bindParam(':nombre', $terminoConComodines, PDO::PARAM_STR);
        $stmt->bindParam(':ci', $terminoConComodines, PDO::PARAM_STR);
        
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}



?>