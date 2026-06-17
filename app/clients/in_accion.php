<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Validar sesión
if (!isset($_SESSION['usuario'], $_SESSION['id_usuario'])) {
    http_response_code(403);
    echo '<script>alert("Sesión expirada."); window.location="../../index.php";</script>';
    exit;
}

if (isset($_POST['update'])) {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $clave = isset($_POST['clave']) ? trim($_POST['clave']) : '';

    $stmtAc = $conexion->prepare("CALL SP_IN_AC(?, ?)");
    if (!$stmtAc) {
        die('<script>alert("Error interno."); history.back();</script>');
    }

    $stmtAc->bind_param("ss", $name, $clave);
    $ok = $stmtAc->execute();
    $stmtAc->close();

    if ($ok) {
        echo '<script>alert("Los datos se registraron."); window.location="../../views/clients/acciones.php";</script>';
    } else {
        echo '<script>alert("No se pudo registrar."); window.location="../../views/clients/acciones.php";</script>';
    }
} else {
    print("No puedes insertar datos tramposo :)");
}
