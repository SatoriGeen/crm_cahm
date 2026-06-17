<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Validar sesión y rol admin
if (!isset($_SESSION['rol'], $_SESSION['estado']) || (int)$_SESSION['estado'] !== 1 || (int)$_SESSION['rol'] !== 1) {
    echo '<script>alert("Sin permisos."); window.location="../../views/users/users.php";</script>';
    exit;
}

if (isset($_POST['update'])) {
    $id      = isset($_GET['id'])       ? (int)$_GET['id']      : 0;
    $usuario   = isset($_POST['usuario'])   ? trim($_POST['usuario'])   : '';
    $nombre    = isset($_POST['nombre'])    ? trim($_POST['nombre'])    : '';
    $apellidop = isset($_POST['apellidop']) ? trim($_POST['apellidop']) : '';
    $apellidom = isset($_POST['apellidom']) ? trim($_POST['apellidom']) : '';
    $curp      = isset($_POST['curp'])      ? strtoupper(trim($_POST['curp'])) : '';
    $rfc       = isset($_POST['rfc'])       ? strtoupper(trim($_POST['rfc']))  : '';
    $cuentab   = isset($_POST['cuentab'])   ? trim($_POST['cuentab'])   : '';
    $salario   = isset($_POST['salario'])   ? (float)str_replace(',', '', $_POST['salario']) : 0.0;

    if ($id <= 0 || empty($usuario)) {
        echo '<script>alert("Datos inválidos."); history.back();</script>';
        exit;
    }

    // ✅ Prepared Statement para el stored procedure de actualización
    $stmt = $conexion->prepare("CALL SP_UP_USUARIO(?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        error_log('[up_user.php] Prepare SP_UP_USUARIO falló: ' . $conexion->error);
        echo '<script>alert("Error interno."); history.back();</script>';
        exit;
    }
    $stmt->bind_param("isssssssd", $id, $usuario, $nombre, $apellidop, $apellidom, $curp, $rfc, $cuentab, $salario);
    $ok = $stmt->execute();
    $stmt->close();
    while ($conexion->more_results()) {
        $conexion->next_result();
    }

    if ($ok) {
        echo '<script>alert("Datos actualizados correctamente."); window.location="../../views/users/users.php";</script>';
    } else {
        error_log('[up_user.php] SP_UP_USUARIO falló para id=' . $id . ': ' . $conexion->error);
        echo '<script>alert("Ocurrió un error."); window.location="../../views/users/users.php";</script>';
    }
}
