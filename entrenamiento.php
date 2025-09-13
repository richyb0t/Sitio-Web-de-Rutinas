<?php
include 'conexion.php';
session_start();

// Verifica si el usuario está autenticado
if (!isset($_SESSION['user_id'])) {
  echo '<script>alert("No estás autenticado. Por favor, inicia sesión."); window.location.href = "login.php";</script>';
    
    exit();
}


?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="entrenamiento.css">
  <title>Entrenamientos de Gym</title>
</head>
<body>

  <header>
    <h1>Entrenamientos de Gym</h1>
  </header>

  <section>
    <h2>Entrenamiento Semanal</h2>
    
    <div id="calendar"></div>
    <script src="rutinas.js"></script>
  </section>

  

</body>
</html>





