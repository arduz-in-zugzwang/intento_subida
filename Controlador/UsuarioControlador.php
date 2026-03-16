<?php
require_once __DIR__ . '/../Modelo/UsuarioModelo.php';

class UsuarioControlador {
    private $modelo;
    private $base_url = '/BDA/';
    
    public function __construct() {
        $this->modelo = new UsuarioModelo();
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    // Listar usuarios
    public function listar() {
        try {
            $usuarios = $this->modelo->obtenerUsuarios();
            $totalUsuarios = $this->modelo->contarUsuarios();
            $mensaje = $this->getMensaje();
            
            // Fecha actual SIN hora (solo día/mes/año)
            $fecha_actual = date("d/m/Y");
            
            include __DIR__ . '/../Vista/usuarios/listar.php';
            
        } catch (Exception $e) {
            $this->setMensaje('error', 'Error al listar usuarios: ' . $e->getMessage());
            header('Location: index.php?action=listar');
        }
    }
    
    // Mostrar formulario de creación
    public function mostrarCrear() {
        // Fecha actual SIN hora
        $fecha_actual = date("d/m/Y");
        include __DIR__ . '/../Vista/usuarios/crear.php';
    }
    
    // Procesar creación
    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=listar');
            return;
        }
        
        $nombre = $_POST['nombre_usuario'] ?? '';
        $clave = $_POST['clave_usuario'] ?? '';
        
        $errores = $this->modelo->validarDatos($nombre, $clave, true);
        
        if (!empty($errores)) {
            $this->setMensaje('error', implode('<br>', $errores));
            header('Location: index.php?action=mostrarCrear');
            return;
        }
        
        $resultado = $this->modelo->crearUsuario($nombre, $clave);
        
        if ($resultado['success']) {
            $this->setMensaje('success', $resultado['message']);
            header('Location: index.php?action=listar');
        } else {
            $this->setMensaje('error', $resultado['message']);
            header('Location: index.php?action=mostrarCrear');
        }
    }
    
    // Mostrar formulario de edición
    public function mostrarEditar() {
        $id = $_GET['id'] ?? 0;
        
        if (!$id) {
            $this->setMensaje('error', 'ID de usuario no proporcionado');
            header('Location: index.php?action=listar');
            return;
        }
        
        $usuario = $this->modelo->obtenerUsuarioPorId($id);
        
        if (!$usuario) {
            $this->setMensaje('error', 'Usuario no encontrado');
            header('Location: index.php?action=listar');
            return;
        }
        
        // Fecha actual SIN hora
        $fecha_actual = date("d/m/Y");
        
        include __DIR__ . '/../Vista/usuarios/editar.php';
    }
    
    // Procesar actualización
    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=listar');
            return;
        }
        
        $id = $_POST['id_usuario'] ?? 0;
        $nombre = $_POST['nombre_usuario'] ?? '';
        $clave = $_POST['clave_usuario'] ?? '';
        
        $errores = $this->modelo->validarDatos($nombre, $clave, false);
        
        if (!empty($errores)) {
            $this->setMensaje('error', implode('<br>', $errores));
            header("Location: index.php?action=mostrarEditar&id=$id");
            return;
        }
        
        $resultado = $this->modelo->actualizarUsuario($id, $nombre, $clave);
        
        if ($resultado['success']) {
            $this->setMensaje('success', $resultado['message']);
            header('Location: index.php?action=listar');
        } else {
            $this->setMensaje('error', $resultado['message']);
            header("Location: index.php?action=mostrarEditar&id=$id");
        }
    }
    
    // Mostrar confirmación de eliminación
    public function mostrarEliminar() {
        $id = $_GET['id'] ?? 0;
        
        if (!$id) {
            $this->setMensaje('error', 'ID de usuario no proporcionado');
            header('Location: index.php?action=listar');
            return;
        }
        
        $usuario = $this->modelo->obtenerUsuarioPorId($id);
        
        if (!$usuario) {
            $this->setMensaje('error', 'Usuario no encontrado');
            header('Location: index.php?action=listar');
            return;
        }
        
        include __DIR__ . '/../Vista/usuarios/eliminar.php';
    }
    
    // Procesar eliminación
    public function eliminar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=listar');
            return;
        }
        
        $id = $_POST['id_usuario'] ?? 0;
        $confirmacion = $_POST['confirmacion'] ?? '';
        
        if ($confirmacion !== 'ELIMINAR') {
            $this->setMensaje('error', 'Confirmación incorrecta. Debe escribir ELIMINAR en mayúsculas');
            header("Location: index.php?action=mostrarEliminar&id=$id");
            return;
        }
        
        $resultado = $this->modelo->eliminarUsuario($id);
        
        if ($resultado['success']) {
            $this->setMensaje('success', $resultado['message']);
        } else {
            $this->setMensaje('error', $resultado['message']);
        }
        
        header('Location: index.php?action=listar');
    }
    
    // Métodos para manejar mensajes
    private function setMensaje($tipo, $texto) {
        $_SESSION['mensaje'] = [
            'tipo' => $tipo,
            'texto' => $texto
        ];
    }
    
    private function getMensaje() {
        if (isset($_SESSION['mensaje'])) {
            $mensaje = $_SESSION['mensaje'];
            unset($_SESSION['mensaje']);
            return $mensaje;
        }
        return null;
    }
}

// IMPORTANTE: Ejecutar la acción correspondiente
$action = $_GET['action'] ?? 'listar';
$controlador = new UsuarioControlador();

switch ($action) {
    case 'listar':
        $controlador->listar();
        break;
    case 'mostrarCrear':
        $controlador->mostrarCrear();
        break;
    case 'crear':
        $controlador->crear();
        break;
    case 'mostrarEditar':
        $controlador->mostrarEditar();
        break;
    case 'actualizar':
        $controlador->actualizar();
        break;
    case 'mostrarEliminar':
        $controlador->mostrarEliminar();
        break;
    case 'eliminar':
        $controlador->eliminar();
        break;
    default:
        $controlador->listar();
        break;
}
?>