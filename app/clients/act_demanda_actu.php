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

$nombre_actu = isset($_POST['NOMBRE_ACTUARIO']) ? trim($_POST['NOMBRE_ACTUARIO']) : '';
$tel_actu = isset($_POST['TELEFONO_ACTUARIO']) ? trim($_POST['TELEFONO_ACTUARIO']) : '';
$fecha_cita = isset($_POST['FECHA_CITA']) ? trim($_POST['FECHA_CITA']) : '';
$hora_cita = isset($_POST['HORA']) ? trim($_POST['HORA']) : '';
$fecha_rev_pact = isset($_POST['FECHA_PROX_REVISION_PACT']) ? trim($_POST['FECHA_PROX_REVISION_PACT']) : '';
$fecha_resp_cita = isset($_POST['FECHA_RESPUESTA_CITA']) ? trim($_POST['FECHA_RESPUESTA_CITA']) : '';
$comentarios_demaact = isset($_POST['COMENTARIOS_DEMACT']) ? trim($_POST['COMENTARIOS_DEMACT']) : '';

$flag_one = "En proceso";

// Formato de fecha seguro
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s");

// --- 2. OBTENER id_cuenta ---
$stmtDem = $conexion->prepare("SELECT id_cuenta FROM DEMANDAS_PACT WHERE ID_DEMANDA = ? LIMIT 1");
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
    "Nombre actuario" => $nombre_actu,
    "Teléfono actuario" => $tel_actu,
    "Fecha de cita" => $fecha_cita,
    "Hora de cita" => $hora_cita,
    "Fecha de próxima revisión" => $fecha_rev_pact,
    "Fecha de respuesta de cita" => $fecha_resp_cita,
    "Comentarios" => $comentarios_demaact
];

$comentario_parts = [];
foreach ($campos as $etiqueta => $valor) {
    if (!empty($valor)) {
        $comentario_parts[] = "$etiqueta: $valor";
    }
}
$comentario = implode(", ", $comentario_parts);

$accion = 9;
$resultado = 48;

// --- 4. PREPARED STATEMENT: Actualizar Demanda PACT ---
$stmtAct = $conexion->prepare(
    "CALL Actualizar_Demanda_pact(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);
if (!$stmtAct) {
    error_log('[act_demanda_actu.php] Prepare CALL falló: ' . $conexion->error);
    die('<script>alert("Error interno."); history.back();</script>');
}

$stmtAct->bind_param(
    "iissssisssss",
    $id_demanda, $id_cuenta_value, $nombre_actu, $tel_actu, $fecha_cita,
    $hora_cita, $u, $DateAndTime, $fecha_rev_pact, $fecha_resp_cita, $flag_one, $comentarios_demaact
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
        error_log('[act_demanda_actu.php] SP_GESTION falló o fallo general: ' . $conexion->error);
        echo '<script>alert("Error al registrar gestión."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
    }
} else {
    echo '<script>alert("La acción especificada no existe."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
}

mysqli_close($conexion);
