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

// Datos específicos (DEM 3)
$notificado        = isset($_POST['NOTIFICADO'])              ? trim($_POST['NOTIFICADO'])              : '';
$causa             = isset($_POST['CAUSA'])                   ? trim($_POST['CAUSA'])                   : '';
$carta_cont        = isset($_POST['CARTA_CONTACTO'])          ? trim($_POST['CARTA_CONTACTO'])          : '';
$acuerdo_act       = isset($_POST['ACUERDO_ACTUARIO'])        ? trim($_POST['ACUERDO_ACTUARIO'])        : '';
$tipo_conv         = isset($_POST['TIPO_CONVENIO_P3'])        ? trim($_POST['TIPO_CONVENIO_P3'])        : '';
$fecha_rev_p3      = isset($_POST['FECHA_PROX_REVISION_P3'])  ? trim($_POST['FECHA_PROX_REVISION_P3'])  : '';
$comentarios_dem3  = isset($_POST['COMENTARIOS_DEM3'])        ? trim($_POST['COMENTARIOS_DEM3'])        : '';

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

$flag_three        = "En proceso";
$estatus_tarea     = 'Pendiente';
$comentarios_tarea = '';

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
    error_log('[dem_three.php] Prepare INSERT TAREAS falló: ' . $conexion->error);
    die('<script>alert("Error al registrar la tarea."); history.back();</script>');
}
$stmtTarea->bind_param(
    "isssssssssssss",
    $id_cuenta, $expediente_cu, $comentarios_dem3, $estatus_tarea,
    $tipo_tarea, $prioridad_tarea, $nombre_juzgado_tarea, $id_juzgado_fk, $expediente_tarea,
    $fecha_rev_p3, $usuario_asignado_a_tarea, $comentarios_tarea,
    $DateAndTime, $usuario_nombre
);
if (!$stmtTarea->execute()) {
    error_log('[dem_three.php] INSERT TAREAS falló: ' . $conexion->error);
    die('<script>alert("Error al registrar la tarea."); history.back();</script>');
}
$stmtTarea->close();

// --- 3. COMENTARIO PARA GESTIÓN ---
function addFieldIfNotEmpty_d3(string $label, string $value): string {
    return !empty($value) ? "$label '$value'" : "";
}
$comentario_parts = array_filter([
    addFieldIfNotEmpty_d3("Se notifica:",                    $notificado),
    addFieldIfNotEmpty_d3("Causa:",                          $causa),
    addFieldIfNotEmpty_d3("Se deja carta:",                  $carta_cont),
    addFieldIfNotEmpty_d3("Acuerdo con actuario:",           $acuerdo_act),
    addFieldIfNotEmpty_d3("Tipo convenio:",                  $tipo_conv),
    addFieldIfNotEmpty_d3("Fecha próxima revisión:",         $fecha_rev_p3),
    addFieldIfNotEmpty_d3("Comentarios Demanda:",            $comentarios_dem3),
    addFieldIfNotEmpty_d3("Juzgado Tarea:",                  $nombre_juzgado_tarea),
    addFieldIfNotEmpty_d3("Municipio Tarea:",                $municipio_juzgado),
    addFieldIfNotEmpty_d3("Tipo Tarea:",                     $tipo_tarea),
    addFieldIfNotEmpty_d3("Usuario Asignado:",               $usuario_asignado_a_tarea),
]);
$comentario = "Nuevo registro Demanda 3 | " . implode(" | ", $comentario_parts);

// --- 4. STORED PROCEDURE: Insertar Demanda 3 ---
$stmtDem = $conexion->prepare(
    "CALL Insertar_Demanda_p3(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);
if ($stmtDem) {
    $stmtDem->bind_param(
        "ssssisssss s",
        $id_cuenta, $notificado, $causa, $u, $DateAndTime,
        $carta_cont, $acuerdo_act, $fecha_rev_p3, $tipo_conv, $flag_three, $comentarios_dem3
    );
    $stmtDem->execute();
    $stmtDem->close();
    while ($conexion->more_results()) {
        $conexion->next_result();
    }
}

// --- 5. INSERTAR GESTIÓN ---
$accion    = 9;
$resultado = 49;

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
        error_log('[dem_three.php] SP_GESTION falló: ' . $conexion->error);
        echo '<script>alert("Error al registrar gestión."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
    }
} else {
    echo '<script>alert("La acción especificada no existe."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_cu) . '";</script>';
}

mysqli_close($conexion);
