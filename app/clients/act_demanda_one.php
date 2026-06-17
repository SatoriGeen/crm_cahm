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

$tipo_procedimiento = isset($_POST['TIPO_PROCEDIMIENTO']) ? trim($_POST['TIPO_PROCEDIMIENTO']) : '';
$proceso = isset($_POST['PROCESO']) ? trim($_POST['PROCESO']) : '';
$fecha_de_ingreso = isset($_POST['FECHA_DE_INGRESO']) ? trim($_POST['FECHA_DE_INGRESO']) : '';
$juzgado_de_ingreso = isset($_POST['JUZGADO_DE_INGRESO']) ? trim($_POST['JUZGADO_DE_INGRESO']) : '';
$expediente = isset($_POST['EXPEDIENTE']) ? trim($_POST['EXPEDIENTE']) : '';
$lugar_ingreso = isset($_POST['LUGAR_DE_INGRESO']) ? trim($_POST['LUGAR_DE_INGRESO']) : '';
$actor = isset($_POST['ACTOR_DEM']) ? trim($_POST['ACTOR_DEM']) : '';
$fecha_audiencia = isset($_POST['FECHA_AUDICENCIA']) ? trim($_POST['FECHA_AUDICENCIA']) : '';
$hora_ja = isset($_POST['HORA_JA']) ? trim($_POST['HORA_JA']) : '';
$lic_cargo = isset($_POST['LIC_A_CARGO']) ? trim($_POST['LIC_A_CARGO']) : '';
$abogado_encargado = isset($_POST['ABOGADO_ASIGNADO']) ? trim($_POST['ABOGADO_ASIGNADO']) : '';
$direccion_esc = isset($_POST['DIRECCION_ESCRITO']) ? trim($_POST['DIRECCION_ESCRITO']) : '';
$val_pag = isset($_POST['VALOR_PAGARE']) ? trim($_POST['VALOR_PAGARE']) : '';
$fecha_venc_pag = isset($_POST['FECHA_VENC_PAGARE']) ? trim($_POST['FECHA_VENC_PAGARE']) : '';
$p_aut = isset($_POST['P_AUT']) ? trim($_POST['P_AUT']) : '';
$fecha_rev_p1 = isset($_POST['FECHA_PROX_REVISION_P1']) ? trim($_POST['FECHA_PROX_REVISION_P1']) : '';
$fecha_firma_pagare = isset($_POST['FECHA_FIRMA_PAGARE']) ? trim($_POST['FECHA_FIRMA_PAGARE']) : '';
$interes_moratorio = isset($_POST['INTERES_MORATORIO']) ? trim($_POST['INTERES_MORATORIO']) : '';
$interes_ordinario = isset($_POST['INTERES_ORDINARIO']) ? trim($_POST['INTERES_ORDINARIO']) : '';
$fecha_endoso_pag = isset($_POST['FECHA_ENDOSO_PAG']) ? trim($_POST['FECHA_ENDOSO_PAG']) : '';
$fecha_endoso_prop = isset($_POST['FECHA_ENDOSO_PROP']) ? trim($_POST['FECHA_ENDOSO_PROP']) : '';
$beneficiario_endoso = isset($_POST['BENEFICIARIO_ENDOSO']) ? trim($_POST['BENEFICIARIO_ENDOSO']) : '';
$tipo_endoso = isset($_POST['TIPO_ENDOSO']) ? trim($_POST['TIPO_ENDOSO']) : '';
$comentarios_dem1 = isset($_POST['COMENTARIOS_DEM1']) ? trim($_POST['COMENTARIOS_DEM1']) : '';

$flag_one = "En proceso";

// Formato de fecha seguro para MySQL
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s");

// --- 2. OBTENER id_cuenta ---
$stmtDem = $conexion->prepare("SELECT id_cuenta FROM DEMANDAS_P WHERE ID_DEMANDA = ? LIMIT 1");
$stmtDem->bind_param("i", $id_demanda);
$stmtDem->execute();
$rowDem = $stmtDem->get_result()->fetch_assoc();
$stmtDem->close();

if (!$rowDem) {
    die('<script>alert("El registro de demanda no existe."); history.back();</script>');
}

$id_cuenta_value = (int)$rowDem['id_cuenta'];

// Obtener expediente asociado
$stmtCu = $conexion->prepare("SELECT expediente_cu FROM CUENTAS WHERE id_cuenta = ? LIMIT 1");
$stmtCu->bind_param("i", $id_cuenta_value);
$stmtCu->execute();
$rowCu = $stmtCu->get_result()->fetch_assoc();
$stmtCu->close();

if (!$rowCu) {
    die('<script>alert("Error al obtener el expediente de la cuenta."); history.back();</script>');
}
$expediente_cu = $rowCu['expediente_cu'];

// --- 3. OBTENER DATOS ANTERIORES PARA COMPARACIÓN ---
$stmtOld = $conexion->prepare("SELECT * FROM DEMANDAS_P WHERE ID_DEMANDA = ? LIMIT 1");
$stmtOld->bind_param("i", $id_demanda);
$stmtOld->execute();
$rowOld = $stmtOld->get_result()->fetch_assoc();
$stmtOld->close();

$campos = [
    "Tipo proc." => ['old' => $rowOld['TIPO_PROCEDIMIENTO'], 'new' => $tipo_procedimiento],
    "Proceso" => ['old' => $rowOld['PROCESO'], 'new' => $proceso],
    "Fecha ingreso" => ['old' => $rowOld['FECHA_DE_INGRESO'], 'new' => $fecha_de_ingreso],
    "Juzgado ingreso" => ['old' => $rowOld['JUZGADO_DE_INGRESO'], 'new' => $juzgado_de_ingreso],
    "Expediente" => ['old' => $rowOld['EXPEDIENTE'], 'new' => $expediente],
    "Lugar" => ['old' => $rowOld['LUGAR_DE_INGRESO'], 'new' => $lugar_ingreso],
    "Actor" => ['old' => $rowOld['ACTOR_DEM'], 'new' => $actor],
    "Fecha aud." => ['old' => $rowOld['FECHA_AUDICENCIA'], 'new' => $fecha_audiencia],
    "Hora" => ['old' => $rowOld['HORA_JA'], 'new' => $hora_ja],
    "Lic cargo" => ['old' => $rowOld['LIC_A_CARGO'], 'new' => $lic_cargo],
    "Abogado" => ['old' => $rowOld['ABOGADO_ASIGNADO'], 'new' => $abogado_encargado],
    "Dirección" => ['old' => $rowOld['DIRECCION_ESCRITO'], 'new' => $direccion_esc],
    "Valor pagaré" => ['old' => $rowOld['VALOR_PAGARE'], 'new' => $val_pag],
    "Venc. pagaré" => ['old' => $rowOld['FECHA_VENC_PAGARE'], 'new' => $fecha_venc_pag],
    "P. aut." => ['old' => $rowOld['P_AUT'], 'new' => $p_aut],
    "Int. morat." => ['old' => $rowOld['INTERES_MORATORIO'], 'new' => $interes_moratorio],
    "Int. ordin." => ['old' => $rowOld['INTERES_ORDINARIO'], 'new' => $interes_ordinario],
    "Firma pagaré" => ['old' => $rowOld['FECHA_FIRMA_PAGARE'], 'new' => $fecha_firma_pagare],
    "F. endoso pag." => ['old' => $rowOld['FECHA_ENDOSO_PAG'], 'new' => $fecha_endoso_pag],
    "F. endoso prop." => ['old' => $rowOld['FECHA_ENDOSO_PROP'], 'new' => $fecha_endoso_prop],
    "Benef. endoso" => ['old' => $rowOld['BENEFICIARIO_ENDOSO'], 'new' => $beneficiario_endoso],
    "Tipo endoso" => ['old' => $rowOld['TIPO_ENDOSO'], 'new' => $tipo_endoso],
    "Prox. revisión" => ['old' => $rowOld['FECHA_PROX_REVISION_P1'], 'new' => $fecha_rev_p1],
    "Notas" => ['old' => $rowOld['COMENTARIOS_DEM1'], 'new' => $comentarios_dem1]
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
    $comentario = "Actualización Demanda 1 | Sin cambios detectados";
} else {
    $comentario = "Actualización Demanda 1 | " . implode(" | ", $comentario_parts);
}

$accion = 9;
$resultado = 46;

// --- 4. PREPARED STATEMENT: Actualizar Demanda ---
$stmtAct = $conexion->prepare(
    "CALL Actualizar_Demanda_p(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);
if (!$stmtAct) {
    error_log('[act_demanda_one.php] Prepare CALL falló: ' . $conexion->error);
    die('<script>alert("Error interno."); history.back();</script>');
}

$stmtAct->bind_param(
    "iissssssissssssssssssssssssss",
    $id_demanda, $id_cuenta_value, $tipo_procedimiento, $proceso, $fecha_de_ingreso, $juzgado_de_ingreso,
    $expediente, $lugar_ingreso, $u, $DateAndTime, $actor, $fecha_audiencia, $hora_ja, $lic_cargo,
    $abogado_encargado, $direccion_esc, $val_pag, $fecha_venc_pag, $p_aut, $fecha_rev_p1, $flag_one,
    $interes_moratorio, $interes_ordinario, $fecha_endoso_pag, $fecha_endoso_prop, $beneficiario_endoso,
    $comentarios_dem1, $tipo_endoso, $fecha_firma_pagare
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
        error_log('[act_demanda_one.php] SP_GESTION falló o fallo general: ' . $conexion->error);
        echo '<script>alert("Error al registrar gestión."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
    }
} else {
    echo '<script>alert("La acción especificada no existe."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
}

mysqli_close($conexion);
