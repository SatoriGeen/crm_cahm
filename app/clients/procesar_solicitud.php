<?php
require_once("../../config/conexion.php");
session_start();


if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_solicitud = intval($_POST['id_solicitud']);
    $accion = $_POST['accion'];
    $usuario_responde = $_SESSION['usuario'];
    $fecha_respuesta = date('Y-m-d H:i:s');

    // Primero obtener datos de la solicitud
    $sql_sel = "SELECT id_tarea, nueva_fecha FROM SOLICITUDES_POSPONER_TAREA WHERE id_tar_pos = $id_solicitud AND estado = 'pendiente'";
    $res_sel = mysqli_query($conexion, $sql_sel);

    if (mysqli_num_rows($res_sel) === 1) {
        $sol = mysqli_fetch_assoc($res_sel);

        if ($accion === 'aprobar') {
            // Actualizar fecha en tareas
            $id_tarea = $sol['id_tarea'];
            $nueva_fecha = $sol['nueva_fecha'];

            $sql_update_tarea = "UPDATE TAREAS SET fecha_tarea = '$nueva_fecha' WHERE id_tarea = $id_tarea";
            $res_update = mysqli_query($conexion, $sql_update_tarea);

            if ($res_update) {
                // Actualizar solicitud
                $sql_update_solicitud = "UPDATE SOLICITUDES_POSPONER_TAREA SET estado = 'aprobado', fecha_respuesta = '$fecha_respuesta', usuario_responde = '$usuario_responde' WHERE id_tar_pos = $id_solicitud";
                mysqli_query($conexion, $sql_update_solicitud);

                $_SESSION['mensaje'] = "Solicitud aprobada y fecha actualizada correctamente.";
            } else {
                $_SESSION['error'] = "Error al actualizar la tarea.";
            }
        } elseif ($accion === 'rechazar') {
            $sql_update_solicitud = "UPDATE SOLICITUDES_POSPONER_TAREA SET estado = 'rechazado', fecha_respuesta = '$fecha_respuesta', usuario_responde = '$usuario_responde' WHERE id_tar_pos = $id_solicitud";
            mysqli_query($conexion, $sql_update_solicitud);

            $_SESSION['mensaje'] = "Solicitud rechazada correctamente.";
        }
    } else {
        $_SESSION['error'] = "Solicitud no encontrada o ya procesada.";
    }

    // --- REDIRECCIÓN INTELIGENTE ---
    if (isset($_SERVER['HTTP_REFERER']) && !empty($_SERVER['HTTP_REFERER'])) {
        // Regresamos a la página exacta desde donde se hizo la solicitud
        header("Location: " . $_SERVER['HTTP_REFERER']);
    } else {
        // Fallback de seguridad por si el navegador bloquea el Referer
        header("Location: ../../views/users/home.php");
    }
    exit;
}
