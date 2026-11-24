<?php
require_once("../../config/conexion.php");

session_start();
$id_usuario = $_SESSION['id_usuario'] ?? 0;

$id_cuenta = isset($_GET['id']) ? mysqli_real_escape_string($conexion, $_GET['id']) : '';
$usuario_ingreso = $_SESSION['usuario'] ?? '';

// Sanear POST generales
$descripcion = isset($_POST['descripcion_tarea']) ? mysqli_real_escape_string($conexion, $_POST['descripcion_tarea']) : '';
$fecha_tarea = isset($_POST['fecha_tarea']) ? mysqli_real_escape_string($conexion, $_POST['fecha_tarea']) : '';
$tipo_tarea = isset($_POST['tipo_tarea']) ? mysqli_real_escape_string($conexion, $_POST['tipo_tarea']) : '';
$subtipo_tarea = isset($_POST['subtipo_tarea']) ? mysqli_real_escape_string($conexion, trim($_POST['subtipo_tarea'])) : '';

// ... tus variables POST existentes ...

// --- VARIABLES DE DIRECCIÓN ---
$calle = isset($_POST['calle']) ? mysqli_real_escape_string($conexion, trim($_POST['calle'])) : '';
$no_exterior = isset($_POST['no_exterior']) ? mysqli_real_escape_string($conexion, trim($_POST['no_exterior'])) : '';
$no_interior = isset($_POST['no_interior']) ? mysqli_real_escape_string($conexion, trim($_POST['no_interior'])) : '';
$colonia = isset($_POST['colonia']) ? mysqli_real_escape_string($conexion, trim($_POST['colonia'])) : '';
$cp = isset($_POST['cp']) ? mysqli_real_escape_string($conexion, trim($_POST['cp'])) : '';
$municipio_alcaldia = isset($_POST['municipio_alcaldia']) ? mysqli_real_escape_string($conexion, trim($_POST['municipio_alcaldia'])) : '';
$estado = isset($_POST['estado']) ? mysqli_real_escape_string($conexion, trim($_POST['estado'])) : '';
$entre_calles = isset($_POST['entre_calles']) ? mysqli_real_escape_string($conexion, trim($_POST['entre_calles'])) : '';
$referencias = isset($_POST['referencias']) ? mysqli_real_escape_string($conexion, trim($_POST['referencias'])) : '';
$coordenadas = isset($_POST['coordenadas']) ? mysqli_real_escape_string($conexion, trim($_POST['coordenadas'])) : '';
$tipo_dir = isset($_POST['tipo_dir']) ? mysqli_real_escape_string($conexion, trim($_POST['tipo_dir'])) : '';

// --- NUEVA LÓGICA DE JUZGADOS ---
// 1. Recibir el ID (Nueva Columna)
$id_juzgado_fk = isset($_POST['juzgado_tarea_id']) && is_numeric($_POST['juzgado_tarea_id'])
    ? $_POST['juzgado_tarea_id']
    : 'NULL';

// 2. Recibir el Nombre (Vieja Columna y Logs) desde el input hidden
$nombre_juzgado = isset($_POST['nombre_juzgado_texto']) ? mysqli_real_escape_string($conexion, $_POST['nombre_juzgado_texto']) : '';
// --- FIN LÓGICA NUEVA ---

$asignar_usuario = isset($_POST['asignar_usuario']) ? mysqli_real_escape_string($conexion, $_POST['asignar_usuario']) : 'No';
$expediente_juzgado = isset($_POST['expediente_juzgado']) ? mysqli_real_escape_string($conexion, $_POST['expediente_juzgado']) : '';
$numero_exhorto = isset($_POST['numero_exhorto']) ? mysqli_real_escape_string($conexion, $_POST['numero_exhorto']) : '';
$usuario_asignado_a_tarea = isset($_POST['usuario_asignado_a_tarea']) ? mysqli_real_escape_string($conexion, $_POST['usuario_asignado_a_tarea']) : '';

// --- NUEVO: ID DE TAREA PREVIA PARA LA BITÁCORA ---
$tarea_previa_id = (isset($_POST['tarea_previa_id']) && is_numeric($_POST['tarea_previa_id'])) ? $_POST['tarea_previa_id'] : 'NULL';

// --- NUEVOS CAMPOS (Secretaría y Fecha Publ) ---
$secretaria = isset($_POST['secretaria']) ? mysqli_real_escape_string($conexion, $_POST['secretaria']) : '';
$fecha_ultima_publicacion = isset($_POST['fecha_ultima_publicacion']) ? mysqli_real_escape_string($conexion, $_POST['fecha_ultima_publicacion']) : '';

if (empty($usuario_asignado_a_tarea)) {
    $usuario_asignado_a_tarea = $usuario_ingreso;
}

$estatus_tarea = 'Pendiente';
$comentarios_tarea = '';
$prioridad_tarea = isset($_POST['prioridad_tarea']) ? mysqli_real_escape_string($conexion, $_POST['prioridad_tarea']) : 'Normal';

$date = date('Y-m-d H:i:s');
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a");

$red_cu = mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta'");
$exp_cu = mysqli_fetch_assoc($red_cu);
$expediente_cu = $exp_cu['expediente_cu'] ?? '';

// INSERT ACTUALIZADO: Guardamos en ambas columnas para máxima seguridad
// INSERT ACTUALIZADO
$insert_query = "INSERT INTO TAREAS (
    id_cuenta,
    expediente_cu,
    descripcion_tarea,
    estatus_tarea,
    tipo_tarea,
    subtipo_tarea,
    prioridad_tarea,
    juzgado_tarea,    
    id_juzgado_fk,    
    expediente_juzgado,
    numero_exhorto,
    fecha_tarea,
    usuario_asignado_a_tarea,
    comentarios_tarea,
    fecha_inp_usuario,
    usuario_ingreso,
    tarea_previa_id,
    secretaria,
    fecha_ultima_publicacion
) VALUES (
    '$id_cuenta',
    '$expediente_cu',
    '$descripcion',
    '$estatus_tarea',
    '$tipo_tarea',
    '$subtipo_tarea',
    '$prioridad_tarea',
    '$nombre_juzgado', 
    $id_juzgado_fk,    
    '$expediente_juzgado',
    '$numero_exhorto',
    '$fecha_tarea',
    '$usuario_asignado_a_tarea',
    '$comentarios_tarea',
    '$DateAndTime',
    '$usuario_ingreso',
    $tarea_previa_id,
    '$secretaria',
    '$fecha_ultima_publicacion'
)";

$insert = mysqli_query($conexion, $insert_query);

if (!$insert) {
    die("Error al registrar la tarea: " . mysqli_error($conexion));
}

$id_tarea_insertada = mysqli_insert_id($conexion);

// AQUÍ OBTIENES EL ID PRIMARIO DE LA TAREA RECIÉN GUARDADA
$id_tarea_insertada = mysqli_insert_id($conexion);

// --- GUARDAR DIRECCIÓN SI EL TIPO DE TAREA LO REQUIERE ---
// --- GUARDAR DIRECCIÓN SI EL TIPO DE TAREA LO REQUIERE ---
if ($tipo_tarea === 'Confirmar Dirección') {
    $insert_dir_query = "INSERT INTO TAREAS_DIRECCIONES (
                            id_tarea_fk, calle, no_exterior, no_interior, 
                            colonia, cp, municipio_alcaldia, estado, 
                            entre_calles, referencias, coordenadas, tipo_dir
                         ) VALUES (
                            '$id_tarea_insertada', '$calle', '$no_exterior', '$no_interior', 
                            '$colonia', '$cp', '$municipio_alcaldia', '$estado', 
                            '$entre_calles', '$referencias', '$coordenadas', '$tipo_dir'
                         )";

    $insert_dir = mysqli_query($conexion, $insert_dir_query);
    if (!$insert_dir) {
        die("Error al registrar la dirección: " . mysqli_error($conexion));
    }
}

$accion = 12;
$resultado = 52;
// Crear una cadena con el resumen de la dirección si existe
$detalles_adicionales = "";
if ($tipo_tarea === 'Confirmar Dirección') {
    // Agregamos el $tipo_dir al inicio de los detalles para saber a qué tipo de lugar fueron
    $detalles_adicionales = " | Dirección ($tipo_dir): $calle No. $no_exterior, Col. $colonia, C.P. $cp, $municipio_alcaldia, $estado.";
}

$comentario_gestion = "Nueva Tarea registrada | " .
    "Desc: " . (!empty($descripcion) ? $descripcion : "N/A") . " | " .
    "Prioridad: " . (!empty($prioridad_tarea) ? $prioridad_tarea : "Normal") . " | " .
    "Fecha: " . (!empty($fecha_tarea) ? $fecha_tarea : "N/A") . " | " .
    "Tipo: " . (!empty($tipo_tarea) ? $tipo_tarea : "N/A") . " | " .
    "Sub-tipo: " . (!empty($subtipo_tarea) ? $subtipo_tarea : "N/A") . " | " .
    "Juzgado: " . (!empty($nombre_juzgado) ? $nombre_juzgado : "N/A") . " | " .
    "Exp: " . (!empty($expediente_juzgado) ? $expediente_juzgado : "N/A") . " | " .
    "Exhorto: " . (!empty($numero_exhorto) ? $numero_exhorto : "N/A") . " | " .
    "Asignado a: " . (!empty($usuario_asignado_a_tarea) ? $usuario_asignado_a_tarea : "N/A") .
    $detalles_adicionales;

$sp_gestion_sql = "CALL SP_GESTION('$id_usuario','$id_cuenta','$accion','$resultado','$DateAndTime','$comentario_gestion')";
$call = mysqli_query($conexion, $sp_gestion_sql);

if (!$call) {
    die("Error al ejecutar SP_GESTION: " . mysqli_error($conexion));
}
mysqli_next_result($conexion);

// --- NUEVO: MARCAR TAREA PREVIA COMO HECHA SI ES SEGUIMIENTO ---
if ($tarea_previa_id !== 'NULL') {
    $id_previa = (int) $tarea_previa_id;

    $stmt_previa = $conexion->prepare("SELECT comentarios_tarea FROM TAREAS WHERE id_tarea = ?");
    if ($stmt_previa) {
        $stmt_previa->bind_param("i", $id_previa);
        $stmt_previa->execute();
        $res_previa = $stmt_previa->get_result();
        $stmt_previa->close();

        if ($res_previa && $row_previa = $res_previa->fetch_assoc()) {
            $comentarios_previos = $row_previa['comentarios_tarea'] ?? '';
            $nota_automatica = "[Sistema] Tarea completada al asignar seguimiento (ID nueva tarea: $id_tarea_insertada).";
            $nuevos_comentarios = trim($comentarios_previos . " " . $nota_automatica);

            $stmt_upd = $conexion->prepare("UPDATE TAREAS SET estatus_tarea = 'HECHA', comentarios_tarea = ? WHERE id_tarea = ?");
            if ($stmt_upd) {
                $stmt_upd->bind_param("si", $nuevos_comentarios, $id_previa);
                $stmt_upd->execute();
                $stmt_upd->close();
            }
        }
    }
}
// --- FIN NUEVO ---


// Obtener expediente para redirección
$red = mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta'");
$exp = mysqli_fetch_assoc($red);
$expediente = $exp['expediente_cu'] ?? '';

echo '<script>
    alert("Tarea registrada correctamente");
    window.location.href="../../views/clients/datos_personales.php?expediente=' . $expediente . '&buscar=Buscar";
</script>';

mysqli_close($conexion);
