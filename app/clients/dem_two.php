<?php
require_once("../../config/conexion.php");

session_start();

// --- 1. RECEPCIÓN Y LIMPIEZA DE DATOS ---
$id_cuenta = isset($_GET['id']) ? mysqli_real_escape_string($conexion, $_GET['id']) : '';
$usuario = $_SESSION['usuario'];

// Obtener ID de usuario
$query = mysqli_query($conexion, "SELECT * FROM USUARIOS WHERE usuario='$usuario'");
$us = mysqli_fetch_assoc($query);
$u =  $us['id_usuario'];
$usuario_nombre = $us['usuario'];

// Datos específicos de este formulario (DEM 2)
$previene = isset($_POST['PREVIENE']) ? mysqli_real_escape_string($conexion, $_POST['PREVIENE']) : '';
$causa = isset($_POST['CAUSA']) ? mysqli_real_escape_string($conexion, $_POST['CAUSA']) : '';
$exhorto = isset($_POST['EXHORTO']) ? mysqli_real_escape_string($conexion, $_POST['EXHORTO']) : '';
$lugar_exhorto = isset($_POST['LUGAR']) ? mysqli_real_escape_string($conexion, $_POST['LUGAR']) : '';
$juzgado_exhorto = isset($_POST['JUZGADO']) ? mysqli_real_escape_string($conexion, $_POST['JUZGADO']) : '';
$exp_exhorto = isset($_POST['EXPEDIENTE_EXHORTO']) ? mysqli_real_escape_string($conexion, $_POST['EXPEDIENTE_EXHORTO']) : '';
$fecha_in_exhorto = isset($_POST['FECHA_IN_EXHORTO']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_IN_EXHORTO']) : '';
$fecha_resp_causa = isset($_POST['FECHA_RESPUESTA_CAUSA']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_RESPUESTA_CAUSA']) : '';
$comentario_dem = isset($_POST['COMENTARIO_DEM']) ? mysqli_real_escape_string($conexion, $_POST['COMENTARIO_DEM']) : '';
$fecha_rev_p2 = isset($_POST['FECHA_PROX_REVISION_P2']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_PROX_REVISION_P2']) : '';
$ced = isset($_POST['FECHA_CEDULA']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_CEDULA']) : '';
$fecha_fin_exhorto = isset($_POST['FIN_EXHORTO']) ? mysqli_real_escape_string($conexion, $_POST['FIN_EXHORTO']) : '';
$fecha_cita_folio = isset($_POST['FECHA_CITA_FOLIO']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_CITA_FOLIO']) : '';
$folio_cita = isset($_POST['FOLIO_CITA']) ? mysqli_real_escape_string($conexion, $_POST['FOLIO_CITA']) : '';
$comentarios_dem2 = isset($_POST['COMENTARIOS_DEM2']) ? mysqli_real_escape_string($conexion, $_POST['COMENTARIOS_DEM2']) : '';

// --- DATOS DE LA TAREA (Con corrección de ID Juzgado) ---
$nombre_juzgado_tarea = isset($_POST['juzgado_tarea']) ? mysqli_real_escape_string($conexion, $_POST['juzgado_tarea']) : '';

// NUEVO: Recibimos el ID del Juzgado
$id_juzgado_fk_raw = isset($_POST['id_juzgado_fk']) ? $_POST['id_juzgado_fk'] : '';
$sql_id_juzgado = (is_numeric($id_juzgado_fk_raw)) ? $id_juzgado_fk_raw : "NULL";

$municipio_juzgado = isset($_POST['municipio_juzgado']) ? mysqli_real_escape_string($conexion, $_POST['municipio_juzgado']) : '';
$expediente_tarea = isset($_POST['expediente_juzgado']) ? mysqli_real_escape_string($conexion, $_POST['expediente_juzgado']) : '';
$tipo_tarea = isset($_POST['tipo_tarea']) ? mysqli_real_escape_string($conexion, $_POST['tipo_tarea']) : '';
$usuario_asignado_a_tarea = isset($_POST['usuario_asignado_a_tarea']) ? mysqli_real_escape_string($conexion, $_POST['usuario_asignado_a_tarea']) : '';

// Valores por defecto
$flag_two = "En proceso";
$estatus_tarea = 'Pendiente';
$comentarios_tarea = '';

$date = date('Y-m-d H:i:s');
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a");

// Obtener expediente de la cuenta
$red_cu = mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta'");
$exp_cu = mysqli_fetch_assoc($red_cu);
$expediente_cu = $exp_cu['expediente_cu'] ?? '';

// Validar usuario asignado
if (empty($usuario_asignado_a_tarea)) {
    $usuario_asignado_a_tarea = $usuario_nombre;
}

// --- 2. INSERCIÓN EN TAREAS ---
$insert_query = "INSERT INTO TAREAS (
    id_cuenta,
    expediente_cu,
    descripcion_tarea,
    estatus_tarea,
    tipo_tarea,
    juzgado_tarea,   -- Nombre Texto
    id_juzgado_fk,   -- ID Entero (NUEVO)
    expediente_juzgado,
    fecha_tarea,
    usuario_asignado_a_tarea,
    comentarios_tarea,
    fecha_inp_usuario,
    usuario_ingreso
) VALUES (
    '$id_cuenta',
    '$expediente_cu',
    '$comentarios_dem2',
    '$estatus_tarea',
    '$tipo_tarea',
    '$nombre_juzgado_tarea',
    $sql_id_juzgado, -- Variable procesada
    '$expediente_tarea',
    '$fecha_rev_p2',
    '$usuario_asignado_a_tarea',
    '$comentarios_tarea',
    '$DateAndTime',
    '$usuario_nombre'
)";

$insert = mysqli_query($conexion, $insert_query);
if (!$insert) {
    die("Error al registrar la tarea: " . mysqli_error($conexion));
}

// --- 3. CONSTRUCCIÓN DEL COMENTARIO PARA GESTIÓN ---
function addFieldIfNotEmpty($label, $value)
{
    return !empty($value) ? "$label $value" : "";
}

$comentario_parts = array_filter([
    addFieldIfNotEmpty("Previene:", $previene),
    addFieldIfNotEmpty("Causa:", $causa),
    addFieldIfNotEmpty("Fecha respuesta:", $fecha_resp_causa),
    addFieldIfNotEmpty("Comentario demanda:", $comentario_dem),
    addFieldIfNotEmpty("Exhorto:", $exhorto),
    addFieldIfNotEmpty("Expediente exhorto:", $exp_exhorto),
    addFieldIfNotEmpty("Fecha fin exhorto:", $fecha_fin_exhorto),
    addFieldIfNotEmpty("Fecha cédula:", $ced),
    addFieldIfNotEmpty("Fecha cita folio:", $fecha_cita_folio),
    addFieldIfNotEmpty("Folio cita:", $folio_cita),
    addFieldIfNotEmpty("Lugar (Exhorto):", $lugar_exhorto),
    addFieldIfNotEmpty("Juzgado (Exhorto):", $juzgado_exhorto),
    addFieldIfNotEmpty("Juzgado Tarea:", $nombre_juzgado_tarea),
    addFieldIfNotEmpty("Municipio Tarea:", $municipio_juzgado),
    addFieldIfNotEmpty("Fecha prox revisión:", $fecha_rev_p2),
    addFieldIfNotEmpty("Comentarios Tarea:", $comentarios_dem2),
]);

$comentario = implode(", ", $comentario_parts);


// --- 4. PROCEDIMIENTOS ALMACENADOS ---
// Insertar Demanda 2
$insert_demanda = mysqli_query($conexion, "CALL Insertar_Demanda_p2(
    '$id_cuenta', '$previene', '$causa', '$exhorto', '$lugar_exhorto', '$juzgado_exhorto', 
    '$exp_exhorto', '$fecha_in_exhorto', '$fecha_resp_causa', '$comentario_dem', '$u', 
    '$DateAndTime', '$fecha_rev_p2', '$ced', '$flag_two', '$fecha_cita_folio', 
    '$folio_cita', '$comentarios_dem2', '$fecha_fin_exhorto'
)");

// Insertar Gestión
$accion = 9;
$resultado = 47;
$check_action_query = mysqli_query($conexion, "SELECT id_accion FROM ACCIONES WHERE id_accion = '$accion'");

if (mysqli_num_rows($check_action_query) > 0) {
    $inserta_gestion = mysqli_query($conexion, "CALL SP_GESTION('$u','$id_cuenta','$accion','$resultado','$DateAndTime','$comentario')");

    if ($inserta_gestion) {
        echo '<script>alert("Se registró correctamente"); window.location="../../views/clients/datos_personales.php?expediente=' . $expediente_cu . '&buscar=Buscar"; </script>';
    } else {
        echo '<script>alert("Error al registrar gestión"); window.location="../../views/clients/datos_personales.php?expediente=' . $expediente_cu . '"; </script>';
    }
} else {
    echo '<script>alert("La acción especificada no existe"); window.location="../../views/clients/datos_personales.php?expediente=' . $expediente_cu . '"; </script>';
}

mysqli_close($conexion);
