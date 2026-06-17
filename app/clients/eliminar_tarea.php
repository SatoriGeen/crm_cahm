<?php
require_once("../../config/conexion.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id_tarea'])) {
    $id_tarea = (int) $_POST['id_tarea'];

    // 1. OBTENER EL EXPEDIENTE ANTES DE ELIMINAR LA TAREA
    // Si la borramos primero, ya no sabremos a dónde regresar.
    $query_info = mysqli_query($conexion, "SELECT expediente_cu FROM TAREAS WHERE id_tarea = $id_tarea");
    $tarea_info = mysqli_fetch_assoc($query_info);
    $expediente_destino = $tarea_info ? $tarea_info['expediente_cu'] : null;

    // 2. ELIMINAR REGISTROS HIJOS PRIMERO (Buenas prácticas de BD)
    mysqli_query($conexion, "DELETE FROM TAREAS_DIRECCIONES WHERE id_tarea_fk = $id_tarea");
    mysqli_query($conexion, "DELETE FROM SOLICITUDES_POSPONER_TAREA WHERE id_tarea = $id_tarea");

    // 3. ELIMINAR LA TAREA PRINCIPAL (El Padre)
    $delete = mysqli_query($conexion, "DELETE FROM TAREAS WHERE id_tarea = $id_tarea");

    if ($delete) {
        // --- REDIRECCIÓN FORZADA AL EXPEDIENTE CORRECTO ---
        // Ya tenemos guardado el expediente destino desde el paso 1
        if (!empty($expediente_destino)) {
            $expediente = urlencode($expediente_destino);
            header("Location: ../../views/clients/datos_personales.php?expediente=" . $expediente . "&buscar=Buscar&mensaje=eliminada");
        } else {
            // Fallback por si la tarea no tenía expediente o algo salió mal
            header("Location: ../../views/users/home.php?mensaje=eliminada");
        }
        exit();
    } else {
        echo "Error al eliminar la tarea: " . mysqli_error($conexion);
    }
} else {
    echo "Solicitud inválida.";
}
