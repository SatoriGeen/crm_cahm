<?php
require_once("../../config/conexion.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // Desactivar la cuenta
    $sql = "UPDATE CUENTAS SET activo_cu = 0 WHERE id_cuenta = ?";
    $stmt = $conexion->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            // Obtener el expediente
            $res = mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta = $id");
            $fila = mysqli_fetch_assoc($res);
            $expediente = $fila['expediente_cu'];

            // Registrar gestión
            $u = (int)$_SESSION['id_usuario'];
            $DateAndTime = date('Y-m-d H:i:s');
            $accion = 9;
            $resultado = 0;
            $comentario = "Estado de cuenta | Estatus: 'Activo' -> 'Inactivo'";
            $comentario = mysqli_real_escape_string($conexion, $comentario);
            mysqli_query($conexion, "CALL SP_GESTION('$u','$id','$accion','$resultado','$DateAndTime','$comentario')");

            echo '<script>alert("Cuenta desactivada correctamente."); window.location="../../views/clients/datos_personales.php?expediente=' . $expediente . '&buscar=Buscar";</script>';
            exit();
        } else {
            echo '<script>alert("Error al desactivar la cuenta."); window.history.back();</script>';
        }
        $stmt->close();
    } else {
        echo '<script>alert("Error en la preparación de la consulta."); window.history.back();</script>';
    }
} else {
    echo '<script>alert("Solicitud no válida."); window.history.back();</script>';
}
