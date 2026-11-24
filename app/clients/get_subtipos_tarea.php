<?php
require_once("../../config/conexion.php");
mysqli_set_charset($conexion, "utf8mb4");

header('Content-Type: application/json; charset=utf-8');

$sql = "SELECT id_subtipo, tipo_padre, nombre_subtipo FROM CATALOGO_SUBTIPOS_TAREA WHERE activo = 1 ORDER BY tipo_padre ASC, nombre_subtipo ASC";
$res = mysqli_query($conexion, $sql);

$subtipos = [];
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        $tipo = $row['tipo_padre'];
        if (!isset($subtipos[$tipo])) {
            $subtipos[$tipo] = [];
        }
        $subtipos[$tipo][] = $row['nombre_subtipo'];
    }
}

// Fallback por si la tabla estuviera vacía
if (empty($subtipos)) {
    $subtipos = [
        'Presencial' => ['Diligencia', 'Audiencia', 'Turnar cédula', 'Sacar cita presencial'],
        'Remota/En línea' => ['Sacar cita desde portal', 'Consulta de expediente', 'Envío de documentos', 'Seguimiento virtual'],
        'Seguimiento de Pago' => ['Llamada de cobranza', 'Acuerdo de pago', 'Recordatorio']
    ];
}

// Siempre incluir "Otro" al final de cada lista
foreach ($subtipos as $tipo => $lista) {
    if (!in_array('Otro', $lista)) {
        $subtipos[$tipo][] = 'Otro';
    }
}

// Si se solicitó un tipo específico por GET, devolver la lista correspondiente
if (isset($_GET['tipo']) && trim($_GET['tipo']) !== '') {
    $tipo_solicitado = trim($_GET['tipo']);
    $lista_tipo = $subtipos[$tipo_solicitado] ?? [];
    echo json_encode($lista_tipo, JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode($subtipos, JSON_UNESCAPED_UNICODE);
exit;
