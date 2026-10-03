<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Validar sesión antes de cualquier operación
if (!isset($_SESSION['usuario'], $_SESSION['id_usuario'])) {
    http_response_code(403);
    echo '<script>alert("Sesión expirada. Inicia sesión de nuevo."); window.location="../../index.php";</script>';
    exit;
}

// ✅ Usar id_usuario directamente de la sesión
$u              = (int)$_SESSION['id_usuario'];
$usuario_nombre = $_SESSION['usuario'];

// --- 1. RECEPCIÓN Y LIMPIEZA DE DATOS ---
$id_cuenta = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_cuenta === 0) {
    echo '<script>alert("ID de cuenta inválido."); history.back();</script>';
    exit;
}

// Datos específicos de este formulario (DEM 2) — sanitizados con trim()
$previene          = isset($_POST['PREVIENE'])               ? trim($_POST['PREVIENE'])               : '';
$causa             = isset($_POST['CAUSA'])                  ? trim($_POST['CAUSA'])                  : '';
$exhorto           = isset($_POST['EXHORTO'])                ? trim($_POST['EXHORTO'])                : '';
$lugar_exhorto     = isset($_POST['LUGAR'])                  ? trim($_POST['LUGAR'])                  : '';
$juzgado_exhorto   = isset($_POST['JUZGADO'])                ? trim($_POST['JUZGADO'])                : '';
$exp_exhorto       = isset($_POST['EXPEDIENTE_EXHORTO'])     ? trim($_POST['EXPEDIENTE_EXHORTO'])     : '';
$fecha_in_exhorto  = isset($_POST['FECHA_IN_EXHORTO'])       ? trim($_POST['FECHA_IN_EXHORTO'])       : '';
$fecha_resp_causa  = isset($_POST['FECHA_RESPUESTA_CAUSA'])  ? trim($_POST['FECHA_RESPUESTA_CAUSA'])  : '';
$comentario_dem    = isset($_POST['COMENTARIO_DEM'])         ? trim($_POST['COMENTARIO_DEM'])         : '';
$fecha_rev_p2      = isset($_POST['FECHA_PROX_REVISION_P2']) ? trim($_POST['FECHA_PROX_REVISION_P2']) : '';
$ced               = isset($_POST['FECHA_CEDULA'])           ? trim($_POST['FECHA_CEDULA'])           : '';
$fecha_fin_exhorto = isset($_POST['FIN_EXHORTO'])            ? trim($_POST['FIN_EXHORTO'])            : '';
$fecha_cita_folio  = isset($_POST['FECHA_CITA_FOLIO'])       ? trim($_POST['FECHA_CITA_FOLIO'])       : '';
$folio_cita        = isset($_POST['FOLIO_CITA'])             ? trim($_POST['FOLIO_CITA'])             : '';
$comentarios_dem2  = isset($_POST['COMENTARIOS_DEM2'])       ? trim($_POST['COMENTARIOS_DEM2'])       : '';

// Datos de la tarea
$nombre_juzgado_tarea     = isset($_POST['juzgado_tarea'])            ? trim($_POST['juzgado_tarea'])            : '';
$id_juzgado_fk_raw        = isset($_POST['id_juzgado_fk'])            ? $_POST['id_juzgado_fk']                 : null;
$id_juzgado_fk            = (is_numeric($id_juzgado_fk_raw) && (int)$id_juzgado_fk_raw > 0)
                                ? (int)$id_juzgado_fk_raw
                                : null;
$municipio_juzgado        = isset($_POST['municipio_juzgado'])        ? trim($_POST['municipio_juzgado'])        : '';
$expediente_tarea         = isset($_POST['expediente_juzgado'])       ? trim($_POST['expediente_juzgado'])       : '';
$tipo_tarea               = isset($_POST['tipo_tarea'])               ? trim($_POST['tipo_tarea'])               : '';
  $prioridad_tarea = isset($_POST['prioridad_tarea']) ? trim($_POST['prioridad_tarea']) : 'Normal';
$usuario_asignado_a_tarea = isset($_POST['usuario_asignado_a_tarea']) ? trim($_POST['usuario_asignado_a_tarea']) : '';

// Valores por defecto
$flag_two         = "En proceso";
$estatus_tarea    = 'Pendiente';
$comentarios_tarea = '';

// ✅ Formato correcto para MySQL DATETIME (sin "a" am/pm)
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s");

// Obtener expediente de la cuenta
$stmtCu = $conexion->prepare("SELECT expediente_cu FROM CUENTAS WHERE id_cuenta = ? LIMIT 1");
$stmtCu->bind_param("i", $id_cuenta);
$stmtCu->execute();
$exp_cu_row  = $stmtCu->get_result()->fetch_assoc();
$stmtCu->close();
$expediente_cu = $exp_cu_row['expediente_cu'] ?? '';

// Validar usuario asignado
if (empty($usuario_asignado_a_tarea)) {
    $usuario_asignado_a_tarea = $usuario_nombre;
}

// --- 2. INSERCIÓN EN TAREAS (Prepared Statement) ---
$stmtTarea = $conexion->prepare(
    "INSERT INTO TAREAS (
        id_cuenta, expediente_cu, descripcion_tarea, estatus_tarea,
        tipo_tarea, prioridad_tarea, juzgado_tarea, id_juzgado_fk, expediente_juzgado,
        fecha_tarea, usuario_asignado_a_tarea, comentarios_tarea,
        fecha_inp_usuario, usuario_ingreso
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);

if (!$stmtTarea) {
    error_log('[dem_two.php] Prepare INSERT TAREAS falló: ' . $conexion->error);
    die('<script>alert("Error al registrar la tarea."); history.back();</script>');
}

// id_juzgado_fk puede ser NULL — bind_param con "i" acepta NULL si la variable es null
$stmtTarea->bind_param(
    "isssssssssssss",
    $id_cuenta, $expediente_cu, $comentarios_dem2, $estatus_tarea,
    $tipo_tarea, $prioridad_tarea, $nombre_juzgado_tarea, $id_juzgado_fk, $expediente_tarea,
    $fecha_rev_p2, $usuario_asignado_a_tarea, $comentarios_tarea,
    $DateAndTime, $usuario_nombre
);

$insertTarea = $stmtTarea->execute();
$stmtTarea->close();

if (!$insertTarea) {
    error_log('[dem_two.php] INSERT TAREAS falló: ' . $conexion->error);
    die('<script>alert("Error al registrar la tarea: ' . addslashes($conexion->error) . '"); history.back();</script>');
}

// --- 3. CONSTRUCCIÓN DEL COMENTARIO PARA GESTIÓN ---
function addFieldIfNotEmpty(string $label, string $value): string {
    return !empty($value) ? "$label '$value'" : "";
}

$comentario_parts = array_filter([
    addFieldIfNotEmpty("Previene:",            $previene),
    addFieldIfNotEmpty("Causa:",               $causa),
    addFieldIfNotEmpty("Fecha respuesta:",     $fecha_resp_causa),
    addFieldIfNotEmpty("Comentario demanda:",  $comentario_dem),
    addFieldIfNotEmpty("Exhorto:",             $exhorto),
    addFieldIfNotEmpty("Expediente exhorto:",  $exp_exhorto),
    addFieldIfNotEmpty("Fecha fin exhorto:",   $fecha_fin_exhorto),
    addFieldIfNotEmpty("Fecha cédula:",        $ced),
    addFieldIfNotEmpty("Fecha cita folio:",    $fecha_cita_folio),
    addFieldIfNotEmpty("Folio cita:",          $folio_cita),
    addFieldIfNotEmpty("Lugar (Exhorto):",     $lugar_exhorto),
    addFieldIfNotEmpty("Juzgado (Exhorto):",   $juzgado_exhorto),
    addFieldIfNotEmpty("Juzgado Tarea:",       $nombre_juzgado_tarea),
    addFieldIfNotEmpty("Municipio Tarea:",     $municipio_juzgado),
    addFieldIfNotEmpty("Fecha prox revisión:", $fecha_rev_p2),
    addFieldIfNotEmpty("Comentarios Tarea:",   $comentarios_dem2),
]);

$comentario = "Nuevo registro Demanda 2 | " . implode(" | ", $comentario_parts);

// --- 4. STORED PROCEDURE: Insertar Demanda 2 ---
$stmtDem = $conexion->prepare(
    "CALL Insertar_Demanda_p2(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);
if ($stmtDem) {
    $stmtDem->bind_param(
        "ssssssssssissssssss",
        $id_cuenta, $previene, $causa, $exhorto, $lugar_exhorto, $juzgado_exhorto,
        $exp_exhorto, $fecha_in_exhorto, $fecha_resp_causa, $comentario_dem, $u,
        $DateAndTime, $fecha_rev_p2, $ced, $flag_two, $fecha_cita_folio,
        $folio_cita, $comentarios_dem2, $fecha_fin_exhorto
    );
    $stmtDem->execute();
    $stmtDem->close();
    while ($conexion->more_results()) {
        $conexion->next_result();
    }
}

// --- 5. INSERTAR GESTIÓN ---
$accion   = 9;
$resultado = 47;

$stmtCheck = $conexion->prepare("SELECT id_accion FROM ACCIONES WHERE id_accion = ? LIMIT 1");
$stmtCheck->bind_param("i", $accion);
$stmtCheck->execute();
$exists = $stmtCheck->get_result()->num_rows;
$stmtCheck->close();

if ($exists > 0) {
    $stmtGes = $conexion->prepare("CALL SP_GESTION(?, ?, ?, ?, ?, ?)");
    $stmtGes->bind_param("iiisss", $u, $id_cuenta, $accion, $resultado, $DateAndTime, $comentario);
    $inserta_gestion = $stmtGes->execute();
    $stmtGes->close();
    while ($conexion->more_results()) {
        $conexion->next_result();
    }

    if ($inserta_gestion) {
        echo '<script>alert("Se registró correctamente."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '&buscar=Buscar";</script>';
    } else {
        error_log('[dem_two.php] SP_GESTION falló: ' . $conexion->error);
        echo '<script>alert("Error al registrar la gestión."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
    }
} else {
    echo '<script>alert("La acción especificada no existe."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
}

mysqli_close($conexion);
