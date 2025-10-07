<?php
// index.php - Página principal de login
require_once 'config.php';

// Si ya está logueado, redirigir a welcome
if(isset($_SESSION['user_id'])) {
    header("Location: welcome.php");
    exit;
}

// Procesar formulario de login
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    // Validar credenciales
    if(empty($username) || empty($password)) {
        $_SESSION['error'] = "Por favor, completa todos los campos";
    } else {
        // Buscar usuario en la base de datos
        $sql = "SELECT id, name, username, email, password FROM users WHERE username = :username OR email = :username";
        
        if($stmt = $pdo->prepare($sql)) {
            $stmt->bindParam(":username", $username, PDO::PARAM_STR);
            
            if($stmt->execute()) {
                if($stmt->rowCount() == 1) {
                    if($row = $stmt->fetch()) {
                        $id = $row['id'];
                        $name = $row['name'];
                        $username = $row['username'];
                        $email = $row['email'];
                        $hashed_password = $row['password'];
                        
                        if(password_verify($password, $hashed_password)) {
                            // Contraseña correcta, iniciar sesión
                            $_SESSION['user_id'] = $id;
                            $_SESSION['user_name'] = $name;
                            $_SESSION['user_username'] = $username;
                            $_SESSION['user_email'] = $email;
                            
                            // Redirigir a la página de bienvenida
                            header("Location: welcome.php");
                            exit;
                        } else {
                            $_SESSION['error'] = "La contraseña que has ingresado no es válida";
                        }
                    }
                } else {
                    $_SESSION['error'] = "No existe una cuenta con ese nombre de usuario o email";
                }
            } else {
                $_SESSION['error'] = "Algo salió mal. Por favor, inténtalo de nuevo";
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
    <title>Iniciar Sesión - Sistema PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Iniciar Sesión</h1>
            
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
            
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Usuario o Email:</label>
                    <input type="text" id="username" name="username" required 
                           placeholder="Ingresa tu usuario o email">
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" required 
                           placeholder="Ingresa tu contraseña">
                </div>
                
                <button type="submit">Ingresar al Sistema</button>
            </form>
            
            <div class="links">
                <p>¿No tienes cuenta? <a href="register.php">Regístrate aquí</a></p>
            </div>
        </div>
    </div>
</body>
</html>