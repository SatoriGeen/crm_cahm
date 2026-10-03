<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Validar sesión
if (!isset($_SESSION['usuario'], $_SESSION['id_usuario'])) {
    http_response_code(403);
    echo '<script>alert("Sesión expirada."); window.location="../../index.php";</script>';
    exit;
}

$u              = (int)$_SESSION['id_usuario'];
$usuario_nombre = $_SESSION['usuario'];

// --- 1. RECEPCIÓN Y VALIDACIÓN ---
$id_cuenta = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id_cuenta === 0) {
    echo '<script>alert("ID de cuenta inválido."); history.back();</script>';
    exit;
}

// Datos del formulario (DEM 1)
$tipo_procedimiento  = isset($_POST['TIPO_PROCEDIMIENTO'])    ? trim($_POST['TIPO_PROCEDIMIENTO'])    : '';
$proceso             = isset($_POST['PROCESO'])               ? trim($_POST['PROCESO'])               : '';
$fecha_de_ingreso    = isset($_POST['FECHA_DE_INGRESO'])      ? trim($_POST['FECHA_DE_INGRESO'])      : '';
$expediente          = isset($_POST['EXPEDIENTE'])            ? trim($_POST['EXPEDIENTE'])            : '';
$actor               = isset($_POST['ACTOR_DEM'])             ? trim($_POST['ACTOR_DEM'])             : '';
$fecha_audiencia     = isset($_POST['FECHA_AUDICENCIA'])      ? trim($_POST['FECHA_AUDICENCIA'])      : '';
$hora_ja             = isset($_POST['HORA_JA'])               ? trim($_POST['HORA_JA'])               : '';
$lic_cargo           = isset($_POST['LIC_A_CARGO'])           ? trim($_POST['LIC_A_CARGO'])           : '';
$abogado_encargado   = isset($_POST['ABOGADO_ASIGNADO'])      ? trim($_POST['ABOGADO_ASIGNADO'])      : '';
$direccion_esc       = isset($_POST['DIRECCION_ESCRITO'])     ? trim($_POST['DIRECCION_ESCRITO'])     : '';
$val_pag             = isset($_POST['VALOR_PAGARE'])          ? trim($_POST['VALOR_PAGARE'])          : '';
$fecha_venc_pag      = isset($_POST['FECHA_VENC_PAGARE'])     ? trim($_POST['FECHA_VENC_PAGARE'])     : '';
$p_aut               = isset($_POST['P_AUT'])                 ? trim($_POST['P_AUT'])                 : '';
$fecha_rev_p1        = isset($_POST['FECHA_PROX_REVISION_P1'])? trim($_POST['FECHA_PROX_REVISION_P1']): '';
$fecha_firma_pagare  = isset($_POST['FECHA_FIRMA_PAGARE'])    ? trim($_POST['FECHA_FIRMA_PAGARE'])    : '';
$interes_moratorio   = isset($_POST['INTERES_MORATORIO'])     ? trim($_POST['INTERES_MORATORIO'])     : '';
$interes_ordinario   = isset($_POST['INTERES_ORDINARIO'])     ? trim($_POST['INTERES_ORDINARIO'])     : '';
$fecha_endoso_pag    = isset($_POST['FECHA_ENDOSO_PAG'])      ? trim($_POST['FECHA_ENDOSO_PAG'])      : '';
$fecha_endoso_prop   = isset($_POST['FECHA_ENDOSO_PROP'])     ? trim($_POST['FECHA_ENDOSO_PROP'])     : '';
$beneficiario_endoso = isset($_POST['BENEFICIARIO_ENDOSO'])   ? trim($_POST['BENEFICIARIO_ENDOSO'])   : '';
$tipo_endoso         = isset($_POST['TIPO_ENDOSO'])           ? trim($_POST['TIPO_ENDOSO'])           : '';
$comentarios_dem1    = isset($_POST['COMENTARIOS_DEM1'])      ? trim($_POST['COMENTARIOS_DEM1'])      : '';

// Datos de tarea y juzgado
$nombre_juzgado           = isset($_POST['juzgado_tarea'])            ? trim($_POST['juzgado_tarea'])            : '';
$id_juzgado_fk_raw        = isset($_POST['id_juzgado_fk'])            ? $_POST['id_juzgado_fk']                 : null;
$id_juzgado_fk            = (is_numeric($id_juzgado_fk_raw) && (int)$id_juzgado_fk_raw > 0)
                                ? (int)$id_juzgado_fk_raw : null;
$municipio_juzgado        = isset($_POST['municipio_juzgado'])        ? trim($_POST['municipio_juzgado'])        : '';
$tipo_tarea               = isset($_POST['tipo_tarea'])               ? trim($_POST['tipo_tarea'])               : '';
  $prioridad_tarea = isset($_POST['prioridad_tarea']) ? trim($_POST['prioridad_tarea']) : 'Normal';
$usuario_asignado_a_tarea = isset($_POST['usuario_asignado_a_tarea']) ? trim($_POST['usuario_asignado_a_tarea']) : '';

$flag_one          = "En proceso";
$estatus_tarea     = 'Pendiente';
$comentarios_tarea = '';

// ✅ Formato de fecha correcto para MySQL (sin "a" am/pm)
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s");

// Obtener expediente
$stmtCu = $conexion->prepare("SELECT expediente_cu FROM CUENTAS WHERE id_cuenta = ? LIMIT 1");
$stmtCu->bind_param("i", $id_cuenta);
$stmtCu->execute();
$exp_cu_row  = $stmtCu->get_result()->fetch_assoc();
$stmtCu->close();
$expediente_cu = $exp_cu_row['expediente_cu'] ?? '';

if (empty($usuario_asignado_a_tarea)) {
    $usuario_asignado_a_tarea = $usuario_nombre;
}

// --- 2. LÓGICA DEL LUGAR DE INGRESO ---
$lugar_in = $municipio_juzgado;
if (empty($lugar_in) && !empty($nombre_juzgado)) {
    $stmtCat = $conexion->prepare(
        "SELECT municipio_juzgado FROM CATALOGO_JUZGADOS WHERE juzgado_asignado = ? OR juzgado_principal = ? LIMIT 1"
    );
    $stmtCat->bind_param("ss", $nombre_juzgado, $nombre_juzgado);
    $stmtCat->execute();
    $catRow = $stmtCat->get_result()->fetch_assoc();
    $stmtCat->close();
    if ($catRow) {
        $lugar_in = $catRow['municipio_juzgado'];
    }
}

// --- 3. INSERCIÓN EN TAREAS (Prepared Statement) ---
$stmtTarea = $conexion->prepare(
    "INSERT INTO TAREAS (
        id_cuenta, expediente_cu, descripcion_tarea, estatus_tarea,
        tipo_tarea, prioridad_tarea, juzgado_tarea, id_juzgado_fk, expediente_juzgado,
        fecha_tarea, usuario_asignado_a_tarea, comentarios_tarea,
        fecha_inp_usuario, usuario_ingreso
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);
if (!$stmtTarea) {
    error_log('[dem_one.php] Prepare INSERT TAREAS falló: ' . $conexion->error);
    die('<script>alert("Error al registrar la tarea."); history.back();</script>');
}
$stmtTarea->bind_param(
    "isssssssssssss",
    $id_cuenta, $expediente_cu, $comentarios_dem1, $estatus_tarea,
    $tipo_tarea, $prioridad_tarea, $nombre_juzgado, $id_juzgado_fk, $expediente,
    $fecha_rev_p1, $usuario_asignado_a_tarea, $comentarios_tarea,
    $DateAndTime, $usuario_nombre
);
if (!$stmtTarea->execute()) {
    error_log('[dem_one.php] INSERT TAREAS falló: ' . $conexion->error);
    die('<script>alert("Error al registrar la tarea."); history.back();</script>');
}
$stmtTarea->close();

// --- 4. COMENTARIO PARA GESTIÓN ---
$campos = [
    "Tipo proc."              => $tipo_procedimiento,
    "Proceso"                 => $proceso,
    "Fecha ingreso"           => $fecha_de_ingreso,
    "Juzgado"                 => $nombre_juzgado,
    "Expediente"              => $expediente,
    "Lugar"                   => $lugar_in,
    "Actor"                   => $actor,
    "Fecha aud."              => $fecha_audiencia,
    "Hora"                    => $hora_ja,
    "Lic cargo"               => $lic_cargo,
    "Abogado"                 => $abogado_encargado,
    "Dirección"               => $direccion_esc,
    "Valor pagaré"            => $val_pag,
    "Venc. pagaré"            => $fecha_venc_pag,
    "P. aut."                 => $p_aut,
    "Prox. revisión"          => $fecha_rev_p1,
    "Firma pagaré"            => $fecha_firma_pagare,
    "Int. morat."             => $interes_moratorio,
    "Int. ordin."             => $interes_ordinario,
    "F. endoso pag."          => $fecha_endoso_pag,
    "F. endoso prop."         => $fecha_endoso_prop,
    "Benef. endoso"           => $beneficiario_endoso,
    "Tipo endoso"             => $tipo_endoso,
    "Notas"                   => $comentarios_dem1,
];
$comentario_parts = [];
foreach ($campos as $etiqueta => $valor) {
    if (!empty($valor)) {
        $comentario_parts[] = "$etiqueta: '$valor'";
    }
}
$comentario = "Nuevo registro Demanda 1 | " . implode(" | ", $comentario_parts);

// --- 5. STORED PROCEDURE: Insertar Demanda 1 ---
$stmtDem = $conexion->prepare(
    "CALL Insertar_Demanda_p(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);
if ($stmtDem) {
    $stmtDem->bind_param(
        "ssssssssssssssssssssssssssss",
        $id_cuenta, $tipo_procedimiento, $proceso, $fecha_de_ingreso, $nombre_juzgado, $expediente,
        $lugar_in, $u, $DateAndTime, $actor, $fecha_audiencia, $hora_ja, $lic_cargo, $abogado_encargado,
        $direccion_esc, $val_pag, $fecha_venc_pag, $p_aut, $fecha_rev_p1, $flag_one, $interes_moratorio,
        $interes_ordinario, $fecha_endoso_pag, $fecha_endoso_prop, $beneficiario_endoso, $comentarios_dem1,
        $tipo_endoso, $fecha_firma_pagare
    );
    $stmtDem->execute();
    $stmtDem->close();
    while ($conexion->more_results()) {
        $conexion->next_result();
    }
}

// --- 6. INSERTAR GESTIÓN ---
$accion   = 9;
$resultado = 46;

$stmtCheck = $conexion->prepare("SELECT id_accion FROM ACCIONES WHERE id_accion = ? LIMIT 1");
$stmtCheck->bind_param("i", $accion);
$stmtCheck->execute();
$exists = $stmtCheck->get_result()->num_rows;
$stmtCheck->close();

if ($exists > 0) {
    $stmtGes = $conexion->prepare("CALL SP_GESTION(?, ?, ?, ?, ?, ?)");
    $stmtGes->bind_param("iiisss", $u, $id_cuenta, $accion, $resultado, $DateAndTime, $comentario);
    $inserta = $stmtGes->execute();
    $stmtGes->close();
    while ($conexion->more_results()) {
        $conexion->next_result();
    }

    if ($inserta) {
        echo '<script>alert("Se registró correctamente."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '&buscar=Buscar";</script>';
    } else {
        error_log('[dem_one.php] SP_GESTION falló: ' . $conexion->error);
        echo '<script>alert("Datos guardados, pero error al registrar gestión."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
    }
} else {
    echo '<script>alert("La acción especificada no existe en el catálogo."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
}

mysqli_close($conexion);
