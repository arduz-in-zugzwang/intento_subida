<?php
// Router principal
$action = isset($_GET['action']) ? $_GET['action'] : 'listar';

// Mapeo de acciones a archivos de controlador
$acciones = [
    'listar' => 'listar',
    'mostrarCrear' => 'mostrarCrear',
    'crear' => 'crear',
    'mostrarEditar' => 'mostrarEditar',
    'actualizar' => 'actualizar',
    'mostrarEliminar' => 'mostrarEliminar',
    'eliminar' => 'eliminar'
];

// Verificar si la acción existe
if (array_key_exists($action, $acciones)) {
    include 'Controlador/UsuarioControlador.php';
} else {
    // Acción no válida, redirigir a listar
    header('Location: index.php?action=listar');
    exit;
}
?>