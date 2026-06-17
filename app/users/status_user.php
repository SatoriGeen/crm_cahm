<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Validar sesión y rol admin
if (!isset($_SESSION['rol'], $_SESSION['estado']) || (int)$_SESSION['estado'] !== 1 || (int)$_SESSION['rol'] !== 1) {
    echo '<script>alert("Sin permisos."); window.location="../../views/users/users.php";</script>';
    exit;
}

if (isset($_POST['up'])) {
    $id     = isset($_GET['id'])       ? (int)$_GET['id']        : 0;
    $status = isset($_POST['status'])  ? (int)$_POST['status']   : 0;

    if ($id <= 0) {
        echo '<script>alert("ID de usuario inválido."); history.back();</script>';
        exit;
    }

    // ✅ Prepared Statement en UPDATE
    $stmt = $conexion->prepare("UPDATE USUARIOS SET activo_u = ? WHERE id_usuario = ?");
    if (!$stmt) {
        error_log('[status_user.php] Prepare UPDATE falló: ' . $conexion->error);
        echo '<script>alert("Error interno."); history.back();</script>';
        exit;
    }
    $stmt->bind_param("ii", $status, $id);
    $ok = $stmt->execute();
    $stmt->close();

    if ($ok) {
        echo '<script>alert("Estado actualizado correctamente."); window.location="../../views/users/users.php";</script>';
    } else {
        error_log('[status_user.php] UPDATE falló para id=' . $id . ': ' . $conexion->error);
        echo '<script>alert("Ocurrió un error."); window.location="../../views/users/users.php";</script>';
    }
}
