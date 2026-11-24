<?php
// Iniciamos el buffer
ob_start();

require_once 'vendor/autoload.php';

// Limpiamos caracteres especiales
\PhpOffice\PhpWord\Settings::setOutputEscapingEnabled(true);

$inputJSON = file_get_contents('php://input');
$datos = json_decode($inputJSON, true);

if (!$datos) {
    die("Error: No se recibieron datos del escrito inicial.");
}

$jurisdiccion = $datos['jurisdiccion'] ?? '';
if (empty($jurisdiccion) && !empty($datos['estado'])) {
    $textoEst = strtoupper($datos['estado']);
    $jurisdiccion = ((strpos($textoEst, 'MEXICO') !== false && strpos($textoEst, 'CIUDAD') !== false) || strpos($textoEst, 'CDMX') !== false) ? 'cdmx' : 'edomex';
}
if ($jurisdiccion === 'cdmx') {
    $rutaPlantilla = '../../plantillas/plantilla_escrito_inicial_cdmx.docx';
} else {
    $rutaPlantilla = '../../plantillas/plantilla_escrito_inicial.docx';
}
if (!file_exists($rutaPlantilla)) {
    die("Error: No se encontró la plantilla en $rutaPlantilla. Por favor súbela.");
}
$templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor($rutaPlantilla);

// ==========================================
// MÁGIA DE FORMATO (Fechas y Monedas)
// ==========================================

// 1. Convertimos las fechas al formato largo
function formatearFechaLarga($fecha_string) {
    if (empty($fecha_string)) return '';
    $meses = ['', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    $timestamp = strtotime($fecha_string);
    $dia = date('d', $timestamp);
    $mes_num = (int)date('m', $timestamp);
    $anio = date('Y', $timestamp);
    
    return $dia . ' del mes de ' . $meses[$mes_num] . ' del año ' . $anio;
}

$fecha_firma_formato = formatearFechaLarga($datos['fecha_firma_pagare'] ?? $datos['fecha_firma']);
$fecha_mora_formato = formatearFechaLarga($datos['fecha_firma']);
$fecha_ingreso_formato = formatearFechaLarga($datos['fecha_ingreso_demanda']);
$fecha_endosos_formato = formatearFechaLarga($datos['fecha_endoso_secundarios']);
$fecha_venc_final_formato = formatearFechaLarga($datos['vencimiento_final_credito']);

// Función para cantidades monetarias (2 decimales con separador de miles)
function formatoMoneda($numero)
{
    return number_format((float)$numero, 2, '.', ',');
}

// ==========================================

// --- VARIABLES DINÁMICAS ---
$templateProcessor->setValue('expediente_cu', $datos['expediente_cu']);
$templateProcessor->setValue('juzgado', $datos['juzgado']);
$templateProcessor->setValue('demandado', $datos['demandado']);
$templateProcessor->setValue('domicilio_demandado', $datos['domicilio_demandado']);
$templateProcessor->setValue('domicilio_embargo', $datos['domicilio_embargo']);
$templateProcessor->setValue('municipio', mb_convert_case(mb_strtolower($datos['municipio'], 'UTF-8'), MB_CASE_TITLE, 'UTF-8'));
$templateProcessor->setValue('titular_original', $datos['titular_original']);
$templateProcessor->setValue('primer_endosante', $datos['primer_endosante']);
$templateProcessor->setValue('endosatarios_ratifican', $datos['endosatarios_ratifican'] ?? '');
$templateProcessor->setValue('endosatarios_pendientes', $datos['endosatarios_pendientes'] ?? '');

// Fechas
$templateProcessor->setValue('fecha_firma', $fecha_firma_formato);
$templateProcessor->setValue('fecha_mora', $fecha_mora_formato);
$templateProcessor->setValue('firma_fecha', $fecha_firma_formato); // Por si usan esta en la plantilla
$templateProcessor->setValue('fecha_ingreso_demanda', $fecha_ingreso_formato);
$templateProcessor->setValue('fecha_endoso_secundarios', $fecha_endosos_formato);
$templateProcessor->setValue('vencimiento_final_credito', $fecha_venc_final_formato);

$templateProcessor->setValue('meses', $datos['meses']);
$templateProcessor->setValue('años_meses', $datos['anios_meses']);

// Cantidades de Dinero y Letras
$templateProcessor->setValue('suerte_principal', formatoMoneda($datos['suerte_principal']));
$templateProcessor->setValue('suerte_principal_letra', $datos['suerte_principal_letra']);

// Función para porcentajes fijos a 2 decimales
function formatoPorcentaje($numero) {
    return number_format((float)$numero, 2, '.', '');
}

// Porcentajes
$templateProcessor->setValue('porcentaje_anual', formatoPorcentaje($datos['porcentaje_anual']));
$templateProcessor->setValue('porcentaje_anual_letra', $datos['porcentaje_anual_letra']);
$templateProcessor->setValue('porcentaje_mensual', number_format((float)$datos['porcentaje_mensual'], 4, '.', ''));

// Intereses calculados
$templateProcessor->setValue('monto_int_mensual', formatoMoneda($datos['monto_int_mensual']));
$templateProcessor->setValue('monto_int_calculado', formatoMoneda($datos['monto_int_calculado']));
$templateProcessor->setValue('monto_int_calculado_letra', $datos['monto_int_calculado_letra']);

// Totales
$templateProcessor->setValue('total', formatoMoneda($datos['total']));
$templateProcessor->setValue('total_letra', $datos['total_letra']);

// Bloques condicionales (Tabla de amortización)
$incluyeTabla = isset($datos['incluye_tabla']) ? $datos['incluye_tabla'] : 'si';
if ($incluyeTabla === 'no') {
    $templateProcessor->cloneBlock('bloque_tabla_hechos', 0, true, false);
    $templateProcessor->cloneBlock('bloque_tabla_pruebas', 0, true, false);
} else {
    // Si dice "si", dejamos el bloque con el texto borrando las etiquetas
    $templateProcessor->cloneBlock('bloque_tabla_hechos', 1, true, false);
    $templateProcessor->cloneBlock('bloque_tabla_pruebas', 1, true, false);
}

// Limpiar nombre para el archivo final
$nombreLimpio = str_replace(' ', '_', $datos['demandado']);
$nombreArchivoFinal = 'Escrito_Inicial_' . $nombreLimpio . '.docx';

$rutaTemporal = tempnam(sys_get_temp_dir(), 'word') . '.docx';
$templateProcessor->saveAs($rutaTemporal);

// Borramos basura en memoria
if (ob_get_length()) {
    ob_end_clean();
}

// Forzar descarga
header('Content-Description: File Transfer');
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header('Content-Disposition: attachment; filename="' . $nombreArchivoFinal . '"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header('Pragma: public');
header('Content-Length: ' . filesize($rutaTemporal));

readfile($rutaTemporal);
unlink($rutaTemporal);
exit;
