<?php
require_once("../../config/conexion.php");
session_start();

if (!isset($_SESSION['usuario'])) {
    echo '<script>window.location.href="../../index.php";</script>';
    exit();
}

$usuario = $_SESSION['usuario'];

$res_usuario = mysqli_query($conexion, "SELECT id_usuario FROM USUARIOS WHERE usuario='$usuario'");
$row_usuario = mysqli_fetch_assoc($res_usuario);
$id_usuario = $row_usuario['id_usuario'] ?? null;

$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id_tarea"])) {
    $id_tarea = intval($_POST["id_tarea"]);
    $accion = $_POST["accion"];

    $query = mysqli_query($conexion, "SELECT * FROM TAREAS WHERE id_tarea = $id_tarea");
    $tarea = mysqli_fetch_assoc($query);
    $id_cuenta = $tarea['id_cuenta'];

    if ($accion === "completada") {
        $comentarios = trim($_POST["comentarios_completada"]);

        $stmt = $conexion->prepare("UPDATE TAREAS SET estatus_tarea = 'HECHA', comentarios_tarea = ? WHERE id_tarea = ?");
        $stmt->bind_param("si", $comentarios, $id_tarea);
        $stmt->execute();
        $stmt->close();

        $cambios = [];
        if ($tarea['estatus_tarea'] != 'HECHA') $cambios[] = "Estatus: '{$tarea['estatus_tarea']}' -> 'HECHA'";
        if ($tarea['comentarios_tarea'] != $comentarios) $cambios[] = "Comentarios: '{$tarea['comentarios_tarea']}' -> '$comentarios'";
        $comentario = "Actualización en Tarea ID $id_tarea (Completada) | " . implode(" | ", $cambios);
    } elseif ($accion === "posponer") {
        $nueva_fecha = $_POST["nueva_fecha"];
        $motivo = trim($_POST["motivo_aplazo"]);

        $stmt = $conexion->prepare("UPDATE TAREAS SET fecha_tarea = ?, comentarios_tarea = ?, estatus_tarea = 'Pendiente' WHERE id_tarea = ?");
        $stmt->bind_param("ssi", $nueva_fecha, $motivo, $id_tarea);
        $stmt->execute();
        $stmt->close();

        $cambios = [];
        if ($tarea['fecha_tarea'] != $nueva_fecha) $cambios[] = "Fecha: '{$tarea['fecha_tarea']}' -> '$nueva_fecha'";
        if ($tarea['comentarios_tarea'] != $motivo) $cambios[] = "Comentarios: '{$tarea['comentarios_tarea']}' -> '$motivo'";
        if ($tarea['estatus_tarea'] != 'Pendiente') $cambios[] = "Estatus: '{$tarea['estatus_tarea']}' -> 'Pendiente'";
        $comentario = "Actualización en Tarea ID $id_tarea (Posponer) | " . implode(" | ", $cambios);
    }

    $accion_gestion = 12;
    $resultado_gestion = 53;
    $comentario_sql = mysqli_real_escape_string($conexion, $comentario);

    mysqli_query($conexion, "CALL SP_GESTION('$id_usuario', '$id_cuenta', '$accion_gestion', '$resultado_gestion', '$DateAndTime', '$comentario_sql')");
    if (mysqli_more_results($conexion)) {
        mysqli_next_result($conexion);
    }

    // --- REDIRECCIÓN INTELIGENTE CON FALLBACK ANTIPANTALLA EN BLANCO ---
    if (!empty($tarea['expediente_cu'])) {
        $expediente = urlencode($tarea['expediente_cu']);
        $url_destino = "../../views/clients/datos_personales.php?expediente=" . $expediente . "&buscar=Buscar&mensaje=calificada";
    } else {
        $url_destino = "../../views/users/home.php?mensaje=calificada";
    }

    if (!headers_sent()) {
        header("Location: " . $url_destino);
    }
    echo "<!DOCTYPE html><html><head><meta charset='utf-8'>";
    echo "<meta http-equiv='refresh' content='0;url=" . htmlspecialchars($url_destino, ENT_QUOTES, "UTF-8") . "'>";
    echo "<script>window.location.href = " . json_encode($url_destino) . ";</script>";
    echo "</head><body>";
    echo "<p>Tarea calificada. Redirigiendo... Si no carga automáticamente, <a href='" . htmlspecialchars($url_destino, ENT_QUOTES, "UTF-8") . "'>haz clic aquí</a>.</p>";
    echo "</body></html>";
    exit();
}
