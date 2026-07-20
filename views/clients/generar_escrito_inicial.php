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

$rutaPlantilla = '../../plantillas/plantilla_escrito_inicial.docx';
if (!file_exists($rutaPlantilla)) {
    die("Error: No se encontró la plantilla en $rutaPlantilla. Por favor súbela.");
}
$templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor($rutaPlantilla);

// ==========================================
// MÁGIA DE FORMATO (Fechas y Monedas)
// ==========================================

// 1. Convertimos las fechas de YYYY-MM-DD a DD/MM/YYYY
$fecha_firma_formato = !empty($datos['fecha_firma']) ? date('d/m/Y', strtotime($datos['fecha_firma'])) : '';
$fecha_ingreso_formato = !empty($datos['fecha_ingreso_demanda']) ? date('d/m/Y', strtotime($datos['fecha_ingreso_demanda'])) : '';
$fecha_endosos_formato = !empty($datos['fecha_endoso_secundarios']) ? date('d/m/Y', strtotime($datos['fecha_endoso_secundarios'])) : '';
$fecha_venc_final_formato = !empty($datos['vencimiento_final_credito']) ? date('d/m/Y', strtotime($datos['vencimiento_final_credito'])) : '';

// Función inteligente para limpiar ceros innecesarios (ej. 20.5000 -> 20.5, 20.0000 -> 20)
function limpiarDecimales($numero)
{
    $formateado = number_format((float)$numero, 4, '.', ',');
    if (strpos($formateado, '.') !== false) {
        $formateado = rtrim(rtrim($formateado, '0'), '.');
    }
    return $formateado;
}

// ==========================================

// --- VARIABLES DINÁMICAS ---
$templateProcessor->setValue('juzgado', $datos['juzgado']);
$templateProcessor->setValue('demandado', $datos['demandado']);
$templateProcessor->setValue('domicilio_demandado', $datos['domicilio_demandado']);
$templateProcessor->setValue('domicilio_embargo', $datos['domicilio_embargo']);
$templateProcessor->setValue('municipio', $datos['municipio']);
$templateProcessor->setValue('primer_endosatario', $datos['primer_endosatario']);

// Fechas
$templateProcessor->setValue('fecha_firma', $fecha_firma_formato);
$templateProcessor->setValue('firma_fecha', $fecha_firma_formato); // Por si usan esta en la plantilla
$templateProcessor->setValue('fecha_ingreso_demanda', $fecha_ingreso_formato);
$templateProcessor->setValue('fecha_endoso_secundarios', $fecha_endosos_formato);
$templateProcessor->setValue('vencimiento_final_credito', $fecha_venc_final_formato);

$templateProcessor->setValue('meses', $datos['meses']);
$templateProcessor->setValue('años_meses', $datos['anios_meses']);

// Cantidades de Dinero y Letras
$templateProcessor->setValue('suerte_principal', limpiarDecimales($datos['suerte_principal']));
$templateProcessor->setValue('suerte_principal_letra', $datos['suerte_principal_letra']);

// Porcentajes
$templateProcessor->setValue('porcentaje_anual', limpiarDecimales($datos['porcentaje_anual']));
$templateProcessor->setValue('porcentaje_anual_letra', $datos['porcentaje_anual_letra']);
$templateProcessor->setValue('porcentaje_mensual', limpiarDecimales($datos['porcentaje_mensual']));

// Intereses calculados
$templateProcessor->setValue('monto_int_mensual', limpiarDecimales($datos['monto_int_mensual']));
$templateProcessor->setValue('monto_int_calculado', limpiarDecimales($datos['monto_int_calculado']));
$templateProcessor->setValue('monto_int_calculado_letra', $datos['monto_int_calculado_letra']);

// Totales
$templateProcessor->setValue('total', limpiarDecimales($datos['total']));
$templateProcessor->setValue('total_letra', $datos['total_letra']);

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
