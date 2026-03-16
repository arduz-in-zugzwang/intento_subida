<?php
require_once __DIR__ . '/../BD/conexion.php';

class UsuarioModelo {
    private $db;
    
    public function __construct() {
        $this->db = new Conexion();
    }
    
    // Función para hashear contraseña con MD5
    private function hashPassword($password) {
        return md5($password); // CONVIERTE a MD5
    }
    
    // CREATE - Crear nuevo usuario
    public function crearUsuario($nombre, $clave) {
        try {
            $nombre = $this->db->escaparDato($nombre);
            
            // APLICAR MD5 A LA CONTRASEÑA
            $claveHash = $this->hashPassword($clave);
            
            // Verificar si ya existe
            if ($this->existeNombreUsuario($nombre)) {
                return [
                    'success' => false,
                    'message' => 'Error: Ya existe un usuario con el nombre "' . $nombre . '"'
                ];
            }
            
            // Insertar con la contraseña hasheada
            $sql = "INSERT INTO usuarios (nombre_usuario, clave_usuario) 
                    VALUES ('$nombre', '$claveHash')";
            
            $resultado = $this->db->ejecutarQuery($sql);
            
            if ($resultado) {
                return [
                    'success' => true,
                    'message' => 'Usuario creado exitosamente',
                    'id' => $this->db->getConexion()->insert_id
                ];
            } else {
                throw new Exception("Error al crear el usuario");
            }
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }
    
    // Verificar si existe un nombre de usuario
    public function existeNombreUsuario($nombre, $id_excluir = null) {
        $nombre = $this->db->escaparDato($nombre);
        
        $sql = "SELECT COUNT(*) as total FROM usuarios WHERE nombre_usuario = '$nombre'";
        
        if ($id_excluir !== null) {
            $id_excluir = (int)$id_excluir;
            $sql .= " AND id_usuario != $id_excluir";
        }
        
        $resultados = $this->db->obtenerResultados($sql);
        return !empty($resultados) && $resultados[0]['total'] > 0;
    }
    
    // READ - Obtener todos los usuarios
    public function obtenerUsuarios() {
        $sql = "SELECT id_usuario, nombre_usuario, clave_usuario FROM usuarios ORDER BY id_usuario ASC";
        return $this->db->obtenerResultados($sql);
    }
    
    // READ - Obtener un usuario por ID
    public function obtenerUsuarioPorId($id) {
        $id = (int)$this->db->escaparDato($id);
        $sql = "SELECT id_usuario, nombre_usuario, clave_usuario FROM usuarios WHERE id_usuario = $id";
        $resultados = $this->db->obtenerResultados($sql);
        return !empty($resultados) ? $resultados[0] : null;
    }
    
    // UPDATE - Actualizar usuario
    public function actualizarUsuario($id, $nombre, $clave = null) {
        try {
            $id = (int)$this->db->escaparDato($id);
            $nombre = $this->db->escaparDato($nombre);
            
            // Verificar si ya existe otro usuario con el mismo nombre
            if ($this->existeNombreUsuario($nombre, $id)) {
                return [
                    'success' => false,
                    'message' => 'Error: Ya existe otro usuario con el nombre "' . $nombre . '"'
                ];
            }
            
            if ($clave !== null && trim($clave) !== '') {
                // Si se proporciona nueva contraseña, aplicar MD5
                $claveHash = $this->hashPassword($clave);
                $sql = "UPDATE usuarios 
                        SET nombre_usuario = '$nombre', 
                            clave_usuario = '$claveHash' 
                        WHERE id_usuario = $id";
            } else {
                // Solo actualizar nombre
                $sql = "UPDATE usuarios 
                        SET nombre_usuario = '$nombre' 
                        WHERE id_usuario = $id";
            }
            
            $resultado = $this->db->ejecutarQuery($sql);
            
            if ($resultado) {
                return [
                    'success' => true,
                    'message' => 'Usuario actualizado exitosamente'
                ];
            } else {
                throw new Exception("Error al actualizar el usuario");
            }
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }
    
    // DELETE - Eliminar usuario
    public function eliminarUsuario($id) {
        try {
            $id = (int)$this->db->escaparDato($id);
            
            $usuario = $this->obtenerUsuarioPorId($id);
            if (!$usuario) {
                return [
                    'success' => false,
                    'message' => 'El usuario no existe'
                ];
            }
            
            $sql = "DELETE FROM usuarios WHERE id_usuario = $id";
            $resultado = $this->db->ejecutarQuery($sql);
            
            if ($resultado) {
                return [
                    'success' => true,
                    'message' => 'Usuario eliminado exitosamente'
                ];
            } else {
                throw new Exception("Error al eliminar el usuario");
            }
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }
    
    // VALIDATE - Validar datos de usuario
    public function validarDatos($nombre, $clave = null, $esCreacion = true) {
        $errores = [];
        
        if (empty(trim($nombre))) {
            $errores[] = "El nombre de usuario es obligatorio";
        } elseif (strlen($nombre) < 3) {
            $errores[] = "El nombre de usuario debe tener al menos 3 caracteres";
        } elseif (strlen($nombre) > 30) {
            $errores[] = "El nombre de usuario no puede tener más de 30 caracteres";
        } elseif (!preg_match('/^[a-zA-Z0-9._-]+$/', $nombre)) {
            $errores[] = "El nombre de usuario solo puede contener letras, números, puntos, guiones y guiones bajos";
        }
        
        if ($esCreacion || ($clave !== null && trim($clave) !== '')) {
            if (empty(trim($clave))) {
                $errores[] = "La contraseña es obligatoria";
            } elseif (strlen($clave) < 4) {
                $errores[] = "La contraseña debe tener al menos 4 caracteres";
            } elseif (strlen($clave) > 20) {
                $errores[] = "La contraseña no puede tener más de 20 caracteres";
            }
        }
        
        return $errores;
    }
    
    // COUNT - Contar usuarios
    public function contarUsuarios() {
        $sql = "SELECT COUNT(*) as total FROM usuarios";
        $resultados = $this->db->obtenerResultados($sql);
        return !empty($resultados) ? $resultados[0]['total'] : 0;
    }
}
?>