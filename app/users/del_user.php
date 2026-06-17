<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Validar sesión y que sea administrador (rol 1)
if (!isset($_SESSION['rol'], $_SESSION['estado']) || (int)$_SESSION['estado'] !== 1 || (int)$_SESSION['rol'] !== 1) {
    echo '<script>alert("Sin permisos."); window.location="../../views/users/users.php";</script>';
    exit;
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    if ($id <= 0) {
        echo '<script>alert("ID inválido."); window.location="../../views/users/users.php";</script>';
        exit;
    }

    // ✅ Prepared Statement — previene borrar al admin con id=1' OR '1'='1
    $stmt = $conexion->prepare("DELETE FROM USUARIOS WHERE id_usuario = ?");
    if (!$stmt) {
        error_log('[del_user.php] Prepare DELETE falló: ' . $conexion->error);
        echo '<script>alert("Error interno."); window.location="../../views/users/users.php";</script>';
        exit;
    }
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();

    if ($ok && $conexion->affected_rows > 0) {
        echo '<script>alert("Usuario eliminado correctamente."); window.location="../../views/users/users.php";</script>';
    } else {
        echo '<script>alert("No se pudo eliminar el usuario o no existe."); window.location="../../views/users/users.php";</script>';
    }
} else {
    echo '<script>alert("El dato no existe."); window.location="../../views/users/users.php";</script>';
}
