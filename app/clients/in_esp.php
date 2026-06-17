<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Validar sesión
if (!isset($_SESSION['usuario'], $_SESSION['id_usuario'])) {
    http_response_code(403);
    echo '<script>alert("Sesión expirada."); window.location="../../index.php";</script>';
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die('<script>alert("ID inválido."); history.back();</script>');
}

$fecha_inicio = isset($_POST['fecha_inicio']) ? trim($_POST['fecha_inicio']) : '';
$contacto = isset($_POST['contacto']) ? trim($_POST['contacto']) : '';
$estrategia = isset($_POST['estrategia']) ? trim($_POST['estrategia']) : '';
$correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
$tel1 = isset($_POST['telefono1']) ? trim($_POST['telefono1']) : '';
$tel2 = isset($_POST['telefono2']) ? trim($_POST['telefono2']) : '';
$tel3 = isset($_POST['telefono3']) ? trim($_POST['telefono3']) : '';
$tel4 = isset($_POST['telefono4']) ? trim($_POST['telefono4']) : '';
$tel5 = isset($_POST['telefono5']) ? trim($_POST['telefono5']) : '';

// 1. UPDATE en BUSQUEDAS
$stmtUpdate = $conexion->prepare("UPDATE BUSQUEDAS SET fecha_especial=?, contacto=?, estrategia=?, correo_bsq=?, telefono1_bsq=?, telefono2_bsq=?, telefono3_bsq=?, telefono4_bsq=?, telefono5_bsq=? WHERE id_busqueda=?");
if (!$stmtUpdate) {
    die('<script>alert("Error interno."); history.back();</script>');
}

$stmtUpdate->bind_param(
    "sssssssssi",
    $fecha_inicio, $contacto, $estrategia, $correo,
    $tel1, $tel2, $tel3, $tel4, $tel5, $id
);
$updateOk = $stmtUpdate->execute();
$stmtUpdate->close();

// 2. Obtener expediente para redirect
$stmtExp = $conexion->prepare("SELECT expediente_cu FROM vistabusquedas WHERE id_busqueda=? LIMIT 1");
$stmtExp->bind_param("i", $id);
$stmtExp->execute();
$rowExp = $stmtExp->get_result()->fetch_assoc();
$stmtExp->close();

$expediente_cu = $rowExp ? $rowExp['expediente_cu'] : '';

if ($updateOk) {
    echo '<script>alert("La cuenta se agregó a especial."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '&buscar=Buscar";</script>';
} else {
    echo '<script>alert("La cuenta no se pudo agregar a especial."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
}

mysqli_close($conexion);