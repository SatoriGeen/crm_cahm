<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Validar sesión y rol admin
if (!isset($_SESSION['rol'], $_SESSION['estado']) || (int)$_SESSION['estado'] !== 1 || (int)$_SESSION['rol'] !== 1) {
    echo '<script>alert("Sin permisos."); window.location="../../views/users/rol.php";</script>';
    exit;
}

if (isset($_POST['update'])) {
    $id  = isset($_GET['id'])   ? (int)$_GET['id']   : 0;
    $rol = isset($_POST['rol']) ? trim($_POST['rol']) : '';

    if ($id <= 0 || empty($rol)) {
        echo '<script>alert("Datos inválidos."); history.back();</script>';
        exit;
    }

    // ✅ Prepared Statement para SP_UP_ROL
    $stmt = $conexion->prepare("CALL SP_UP_ROL(?, ?)");
    if (!$stmt) {
        error_log('[up_rol.php] Prepare SP_UP_ROL falló: ' . $conexion->error);
        echo '<script>alert("Error interno."); history.back();</script>';
        exit;
    }
    $stmt->bind_param("is", $id, $rol);
    $ok = $stmt->execute();
    $stmt->close();
    while ($conexion->more_results()) {
        $conexion->next_result();
    }

    if ($ok) {
        echo '<script>alert("Datos actualizados correctamente."); window.location="../../views/users/rol.php";</script>';
    } else {
        error_log('[up_rol.php] SP_UP_ROL falló para id=' . $id . ': ' . $conexion->error);
        echo '<script>alert("Ocurrió un error."); window.location="../../views/users/rol.php";</script>';
    }
}