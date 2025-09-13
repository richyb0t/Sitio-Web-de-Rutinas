<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'conexion.php';
session_start();

// Verifica si el usuario está autenticado
if (!isset($_SESSION['user_id'])) {
    echo '<script>alert("No estás autenticado. Por favor, inicia sesión."); window.location.href = "login.php";</script>';
    exit();
}

// Aquí puedes acceder a la información del usuario desde la sesión
$usuarioID = $_SESSION['user_id'];

// Obtener información del usuario desde la base de datos
$sql = "SELECT * FROM información_usuario WHERE id_user = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param('i', $usuarioID);
$stmt->execute();
$usuarioInfo = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="perfil2.css">
    <style>
        .container .perfil-usuario-avatar {
            cursor: pointer;
        }
    </style>
    <title>Perfil</title>
</head>

<body>
  <ul>
    <li style="--clr:#00ade1">
      <a href="index.html" data-text="&nbsp;Inicio">&nbsp;Inicio&nbsp;</a>
    </li>
    <li style="--clr:#ff6493">
      <a href="rutina.php" data-text="&nbsp;Rutinas">&nbsp;Rutinas&nbsp;</a>
    </li>
    <li style="--clr:#6E57B4">
      <a href="historial.php" data-text="&nbsp;Historial">&nbsp;Historial&nbsp;</a>
    </li>
  </ul>
</body>

<body>
    <div class="container">
        <h1>Información del Usuario</h1>

        <?php
        // Verificar si la información del usuario está disponible
        if ($usuarioInfo) {
            echo '<div class="user-info">';
            // Mostrar la imagen si está disponible
            if (!empty($usuarioInfo['imagen'])) {
                echo '<div class="perfil-usuario-avatar" onclick="document.getElementById(\'input-imagen\').click()">';

                // Decodificar la cadena base64
                $imagenDecodificada = base64_decode($usuarioInfo['imagen']);

                // Mostrar la imagen decodificada
                echo '<img src="data:image/jpeg;base64,' . base64_encode($imagenDecodificada) . '" alt="Imagen de perfil">';

                 echo '</div>';
            } else {
                echo '<p>Imagen no encontrada.</p>';
            }
            echo '<div class="info-item"><span class="label"></span> <span class="value">' . htmlspecialchars($usuarioInfo['nombre']) . '</span></div>';
            echo '</div>';
            echo '<div class="container-info">';
            echo '<div class="info-item"><span class="label">Género:</span> <span class="value">' . htmlspecialchars($usuarioInfo['genero']) . '</span></div>';
            echo '<div class="info-item"><span class="label">Edad:</span> <span class="value">' . htmlspecialchars($usuarioInfo['edad']) . '</span></div>';
            echo '</div>';
            echo '<div class="container-info">';
            echo '<div class="info-item"><span class="label">Estatura:</span> <span class="value">' . htmlspecialchars($usuarioInfo['estatura'] . ' cm') . '</span></div>';
            echo '<div class="info-item"><span class="label">Peso:</span> <span class="value">' . htmlspecialchars($usuarioInfo['peso'] . ' kg') . '</span></div>';
            echo '</div>';
            echo '<div class="container-info">';
            echo '<div class="info-item"><span class="label">Meta:</span> <span class="value">' . htmlspecialchars($usuarioInfo['meta']) . '</span></div>';
            echo '<div class="info-item"><span class="label">Experiencia:</span> <span class="value">' . htmlspecialchars($usuarioInfo['experiencia']) . '</span></div>';
            echo '</div>';

            
        } else {
            echo '<p>No se encontró información del usuario.</p>';
        }
        ?>
        <!-- Contenedor para el botón "Modificar" -->
        <div class="button-container">
            <div class="modificar">
                <a href="perfil.php"><button>Modificar</button></a>
            </div>
        </div>
        
        <!-- Contenedor para el botón "Modificar" -->
        <div class="button-container">
            <div class="modificar">
                <a href="rutina.php"><button>Rutinas</button></a>
            </div>
        </div>
        
        </div>
        
        <!-- Contenedor para el botón "Cerrar sesión" -->
        <div class="button-container">
            <div class="cerrar-sesion">
                <a href="cerrar_sesion.php"><button>Cerrar sesión</button></a>
            </div>
        </div>
</body>

</html>




