<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Validar sesión activa
if (!isset($_SESSION['rol'], $_SESSION['estado']) || (int)$_SESSION['estado'] !== 1) {
    http_response_code(403);
    echo '<script>alert("Sesión expirada."); window.location="../../index.php";</script>';
    exit;
}

// ✅ Solo administradores (rol 1) pueden cambiar contraseñas de otros usuarios
if ((int)$_SESSION['rol'] !== 1) {
    echo '<script>alert("Sin permisos para cambiar contraseñas."); window.location="../../views/users/users.php";</script>';
    exit;
}

if (isset($_POST['up'])) {
    $id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $pass = isset($_POST['password']) ? $_POST['password'] : '';

    // Validaciones de negocio
    if ($id <= 0) {
        echo '<script>alert("ID de usuario inválido."); history.back();</script>';
        exit;
    }
    if (strlen($pass) < 6) {
        echo '<script>alert("La contraseña debe tener al menos 6 caracteres."); history.back();</script>';
        exit;
    }

    // ✅ Hash seguro con BCRYPT y costo 12
    $hash = password_hash($pass, PASSWORD_BCRYPT, ['cost' => 12]);

    // ✅ Prepared Statement — elimina SQL Injection
    $stmt = $conexion->prepare("UPDATE USUARIOS SET password_u = ? WHERE id_usuario = ?");
    if (!$stmt) {
        error_log('[pass_user.php] Prepare UPDATE falló: ' . $conexion->error);
        echo '<script>alert("Error interno."); history.back();</script>';
        exit;
    }
    $stmt->bind_param("si", $hash, $id);
    $ok = $stmt->execute();
    $stmt->close();

    if ($ok) {
        echo '<script>alert("Contraseña actualizada correctamente."); window.location="../../views/users/users.php";</script>';
    } else {
        error_log('[pass_user.php] UPDATE falló para id_usuario=' . $id . ': ' . $conexion->error);
        echo '<script>alert("Ocurrió un error al actualizar."); history.back();</script>';
    }
}
