<?php
session_start();
require_once 'config.php';

// Si ya está logueado, redirigir al dashboard
if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

// Procesar formulario de registro
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    
    // Validaciones
    if(empty($name) || empty($email) || empty($password)) {
        $error = "Por favor, completa todos los campos";
    } elseif($password !== $confirm_password) {
        $error = "Las contraseñas no coinciden";
    } elseif(strlen($password) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres";
    } else {
        // Verificar si el email ya existe
        $sql = "SELECT id FROM users WHERE email = :email";
        
        if($stmt = $pdo->prepare($sql)) {
            $stmt->bindParam(":email", $email, PDO::PARAM_STR);
            
            if($stmt->execute()) {
                if($stmt->rowCount() > 0) {
                    $error = "El email ya está en uso";
                } else {
                    // Insertar nuevo usuario
                    $sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
                    
                    if($stmt = $pdo->prepare($sql)) {
                        // Hash de la contraseña
                        $param_password = password_hash($password, PASSWORD_DEFAULT);
                        
                        $stmt->bindParam(":name", $name, PDO::PARAM_STR);
                        $stmt->bindParam(":email", $email, PDO::PARAM_STR);
                        $stmt->bindParam(":password", $param_password, PDO::PARAM_STR);
                        
                        if($stmt->execute()) {
                            $_SESSION['success'] = "Tu cuenta ha sido creada. Ahora puedes iniciar sesión";
                            header("Location: login.php");
                            exit;
                        } else {
                            $error = "Algo salió mal. Por favor, inténtalo de nuevo";
                        }
                    }
                }
            } else {
                $error = "Algo salió mal. Por favor, inténtalo de nuevo";
            }
            
            unset($stmt);
        }
    }
    
    unset($pdo);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Loan - Registro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="logo">
            <h1>Your Loan</h1>
        </div>
        
        <div class="form-container">
            <?php if(isset($error)): ?>
                <div class="alert alert-error">
                    <?= $error ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Nombre completo:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">E-mail:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirmar contraseña:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="btn">Continuar</button>
            </form>
            
            <div class="switch-form">
                <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
            </div>
        </div>
    </div>
</body>
</html>