<?php
include 'conexion.php';
session_start();

// Verifica si el usuario está autenticado
if (!isset($_SESSION['user_id'])) {
    echo '<script>alert("No estás autenticado. Por favor, inicia sesión."); window.location.href = "login.php";</script>';
    exit();
}

// Aquí puedes acceder a la información del usuario desde la sesión
$usuarioID = $_SESSION['user_id'];
$nombreUsuario = $_SESSION['username'];

// Obtener el máximo valor actual de id_user
$sqlMaxId = "SELECT MAX(id_user) AS max_id FROM información_usuario";
$stmtMaxId = $conexion->prepare($sqlMaxId);
$stmtMaxId->execute();
$maxIdResult = $stmtMaxId->get_result()->fetch_assoc();

// Determinar el nuevo id_user
$newUserId = ($maxIdResult['max_id'] === null) ? 0 : $maxIdResult['max_id'] + 1;

// Obtener información del usuario desde la base de datos
$sql = "SELECT * FROM información_usuario WHERE id_user = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param('i', $usuarioID);
$stmt->execute();
$usuarioInfo = $stmt->get_result()->fetch_assoc();

// Obtener la imagen almacenada en la base de datos y decodificarla
$imagenUsuario = isset($usuarioInfo['imagen']) ? base64_decode($usuarioInfo['imagen']) : null;

// Mostrar la imagen en la vista previa si el usuario ya tiene una imagen
if ($imagenUsuario) {
    echo '<script>';
    echo 'document.getElementById("img-preview").src = "data:image/jpeg;base64,' . base64_encode($imagenUsuario) . '";';
    echo '</script>';
}

// Procesar el formulario cuando se envíe
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validar y obtener los datos del formulario
    $nombre = $_POST['nombre'];
    $genero = $_POST['genero'];
    $edad = $_POST['edad'];
    $estatura = $_POST['estatura'];
    $peso = $_POST['peso'];
    $meta = $_POST['meta'];
    $experiencia = $_POST['experiencia']; // Nuevo atributo experiencia
    $imagen = isset($_POST['imagen']) ? $_POST['imagen'] : '';

    // Validación adicional, asegúrate de ajustar según tus necesidades
    if (empty($nombre) || empty($genero) || empty($edad) || empty($estatura) || empty($peso) || empty($meta) || empty($experiencia)) {
        echo '<script>alert("Todos los campos son obligatorios.");</script>';
    } elseif (!is_numeric($edad) || $edad <= 0) {
        echo '<script>alert("La edad debe ser un número entero positivo.");</script>';
    } elseif (!is_numeric($estatura) || $estatura <= 0) {
        echo '<script>alert("La estatura debe ser un número positivo.");</script>';
    } elseif (!is_numeric($peso) || $peso <= 0) {
        echo '<script>alert("El peso debe ser un número positivo.");</script>';
    } else {
        // Procesar la imagen
        $imagenTmp = $_FILES['imagen']['tmp_name'];
        if (empty($imagenTmp) && !$imagenUsuario) {
            // Utilizar la imagen predeterminada si no se proporciona ninguna imagen y el usuario no tiene una imagen existente
            $imagenBase64 = base64_encode(file_get_contents('imagenes/icono.webp'));
        } elseif (empty($imagenTmp) && $imagenUsuario) {
            // Utilizar la imagen existente del usuario si no se proporciona ninguna imagen pero el usuario ya tiene una
            $imagenBase64 = $usuarioInfo['imagen'];
        } else {
            // Procesar la imagen proporcionada en el formulario
            $imagenBase64 = base64_encode(file_get_contents($imagenTmp));
        }

        // Verificar si el usuario ya tiene información en la base de datos
        if ($usuarioInfo) {
          // Realizar el UPDATE
          $sqlUpdate = "UPDATE información_usuario SET nombre=?, genero=?, edad=?, estatura=?, peso=?, meta=?, experiencia=?, imagen=? WHERE id_user=?";
          $stmtUpdate = $conexion->prepare($sqlUpdate);
          $stmtUpdate->bind_param('ssiiisssi', $nombre, $genero, $edad, $estatura, $peso, $meta, $experiencia, $imagenBase64, $usuarioID);
  
          if ($stmtUpdate->execute()) {
              $redirectLocation = "perfil2.php";
          } else {
              echo '<script>alert("Error al actualizar la información.");</script>';
          }
      } else {
          // Realizar el INSERT
          $sqlInsert = "INSERT INTO información_usuario (nombre, genero, edad, estatura, peso, meta, experiencia, imagen, id_user) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
          $stmtInsert = $conexion->prepare($sqlInsert);
          $stmtInsert->bind_param('ssiiisssi', $nombre, $genero, $edad, $estatura, $peso, $meta, $experiencia, $imagenBase64, $usuarioID);
          if ($stmtInsert->execute()) {
              echo '<script>alert("Información guardada exitosamente.");</script>';
              $redirectLocation = "perfil2.php";
          } else {
              echo '<script>alert("Error al guardar la información.");</script>';
          }
      }
  
      // Redirigir fuera del bloque if para evitar problemas con el encabezado
      if (isset($redirectLocation)) {
          echo "<script>window.location.href = '{$redirectLocation}';</script>";
          exit();
      }

        // Redirigir a la misma página para evitar el reenvío del formulario
        header("Location: {$_SERVER['PHP_SELF']}");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
    <link rel="stylesheet" href="perfil.css"> <!-- Añade un archivo CSS para estilos específicos del perfil -->
    <title>Perfil de <?php echo $nombreUsuario; ?></title>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Bienvenido, <?php echo $nombreUsuario; ?>!</h1>
        </div>

        <!-- Formulario para ingresar información adicional -->
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" enctype="multipart/form-data">
            <div class="container">
                <input type="file" name="imagen" accept="image/*" id="input-imagen" style="display: none;" onchange="previewImage()">
                <br>
                <div class="perfil-usuario-avatar">
                    <img id="img-preview" src="<?php echo $imagenUsuario ? 'data:image/jpeg;base64,' . base64_encode($imagenUsuario) : 'imagenes/icono.webp'; ?>" alt="Vista previa de la imagen" style="max-width: 200px; max-height: 200px;">
                    <button type="button" class="boton-avatar" onclick="document.getElementById('input-imagen').click()"><i class="far fa-image"></i></button>
                </div>
            </div>

            <script>
                // Agrega este bloque de código JavaScript
                document.addEventListener("DOMContentLoaded", function () {
                    var inputImagen = document.getElementById("input-imagen");
                    var imgPreview = document.getElementById("img-preview");

                    // Escuchar cambios en el input de la imagen
                    inputImagen.addEventListener("change", function () {
                        // Verificar si se seleccionó un archivo
                        if (inputImagen.files && inputImagen.files[0]) {
                            var reader = new FileReader();

                            // Al cargar el archivo, actualizar la vista previa de la imagen
                            reader.onload = function (e) {
                                imgPreview.src = e.target.result;
                            };

                            // Leer el archivo como URL de datos
                            reader.readAsDataURL(inputImagen.files[0]);
                        }
                    });
                });
            </script>

            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" id="nombre" required value="<?php echo isset($usuarioInfo['nombre']) ? $usuarioInfo['nombre'] : ''; ?>"><br>

            <label for="genero">Género:</label>
            <select name="genero" id="genero">
                <option value="Hombre" <?php echo (isset($usuarioInfo['genero']) && $usuarioInfo['genero'] == 'Hombre') ? 'selected' : ''; ?>>Hombre</option>
                <option value="Mujer" <?php echo (isset($usuarioInfo['genero']) && $usuarioInfo['genero'] == 'Mujer') ? 'selected' : ''; ?>>Mujer</option>
                <option value="Otro" <?php echo (isset($usuarioInfo['genero']) && $usuarioInfo['genero'] == 'Otro') ? 'selected' : ''; ?>>Otro</option>
            </select><br>

            <label for="edad">Edad:</label>
            <input type="number" name="edad" id="edad" required value="<?php echo isset($usuarioInfo['edad']) ? $usuarioInfo['edad'] : ''; ?>"><br>

            <label for="estatura">Estatura (cm):</label>
            <input type="number" name="estatura" id="estatura" pattern="\d+(\.\d{1,2})?" required value="<?php echo isset($usuarioInfo['estatura']) ? $usuarioInfo['estatura'] : ''; ?>"><br>

            <label for="peso">Peso:</label>
            <input type="number" name="peso" id="peso" pattern="\d+(\.\d{1,2})?" required value="<?php echo isset($usuarioInfo['peso']) ? $usuarioInfo['peso'] : ''; ?>"><br>

            <label for="meta">Meta:</label>
            <select name="meta" id="meta">
                <option value="Hipertrofia" <?php echo (isset($usuarioInfo['meta']) && $usuarioInfo['meta'] == 'Hipertrofia') ? 'selected' : ''; ?>>Hipertrofia</option>
                <option value="Definición" <?php echo (isset($usuarioInfo['meta']) && $usuarioInfo['meta'] == 'Definición') ? 'selected' : ''; ?>>Definición</option>
                <option value="Perder peso" <?php echo (isset($usuarioInfo['meta']) && $usuarioInfo['meta'] == 'Perder peso') ? 'selected' : ''; ?>>Perder peso</option>
            </select><br>

            <label for="experiencia">Experiencia:</label>
            <select name="experiencia" id="experiencia">
                <option value="Principiante" <?php echo (isset($usuarioInfo['experiencia']) && $usuarioInfo['experiencia'] == 'Principiante') ? 'selected' : ''; ?>>Principiante</option>
                <option value="Intermedio" <?php echo (isset($usuarioInfo['experiencia']) && $usuarioInfo['experiencia'] == 'Intermedio') ? 'selected' : ''; ?>>Intermedio</option>
                <option value="Avanzado" <?php echo (isset($usuarioInfo['experiencia']) && $usuarioInfo['experiencia'] == 'Avanzado') ? 'selected' : ''; ?>>Avanzado</option>
            </select><br>

            <input type="submit" value="Guardar información">

            <a href="cerrar_sesion.php">Cerrar sesión</a> <!-- Agrega un enlace para cerrar sesión -->

  </form>
  </div>
</body>
</html>

