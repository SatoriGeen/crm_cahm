<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Validar sesión (Este script no requiere ID pero sí sesión)
if (!isset($_SESSION['usuario'], $_SESSION['id_usuario'])) {
    http_response_code(403);
    echo '<script>alert("Sesión expirada."); window.location="../../index.php";</script>';
    exit;
}

if (isset($_POST['update'])) {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $clave = isset($_POST['clave']) ? trim($_POST['clave']) : '';

    $stmtRe = $conexion->prepare("CALL SP_IN_RE(?, ?)");
    if (!$stmtRe) {
        die('<script>alert("Error interno."); history.back();</script>');
    }

    $stmtRe->bind_param("ss", $name, $clave);
    $ok = $stmtRe->execute();
    $stmtRe->close();

    if ($ok) {
        echo '<script>alert("Los datos se registraron."); window.location="../../views/clients/resultado.php";</script>';
    } else {
        echo '<script>alert("No se pudo registrar."); window.location="../../views/clients/resultado.php";</script>';
    }
} else {
    print("No puedes insertar datos tramposo :)");
}
