<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Validar sesión
if (!isset($_SESSION['usuario'], $_SESSION['id_usuario'])) {
    http_response_code(403);
    echo '<script>alert("Sesión expirada."); window.location="../../index.php";</script>';
    exit;
}

$u = (int)$_SESSION['id_usuario'];
$id_cuenta = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_cuenta <= 0) {
    die('<script>alert("Datos inválidos."); history.back();</script>');
}

$capital_insoluto_cre = isset($_POST['capital_insoluto_cre']) ? trim($_POST['capital_insoluto_cre']) : '';
$bucket_cre = isset($_POST['bucket_cre']) ? trim($_POST['bucket_cre']) : '';
$fecha_negociacion = isset($_POST['fecha_negociacion']) ? trim($_POST['fecha_negociacion']) : '';
$monto_negociado = isset($_POST['monto_negociado']) ? trim($_POST['monto_negociado']) : '';
$tipo_convenio = isset($_POST['tipo_convenio']) ? trim($_POST['tipo_convenio']) : '';
$frecuencia_pago = isset($_POST['frecuencia_pago']) ? trim($_POST['frecuencia_pago']) : '';
$plazo_pago = isset($_POST['plazo_pago']) ? trim($_POST['plazo_pago']) : '';

$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s");

// Obtener capital insoluto
$stmtCred = $conexion->prepare("SELECT capital_insoluto_cre FROM CREDITOS WHERE id_cuenta = ? LIMIT 1");
$stmtCred->bind_param("i", $id_cuenta);
$stmtCred->execute();
$rowCred = $stmtCred->get_result()->fetch_assoc();
$stmtCred->close();
$capInsol = $rowCred ? $rowCred['capital_insoluto_cre'] : '';

// Obtener expediente para redirect
$stmtExp = $conexion->prepare("SELECT expediente_cu FROM CUENTAS WHERE id_cuenta = ? LIMIT 1");
$stmtExp->bind_param("i", $id_cuenta);
$stmtExp->execute();
$rowExp = $stmtExp->get_result()->fetch_assoc();
$stmtExp->close();
$expediente_cu = $rowExp ? $rowExp['expediente_cu'] : '';

// Llamada al procedimiento almacenado para insertar datos en la tabla ACUMULADO
$stmtAcum = $conexion->prepare("CALL SP_ACUMULADO(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
if (!$stmtAcum) {
    die('<script>alert("Error interno del servidor."); history.back();</script>');
}

$stmtAcum->bind_param(
    "iissssssss",
    $id_cuenta, $u, $capInsol, $bucket_cre, $fecha_negociacion, $monto_negociado,
    $tipo_convenio, $frecuencia_pago, $plazo_pago, $DateAndTime
);

if ($stmtAcum->execute()) {
    $stmtAcum->close();
    echo '<script>alert("La gestión se registró correctamente"); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '&buscar=Buscar";</script>';
} else {
    $stmtAcum->close();
    echo '<script>alert("La gestión no se pudo registrar"); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
}

mysqli_close($conexion);
