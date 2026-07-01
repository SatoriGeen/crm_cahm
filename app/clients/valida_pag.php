<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Validar sesión
if (!isset($_SESSION['usuario'], $_SESSION['id_usuario'])) {
    http_response_code(403);
    echo '<script>alert("Sesión expirada."); window.location="../../index.php";</script>';
    exit;
}
// ✅ Validar Rol
if ((!isset($_SESSION['rol']) || (int)$_SESSION['rol'] !== 1) && $_SESSION['usuario'] !== 'HEMJ870304') {
    echo '<script>alert("No tienes permisos suficientes para validar pagos."); history.back();</script>';
    exit;
}

$u       = (int)$_SESSION['id_usuario'];
$usuario = $_SESSION['usuario'];

if (!isset($_GET['id'])) {
    echo '<script>alert("ID de pago no proporcionado."); window.location="../../views/clients/datos_personales.php";</script>';
    exit;
}

$id = (int)$_GET['id'];
if ($id <= 0) {
    echo '<script>alert("ID de pago inválido."); window.location="../../views/clients/datos_personales.php";</script>';
    exit;
}

// 1. ✅ Prepared Statement: Obtener datos del pago de una sola vez
$stmtPago = $conexion->prepare(
    "SELECT id_cuenta, fecha_ps, monto_ps, folio_ps FROM HISTORICO_PAGOS_SEGAC WHERE id_pago = ? LIMIT 1"
);
$stmtPago->bind_param("i", $id);
$stmtPago->execute();
$pagoRow = $stmtPago->get_result()->fetch_assoc();
$stmtPago->close();

if (!$pagoRow) {
    die('<script>alert("El pago no existe."); window.location="../../views/clients/datos_personales.php";</script>');
}

$id_cuenta_value = (int)$pagoRow['id_cuenta'];
$fecha_ps        = $pagoRow['fecha_ps'] ?? '';
$folio_ps        = $pagoRow['folio_ps'] ?? '';
// ✅ Cast a float ANTES de number_format (corrige el TypeError)
$monto_ps        = (float)($pagoRow['monto_ps'] ?? 0);

// 2. ✅ Prepared Statement: Obtener expediente
$stmtExp = $conexion->prepare("SELECT expediente_cu FROM CUENTAS WHERE id_cuenta = ? LIMIT 1");
$stmtExp->bind_param("i", $id_cuenta_value);
$stmtExp->execute();
$expRow  = $stmtExp->get_result()->fetch_assoc();
$stmtExp->close();
$expediente = $expRow['expediente_cu'] ?? '';

// Variables para gestión
$accion    = 11;
$resultado = 43;
// ✅ Ahora sí es seguro (float garantizado)
$monto_ps_formato = '$' . number_format($monto_ps, 2, '.', ',');
$comentario_parts = [
    "Fecha: '$fecha_ps'",
    "Monto: '$monto_ps_formato'",
    "Folio: '$folio_ps'",
    "Estatus: 'Pendiente' -> 'Validado'"
];
$comentario = "Validación de Pago | " . implode(" | ", $comentario_parts);

$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s");

$bucket  = 1;
$cartera = "SEGAC - VALIDADO";
$estatus_ps = "Validado";

// 3. ✅ Prepared Statement: Actualizar estatus del pago
$stmtUpd = $conexion->prepare(
    "UPDATE HISTORICO_PAGOS_SEGAC SET estatus_ps = ?, fecha_validacion_ps = ? WHERE id_pago = ?"
);
if (!$stmtUpd) {
    error_log('[valida_pag.php] Prepare UPDATE falló: ' . $conexion->error);
    echo '<script>alert("Error interno."); history.back();</script>';
    exit;
}
$stmtUpd->bind_param("ssi", $estatus_ps, $DateAndTime, $id);
$actualizar = $stmtUpd->execute();
$stmtUpd->close();

// 4. ✅ Prepared Statement: SP_PAGOS_GEN
$stmtGen = $conexion->prepare("CALL SP_PAGOS_GEN(?, ?, ?, ?, ?, ?)");
if ($stmtGen) {
    $stmtGen->bind_param("idssss", $id_cuenta_value, $monto_ps, $fecha_ps, $folio_ps, $bucket, $cartera);
    $stmtGen->execute();
    $stmtGen->close();
    while ($conexion->more_results()) {
        $conexion->next_result();
    }
}

// 5. ✅ Prepared Statement: Insertar gestión de validación
$stmtGes = $conexion->prepare("CALL SP_GESTION(?, ?, ?, ?, ?, ?)");
if ($stmtGes) {
    $stmtGes->bind_param("iiisss", $u, $id_cuenta_value, $accion, $resultado, $DateAndTime, $comentario);
    $stmtGes->execute();
    $stmtGes->close();
    while ($conexion->more_results()) {
        $conexion->next_result();
    }
}

if ($actualizar) {
    if ($expediente !== '') {
        echo '<script>alert("El pago se validó correctamente."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente) . '&buscar=Buscar";</script>';
    } else {
        echo '<script>alert("Pago validado. No se pudo obtener el expediente."); window.location="../../views/clients/datos_personales.php";</script>';
    }
} else {
    error_log('[valida_pag.php] UPDATE falló para id=' . $id . ': ' . $conexion->error);
    echo '<script>alert("Error al registrar la validación."); window.location="../../views/clients/datos_personales.php";</script>';
}