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

$previene = isset($_POST['PREVIENE']) ? trim($_POST['PREVIENE']) : '';
$causa = isset($_POST['CAUSA']) ? trim($_POST['CAUSA']) : '';
$exhorto = isset($_POST['EXHORTO']) ? trim($_POST['EXHORTO']) : '';
$lugar = isset($_POST['LUGAR']) ? trim($_POST['LUGAR']) : '';
$juzgado = isset($_POST['JUZGADO']) ? trim($_POST['JUZGADO']) : '';
$exp_exhorto = isset($_POST['EXPEDIENTE_EXHORTO']) ? trim($_POST['EXPEDIENTE_EXHORTO']) : '';
$fecha_in_exhorto = isset($_POST['FECHA_IN_EXHORTO']) ? trim($_POST['FECHA_IN_EXHORTO']) : '';
$fecha_resp_causa = isset($_POST['FECHA_RESPUESTA_CAUSA']) ? trim($_POST['FECHA_RESPUESTA_CAUSA']) : '';
$comentario_dem = isset($_POST['COMENTARIO_DEM']) ? trim($_POST['COMENTARIO_DEM']) : '';
$fecha_rev_p2 = isset($_POST['FECHA_PROX_REVISION_P2']) ? trim($_POST['FECHA_PROX_REVISION_P2']) : '';
$ced = isset($_POST['FECHA_CEDULA']) ? trim($_POST['FECHA_CEDULA']) : '';
$fin_exhorto = isset($_POST['FIN_EXHORTO']) ? trim($_POST['FIN_EXHORTO']) : '';
$fecha_cita_folio = isset($_POST['FECHA_CITA_FOLIO']) ? trim($_POST['FECHA_CITA_FOLIO']) : '';
$folio_cita = isset($_POST['FOLIO_CITA']) ? trim($_POST['FOLIO_CITA']) : '';
$comentarios_dem2 = isset($_POST['COMENTARIOS_DEM2']) ? trim($_POST['COMENTARIOS_DEM2']) : '';

$flag_two = "En proceso";

// Formato de fecha seguro para MySQL
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s");

// --- 2. OBTENER id_cuenta ---
$stmtDem = $conexion->prepare("SELECT id_cuenta FROM DEMANDAS_P2 WHERE ID_DEMANDA = ? LIMIT 1");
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

// --- 3. OBTENER DATOS ANTERIORES PARA COMPARACIÓN ---
$stmtOld = $conexion->prepare("SELECT * FROM DEMANDAS_P2 WHERE ID_DEMANDA = ? LIMIT 1");
$stmtOld->bind_param("i", $id_demanda);
$stmtOld->execute();
$rowOld = $stmtOld->get_result()->fetch_assoc();
$stmtOld->close();

$campos = [
    "Previene" => ['old' => $rowOld['PREVIENE'], 'new' => $previene],
    "Causa" => ['old' => $rowOld['CAUSA'], 'new' => $causa],
    "Fecha respuesta" => ['old' => $rowOld['FECHA_RESPUESTA_CAUSA'], 'new' => $fecha_resp_causa],
    "Comentario demanda" => ['old' => $rowOld['COMENTARIO_DEM'], 'new' => $comentario_dem],
    "Exhorto" => ['old' => $rowOld['EXHORTO'], 'new' => $exhorto],
    "Expediente exhorto" => ['old' => $rowOld['EXPEDIENTE_EXHORTO'], 'new' => $exp_exhorto],
    "Fecha in exhorto" => ['old' => $rowOld['FECHA_IN_EXHORTO'], 'new' => $fecha_in_exhorto],
    "Fin exhorto" => ['old' => $rowOld['FIN_EXHORTO'], 'new' => $fin_exhorto],
    "Fecha cédula" => ['old' => $rowOld['FECHA_CEDULA'], 'new' => $ced],
    "Fecha cita folio" => ['old' => $rowOld['FECHA_CITA_FOLIO'], 'new' => $fecha_cita_folio],
    "Folio cita" => ['old' => $rowOld['FOLIO_CITA'], 'new' => $folio_cita],
    "Lugar exhorto" => ['old' => $rowOld['LUGAR'], 'new' => $lugar],
    "Juzgado exhorto" => ['old' => $rowOld['JUZGADO'], 'new' => $juzgado],
    "Prox. revisión" => ['old' => $rowOld['FECHA_PROX_REVISION_P2'], 'new' => $fecha_rev_p2],
    "Notas" => ['old' => $rowOld['COMENTARIOS_DEM2'], 'new' => $comentarios_dem2]
];

$comentario_parts = [];
foreach ($campos as $etiqueta => $valores) {
    $old_val = trim((string)($valores['old'] ?? ''));
    $new_val = trim((string)$valores['new']);
    if ($old_val !== $new_val) {
        $old_val_str = $old_val === '' ? 'N/A' : $old_val;
        $new_val_str = $new_val === '' ? 'N/A' : $new_val;
        $comentario_parts[] = "$etiqueta: '$old_val_str' -> '$new_val_str'";
    }
}

if (empty($comentario_parts)) {
    $comentario = "Actualización Demanda 2 | Sin cambios detectados";
} else {
    $comentario = "Actualización Demanda 2 | " . implode(" | ", $comentario_parts);
}

$accion = 9;
$resultado = 47;

// --- 4. PREPARED STATEMENT: Actualizar Demanda P2 ---
$stmtAct = $conexion->prepare(
    "CALL Actualizar_Demanda_p2(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);
if (!$stmtAct) {
    error_log('[act_demanda_two.php] Prepare CALL falló: ' . $conexion->error);
    die('<script>alert("Error interno."); history.back();</script>');
}

$stmtAct->bind_param(
    "iisssssssssissssssss",
    $id_demanda, $id_cuenta_value, $previene, $causa, $exhorto, $lugar, $juzgado, $exp_exhorto,
    $fecha_in_exhorto, $fecha_resp_causa, $comentario_dem, $u, $DateAndTime, $fecha_rev_p2,
    $ced, $flag_two, $fecha_cita_folio, $folio_cita, $comentarios_dem2, $fin_exhorto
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
        error_log('[act_demanda_two.php] SP_GESTION falló o fallo general: ' . $conexion->error);
        echo '<script>alert("Error al registrar gestión."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
    }
} else {
    echo '<script>alert("La acción especificada no existe."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
}

mysqli_close($conexion);
