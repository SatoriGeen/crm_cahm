<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Validar sesión
if (!isset($_SESSION['usuario'], $_SESSION['id_usuario'])) {
    http_response_code(403);
    echo '<script>alert("Sesión expirada."); window.location="../../index.php";</script>';
    exit;
}

// ✅ Validar Rol para borrado
if (!isset($_SESSION['rol']) || (int)$_SESSION['rol'] !== 1) {
    echo '<script>alert("No tienes permisos suficientes para borrar búsquedas."); history.back();</script>';
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    echo '<script>alert("ID inválido."); window.location="../../views/historicos/bsq_his.php";</script>';
    exit;
}

$stmtDel = $conexion->prepare("CALL SP_DEL_BSQ(?)");
$stmtDel->bind_param("i", $id);
$ok = $stmtDel->execute();
$stmtDel->close();

if ($ok) {
    echo '<script>alert("Datos borrados con éxito."); window.location="../../views/historicos/bsq_his.php";</script>';
} else {
    echo '<script>alert("Ocurrió un error."); window.location="../../views/historicos/bsq_his.php";</script>';
}

mysqli_close($conexion);