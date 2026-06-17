<?php
require_once("../../config/conexion.php");
session_start();

// --- 1. RECEPCIÓN Y LIMPIEZA DE DATOS ---
$id_cuenta = isset($_GET['id']) ? mysqli_real_escape_string($conexion, $_GET['id']) : '';
$usuario = $_SESSION['usuario'];

// Obtener ID de usuario
$query = mysqli_query($conexion, "SELECT * FROM USUARIOS WHERE usuario='$usuario'");
$us = mysqli_fetch_assoc($query);
$u = $us['id_usuario'];
$usuario_nombre = $us['usuario'];

// Datos específicos de este formulario (DEM 3)
$notificado      = isset($_POST['NOTIFICADO']) ? mysqli_real_escape_string($conexion, $_POST['NOTIFICADO']) : '';
$causa           = isset($_POST['CAUSA']) ? mysqli_real_escape_string($conexion, $_POST['CAUSA']) : '';
$carta_cont      = isset($_POST['CARTA_CONTACTO']) ? mysqli_real_escape_string($conexion, $_POST['CARTA_CONTACTO']) : '';
$acuerdo_act     = isset($_POST['ACUERDO_ACTUARIO']) ? mysqli_real_escape_string($conexion, $_POST['ACUERDO_ACTUARIO']) : '';
$tipo_conv       = isset($_POST['TIPO_CONVENIO_P3']) ? mysqli_real_escape_string($conexion, $_POST['TIPO_CONVENIO_P3']) : '';
$fecha_rev_p3    = isset($_POST['FECHA_PROX_REVISION_P3']) ? mysqli_real_escape_string($conexion, $_POST['FECHA_PROX_REVISION_P3']) : '';
$comentarios_dem3 = isset($_POST['COMENTARIOS_DEM3']) ? mysqli_real_escape_string($conexion, $_POST['COMENTARIOS_DEM3']) : '';

// DATOS DE LA TAREA (Con corrección ID JUZGADO)
$nombre_juzgado_tarea = isset($_POST['juzgado_tarea']) ? mysqli_real_escape_string($conexion, $_POST['juzgado_tarea']) : '';

// NUEVO: Recibimos el ID del Juzgado (Variable Oculta)
$id_juzgado_fk_raw = isset($_POST['id_juzgado_fk']) ? $_POST['id_juzgado_fk'] : '';
// Validamos para SQL (si es numero se pone, si no NULL)
$sql_id_juzgado = (is_numeric($id_juzgado_fk_raw)) ? $id_juzgado_fk_raw : "NULL";

$municipio_juzgado = isset($_POST['municipio_juzgado']) ? mysqli_real_escape_string($conexion, $_POST['municipio_juzgado']) : '';
$expediente_tarea = isset($_POST['expediente_juzgado']) ? mysqli_real_escape_string($conexion, $_POST['expediente_juzgado']) : '';
$tipo_tarea = isset($_POST['tipo_tarea']) ? mysqli_real_escape_string($conexion, $_POST['tipo_tarea']) : '';
$usuario_asignado_a_tarea = isset($_POST['usuario_asignado_a_tarea']) ? mysqli_real_escape_string($conexion, $_POST['usuario_asignado_a_tarea']) : '';

// Valores por defecto
$flag_three = "En proceso";
$estatus_tarea = 'Pendiente';
$comentarios_tarea = '';

// Fechas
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
    '$comentarios_dem3',
    '$estatus_tarea',
    '$tipo_tarea',
    '$nombre_juzgado_tarea',
    $sql_id_juzgado, -- Variable procesada (numero o NULL sin comillas)
    '$expediente_tarea',
    '$fecha_rev_p3',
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
    addFieldIfNotEmpty("Se notifica:", $notificado),
    addFieldIfNotEmpty("Causa:", $causa),
    addFieldIfNotEmpty("Se deja carta:", $carta_cont),
    addFieldIfNotEmpty("Se llega a un acuerdo con actuario:", $acuerdo_act),
    addFieldIfNotEmpty("Tipo convenio:", $tipo_conv),
    addFieldIfNotEmpty("Fecha de próxima revisión:", $fecha_rev_p3),
    addFieldIfNotEmpty("Comentarios Demanda:", $comentarios_dem3),
    // Agregamos info de tarea
    addFieldIfNotEmpty("Juzgado Tarea:", $nombre_juzgado_tarea),
    addFieldIfNotEmpty("Municipio Tarea:", $municipio_juzgado),
    addFieldIfNotEmpty("Tipo Tarea:", $tipo_tarea),
    addFieldIfNotEmpty("Usuario Asignado:", $usuario_asignado_a_tarea)
]);

$comentario = implode(", ", $comentario_parts);

// --- 4. PROCEDIMIENTOS ALMACENADOS ---
// Insertar Demanda 3
$insert_demanda = mysqli_query($conexion, "CALL Insertar_Demanda_p3(
    '$id_cuenta', '$notificado', '$causa', '$u', '$DateAndTime', 
    '$carta_cont', '$acuerdo_act', '$fecha_rev_p3', '$tipo_conv', '$flag_three', '$comentarios_dem3'
)");

// Insertar Gestión
$accion = 9;
$resultado = 49;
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
