<?php
require_once("../../config/conexion.php");
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: ../../index.php");
    exit();
}

$usuario = $_SESSION['usuario'];
$id_tarea = $_POST['id_tarea'] ?? null;
$nueva_fecha = $_POST['nueva_fecha'] ?? null;
$motivo = $_POST['motivo'] ?? null;

if (!$id_tarea || !$nueva_fecha || !$motivo) {
    echo "Datos incompletos.";
    exit();
}

// --- 1. OBTENER EL EXPEDIENTE PARA LA REDIRECCIÓN SEGURA ---
$sql_exp = "SELECT expediente_cu FROM TAREAS WHERE id_tarea = ?";
$stmt_exp = mysqli_prepare($conexion, $sql_exp);
mysqli_stmt_bind_param($stmt_exp, "i", $id_tarea);
mysqli_stmt_execute($stmt_exp);
$res_exp = mysqli_stmt_get_result($stmt_exp);
$row_exp = mysqli_fetch_assoc($res_exp);
$expediente_destino = $row_exp ? $row_exp['expediente_cu'] : null;

// Armamos la URL base a la que vamos a regresar al usuario
if (!empty($expediente_destino)) {
    $url_base = "../../views/clients/datos_personales.php?expediente=" . urlencode($expediente_destino) . "&buscar=Buscar";
    $caracter_union = "&";
} else {
    // Fallback por si la tarea no tiene expediente
    $url_base = "../../views/users/home.php";
    $caracter_union = "?";
}

// --- 2. LÓGICA DE VALIDACIÓN E INSERCIÓN ---

// Verifica que no haya ya una solicitud pendiente para esa tarea y usuario
$sql_check = "SELECT id_tar_pos FROM SOLICITUDES_POSPONER_TAREA WHERE id_tarea = ? AND usuario_solicita = ? AND estado = 'pendiente'";
$stmt_check = mysqli_prepare($conexion, $sql_check);
mysqli_stmt_bind_param($stmt_check, "is", $id_tarea, $usuario);
mysqli_stmt_execute($stmt_check);
$result_check = mysqli_stmt_get_result($stmt_check);

if (mysqli_num_rows($result_check) > 0) {
    // Redirección si ya existe una solicitud
    header("Location: " . $url_base . $caracter_union . "mensaje=solicitud_duplicada");
    exit();
}

// Inserta nueva solicitud
$sql_insert = "INSERT INTO SOLICITUDES_POSPONER_TAREA (id_tarea, usuario_solicita, nueva_fecha, motivo) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($conexion, $sql_insert);
mysqli_stmt_bind_param($stmt, "isss", $id_tarea, $usuario, $nueva_fecha, $motivo);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {
    // Log
    $res_u = mysqli_query($conexion, "SELECT id_usuario FROM USUARIOS WHERE usuario='$usuario'");
    $id_usuario = ($res_u && $ru = mysqli_fetch_assoc($res_u)) ? $ru['id_usuario'] : '0';
    $res_c = mysqli_query($conexion, "SELECT id_cuenta FROM TAREAS WHERE id_tarea=$id_tarea");
    $id_cuenta = ($res_c && $rc = mysqli_fetch_assoc($res_c)) ? $rc['id_cuenta'] : '0';
    
    $Object = new DateTime();
    $Object->setTimezone(new DateTimeZone('America/Mexico_City'));
    $DateAndTime = $Object->format("Y-m-d H:i:s a");

    $coment = mysqli_real_escape_string($conexion, "Nueva solicitud para posponer Tarea ID $id_tarea | Fecha solicitada: $nueva_fecha | Motivo: $motivo");
    mysqli_query($conexion, "CALL SP_GESTION('$id_usuario', '$id_cuenta', '12', '52', '$DateAndTime', '$coment')");

    if (mysqli_more_results($conexion)) {
        mysqli_next_result($conexion);
    }

    $url_final = $url_base . $caracter_union . "mensaje=solicitud_enviada";
    if (!headers_sent()) {
        header("Location: " . $url_final);
    }
    echo "<!DOCTYPE html><html><head><meta charset='utf-8'>";
    echo "<meta http-equiv='refresh' content='0;url=" . htmlspecialchars($url_final, ENT_QUOTES, "UTF-8") . "'>";
    echo "<script>window.location.href = " . json_encode($url_final) . ";</script>";
    echo "</head><body><p>Solicitud enviada. Redirigiendo... <a href='" . htmlspecialchars($url_final, ENT_QUOTES, "UTF-8") . "'>Clic aquí</a>.</p></body></html>";
    exit();
} else {
    $url_final = $url_base . $caracter_union . "mensaje=error_solicitud";
    if (!headers_sent()) {
        header("Location: " . $url_final);
    }
    echo "<!DOCTYPE html><html><head><meta charset='utf-8'>";
    echo "<meta http-equiv='refresh' content='0;url=" . htmlspecialchars($url_final, ENT_QUOTES, "UTF-8") . "'>";
    echo "<script>window.location.href = " . json_encode($url_final) . ";</script>";
    echo "</head><body><p>Error en solicitud. Redirigiendo... <a href='" . htmlspecialchars($url_final, ENT_QUOTES, "UTF-8") . "'>Clic aquí</a>.</p></body></html>";
    exit();
}
