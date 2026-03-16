<?php
// Conexión directa a la base de datos
$conexion = new mysqli("localhost", "root", "", "tarea");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

echo "<h1>🔄 Convirtiendo contraseñas a MD5 en tarea.usuarios</h1>";

// Obtener todos los usuarios
$sql = "SELECT id_usuario, clave_usuario FROM usuarios";
$resultado = $conexion->query($sql);

$contador = 0;
$total = $resultado->num_rows;

echo "<p>Total de usuarios encontrados: $total</p>";
echo "<ul>";

while ($row = $resultado->fetch_assoc()) {
    $id = $row['id_usuario'];
    $clave_actual = $row['clave_usuario'];
    $longitud = strlen($clave_actual);
    
    // Verificar si ya es MD5 (32 caracteres hexadecimales)
    $es_md5 = ($longitud == 32 && ctype_xdigit($clave_actual));
    
    if (!$es_md5) {
        // Convertir a MD5
        $clave_md5 = md5($clave_actual);
        $update = "UPDATE usuarios SET clave_usuario = '$clave_md5' WHERE id_usuario = $id";
        
        if ($conexion->query($update)) {
            echo "<li>✅ Usuario ID $id: <strong>'$clave_actual'</strong> → <strong>'$clave_md5'</strong> (convertido)</li>";
            $contador++;
        } else {
            echo "<li>❌ Error al convertir usuario ID $id</li>";
        }
    } else {
        echo "<li>⏭️ Usuario ID $id: ya está en MD5</li>";
    }
}

echo "</ul>";
echo "<h2>✅ Conversión completada. $contador contraseñas convertidas a MD5</h2>";
echo "<p>Ahora ve a phpMyAdmin y verifica que todas las contraseñas son hashes MD5 de 32 caracteres</p>";
echo "<p><a href='http://localhost/phpmyadmin/index.php?route=/sql&pos=0&db=tarea&table=usuarios' target='_blank'>Abrir phpMyAdmin</a></p>";

$conexion->close();
?>