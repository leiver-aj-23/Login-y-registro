<?php
session_start();
require_once 'config.php';

// Si ya está logueado, redirigir al dashboard
if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

// Procesar formulario de login
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    // Validar credenciales
    if(empty($email) || empty($password)) {
        $error = "Por favor, completa todos los campos";
    } else {
        // Buscar usuario en la base de datos
        $sql = "SELECT id, name, email, password FROM users WHERE email = :email";
        
        if($stmt = $pdo->prepare($sql)) {
            $stmt->bindParam(":email", $email, PDO::PARAM_STR);
            
            if($stmt->execute()) {
                if($stmt->rowCount() == 1) {
                    if($row = $stmt->fetch()) {
                        $id = $row['id'];
                        $name = $row['name'];
                        $email = $row['email'];
                        $hashed_password = $row['password'];
                        
                        if(password_verify($password, $hashed_password)) {
                            // Contraseña correcta, iniciar sesión
                            $_SESSION['user_id'] = $id;
                            $_SESSION['user_name'] = $name;
                            $_SESSION['user_email'] = $email;
                            
                            // Redirigir al dashboard
                            header("Location: dashboard.php");
                            exit;
                        } else {
                            $error = "La contraseña que has ingresado no es válida";
                        }
                    }
                } else {
                    $error = "No existe una cuenta con ese email";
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
    <title>Your Loan - Iniciar Sesión</title>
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
            
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">E-mail:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <a href="#" class="forgot-password">¿olvidaste tu contraseña?</a>
                
                <button type="submit" class="btn">Continuar</button>
            </form>
            
            <div class="switch-form">
                <p>¿No tienes cuenta? <a href="register.php">Regístrate</a></p>
            </div>
        </div>
    </div>
</body>
</html>