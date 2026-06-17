<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Validar sesión
if (!isset($_SESSION['usuario'], $_SESSION['id_usuario'])) {
    http_response_code(403);
    echo '<script>alert("Sesión expirada."); window.location="../../index.php";</script>';
    exit;
}

$u = (int)$_SESSION['id_usuario'];
$id_cuenta = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$accion = 7;
$resultado = isset($_POST['resultado']) ? (int)$_POST['resultado'] : 0;

if ($id_cuenta <= 0 || $resultado <= 0) {
    die('<script>alert("Datos inválidos."); history.back();</script>');
}

$institucion = isset($_POST['institucion']) ? trim($_POST['institucion']) : '';
$curp = isset($_POST['curp']) ? trim($_POST['curp']) : '';
$nss = isset($_POST['nss']) ? trim($_POST['nss']) : '';
$fecha_alta = isset($_POST['fecha_alta']) ? trim($_POST['fecha_alta']) : '';
$fecha_baja = isset($_POST['fecha_baja']) ? trim($_POST['fecha_baja']) : '';
$salario_diario = isset($_POST['salario_diario']) ? trim($_POST['salario_diario']) : '';

$salario_diario_val = floatval($salario_diario);
$salario_mensual_val = $salario_diario_val * 30;
$salario_mensual = (string)$salario_mensual_val;

$beneficiario1 = isset($_POST['beneficiario1']) ? trim($_POST['beneficiario1']) : '';
$beneficiario2 = isset($_POST['beneficiario2']) ? trim($_POST['beneficiario2']) : '';
$beneficiario3 = isset($_POST['beneficiario3']) ? trim($_POST['beneficiario3']) : '';
$beneficiario4 = isset($_POST['beneficiario4']) ? trim($_POST['beneficiario4']) : '';
$beneficiario5 = isset($_POST['beneficiario5']) ? trim($_POST['beneficiario5']) : '';
$compania = isset($_POST['compania']) ? trim($_POST['compania']) : '';
$calle = isset($_POST['calle']) ? trim($_POST['calle']) : '';
$num_ext = isset($_POST['num_ext']) ? trim($_POST['num_ext']) : '';
$num_int = isset($_POST['num_int']) ? trim($_POST['num_int']) : '';
$colonia = isset($_POST['colonia']) ? trim($_POST['colonia']) : '';
$cp = isset($_POST['cp']) ? trim($_POST['cp']) : '';
$municipio = isset($_POST['municipio']) ? trim($_POST['municipio']) : '';
$estado = isset($_POST['estado']) ? trim($_POST['estado']) : '';

$horario1_fecha1 = isset($_POST['horario1_fecha1']) ? trim($_POST['horario1_fecha1']) : '';
$horario1_fecha2 = isset($_POST['horario1_fecha2']) ? trim($_POST['horario1_fecha2']) : '';
$horario1_dia1 = isset($_POST['horario1_dia1']) ? trim($_POST['horario1_dia1']) : '';
$horario1_dia2 = isset($_POST['horario1_dia2']) ? trim($_POST['horario1_dia2']) : '';
$horario2_fecha1 = isset($_POST['horario2_fecha1']) ? trim($_POST['horario2_fecha1']) : '';
$horario2_dia1 = isset($_POST['horario2_dia1']) ? trim($_POST['horario2_dia1']) : '';
$horario2_dia2 = isset($_POST['horario2_dia2']) ? trim($_POST['horario2_dia2']) : '';
$horario3_fecha1 = isset($_POST['horario3_fecha1']) ? trim($_POST['horario3_fecha1']) : '';
$horario3_dia1 = isset($_POST['horario3_dia1']) ? trim($_POST['horario3_dia1']) : '';
$horario3_dia2 = isset($_POST['horario3_dia2']) ? trim($_POST['horario3_dia2']) : '';

$horario = "";
if (!empty($horario1_fecha1)) {
    $horario .= "$horario1_fecha1 A $horario1_fecha2  $horario1_dia1 A $horario1_dia2";
}
if (!empty($horario2_fecha1)) {
    $horario .= " $horario2_fecha1 $horario2_dia1 A $horario2_dia2";
}
if (!empty($horario3_fecha1)) {
    $horario .= " $horario3_fecha1 $horario3_dia1 A $horario3_dia2";
}
$horario = trim($horario);

$telefono1 = isset($_POST['telefono1']) ? trim($_POST['telefono1']) : '';
$telefono2 = isset($_POST['telefono2']) ? trim($_POST['telefono2']) : '';
$telefono3 = isset($_POST['telefono3']) ? trim($_POST['telefono3']) : '';
$telefono4 = isset($_POST['telefono4']) ? trim($_POST['telefono4']) : '';
$telefono5 = isset($_POST['telefono5']) ? trim($_POST['telefono5']) : '';
$telefono6 = isset($_POST['telefono6']) ? trim($_POST['telefono6']) : '';
$telefono7 = isset($_POST['telefono7']) ? trim($_POST['telefono7']) : '';
$telefono8 = isset($_POST['telefono8']) ? trim($_POST['telefono8']) : '';
$telefono9 = isset($_POST['telefono9']) ? trim($_POST['telefono9']) : '';
$telefono10 = isset($_POST['telefono10']) ? trim($_POST['telefono10']) : '';

$extension = isset($_POST['extension']) ? trim($_POST['extension']) : '';
$correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
$comentario = isset($_POST['comentario']) ? trim($_POST['comentario']) : '';
$entidad = isset($_POST['entidad']) ? trim($_POST['entidad']) : '';
$link = isset($_POST['link']) ? trim($_POST['link']) : '';

function addFieldIfNotEmpty_bsq(string $label, string $value): string {
    return !empty(trim($value)) ? "$label: '$value'" : "";
}

$comentario_parts = array_filter([
    addFieldIfNotEmpty_bsq("Institución", $institucion),
    addFieldIfNotEmpty_bsq("CURP", $curp),
    addFieldIfNotEmpty_bsq("NSS", $nss),
    addFieldIfNotEmpty_bsq("Fecha alta", $fecha_alta),
    addFieldIfNotEmpty_bsq("Fecha baja", $fecha_baja),
    addFieldIfNotEmpty_bsq("Salario diario", $salario_diario),
    addFieldIfNotEmpty_bsq("Salario mensual", $salario_mensual),
    addFieldIfNotEmpty_bsq("Compañia", $compania),
    addFieldIfNotEmpty_bsq("Calle", $calle),
    addFieldIfNotEmpty_bsq("Colonia", $colonia),
    addFieldIfNotEmpty_bsq("Municipio", $municipio),
    addFieldIfNotEmpty_bsq("Estado", $estado),
    addFieldIfNotEmpty_bsq("Teléfono 1", $telefono1),
    addFieldIfNotEmpty_bsq("Correo", $correo),
    addFieldIfNotEmpty_bsq("Entidad", $entidad),
    addFieldIfNotEmpty_bsq("Notas", $comentario),
]);

$comentario_compuesto = "Nueva Búsqueda | " . implode(" | ", $comentario_parts);

$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s");

// Obtener expediente_cu para el alert final
$stmtExp = $conexion->prepare("SELECT expediente_cu FROM CUENTAS WHERE id_cuenta = ? LIMIT 1");
$stmtExp->bind_param("i", $id_cuenta);
$stmtExp->execute();
$rowExp = $stmtExp->get_result()->fetch_assoc();
$stmtExp->close();

$expediente_cu = $rowExp ? $rowExp['expediente_cu'] : '';

// 1. INSERCIÓN DE BÚSQUEDA
$stmtBusq = $conexion->prepare("CALL SP_BUSQUEDA(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
if (!$stmtBusq) {
    die('<script>alert("Error interno."); history.back();</script>');
}

$stmtBusq->bind_param(
    "iiiisssssssssssssssssssssssssssssssssssss",
    $u, $id_cuenta, $accion, $resultado, $institucion, $curp, $nss, $fecha_alta, $fecha_baja,
    $salario_diario, $salario_mensual, $beneficiario1, $beneficiario2, $beneficiario3, $beneficiario4,
    $beneficiario5, $compania, $calle, $num_ext, $num_int, $colonia, $cp, $municipio, $estado,
    $horario, $telefono1, $telefono2, $telefono3, $telefono4, $telefono5, $telefono6, $telefono7,
    $telefono8, $telefono9, $telefono10, $extension, $correo, $DateAndTime, $comentario, $entidad, $link
);
$ok = $stmtBusq->execute();
$stmtBusq->close();
while ($conexion->more_results()) { $conexion->next_result(); }

if (!$ok) {
    echo '<script>alert("La búsqueda no se pudo registrar."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
    exit;
}

// 2. GESTIÓN
$com_gest = ($resultado != 20) ? $comentario : $comentario_compuesto;

$stmtGes = $conexion->prepare("CALL SP_GESTION(?,?,?,?,?,?)");
$stmtGes->bind_param("iiiiss", $u, $id_cuenta, $accion, $resultado, $DateAndTime, $com_gest);
$gesOk = $stmtGes->execute();
$stmtGes->close();
while ($conexion->more_results()) { $conexion->next_result(); }

if ($gesOk) {
    echo '<script>alert("La búsqueda se registró."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '&buscar=Buscar";</script>';
} else {
    echo '<script>alert("La búsqueda se guardó, pero la gestión falló."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
}

mysqli_close($conexion);