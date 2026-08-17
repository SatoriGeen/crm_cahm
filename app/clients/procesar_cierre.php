<?php
/**
 * procesar_cierre.php
 * Handler POST: el supervisor aprueba o rechaza un cierre definitivo.
 * Acciones: 'aprobar' → estatus_tarea = 'HECHA'
 *           'rechazar' → estatus_tarea = 'Pendiente' + notas_cierre con motivo del rechazo
 */
require_once("../../config/conexion.php");
session_start();

// Solo supervisores y administradores (roles 1 y 7)
$rol_actual = isset($_SESSION['rol']) ? (int)$_SESSION['rol'] : 0;
if (!isset($_SESSION['usuario']) || !in_array($rol_actual, [1, 7, 8])) {
    header("Location: ../../index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['id_tarea']) || empty($_POST['accion'])) {
    header("Location: ../../views/users/todas_las_tareas.php");
    exit();
}

$id_tarea  = intval($_POST['id_tarea']);
$accion    = $_POST['accion'];
$supervisor = $_SESSION['usuario'];

// Verificar que la tarea existe y está realmente en pendiente_cierre
$stmt_check = $conexion->prepare(
    "SELECT id_tarea, expediente_cu, notas_cierre FROM TAREAS WHERE id_tarea = ? AND LOWER(estatus_tarea) = 'pendiente_cierre'"
);
$stmt_check->bind_param("i", $id_tarea);
$stmt_check->execute();
$res_check = $stmt_check->get_result();
$stmt_check->close();

if (!$res_check || $res_check->num_rows === 0) {
    // La tarea no existe o ya fue procesada
    header("Location: ../../views/users/todas_las_tareas.php?mensaje=ya_procesada");
    exit();
}
$tarea_row = $res_check->fetch_assoc();

$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a");

if ($accion === 'aprobar') {
    // Marcar la tarea como definitivamente cerrada
    $stmt = $conexion->prepare(
        "UPDATE TAREAS SET estatus_tarea = 'HECHA', comentarios_tarea = CONCAT(IFNULL(comentarios_tarea,''), ' [Sistema] Cierre definitivo aprobado por supervisor.') WHERE id_tarea = ?"
    );
    $stmt->bind_param("i", $id_tarea);
    $stmt->execute();
    $stmt->close();

    $mensaje_log = "Cierre definitivo APROBADO por supervisor '$supervisor' | Tarea ID: $id_tarea";

} elseif ($accion === 'rechazar') {
    $comentario_rechazo = trim($_POST['comentario'] ?? '');
    if (empty($comentario_rechazo)) {
        // Sin motivo de rechazo: regresa sin procesar
        header("Location: ../../views/users/todas_las_tareas.php?mensaje=falta_motivo");
        exit();
    }

    // Devolver la tarea al gestor como Pendiente, actualizar notas con el motivo del rechazo
    $notas_rechazo = "[RECHAZADO por supervisor: $comentario_rechazo]";
    $stmt = $conexion->prepare(
        "UPDATE TAREAS SET estatus_tarea = 'Pendiente', notas_cierre = ? WHERE id_tarea = ?"
    );
    $stmt->bind_param("si", $notas_rechazo, $id_tarea);
    $stmt->execute();
    $stmt->close();

    $mensaje_log = "Cierre definitivo RECHAZADO por supervisor '$supervisor' | Motivo: $comentario_rechazo | Tarea ID: $id_tarea";

} else {
    header("Location: ../../views/users/todas_las_tareas.php");
    exit();
}

// Registrar en bitácora de gestión
$id_usuario_supervisor = 0;
$res_id = mysqli_query($conexion, "SELECT id_usuario FROM USUARIOS WHERE usuario='" . mysqli_real_escape_string($conexion, $supervisor) . "'");
if ($res_id && $row_id = mysqli_fetch_assoc($res_id)) {
    $id_usuario_supervisor = $row_id['id_usuario'];
}

// Obtener id_cuenta de la tarea para el SP
$res_cuenta = mysqli_query($conexion, "SELECT id_cuenta FROM TAREAS WHERE id_tarea=$id_tarea");
$id_cuenta_log = 0;
if ($res_cuenta && $row_cuenta = mysqli_fetch_assoc($res_cuenta)) {
    $id_cuenta_log = $row_cuenta['id_cuenta'];
}

if ($id_usuario_supervisor && $id_cuenta_log) {
    $accion_gestion  = 12;
    $resultado_gestion = 53;
    $comentario_sql = mysqli_real_escape_string($conexion, $mensaje_log);
    mysqli_query($conexion, "CALL SP_GESTION('$id_usuario_supervisor', '$id_cuenta_log', '$accion_gestion', '$resultado_gestion', '$DateAndTime', '$comentario_sql')");
    mysqli_next_result($conexion);
}

header("Location: ../../views/users/todas_las_tareas.php?mensaje=cierre_procesado");
exit();
