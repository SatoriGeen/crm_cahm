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

// Datos específicos de este formulario (DEM 4)
$contesta        = isset($_POST['CONTESTA_EN_8_DIAS']) ? trim(mysqli_real_escape_string($conexion, $_POST['CONTESTA_EN_8_DIAS'])) : '';
$accionDemanda   = isset($_POST['ACCION']) ? trim(mysqli_real_escape_string($conexion, $_POST['ACCION'])) : '';
$fecha_publi     = isset($_POST['FECHA_PUBLICACION']) ? trim(mysqli_real_escape_string($conexion, $_POST['FECHA_PUBLICACION'])) : '';
$fecha_prom      = isset($_POST['FECHA_PROM_REB']) ? trim(mysqli_real_escape_string($conexion, $_POST['FECHA_PROM_REB'])) : '';
$causaa          = isset($_POST['CAUSA']) ? trim(mysqli_real_escape_string($conexion, $_POST['CAUSA'])) : '';
$fecha_rev_p4    = isset($_POST['FECHA_PROX_REVISION_P4']) ? trim(mysqli_real_escape_string($conexion, $_POST['FECHA_PROX_REVISION_P4'])) : '';
$comentarios_dem4 = isset($_POST['COMENTARIOS_DEM4']) ? trim(mysqli_real_escape_string($conexion, $_POST['COMENTARIOS_DEM4'])) : '';

// DATOS DE LA TAREA
$nombre_juzgado_tarea = isset($_POST['juzgado_tarea']) ? trim(mysqli_real_escape_string($conexion, $_POST['juzgado_tarea'])) : '';

// --- AQUI ESTA LA CLAVE DEL ID ---
// Recibimos el ID desde el input oculto "id_juzgado_fk"
$id_juzgado_fk_raw = isset($_POST['id_juzgado_fk']) ? $_POST['id_juzgado_fk'] : '';
// Validamos: Si es numérico lo usamos, si está vacío enviamos "NULL" a SQL
$sql_id_juzgado = (is_numeric($id_juzgado_fk_raw)) ? $id_juzgado_fk_raw : "NULL";

$municipio_juzgado    = isset($_POST['municipio_juzgado']) ? trim(mysqli_real_escape_string($conexion, $_POST['municipio_juzgado'])) : '';
$expediente_tarea     = isset($_POST['expediente_juzgado']) ? trim(mysqli_real_escape_string($conexion, $_POST['expediente_juzgado'])) : '';
$tipo_tarea           = isset($_POST['tipo_tarea']) ? trim(mysqli_real_escape_string($conexion, $_POST['tipo_tarea'])) : '';
$usuario_asignado_a_tarea = isset($_POST['usuario_asignado_a_tarea']) ? trim(mysqli_real_escape_string($conexion, $_POST['usuario_asignado_a_tarea'])) : '';

// Valores por defecto
$flag_four = "En proceso";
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
// Asegúrate de que id_juzgado_fk esté en la lista de columnas y VALUES
$insert_query = "INSERT INTO TAREAS (
    id_cuenta,
    expediente_cu,
    descripcion_tarea,
    estatus_tarea,
    tipo_tarea,
    juzgado_tarea,   -- Nombre Texto
    id_juzgado_fk,   -- ID Entero (OJO AQUI)
    expediente_juzgado,
    fecha_tarea,
    usuario_asignado_a_tarea,
    comentarios_tarea,
    fecha_inp_usuario,
    usuario_ingreso
) VALUES (
    '$id_cuenta',
    '$expediente_cu',
    '$comentarios_dem4',
    '$estatus_tarea',
    '$tipo_tarea',
    '$nombre_juzgado_tarea',
    $sql_id_juzgado, -- Variable sin comillas porque es numero o NULL
    '$expediente_tarea',
    '$fecha_rev_p4',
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
    addFieldIfNotEmpty("Contestó en 8 días:", $contesta),
    addFieldIfNotEmpty("Acción:", $accionDemanda),
    addFieldIfNotEmpty("Fecha de publicación:", $fecha_publi),
    addFieldIfNotEmpty("Fecha promoción rebeldía:", $fecha_prom),
    addFieldIfNotEmpty("Causa:", $causaa),
    addFieldIfNotEmpty("Fecha prox revisión:", $fecha_rev_p4),
    addFieldIfNotEmpty("Comentarios Demanda:", $comentarios_dem4),
    // Agregamos info de tarea
    addFieldIfNotEmpty("Juzgado Tarea:", $nombre_juzgado_tarea),
    addFieldIfNotEmpty("Municipio Tarea:", $municipio_juzgado),
    addFieldIfNotEmpty("Tipo Tarea:", $tipo_tarea),
    addFieldIfNotEmpty("Usuario Asignado:", $usuario_asignado_a_tarea)
]);

$comentario = implode(", ", $comentario_parts);

// --- 4. PROCEDIMIENTOS ALMACENADOS ---
// Insertar Demanda 4
$insert_demanda = mysqli_query($conexion, "CALL Insertar_Demanda_p4(
    '$id_cuenta', '$contesta', '$accionDemanda', '$fecha_publi', '$u', '$DateAndTime', 
    '$fecha_rev_p4', '$fecha_prom', '$causaa', '$flag_four', '$comentarios_dem4'
)");

// Insertar Gestión
$accion = 9;
$resultado = 51;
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
