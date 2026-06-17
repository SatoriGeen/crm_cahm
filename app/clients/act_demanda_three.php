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
$usuario = $_SESSION['usuario'];

// --- 1. RECEPCIÓN Y VALIDACIÓN ---
$id_demanda = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id_demanda <= 0) {
    echo '<script>alert("ID de demanda inválido."); history.back();</script>';
    exit;
}

$notificado = isset($_POST['NOTIFICADO']) ? trim($_POST['NOTIFICADO']) : '';
$causa = isset($_POST['CAUSA']) ? trim($_POST['CAUSA']) : '';
$carta_cont = isset($_POST['CARTA_CONTACTO']) ? trim($_POST['CARTA_CONTACTO']) : '';
$acuerdo_act = isset($_POST['ACUERDO_ACTUARIO']) ? trim($_POST['ACUERDO_ACTUARIO']) : '';
$tipo_conv = isset($_POST['TIPO_CONVENIO_P3']) ? trim($_POST['TIPO_CONVENIO_P3']) : '';
$fecha_rev_p3 = isset($_POST['FECHA_PROX_REVISION_P3']) ? trim($_POST['FECHA_PROX_REVISION_P3']) : '';
$comentarios_dem3 = isset($_POST['COMENTARIOS_DEM3']) ? trim($_POST['COMENTARIOS_DEM3']) : '';

$flag_three = "En proceso";

// Formato de fecha seguro
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s");

// --- 2. OBTENER id_cuenta ---
$stmtDem = $conexion->prepare("SELECT id_cuenta FROM DEMANDAS_P3 WHERE ID_DEMANDA = ? LIMIT 1");
$stmtDem->bind_param("i", $id_demanda);
$stmtDem->execute();
$rowDem = $stmtDem->get_result()->fetch_assoc();
$stmtDem->close();

if (!$rowDem) {
    die('<script>alert("El registro de demanda no existe."); history.back();</script>');
}

$id_cuenta_value = (int)$rowDem['id_cuenta'];

// Obtener expediente
$stmtCu = $conexion->prepare("SELECT expediente_cu FROM CUENTAS WHERE id_cuenta = ? LIMIT 1");
$stmtCu->bind_param("i", $id_cuenta_value);
$stmtCu->execute();
$rowCu = $stmtCu->get_result()->fetch_assoc();
$stmtCu->close();

if (!$rowCu) {
    die('<script>alert("Error al obtener el expediente."); history.back();</script>');
}
$expediente_cu = $rowCu['expediente_cu'];

// --- 3. COMENTARIO PARA GESTIÓN ---
$campos = [
    "Se notifica" => $notificado,
    "Causa" => $causa,
    "Se deja carta" => $carta_cont,
    "Acuerdo con actuario" => $acuerdo_act,
    "Tipo convenio" => $tipo_conv,
    "Fecha de próxima revisión" => $fecha_rev_p3,
    "Comentarios" => $comentarios_dem3
];

$comentario_parts = [];
foreach ($campos as $etiqueta => $valor) {
    if (!empty($valor)) {
        $comentario_parts[] = "$etiqueta: $valor";
    }
}
$comentario = implode(", ", $comentario_parts);

$accion = 9;
$resultado = 49;

// --- 4. PREPARED STATEMENT: Actualizar Demanda P3 ---
$stmtAct = $conexion->prepare(
    "CALL Actualizar_Demanda_p3(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);
if (!$stmtAct) {
    error_log('[act_demanda_three.php] Prepare CALL falló: ' . $conexion->error);
    die('<script>alert("Error interno."); history.back();</script>');
}

$stmtAct->bind_param(
    "iisssissssss",
    $id_demanda, $id_cuenta_value, $notificado, $causa, $u, $DateAndTime,
    $carta_cont, $acuerdo_act, $fecha_rev_p3, $tipo_conv, $flag_three, $comentarios_dem3
);

$ok = $stmtAct->execute();
$stmtAct->close();
while ($conexion->more_results()) {
    $conexion->next_result();
}

// --- 5. INSERTAR GESTIÓN ---
$stmtCheck = $conexion->prepare("SELECT id_accion FROM ACCIONES WHERE id_accion = ? LIMIT 1");
$stmtCheck->bind_param("i", $accion);
$stmtCheck->execute();
$exists = $stmtCheck->get_result()->num_rows;
$stmtCheck->close();

if ($exists > 0) {
    $stmtGes = $conexion->prepare("CALL SP_GESTION(?, ?, ?, ?, ?, ?)");
    $stmtGes->bind_param("iiisss", $u, $id_cuenta_value, $accion, $resultado, $DateAndTime, $comentario);
    $inserta = $stmtGes->execute();
    $stmtGes->close();
    while ($conexion->more_results()) {
        $conexion->next_result();
    }

    if ($inserta && $ok) {
        echo '<script>alert("Se registró correctamente."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '&buscar=Buscar";</script>';
    } else {
        error_log('[act_demanda_three.php] SP_GESTION falló o fallo general: ' . $conexion->error);
        echo '<script>alert("Error al registrar gestión."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
    }
} else {
    echo '<script>alert("La acción especificada no existe."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
}

mysqli_close($conexion);
