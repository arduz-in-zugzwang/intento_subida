<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Usuario</title>
    <base href="/BDA/">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .container {
            max-width: 500px;
            width: 100%;
            margin: 0 auto;
        }
        
        .form-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2em;
            margin-bottom: 10px;
        }
        
        .warning-box {
            background-color: #f8d7da;
            border-left: 4px solid #dc3545;
            padding: 20px 30px;
            margin: 20px 30px;
            border-radius: 5px;
            color: #721c24;
        }
        
        .user-details {
            background-color: #f8f9fa;
            padding: 20px 30px;
            margin: 0 30px 20px 30px;
            border-radius: 5px;
        }
        
        .user-details p {
            margin-bottom: 10px;
            color: #495057;
        }
        
        .user-details strong {
            color: #dc3545;
        }
        
        .content {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #495057;
            font-weight: 600;
        }
        
        .confirm-input {
            width: 100%;
            padding: 12px;
            border: 2px solid #dee2e6;
            border-radius: 5px;
            font-size: 1em;
            transition: border-color 0.3s;
            text-transform: uppercase;
        }
        
        .confirm-input:focus {
            outline: none;
            border-color: #dc3545;
        }
        
        .confirm-hint {
            font-size: 0.85em;
            color: #6c757d;
            margin-top: 5px;
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            transition: all 0.3s;
            text-decoration: none;
            text-align: center;
        }
        
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c82333;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
        }
        
        .id-badge {
            background-color: #dc3545;
            color: white;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 0.9em;
        }
        
        .footer {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: center;
            color: #6c757d;
            font-size: 0.9em;
            border-top: 1px solid #dee2e6;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-card">
            <div class="header">
                <h1>🗑️ Eliminar Usuario</h1>
                <p>Esta acción no se puede deshacer</p>
            </div>
            
            <div class="warning-box">
                <strong>⚠️ ADVERTENCIA:</strong> Está a punto de eliminar permanentemente este usuario.
            </div>
            
            <div class="user-details">
                <p><strong>ID:</strong> <span class="id-badge">#<?php echo $usuario['id_usuario']; ?></span></p>
                <p><strong>Nombre de usuario:</strong> <?php echo htmlspecialchars($usuario['nombre_usuario']); ?></p>
            </div>
            
            <div class="content">
                <form action="index.php?action=eliminar" method="POST">
                    <input type="hidden" name="id_usuario" value="<?php echo $usuario['id_usuario']; ?>">
                    
                    <div class="form-group">
                        <label for="confirmacion">Escriba "ELIMINAR" para confirmar:</label>
                        <input type="text" 
                               id="confirmacion" 
                               name="confirmacion" 
                               class="confirm-input" 
                               required 
                               pattern="ELIMINAR"
                               title="Debe escribir ELIMINAR en mayúsculas"
                               placeholder="ELIMINAR"
                               autocomplete="off">
                        <div class="confirm-hint">Debe escribir exactamente "ELIMINAR" en mayúsculas</div>
                    </div>
                    
                    <div class="button-group">
                        <button type="submit" class="btn btn-danger">
                            🗑️ Sí, Eliminar Usuario
                        </button>
                        <a href="index.php?action=listar" class="btn btn-secondary">
                            ❌ Cancelar
                        </a>
                    </div>
                </form>
            </div>
            
            <div class="footer">
                <p>Esta acción es permanente y no se puede revertir</p>
            </div>
        </div>
    </div>
</body>
</html>