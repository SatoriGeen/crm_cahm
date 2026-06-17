<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Validar sesión antes de cualquier operación
if (!isset($_SESSION['usuario'], $_SESSION['id_usuario'])) {
    http_response_code(403);
    echo '<script>alert("Sesión expirada. Inicia sesión de nuevo."); window.location="../../index.php";</script>';
    exit;
}

// ✅ Leer y validar entradas
$id_cuenta  = isset($_GET['id'])           ? (int)$_GET['id']         : 0;
$accion     = isset($_POST['accion'])      ? (int)$_POST['accion']    : 0;
$resultado  = isset($_POST['resultado'])   ? (int)$_POST['resultado'] : 0;
$comentario = isset($_POST['comentario'])  ? trim($_POST['comentario']) : '';

// ✅ Usar id_usuario directamente de la sesión (sin re-query a USUARIOS)
$u = (int)$_SESSION['id_usuario'];

if ($id_cuenta === 0 || $u === 0) {
    echo '<script>alert("Datos inválidos."); history.back();</script>';
    exit;
}

// ✅ Formato correcto de fecha para MySQL DATETIME (sin "a" am/pm)
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s");

// ✅ Prepared Statement para el stored procedure SP_GESTION
$stmt = $conexion->prepare("CALL SP_GESTION(?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    error_log('[in_ges.php] Prepare SP_GESTION falló: ' . $conexion->error);
    echo '<script>alert("Error interno al registrar la gestión."); history.back();</script>';
    exit;
}
$stmt->bind_param("iiisss", $u, $id_cuenta, $accion, $resultado, $DateAndTime, $comentario);
$insert = $stmt->execute();
$stmt->close();

// Liberar buffer de stored procedures multi-resultado
while ($conexion->more_results()) {
    $conexion->next_result();
}

// ✅ Comparación correcta (era: if($insert=true) — bug de asignación)
if ($insert) {
    // ✅ Prepared statement para obtener expediente
    $stmt2 = $conexion->prepare("SELECT expediente_cu FROM CUENTAS WHERE id_cuenta = ? LIMIT 1");
    $stmt2->bind_param("i", $id_cuenta);
    $stmt2->execute();
    $res = $stmt2->get_result()->fetch_assoc();
    $stmt2->close();
    $exp = $res['expediente_cu'] ?? '';

    echo '<script>alert("La gestión se registró correctamente."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($exp) . '&buscar=Buscar";</script>';
} else {
    $stmt3 = $conexion->prepare("SELECT expediente_cu FROM CUENTAS WHERE id_cuenta = ? LIMIT 1");
    $stmt3->bind_param("i", $id_cuenta);
    $stmt3->execute();
    $res3 = $stmt3->get_result()->fetch_assoc();
    $stmt3->close();
    $exp = $res3['expediente_cu'] ?? '';

    error_log('[in_ges.php] SP_GESTION falló para id_cuenta=' . $id_cuenta . ': ' . $conexion->error);
    echo '<script>alert("La gestión no se pudo registrar."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($exp) . '";</script>';
}