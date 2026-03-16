<?php
class Conexion {
    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $db = "tarea";
    private $conexion;
    
    public function __construct() {
        $this->conectar();
    }
    
    private function conectar() {
        try {
            $this->conexion = new mysqli($this->host, $this->user, $this->password, $this->db);
            
            if ($this->conexion->connect_error) {
                throw new Exception("Error de conexión: " . $this->conexion->connect_error);
            }
            
            $this->conexion->set_charset("utf8");
            
        } catch (Exception $e) {
            die("Error al conectar con la base de datos: " . $e->getMessage());
        }
    }
    
    public function getConexion() {
        return $this->conexion;
    }
    
    public function ejecutarQuery($sql) {
        try {
            $resultado = $this->conexion->query($sql);
            
            if ($resultado === false) {
                throw new Exception("Error en la consulta: " . $this->conexion->error);
            }
            
            return $resultado;
            
        } catch (Exception $e) {
            error_log("Error en query: " . $e->getMessage());
            return false;
        }
    }
    
    public function obtenerResultados($sql) {
        $resultados = [];
        $resultado = $this->ejecutarQuery($sql);
        
        if ($resultado && $resultado->num_rows > 0) {
            while ($fila = $resultado->fetch_assoc()) {
                $resultados[] = $fila;
            }
            $resultado->free();
        }
        
        return $resultados;
    }
    
    public function escaparDato($dato) {
        return $this->conexion->real_escape_string($dato);
    }
    
    public function cerrarConexion() {
        if ($this->conexion) {
            $this->conexion->close();
        }
    }
    
    public function __destruct() {
        $this->cerrarConexion();
    }
}

// Para probar la conexión (opcional - comentar en producción)
/*
$test = new Conexion();
if ($test->getConexion()) {
    echo "✅ Conexión exitosa a la base de datos 'tarea'";
}
*/
?>