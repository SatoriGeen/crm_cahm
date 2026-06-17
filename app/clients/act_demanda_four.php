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

$contesta        = isset($_POST['CONTESTA_EN_8_DIAS']) ? trim($_POST['CONTESTA_EN_8_DIAS']) : '';
$accionDemanda   = isset($_POST['ACCION']) ? trim($_POST['ACCION']) : '';
$fecha_publi     = isset($_POST['FECHA_PUBLICACION']) ? trim($_POST['FECHA_PUBLICACION']) : '';
$fecha_prom      = isset($_POST['FECHA_PROM_REB']) ? trim($_POST['FECHA_PROM_REB']) : '';
$causaa          = isset($_POST['CAUSA']) ? trim($_POST['CAUSA']) : '';
$fecha_rev_p4    = isset($_POST['FECHA_PROX_REVISION_P4']) ? trim($_POST['FECHA_PROX_REVISION_P4']) : '';
$comentarios_dem4 = isset($_POST['COMENTARIOS_DEM4']) ? trim($_POST['COMENTARIOS_DEM4']) : '';

$flag_four       = "En proceso";

// Formato de fecha seguro
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s");

// --- 2. OBTENER id_cuenta ---
$stmtDem = $conexion->prepare("SELECT id_cuenta FROM DEMANDAS_P4 WHERE ID_DEMANDA = ? LIMIT 1");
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
$stmtOld = $conexion->prepare("SELECT * FROM DEMANDAS_P4 WHERE ID_DEMANDA = ? LIMIT 1");
$stmtOld->bind_param("i", $id_demanda);
$stmtOld->execute();
$rowOld = $stmtOld->get_result()->fetch_assoc();
$stmtOld->close();

$campos = [
    "Contestó 8 días" => ['old' => $rowOld['CONTESTA_EN_8_DIAS'], 'new' => $contesta],
    "Acción" => ['old' => $rowOld['ACCION'], 'new' => $accionDemanda],
    "F. publicación" => ['old' => $rowOld['FECHA_PUBLICACION'], 'new' => $fecha_publi],
    "F. promoción rebeldía" => ['old' => $rowOld['FECHA_PROM_REB'], 'new' => $fecha_prom],
    "Causa" => ['old' => $rowOld['CAUSA'], 'new' => $causaa],
    "Prox. revisión" => ['old' => $rowOld['FECHA_PROX_REVISION_P4'], 'new' => $fecha_rev_p4],
    "Notas" => ['old' => $rowOld['COMENTARIOS_DEM4'], 'new' => $comentarios_dem4]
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
    $comentario = "Actualización Demanda 4 | Sin cambios detectados";
} else {
    $comentario = "Actualización Demanda 4 | " . implode(" | ", $comentario_parts);
}

$accion = 9;
$resultado = 51;

// --- 4. PREPARED STATEMENT: Actualizar Demanda P4 ---
$stmtAct = $conexion->prepare(
    "CALL Actualizar_Demanda_p4(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);
if (!$stmtAct) {
    error_log('[act_demanda_four.php] Prepare CALL falló: ' . $conexion->error);
    die('<script>alert("Error interno."); history.back();</script>');
}

$stmtAct->bind_param(
    "iisssissssss",
    $id_demanda, $id_cuenta_value, $contesta, $accionDemanda, $fecha_publi,
    $u, $DateAndTime, $fecha_rev_p4, $fecha_prom, $causaa, $flag_four, $comentarios_dem4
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
        error_log('[act_demanda_four.php] SP_GESTION falló o fallo general: ' . $conexion->error);
        echo '<script>alert("Error al registrar gestión."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
    }
} else {
    echo '<script>alert("La acción especificada no existe."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
}

mysqli_close($conexion);
