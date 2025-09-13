<?php
include 'conexion.php';

if (isset($_POST['entrar'])) {
    $usuario = $_POST['usuario'];
    $contraseña = $_POST['contraseña'];

    // Prepare statement
    $stmt = mysqli_prepare($conexion, "SELECT id, usuario, contraseña FROM usuarios WHERE usuario = ?");
    mysqli_stmt_bind_param($stmt, "s", $usuario);

    // Execute statement
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    
    if ($fila = mysqli_fetch_assoc($resultado)) {
        // Verificar la contraseña utilizando password_verify()
        if (password_verify($contraseña, $fila['contraseña'])) {
          // Start session
          session_start();
          // Store user information in session
          $_SESSION['user_id'] = $fila['id'];
          $_SESSION['username'] = $fila['usuario'];

          // Consulta para verificar si hay información en la tabla "informacion_usuarios"
          $consultaInformacion = "SELECT * FROM información_usuario WHERE id_user = " . $fila['id'];
          $resultadoInformacion = mysqli_query($conexion, $consultaInformacion);

          if (mysqli_num_rows($resultadoInformacion) > 0) {
              // Si hay información, redirige a la página "perfil2.php"
              header("Location: perfil2.php");
              exit();
          } else {
              // Si no hay información, redirige a la página "perfil.php"
              header("Location: perfil.php");
              exit();
          }
        } else {
            // Contraseña incorrecta
            $message = "Usuario o contraseña incorrectos";
        }
    } else {
        // Usuario no encontrado
        $message = "Usuario o contraseña incorrectos";
    }

    // Liberar el resultado
    mysqli_free_result($resultado);
}

if (isset($_POST['registrar'])) {
    $usuario = $_POST['usuario'];
    $contraseña = $_POST['contraseña'];

    // Hash de la contraseña utilizando password_hash()
    $hashContraseña = password_hash($contraseña, PASSWORD_ARGON2I);

    // Consulta SQL para verificar si el usuario ya existe
      $consultaVerificar = "SELECT * FROM usuarios WHERE usuario = ?";
      $stmtVerificar = mysqli_prepare($conexion, $consultaVerificar);
      mysqli_stmt_bind_param($stmtVerificar, "s", $usuario);
      mysqli_stmt_execute($stmtVerificar);
      $resultadoVerificar = mysqli_stmt_get_result($stmtVerificar);

    if (mysqli_num_rows($resultadoVerificar) > 0) {
        $message = "El usuario ya existe";
    } else {
        // Consulta SQL para obtener el último ID
        $consultaID = "SELECT MAX(id) AS max_id FROM usuarios";
        $resultadoID = mysqli_query($conexion, $consultaID);
        $filaID = mysqli_fetch_assoc($resultadoID);
        $nuevoID = $filaID['max_id'] + 1;

        // Consulta SQL para insertar un nuevo usuario
        $consultaInsertar = "INSERT INTO usuarios (id, usuario, contraseña) VALUES (?, ?, ?)";
        $stmtInsertar = mysqli_prepare($conexion, $consultaInsertar);
        mysqli_stmt_bind_param($stmtInsertar, "sss", $nuevoID, $usuario, $hashContraseña);
        $resultadoInsertar = mysqli_stmt_execute($stmtInsertar);

        if ($resultadoInsertar) {
            $message = "Usuario registrado con éxito";
        } else {
            $message = "Error al registrar el usuario";
        }

        // Liberar el resultado
        mysqli_free_result($resultadoID);
    }

    // Liberar el resultado
    mysqli_free_result($resultadoVerificar);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="login.css">
  <title>Modular</title>
</head>

<body>
  <ul>
    <li style="--clr:#00ade1">
      <a href="index.html" data-text="&nbsp;Inicio">&nbsp;Inicio&nbsp;</a>
    </li>
    <li style="--clr:#ff6493">
      <a href="index.html#tips" data-text="&nbsp;Tips">&nbsp;Tips&nbsp;</a>
    </li>
    <li style="--clr:#00dc82">
      <a href="index.html#services" data-text="&nbsp;Servicios">&nbsp;Servicios&nbsp;</a>
    </li>
    <li style="--clr:#dc00d4">
      <a href="index.html#acerca-de" data-text="&nbsp;Acerca">&nbsp;Acerca de&nbsp;</a>
    </li>
  </ul>
</body>


<body>
  
  <div class="login-box">
    <h2>Login</h2>
    <?php if (!empty($message)): ?>
        <p class="message"><?php echo $message; ?><br><br></p>
    <?php endif; ?>
    <form method="post" action="">
      <div class="user-box">
        <input type="text" class= "imput" name="usuario" required="">
        <label>Usuario</label>
      </div>
      <div class="user-box">
        <input type="password" name="contraseña" required="">
        <label>Contraseña</label>
      </div>
      <button href="#" type="submit" name="registrar" onclick="registrarUsuario()">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        Registrar
      </button>
      <button type ="sumit" href="#" class="green-btn" style="float: right;" name= "entrar">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        Entrar
      </button>
    </form>
  </div>
  <!-- Script para activar el botón 'Entrar' al presionar Enter -->
  <script>
    document.addEventListener('keydown', function(event) {
      if (event.key === 'Enter') {
        event.preventDefault();
        document.getElementsByName('entrar')[0].click();
      }
    });
  </script>
</body>
</html>




