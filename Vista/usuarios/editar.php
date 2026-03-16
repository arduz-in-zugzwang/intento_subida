<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    <base href="/BDA/">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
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
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2em;
            margin-bottom: 10px;
        }
        
        .user-info {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px 30px;
            margin: 20px 30px;
            border-radius: 5px;
            color: #856404;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px 30px;
            margin: 20px 30px;
            border-radius: 5px;
            border-left: 4px solid #dc3545;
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
        
        .content {
            padding: 30px;
        }
        
        .date-display {
            text-align: right;
            color: #6c757d;
            font-size: 0.9em;
            margin-bottom: 20px;
            padding: 0 30px;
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
        
        input {
            width: 100%;
            padding: 12px;
            border: 2px solid #dee2e6;
            border-radius: 5px;
            font-size: 1em;
            transition: border-color 0.3s;
        }
        
        input:focus {
            outline: none;
            border-color: #ffc107;
        }
        
        .input-hint {
            font-size: 0.85em;
            color: #6c757d;
            margin-top: 5px;
        }
        
        .password-info {
            background-color: #e7f5ff;
            border-left: 4px solid #17a2b8;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
            font-size: 0.95em;
            color: #0c5460;
        }
        
        .password-hint {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin-top: 5px;
            font-size: 0.9em;
            color: #6c757d;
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
        
        .btn-primary {
            background-color: #ffc107;
            color: #212529;
        }
        
        .btn-primary:hover {
            background-color: #e0a800;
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
        
        .id-display {
            background-color: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
            color: #495057;
        }
        
        .md5-badge {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 0.75em;
            margin-left: 5px;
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
                <h1>✏️ Editar Usuario</h1>
                <p>Modifique los datos del usuario</p>
            </div>
            
            <div class="date-display">
                📅 <?php echo date("d/m/Y"); ?>
            </div>
            
            <?php if (isset($_SESSION['mensaje']) && $_SESSION['mensaje']['tipo'] == 'error'): ?>
                <div class="alert-error">
                    <?php echo $_SESSION['mensaje']['texto']; ?>
                    <?php unset($_SESSION['mensaje']); ?>
                </div>
            <?php endif; ?>
            
            <div class="user-info">
                <strong>Editando usuario ID: #<?php echo $usuario['id_usuario']; ?></strong>
            </div>
            
            <div class="content">
                <form action="index.php?action=actualizar" method="POST">
                    <input type="hidden" name="id_usuario" value="<?php echo $usuario['id_usuario']; ?>">
                    
                    <div class="id-display">
                        ID: <?php echo $usuario['id_usuario']; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="nombre_usuario">Nombre de Usuario</label>
                        <input type="text" 
                               id="nombre_usuario" 
                               name="nombre_usuario" 
                               value="<?php echo htmlspecialchars($usuario['nombre_usuario']); ?>"
                               required 
                               maxlength="30"
                               pattern="[a-zA-Z0-9._-]+"
                               title="Solo letras, números, puntos, guiones y guiones bajos"
                               autofocus>
                        <div class="input-hint">Máximo 30 caracteres. Solo letras, números, . _ -</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="clave_usuario">Nueva Contraseña <small>(opcional)</small></label>
                        <input type="password" 
                               id="clave_usuario" 
                               name="clave_usuario" 
                               minlength="4"
                               maxlength="20"
                               placeholder="Dejar en blanco para mantener la actual">
                        <div class="input-hint">Complete solo si desea cambiar la contraseña (mínimo 4 caracteres)</div>
                        
                        <?php 
                        // Verificar si la contraseña actual está en MD5
                        $clave_actual = $usuario['clave_usuario'];
                        $es_md5 = (strlen($clave_actual) == 32 && ctype_xdigit($clave_actual));
                        ?>
                        
                       <div class="password-info">
                            <strong>🔐 Contraseña actual:</strong>
                            <span style="color: #28a745;">✓ Configurada</span>
                            <br>
                            <small>Por seguridad, la contraseña no se muestra</small>
                        </div>
                        
                        <div class="password-hint">
                            💡 Si proporciona una nueva contraseña, será encriptada con MD5 automáticamente
                        </div>
                    </div>
                    
                    <div class="button-group">
                        <button type="submit" class="btn btn-primary">
                            💾 Guardar Cambios
                        </button>
                        <a href="index.php?action=listar" class="btn btn-secondary">
                            ❌ Cancelar
                        </a>
                    </div>
                </form>
            </div>
            
            <div class="footer">
                <p>Los cambios se aplicarán inmediatamente</p>
                <p style="font-size: 0.85em; margin-top: 5px;">🔒 Las contraseñas se almacenan con encriptación MD5</p>
            </div>
        </div>
    </div>
</body>
</html>