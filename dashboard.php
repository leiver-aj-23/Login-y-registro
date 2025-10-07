<?php
session_start();
require_once 'config.php';

// Si no está logueado, redirigir al login
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Loan - Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-container {
            max-width: 800px;
        }
        
        .welcome-message {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .user-info {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .logout-btn {
            background-color: #000;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 20px;
        }
        
        .logout-btn:hover {
            background-color: #333;
        }
    </style>
</head>
<body>
    <div class="container dashboard-container">
        <div class="logo">
            <h1>Your Loan</h1>
        </div>
        
        <div class="form-container">
            <div class="welcome-message">
                <h2>Bienvenido, <?php echo $_SESSION['user_name']; ?>!</h2>
                <p>Has iniciado sesión correctamente en Your Loan</p>
            </div>
            
            <div class="user-info">
                <h3>Información de tu cuenta</h3>
                <p><strong>Nombre:</strong> <?php echo $_SESSION['user_name']; ?></p>
                <p><strong>Email:</strong> <?php echo $_SESSION['user_email']; ?></p>
            </div>
            
            <a href="logout.php" class="btn logout-btn">Cerrar Sesión</a>
        </div>
    </div>
</body>
</html>