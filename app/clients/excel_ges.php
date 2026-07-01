<?php
ob_start(); // Inicia el almacenamiento en búfer
require_once("../../config/conexion.php");

// Recibir variables
$btn_todas = isset($_POST['btn_todas']) ? $_POST['btn_todas'] : 0;
$codigo = $_POST['codigo'] ?? '';
$usuario = $_POST['usuario'] ?? '';
$expediente = $_POST['expediente'] ?? '';
$fecha_inicio = $_POST['fecha_inicio'] ?? '';
$fecha_fin = $_POST['fecha_fin'] ?? '';

// Limpiar cualquier salida previa (espacios, errores de PHP, etc.)
if (ob_get_length()) ob_clean();

// Cabeceras para forzar la descarga
header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=historico-gestiones.csv");
header("Pragma: no-cache");
header("Expires: 0");

$archivo = fopen("php://output", "w");

// BOM para Excel (Evita errores de acentos y caracteres raros)
fprintf($archivo, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Encabezados (9 columnas para que coincidan con los datos)
fputcsv($archivo, array('ID CUENTA', 'OPERACION ID', 'EXPEDIENTE', 'NOMBRE', 'FECHA', 'USUARIO', 'COMENTARIO', 'ACCION', 'RESULTADO'));

// Construcción de la consulta (Se recomienda usar Prepared Statements para mayor seguridad)
$where = " WHERE 1=1";

if (!$btn_todas) {
    if (!empty($codigo)) $where .= " AND clave_re='" . mysqli_real_escape_string($conexion, $codigo) . "'";
    if (!empty($usuario)) $where .= " AND usuario='" . mysqli_real_escape_string($conexion, $usuario) . "'";
    if (!empty($expediente)) $where .= " AND expediente_cu LIKE '%" . mysqli_real_escape_string($conexion, $expediente) . "%'";
    
    if (!empty($fecha_inicio) && !empty($fecha_fin)) {
        $where .= " AND DATE(fecha_ges) BETWEEN '" . mysqli_real_escape_string($conexion, $fecha_inicio) . "' AND '" . mysqli_real_escape_string($conexion, $fecha_fin) . "'";
    } elseif (!empty($fecha_inicio)) {
        $where .= " AND DATE(fecha_ges) >= '" . mysqli_real_escape_string($conexion, $fecha_inicio) . "'";
    } elseif (!empty($fecha_fin)) {
        $where .= " AND DATE(fecha_ges) <= '" . mysqli_real_escape_string($conexion, $fecha_fin) . "'";
    }
}

$sql = "SELECT * FROM vistagestiones $where ORDER BY fecha_ges DESC";
$query = mysqli_query($conexion, $sql);

while ($datos = mysqli_fetch_assoc($query)) {
    // Limpieza de saltos de línea, símbolos de fórmula y caracteres delimitadores
    $comentario = str_replace(array("\r", "\n", "\t", ",", ";", '"', "'"), " ", $datos['comentario_ges']);
    // Quitar múltiples espacios en blanco que pudieran generarse
    $comentario = preg_replace('/\s+/', ' ', $comentario);
    $comentario = trim($comentario);
    
    if (strpos($comentario, '-') === 0 || strpos($comentario, '=') === 0 || strpos($comentario, '+') === 0) {
        $comentario = " " . $comentario;
    }

    fputcsv($archivo, array(
        $datos['id_cuenta'],
        $datos['id_operacion'],
        $datos['expediente_cu'],
        $datos['nombre_cu'],
        $datos['fecha_ges'],
        $datos['usuario'],
        $comentario,
        $datos['clave_ac'],
        $datos['clave_re']
    ));
}

fclose($archivo);
ob_end_flush(); // Envía todo al navegador
exit();
