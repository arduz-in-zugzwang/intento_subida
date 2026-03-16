<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario</title>
    <base href="/BDA/">
    <style>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2em;
            margin-bottom: 10px;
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
            border-color: #667eea;
        }
        
        .input-hint {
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
        
        .btn-primary {
            background-color: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #5a67d8;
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
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            border-left: 4px solid #dc3545;
        }
        
        .date-display {
            text-align: right;
            color: #6c757d;
            font-size: 0.9em;
            margin-bottom: 10px;
        }
        
        .footer {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: center;
            color: #6c757d;
            font-size: 0.9em;
            border-top: 1px solid #dee2e6;
        }
        
        .password-requirements {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
            font-size: 0.9em;
        }
        
        .password-requirements p {
            color: #495057;
            margin-bottom: 5px;
        }
        
        .password-requirements ul {
            list-style: none;
            padding-left: 0;
        }
        
        .password-requirements li {
            color: #6c757d;
            margin-bottom: 3px;
            padding-left: 20px;
            position: relative;
        }
        
        .password-requirements li:before {
            content: "•";
            color: #667eea;
            font-weight: bold;
            position: absolute;
            left: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-card">
            <div class="header">
                <h1>➕ Crear Nuevo Usuario</h1>
                <p>Complete el formulario para registrar un nuevo usuario</p>
            </div>
            
            <div class="date-display">
                📅 <?php echo date("d/m/Y"); ?>
            </div>
            
            <div class="content">
                <?php if (isset($_SESSION['mensaje']) && $_SESSION['mensaje']['tipo'] == 'error'): ?>
                    <div class="alert-error">
                        <?php echo $_SESSION['mensaje']['texto']; ?>
                        <?php unset($_SESSION['mensaje']); ?>
                    </div>
                <?php endif; ?>
                
                <form action="index.php?action=crear" method="POST">
                    <div class="form-group">
                        <label for="nombre_usuario">Nombre de Usuario</label>
                        <input type="text" 
                               id="nombre_usuario" 
                               name="nombre_usuario" 
                               required 
                               maxlength="30"
                               pattern="[a-zA-Z0-9._-]+"
                               title="Solo letras, números, puntos, guiones y guiones bajos"
                               placeholder="Ej: juan.perez"
                               autofocus>
                        <div class="input-hint">Máximo 30 caracteres. Solo letras, números, . _ -</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="clave_usuario">Contraseña</label>
                        <input type="password" 
                               id="clave_usuario" 
                               name="clave_usuario" 
                               required 
                               minlength="4"
                               maxlength="20"
                               placeholder="••••••••">
                        <div class="input-hint">Mínimo 4, máximo 20 caracteres</div>
                        
                        <div class="password-requirements">
                            <p>🔒 Requisitos de seguridad:</p>
                            <ul>
                                <li>Mínimo 4 caracteres</li>
                                <li>Máximo 20 caracteres</li>
                                <li>Puede incluir letras, números y símbolos</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="button-group">
                        <button type="submit" class="btn btn-primary">
                            ✅ Crear Usuario
                        </button>
                        <a href="index.php?action=listar" class="btn btn-secondary">
                            ❌ Cancelar
                        </a>
                    </div>
                </form>
            </div>
            
            <div class="footer">
                <p>Los campos marcados son obligatorios</p>
            </div>
        </div>
    </div>
</body>
</html>