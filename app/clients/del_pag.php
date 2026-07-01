<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Validar sesión
if (!isset($_SESSION['usuario'], $_SESSION['id_usuario']) || !isset($_SESSION['rol']) || (int)$_SESSION['rol'] !== 1) {
    http_response_code(403);
    echo '<script>alert("Acceso denegado. Permisos insuficientes."); window.location="../../index.php";</script>';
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

// 1. ✅ Prepared Statement: Obtener id_cuenta del pago
$stmtPrueba = $conexion->prepare(
    "SELECT id_cuenta, fecha_ps, monto_ps, folio_ps FROM HISTORICO_PAGOS_SEGAC WHERE id_pago = ? LIMIT 1"
);
$stmtPrueba->bind_param("i", $id);
$stmtPrueba->execute();
$pagoRow = $stmtPrueba->get_result()->fetch_assoc();
$stmtPrueba->close();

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
$accion   = 11;
$resultado = 44;
// ✅ Ahora sí es seguro (float garantizado)
$monto_ps_formato = '$' . number_format($monto_ps, 2, '.', ',');
$comentario_parts = [
    "Fecha: '$fecha_ps'",
    "Monto: '$monto_ps_formato'",
    "Folio: '$folio_ps'"
];
$comentario = "Eliminación de Pago | " . implode(" | ", $comentario_parts);

$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s");

// 3. ✅ Prepared Statement: Insertar gestión de eliminación
$stmtGes = $conexion->prepare("CALL SP_GESTION(?, ?, ?, ?, ?, ?)");
if ($stmtGes) {
    $stmtGes->bind_param("iiisss", $u, $id_cuenta_value, $accion, $resultado, $DateAndTime, $comentario);
    $stmtGes->execute();
    $stmtGes->close();
    while ($conexion->more_results()) {
        $conexion->next_result();
    }
}

// 4. ✅ Prepared Statement: Eliminar el pago
$stmtDel = $conexion->prepare("CALL SP_ELIMINAR_PAGO(?)");
if (!$stmtDel) {
    error_log('[del_pag.php] Prepare SP_ELIMINAR_PAGO falló: ' . $conexion->error);
    echo '<script>alert("Error interno al eliminar el pago."); window.location="../../views/clients/datos_personales.php";</script>';
    exit;
}
$stmtDel->bind_param("i", $id);
$actualizar = $stmtDel->execute();
$stmtDel->close();
while ($conexion->more_results()) {
    $conexion->next_result();
}

if ($actualizar) {
    if ($expediente !== '') {
        echo '<script>alert("El pago se eliminó correctamente."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente) . '&buscar=Buscar";</script>';
    } else {
        echo '<script>alert("Pago eliminado. No se pudo obtener el expediente."); window.location="../../views/clients/datos_personales.php";</script>';
    }
} else {
    error_log('[del_pag.php] SP_ELIMINAR_PAGO falló para id=' . $id . ': ' . $conexion->error);
    echo '<script>alert("Error al eliminar el pago."); window.location="../../views/clients/datos_personales.php";</script>';
}