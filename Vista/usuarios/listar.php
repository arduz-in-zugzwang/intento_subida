<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Usuarios</title>
    <base href="/BDA/">
    <style>
        /* Mismos estilos que antes... */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .toolbar {
            background-color: #f8f9fa;
            padding: 15px 30px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9em;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-primary {
            background-color: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #5a67d8;
            transform: translateY(-2px);
        }
        
        .btn-edit {
            background-color: #ffc107;
            color: #212529;
        }
        
        .btn-edit:hover {
            background-color: #e0a800;
        }
        
        .btn-delete {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-delete:hover {
            background-color: #c82333;
        }
        
        .alert {
            padding: 15px 30px;
            margin: 20px 30px;
            border-radius: 5px;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        .content {
            padding: 30px;
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        th {
            background-color: #667eea;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #dee2e6;
        }
        
        tr:hover {
            background-color: #f8f9fa;
        }
        
        .password-field {
            font-family: monospace;
            letter-spacing: 2px;
            color: #6c757d;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        
        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        
        .no-data i {
            font-size: 4em;
            margin-bottom: 20px;
            color: #dee2e6;
            display: block;
        }
        
        .stats {
            background-color: #f8f9fa;
            padding: 20px 30px;
            border-top: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .total-badge {
            background-color: #667eea;
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .footer {
            background-color: #f1f3f5;
            padding: 15px;
            text-align: center;
            color: #868e96;
            font-size: 0.9em;
            border-top: 1px solid #dee2e6;
        }
        
        .id-badge {
            background-color: #e9ecef;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 0.85em;
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .header h1 {
                font-size: 1.8em;
            }
            
            .toolbar {
                flex-direction: column;
                align-items: stretch;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                text-align: center;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👥 Gestión de Usuarios</h1>
            <p>CRUD completo - Create, Read, Update, Delete</p>
        </div>
        
        <div class="toolbar">
            <div class="fecha-consulta">
                📅 <?php echo date("d/m/Y"); ?>
            </div>
            <a href="index.php?action=mostrarCrear" class="btn btn-primary">
                ➕ Nuevo Usuario
            </a>
        </div>
        
        <?php if (isset($mensaje) && $mensaje): ?>
            <div class="alert alert-<?php echo $mensaje['tipo']; ?>">
                <?php echo $mensaje['texto']; ?>
            </div>
        <?php endif; ?>
        
        <div class="content">
            <?php if (empty($usuarios)): ?>
                <div class="no-data">
                    <i>📭</i>
                    <h3>No hay usuarios registrados</h3>
                    <p style="margin-top: 10px;">Comienza creando un nuevo usuario</p>
                    <a href="index.php?action=mostrarCrear" class="btn btn-primary" style="margin-top: 20px;">
                        ➕ Crear Primer Usuario
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre de Usuario</th>
                                <th>Contraseña</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td>
                                    <span class="id-badge">#<?php echo htmlspecialchars($usuario['id_usuario']); ?></span>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($usuario['nombre_usuario']); ?></strong>
                                </td>
                               <td class="password-field">
                                <?php 
                                    echo str_repeat('●', 10); // 10 puntos siempre
                                    ?>
                                    <br>
                                    <small style="color: #6c757d;">(MD5)</small>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="index.php?action=mostrarEditar&id=<?php echo $usuario['id_usuario']; ?>" 
                                           class="btn btn-edit" title="Editar">
                                            ✏️ Editar
                                        </a>
                                        <a href="index.php?action=mostrarEliminar&id=<?php echo $usuario['id_usuario']; ?>" 
                                           class="btn btn-delete" title="Eliminar">
                                            🗑️ Eliminar
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="stats">
            <span>📊 Total de registros</span>
            <span class="total-badge">
                <?php echo isset($totalUsuarios) ? $totalUsuarios : count($usuarios); ?> usuario(s)
            </span>
        </div>
        
        <div class="footer">
            <p>© <?php echo date('Y'); ?> - Sistema CRUD con MVC</p>
        </div>
    </div>
</body>
</html>