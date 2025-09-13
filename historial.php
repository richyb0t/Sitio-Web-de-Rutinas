<?php
include 'conexion.php';
session_start();

// Verifica si el usuario está autenticado
if (!isset($_SESSION['user_id'])) {
    echo '<script>alert("No estás autenticado. Por favor, inicia sesión."); window.location.href = "login.php";</script>';
    exit();
}

// Obtener el ID de usuario de la sesión
$user_id = $_SESSION['user_id'];

// Consulta para obtener el historial de ejercicios realizados por día
$consultaHistorial = "SELECT DISTINCT fecha FROM historial WHERE id_user = $user_id ORDER BY fecha DESC";
$resultadoHistorialFechas = mysqli_query($conexion, $consultaHistorial);

if (!$resultadoHistorialFechas) {
    echo "Error al obtener el historial: " . mysqli_error($conexion);
    exit();
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="historial.css">
    <title>Historial de Ejercicios</title>
</head>

<body>
<div id="header">
  <ul>
    <li style="--clr:#00ade1">
      <a href="index.html" data-text="&nbsp;Inicio">&nbsp;Inicio&nbsp;</a>
    </li>
    <li style="--clr:#ff6493">
      <a href="perfil2.php" data-text="&nbsp;perfil">&nbsp;Perfil&nbsp;</a>
    </li>
    <li style="--clr:#4CAF50">
      <a href="rutina.php" data-text="&nbsp;Rutina">&nbsp;Rutina&nbsp;</a>
    </li>
  </ul>
</div>

<div class="container">
    <h2>Historial de Ejercicios</h2>

    <?php
    while ($filaFecha = mysqli_fetch_assoc($resultadoHistorialFechas)) {
        $fecha = $filaFecha['fecha'];
        $consultaEjerciciosPorFecha = "SELECT e.nombre, e.descripcion, e.imagen FROM historial h
                                      JOIN ejercicios e ON h.id_ejercicio = e.id
                                      WHERE h.id_user = $user_id AND h.fecha = '$fecha'";
        $resultadoEjerciciosPorFecha = mysqli_query($conexion, $consultaEjerciciosPorFecha);

        if (!$resultadoEjerciciosPorFecha) {
            echo "Error al obtener ejercicios por fecha: " . mysqli_error($conexion);
            exit();
        }

        echo "<h3>$fecha</h3>";
        echo "<ul>";
        while ($filaEjercicio = mysqli_fetch_assoc($resultadoEjerciciosPorFecha)) {
            echo "<div><li>";
            echo "{$filaEjercicio['nombre']} - {$filaEjercicio['descripcion']}";
            echo "</li>";
            echo "<br></br>";
            echo "<img src='{$filaEjercicio['imagen']}' alt='Imagen del ejercicio' style='max-width: 100px; max-height: 100px; margin-right: 10px;'>";
            echo "</div>";
        }
        echo "</ul>";
    }
    ?>
</div>

</body>
</html>