<?php
/**
 * Modelo Usuario
 * SW Prendas Suntuosas
 */

require_once __DIR__ . '/Model.php';

class Usuario extends Model {
    
    public function __construct() {
        parent::__construct();
        $this->table = 'usuarios';
    }
    
    /**
     * Buscar usuario por nombre de usuario
     */
    public function findByUsername($usuario) {
        $query = "SELECT * FROM {$this->table} WHERE usuario = :usuario LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':usuario', $usuario, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    /**
     * Verificar credenciales de login
     */
    public function login($usuario, $contrasena) {
        try {
            // La consulta busca una fila donde AMBOS, usuario y contraseña, coincidan
            $sql = "SELECT * FROM usuarios 
                    WHERE usuario = :usuario 
                    AND contrasena = :contrasena";
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->bindParam(':usuario', $usuario);
            $stmt->bindParam(':contrasena', $contrasena); // Compara la contraseña simple
            
            $stmt->execute();
            
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Si $user existe, la contraseña era correcta
            if ($user) {
                return $user;
            } else {
                return false;
            }
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * Crear un nuevo usuario con contraseña 
     */
    public function createUser($nombre, $usuario, $contrasena, $rol = 'vendedor') {
        $data = [
            'nombre' => $nombre,
            'usuario' => $usuario,
            'contrasena' => password_hash($contrasena, PASSWORD_DEFAULT),
            'rol' => $rol
        ];
        
        return $this->create($data);
    }
    
    /**
     * Actualizar usuario (con opción de cambiar contraseña)
     */
    public function updateUser($id, $nombre, $usuario, $rol, $nuevaContrasena = null) {
        $data = [
            'nombre' => $nombre,
            'usuario' => $usuario,
            'rol' => $rol
        ];
        
        // Si se proporciona una nueva contraseña, hashearla
        if ($nuevaContrasena !== null && $nuevaContrasena !== '') {
            $data['contrasena'] = password_hash($nuevaContrasena, PASSWORD_DEFAULT);
        }
        
        return $this->update($id, $data);
    }
    
    /**
     * Verificar si un usuario ya existe
     */
    public function existeUsuario($usuario, $excludeId = null) {
        $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE usuario = :usuario";
        
        if ($excludeId !== null) {
            $query .= " AND id != :id";
        }
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':usuario', $usuario, PDO::PARAM_STR);
        
        if ($excludeId !== null) {
            $stmt->bindParam(':id', $excludeId, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        $result = $stmt->fetch();
        
        return $result['total'] > 0;
    }
    
    /**
     * Obtener usuarios por rol
     */
    public function getByRole($rol) {
        $query = "SELECT * FROM {$this->table} WHERE rol = :rol ORDER BY nombre ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':rol', $rol, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Obtener solo vendedores
     */
    public function getVendedores() {
        return $this->getByRole('vendedor');
    }
    
    /**
     * Obtener solo administradores
     */
    public function getAdministradores() {
        return $this->getByRole('administrador');
    }
}
?>