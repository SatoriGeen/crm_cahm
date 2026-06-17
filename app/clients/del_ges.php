<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Validar sesión obligatoria
if (!isset($_SESSION['usuario'], $_SESSION['id_usuario'])) {
    http_response_code(403);
    echo '<script>alert("Sesión expirada."); window.location="../../index.php";</script>';
    exit;
}

// ✅ Validar Rol (El borrado de gestión solo debería permitirlo el SuperAdministrador o los roles autorizados)
if (!isset($_SESSION['rol']) || (int)$_SESSION['rol'] !== 1) {
    echo '<script>alert("No tienes permisos suficientes para eliminar gestiones."); history.back();</script>';
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    echo '<script>alert("ID de gestión inválido."); window.location="../../views/clients/datos_personales.php";</script>';
    exit;
}

// 1. Obtener id_cuenta asociado a la gestión
$stmtGes = $conexion->prepare("SELECT id_cuenta FROM GESTIONES WHERE id_gestion = ? LIMIT 1");
$stmtGes->bind_param("i", $id);
$stmtGes->execute();
$rowGes = $stmtGes->get_result()->fetch_assoc();
$stmtGes->close();

if (!$rowGes) {
    die('<script>alert("Gestión no encontrada."); window.location="../../views/clients/datos_personales.php";</script>');
}

$id_cuenta_value = (int)$rowGes['id_cuenta'];

// 2. Obtener expediente de la cuenta
$stmtCu = $conexion->prepare("SELECT expediente_cu FROM CUENTAS WHERE id_cuenta = ? LIMIT 1");
$stmtCu->bind_param("i", $id_cuenta_value);
$stmtCu->execute();
$rowCu = $stmtCu->get_result()->fetch_assoc();
$stmtCu->close();

$expediente = $rowCu ? $rowCu['expediente_cu'] : '';

// 3. Eliminar Gestión (Prepared Statement)
$stmtDel = $conexion->prepare("CALL SP_ELIMINAR_GESTION(?)");
$stmtDel->bind_param("i", $id);
$deleteOk = $stmtDel->execute();
$stmtDel->close();

if ($deleteOk) {
    if ($expediente !== '') {
        echo '<script>alert("La gestión se eliminó correctamente."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente) . '&buscar=Buscar";</script>';
    } else {
        echo '<script>alert("La gestión se eliminó correctamente, pero no se encontró el expediente asociado."); window.location="../../views/clients/datos_personales.php";</script>';
    }
} else {
    echo '<script>alert("Error al eliminar la gestión."); window.location="../../views/clients/datos_personales.php";</script>';
}

mysqli_close($conexion);