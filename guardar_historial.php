<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userId = $_POST['id_user'];
    $idEjercicio = $_POST['id_ejercicio'];
    $diaSeleccionado = $_POST['dia_seleccionado'];
    $fecha = date('Y-m-d'); // Obtener la fecha actual

    // Verificar si el día actual coincide con el día seleccionado
    if ($diaSeleccionado != date('N')) {
        echo "No se puede marcar como completado para un día diferente al seleccionado.";
        exit();
    }

    // Verificar si el ejercicio ya está completado para el usuario y la fecha actual
    $consultaExistencia = "SELECT id FROM historial WHERE id_user = $userId AND id_ejercicio = $idEjercicio AND fecha = '$fecha'";
    $resultadoExistencia = mysqli_query($conexion, $consultaExistencia);

    if (!$resultadoExistencia) {
        echo "Error al verificar existencia en el historial: " . mysqli_error($conexion);
    } else {
        // Si ya está completado, no hacemos nada más
        if (mysqli_num_rows($resultadoExistencia) > 0) {
            echo "El ejercicio ya está completado para este día.";
        } else {
            // Insertar en la tabla de historial
            $consulta = "INSERT INTO historial (id_user, id_ejercicio, fecha) VALUES ($userId, $idEjercicio, '$fecha')";
            $resultado = mysqli_query($conexion, $consulta);

            if (!$resultado) {
                echo "Error al guardar en el historial: " . mysqli_error($conexion);
            } else {
                echo "Registro guardado en el historial con éxito.";
            }
        }
    }
}
?>