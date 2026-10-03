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

// Datos específicos (DEM ACT — Actuario)
$nombre_actu         = isset($_POST['NOMBRE_ACTUARIO'])         ? trim($_POST['NOMBRE_ACTUARIO'])         : '';
$tel_actu            = isset($_POST['TELEFONO_ACTUARIO'])        ? trim($_POST['TELEFONO_ACTUARIO'])        : '';
$fecha_cita          = isset($_POST['FECHA_CITA'])               ? trim($_POST['FECHA_CITA'])               : '';
$hora_cita           = isset($_POST['HORA'])                     ? trim($_POST['HORA'])                     : '';
$fecha_rev_pact      = isset($_POST['FECHA_PROX_REVISION_PACT']) ? trim($_POST['FECHA_PROX_REVISION_PACT']) : '';
$fecha_resp_cita     = isset($_POST['FECHA_RESPUESTA_CITA'])     ? trim($_POST['FECHA_RESPUESTA_CITA'])     : '';
$comentarios_demaact = isset($_POST['COMENTARIOS_DEMACT'])       ? trim($_POST['COMENTARIOS_DEMACT'])       : '';

// Datos de tarea y juzgado
$nombre_juzgado_tarea     = isset($_POST['juzgado_tarea'])            ? trim($_POST['juzgado_tarea'])            : '';
$id_juzgado_fk_raw        = isset($_POST['id_juzgado_fk'])            ? $_POST['id_juzgado_fk']                 : null;
$id_juzgado_fk            = (is_numeric($id_juzgado_fk_raw) && (int)$id_juzgado_fk_raw > 0)
                                ? (int)$id_juzgado_fk_raw : null;
$municipio_juzgado        = isset($_POST['municipio_juzgado'])        ? trim($_POST['municipio_juzgado'])        : '';
$expediente_tarea         = isset($_POST['expediente_juzgado'])       ? trim($_POST['expediente_juzgado'])       : '';
$tipo_tarea               = isset($_POST['tipo_tarea'])               ? trim($_POST['tipo_tarea'])               : '';
  $prioridad_tarea = isset($_POST['prioridad_tarea']) ? trim($_POST['prioridad_tarea']) : 'Normal';
$usuario_asignado_a_tarea = isset($_POST['usuario_asignado_a_tarea']) ? trim($_POST['usuario_asignado_a_tarea']) : '';

$flag_one          = "En proceso";
$estatus_tarea     = 'Pendiente';
$comentarios_tarea = '';
$descripcion_tarea = $comentarios_demaact;

// ✅ Formato de fecha correcto (sin "a" am/pm)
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
    error_log('[dem_act.php] Prepare INSERT TAREAS falló: ' . $conexion->error);
    die('<script>alert("Error al registrar la tarea."); history.back();</script>');
}
$stmtTarea->bind_param(
    "isssssssssssss",
    $id_cuenta, $expediente_cu, $descripcion_tarea, $estatus_tarea,
    $tipo_tarea, $prioridad_tarea, $nombre_juzgado_tarea, $id_juzgado_fk, $expediente_tarea,
    $fecha_rev_pact, $usuario_asignado_a_tarea, $comentarios_tarea,
    $DateAndTime, $usuario_nombre
);
if (!$stmtTarea->execute()) {
    error_log('[dem_act.php] INSERT TAREAS falló: ' . $conexion->error);
    die('<script>alert("Error al registrar la tarea."); history.back();</script>');
}
$stmtTarea->close();

// --- 3. COMENTARIO PARA GESTIÓN ---
function addFieldIfNotEmpty_da(string $label, string $value): string {
    return !empty($value) ? "$label '$value'" : "";
}
$comentario_parts = array_filter([
    addFieldIfNotEmpty_da("Actuario:",              $nombre_actu),
    addFieldIfNotEmpty_da("Teléfono:",              $tel_actu),
    addFieldIfNotEmpty_da("Fecha cita:",            $fecha_cita),
    addFieldIfNotEmpty_da("Hora:",                  $hora_cita),
    addFieldIfNotEmpty_da("Fecha respuesta:",       $fecha_resp_cita),
    addFieldIfNotEmpty_da("Fecha prox revisión:",   $fecha_rev_pact),
    addFieldIfNotEmpty_da("Comentarios Actuario:",  $comentarios_demaact),
    addFieldIfNotEmpty_da("Juzgado Tarea:",         $nombre_juzgado_tarea),
    addFieldIfNotEmpty_da("Municipio Tarea:",       $municipio_juzgado),
    addFieldIfNotEmpty_da("Tipo Tarea:",            $tipo_tarea),
    addFieldIfNotEmpty_da("Usuario Asignado:",      $usuario_asignado_a_tarea),
]);
$comentario = "Nuevo registro Demanda Actuario | " . implode(" | ", $comentario_parts);

// --- 4. STORED PROCEDURE: Insertar Demanda Pact ---
$stmtPact = $conexion->prepare(
    "CALL Insertar_Demanda_pact(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);
if ($stmtPact) {
    $stmtPact->bind_param(
        "sssssssssss",
        $id_cuenta, $nombre_actu, $tel_actu, $fecha_cita, $hora_cita,
        $u, $DateAndTime, $fecha_rev_pact, $fecha_resp_cita, $flag_one, $comentarios_demaact
    );
    $stmtPact->execute();
    $stmtPact->close();
    while ($conexion->more_results()) {
        $conexion->next_result();
    }
}

// --- 5. INSERTAR GESTIÓN ---
$accion    = 9;
$resultado = 48;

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
        error_log('[dem_act.php] SP_GESTION falló: ' . $conexion->error);
        echo '<script>alert("Error al registrar gestión."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
    }
} else {
    echo '<script>alert("La acción especificada no existe."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
}

mysqli_close($conexion);
