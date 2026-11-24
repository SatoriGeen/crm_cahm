<?php
require_once("../../config/conexion.php");
session_start();

mysqli_set_charset($conexion, "utf8");

// Control de acceso (igual que en la vista)
if (!isset($_SESSION['rol'], $_SESSION['estado'])
    || (int)$_SESSION['estado'] !== 1
    || !in_array((int)$_SESSION['rol'], [1, 3, 7, 8])) {
    die("Acceso no autorizado.");
}

// ─────────────────────────────────────────────────────────────────────────────
// LEER FILTROS DESDE GET (los mismos que aplica el JavaScript en pantalla)
// ─────────────────────────────────────────────────────────────────────────────
$f_expediente  = isset($_GET['expediente'])  ? trim($_GET['expediente'])  : '';
$f_exhorto     = isset($_GET['exhorto'])     ? trim($_GET['exhorto'])     : '';
$f_fecha       = isset($_GET['fecha'])       ? trim($_GET['fecha'])       : '';
$f_prioridad   = isset($_GET['prioridad'])   ? trim($_GET['prioridad'])   : '';
$f_tipo        = isset($_GET['tipo'])        ? trim($_GET['tipo'])        : '';
$f_subtipo     = isset($_GET['subtipo'])     ? trim($_GET['subtipo'])     : '';
$f_tipo_dir    = isset($_GET['tipo_dir'])    ? trim($_GET['tipo_dir'])    : '';
$f_estatus     = isset($_GET['estatus'])     ? trim($_GET['estatus'])     : '';
$f_usuario     = isset($_GET['usuario'])     ? trim($_GET['usuario'])     : '';
$f_estado_jz   = isset($_GET['estado_jz'])   ? trim($_GET['estado_jz'])   : '';
$f_municipio_jz= isset($_GET['municipio_jz'])? trim($_GET['municipio_jz']): '';
$f_nombre_jz   = isset($_GET['nombre_jz'])   ? trim($_GET['nombre_jz'])   : '';
$f_num_jz      = isset($_GET['num_jz'])      ? trim($_GET['num_jz'])      : '';
$f_piso_jz     = isset($_GET['piso_jz'])     ? trim($_GET['piso_jz'])     : '';

// ─────────────────────────────────────────────────────────────────────────────
// CONSTRUIR CLÁUSULAS WHERE DINÁMICAS (con escape para evitar SQL Injection)
// ─────────────────────────────────────────────────────────────────────────────
$condiciones = ["1=1"]; // Siempre verdadero (base neutral)

if ($f_expediente !== '') {
    $esc = mysqli_real_escape_string($conexion, $f_expediente);
    $condiciones[] = "t.expediente_cu LIKE '%$esc%'";
}
if ($f_exhorto !== '') {
    $esc = mysqli_real_escape_string($conexion, $f_exhorto);
    $condiciones[] = "t.numero_exhorto LIKE '%$esc%'";
}
if ($f_fecha !== '') {
    $esc = mysqli_real_escape_string($conexion, $f_fecha);
    $condiciones[] = "DATE(t.fecha_tarea) = '$esc'";
}
if ($f_prioridad !== '') {
    $esc = mysqli_real_escape_string($conexion, $f_prioridad);
    $condiciones[] = "LOWER(t.prioridad_tarea) = LOWER('$esc')";
}
if ($f_tipo !== '') {
    $esc = mysqli_real_escape_string($conexion, $f_tipo);
    $condiciones[] = "t.tipo_tarea LIKE '%$esc%'";
}
if ($f_subtipo !== '') {
    $esc = mysqli_real_escape_string($conexion, $f_subtipo);
    $condiciones[] = "t.subtipo_tarea LIKE '%$esc%'";
}
if ($f_tipo_dir !== '') {
    $esc = mysqli_real_escape_string($conexion, $f_tipo_dir);
    $condiciones[] = "td.tipo_dir LIKE '%$esc%'";
}
if ($f_usuario !== '') {
    $esc = mysqli_real_escape_string($conexion, $f_usuario);
    $condiciones[] = "LOWER(t.usuario_asignado_a_tarea) LIKE LOWER('%$esc%')";
}
if ($f_estado_jz !== '') {
    $esc = mysqli_real_escape_string($conexion, $f_estado_jz);
    $condiciones[] = "LOWER(cj.estado_juzgado) = LOWER('$esc')";
}
if ($f_municipio_jz !== '') {
    $esc = mysqli_real_escape_string($conexion, $f_municipio_jz);
    $condiciones[] = "LOWER(cj.municipio_juzgado) = LOWER('$esc')";
}
if ($f_nombre_jz !== '') {
    $esc = mysqli_real_escape_string($conexion, $f_nombre_jz);
    $condiciones[] = "LOWER(IFNULL(cj.juzgado_asignado, t.juzgado_tarea)) LIKE LOWER('%$esc%')";
}
if ($f_num_jz !== '') {
    $esc = mysqli_real_escape_string($conexion, $f_num_jz);
    $condiciones[] = "LOWER(cj.num_juzgado) = LOWER('$esc')";
}
if ($f_piso_jz !== '') {
    $esc = mysqli_real_escape_string($conexion, $f_piso_jz);
    $condiciones[] = "LOWER(cj.num_piso) = LOWER('$esc')";
}

// Filtro de estatus (replicando la lógica del JavaScript)
$hoy = date('Y-m-d');
if ($f_estatus === 'hecha') {
    $condiciones[] = "LOWER(t.estatus_tarea) = 'hecha'";
} elseif ($f_estatus === 'pendiente') {
    // Pendiente: estatus='pendiente' Y fecha >= hoy (no atrasada)
    $condiciones[] = "LOWER(t.estatus_tarea) = 'pendiente'";
    $condiciones[] = "(t.fecha_tarea IS NULL OR DATE(t.fecha_tarea) >= '$hoy')";
} elseif ($f_estatus === 'atrasada') {
    // Atrasada: no es 'hecha' y la fecha ya pasó
    $condiciones[] = "LOWER(t.estatus_tarea) != 'hecha'";
    $condiciones[] = "DATE(t.fecha_tarea) < '$hoy'";
}

$where_sql = implode(" AND ", $condiciones);

// ─────────────────────────────────────────────────────────────────────────────
// NOMBRE DEL ARCHIVO: refleja los filtros aplicados para mayor claridad
// ─────────────────────────────────────────────────────────────────────────────
$nombre_archivo = "todas_tareas";
if ($f_tipo !== '')    $nombre_archivo .= '_' . preg_replace('/[^a-zA-Z0-9]/', '', $f_tipo);
if ($f_estatus !== '') $nombre_archivo .= '_' . $f_estatus;
if ($f_usuario !== '') $nombre_archivo .= '_' . preg_replace('/[^a-zA-Z0-9_]/', '', $f_usuario);
if ($f_fecha !== '')   $nombre_archivo .= '_' . $f_fecha;
$nombre_archivo .= '.csv';

// --- Cabeceras para forzar descarga CSV ---
header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=$nombre_archivo");
header("Pragma: no-cache");
header("Expires: 0");

// --- Abrir el flujo de salida de PHP ---
$archivo = fopen("php://output", "w");

// --- BOM para compatibilidad con Excel (UTF-8) ---
fputs($archivo, chr(0xEF) . chr(0xBB) . chr(0xBF));

// --- Encabezados del archivo CSV ---
fputcsv($archivo, array(
    'ID Tarea',
    'Prioridad',
    'ID Cuenta',
    'Expediente CAHM',
    'Nombre Cliente',
    'Exp. Juzgado',
    'No. Exhorto',
    'Descripción',
    'Tipo',
    'Sub-tipo',
    'Tipo Dirección',
    'Estatus',
    'Fecha de la Tarea',
    'Fecha Última Publicación',
    'Juzgado Tarea',
    'Secretaría',
    'Juzgado Principal',
    'Municipio del Juzgado',
    'Estado del Juzgado',
    'No. de Juzgado',
    'No. de Piso',
    'Asignado a',
    'Comentarios',
    'Fecha de Ingreso',
    'Usuario que Ingresó'
));

// --- Consulta SQL con filtros dinámicos ---
$consulta = "
    SELECT 
        t.id_tarea,
        t.prioridad_tarea,
        t.id_cuenta,
        t.expediente_cu,
        c.nombre_cu,
        t.expediente_juzgado,
        t.numero_exhorto,
        t.descripcion_tarea,
        t.tipo_tarea,
        t.subtipo_tarea,
        td.tipo_dir,
        t.estatus_tarea,
        t.fecha_tarea,
        t.fecha_ultima_publicacion,
        IFNULL(cj.juzgado_asignado, t.juzgado_tarea) AS nombre_juzgado_final,
        t.secretaria,
        cj.juzgado_principal,
        cj.municipio_juzgado,
        cj.estado_juzgado,
        cj.num_juzgado,
        cj.num_piso,
        t.usuario_asignado_a_tarea,
        t.comentarios_tarea,
        t.fecha_inp_usuario,
        t.usuario_ingreso

    FROM TAREAS t

    LEFT JOIN CATALOGO_JUZGADOS cj 
        ON t.id_juzgado_fk = cj.id_juzgado

    LEFT JOIN CUENTAS c
        ON t.id_cuenta = c.id_cuenta

    LEFT JOIN TAREAS_DIRECCIONES td
        ON t.id_tarea = td.id_tarea_fk

    WHERE $where_sql

    ORDER BY t.fecha_tarea DESC
";

$resultado = mysqli_query($conexion, $consulta);

// --- Validar errores SQL ---
if (!$resultado) {
    die("Error en la consulta SQL: " . mysqli_error($conexion));
}

// --- Escribir cada fila ---
while ($fila = mysqli_fetch_assoc($resultado)) {

    fputcsv($archivo, array(
        $fila['id_tarea'],
        $fila['prioridad_tarea'],
        $fila['id_cuenta'],
        $fila['expediente_cu'],
        $fila['nombre_cu'],
        $fila['expediente_juzgado'],
        $fila['numero_exhorto'],
        $fila['descripcion_tarea'],
        $fila['tipo_tarea'],
        $fila['subtipo_tarea'],
        $fila['tipo_dir'],
        $fila['estatus_tarea'],
        $fila['fecha_tarea'],
        $fila['fecha_ultima_publicacion'],
        $fila['nombre_juzgado_final'],
        $fila['secretaria'],
        $fila['juzgado_principal'],
        $fila['municipio_juzgado'],
        $fila['estado_juzgado'],
        $fila['num_juzgado'],
        $fila['num_piso'],
        $fila['usuario_asignado_a_tarea'],
        $fila['comentarios_tarea'],
        $fila['fecha_inp_usuario'],
        $fila['usuario_ingreso']
    ));
}

// --- Cerrar y salir ---
fclose($archivo);
exit();
