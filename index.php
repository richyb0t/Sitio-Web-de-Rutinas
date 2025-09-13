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

          // Usuario autenticado, puedes redirigirlo a otra página
            header("Location: inicio.html");
            exit();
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
    $consultaVerificar = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
    $resultadoVerificar = mysqli_query($conexion, $consultaVerificar);

    if (mysqli_num_rows($resultadoVerificar) > 0) {
        $message = "El usuario ya existe";
    } else {
        // Consulta SQL para obtener el último ID
        $consultaID = "SELECT MAX(id) AS max_id FROM usuarios";
        $resultadoID = mysqli_query($conexion, $consultaID);
        $filaID = mysqli_fetch_assoc($resultadoID);
        $nuevoID = $filaID['max_id'] + 1;

        // Consulta SQL para insertar un nuevo usuario
        $consultaInsertar = "INSERT INTO usuarios (id, usuario, contraseña) VALUES ('$nuevoID', '$usuario', '$hashContraseña')";
        $resultadoInsertar = mysqli_query($conexion, $consultaInsertar);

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
  <link rel="stylesheet" href="index.css">
  <title>Modular</title>
</head>
<body>
  <ul>
    <li style="--clr:#00ade1">
      <a href="#" data-text="&nbsp;Inicio">&nbsp;Inicio&nbsp;</a>
    </li>
    <li style="--clr:#ff6493">
      <a href="#" data-text="&nbsp;Perfil">&nbsp;Perfil&nbsp;</a>
    </li>
    <li style="--clr:#ffdd1c">
      <a href="#" data-text="&nbsp;Servicios">&nbsp;Servicios&nbsp;</a>
    </li>
    <li style="--clr:#00dc82">
      <a href="#" data-text="&nbsp;Equipo">&nbsp;Equipo&nbsp;</a>
    </li>
    <li style="--clr:#dc00d4">
      <a href="#" data-text="&nbsp;Contacto">&nbsp;Contacto&nbsp;</a>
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
</body>
</html>




