<?php
// ESCUDO 1: Iniciamos el buffer
ob_start();

require_once 'vendor/autoload.php';

// ESCUDO 2: Limpiamos caracteres especiales
\PhpOffice\PhpWord\Settings::setOutputEscapingEnabled(true);

$inputJSON = file_get_contents('php://input');
$datos = json_decode($inputJSON, true);

if (!$datos) {
    die("Error: No se recibieron datos de la demanda.");
}

$rutaPlantilla = '../../plantillas/plantilla_demanda.docx';
$templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor($rutaPlantilla);

// ==========================================
// MÁGIA DE FORMATO (Fechas y Monedas)
// ==========================================

// 1. Convertimos las fechas de YYYY-MM-DD a DD/MM/YYYY
$fecha_firma_formato = !empty($datos['fecha_firma']) ? date('d/m/Y', strtotime($datos['fecha_firma'])) : '';
$fecha_mora_formato = !empty($datos['fecha_mora']) ? date('d/m/Y', strtotime($datos['fecha_mora'])) : '';
$fecha_calculo_formato = !empty($datos['fecha_calculo']) ? date('d/m/Y', strtotime($datos['fecha_calculo'])) : '';

// Función inteligente para limpiar ceros innecesarios (ej. 20.5000 -> 20.5, 20.0000 -> 20)
function limpiarDecimales($numero)
{
    $formateado = number_format((float)$numero, 4, '.', ',');
    if (strpos($formateado, '.') !== false) {
        $formateado = rtrim(rtrim($formateado, '0'), '.');
    }
    return $formateado;
}

// 2. Le pasamos el limpiador inteligente a todas las variables
$principal_formato   = limpiarDecimales($datos['principal']);
$int_mensual_formato = limpiarDecimales($datos['int_mensual']);
$int_total_formato   = limpiarDecimales($datos['int_total']);

$ord_mensual_formato = !empty($datos['ord_mensual']) ? limpiarDecimales($datos['ord_mensual']) : '0';
$ord_total_formato   = !empty($datos['ord_total']) ? limpiarDecimales($datos['ord_total']) : '0';
$gran_total_formato  = !empty($datos['gran_total']) ? limpiarDecimales($datos['gran_total']) : '0';

// ==========================================

// --- 1. VARIABLES DINÁMICAS ---
$templateProcessor->setValue('juzgado', $datos['juzgado']);
$templateProcessor->setValue('demandado', $datos['demandado']);
$templateProcessor->setValue('domicilio_dem', $datos['domicilio_dem']);
$templateProcessor->setValue('promovente', $datos['promovente']);
$templateProcessor->setValue('endosatarios_ratifican', $datos['endosatarios_ratifican'] ?? '');
$templateProcessor->setValue('endosatarios_pendientes', $datos['endosatarios_pendientes'] ?? '');
$templateProcessor->setValue('meses', $datos['meses']);

// Fechas
$templateProcessor->setValue('fecha_firma', $fecha_firma_formato);
$templateProcessor->setValue('fecha_mora', $fecha_mora_formato);
$templateProcessor->setValue('fecha_calculo', $fecha_calculo_formato);

// Cantidades de Dinero y Letras del Principal
$templateProcessor->setValue('principal', $principal_formato);
$templateProcessor->setValue('principal_letra', $datos['principal_letra']);

// Moratorio
$templateProcessor->setValue('tasa_mora_mensual', $datos['tasa_mora_mensual']);
$templateProcessor->setValue('int_mensual', $int_mensual_formato);
$templateProcessor->setValue('int_total', $int_total_formato);
$templateProcessor->setValue('int_total_letra', $datos['int_total_letra']);

// Ordinario 
$templateProcessor->setValue('tasa_ordinaria', $datos['tasa_ordinaria']);
$templateProcessor->setValue('ord_mensual', $ord_mensual_formato);
$templateProcessor->setValue('ord_total', $ord_total_formato);
$templateProcessor->setValue('ord_total_letra', $datos['ord_total_letra']);

// Gran Total
$templateProcessor->setValue('gran_total', $gran_total_formato);

// --- 2. VARIABLES FIJAS ---
$templateProcessor->setValue('actor', 'APOYO ECONOMICO FAMILIAR, SOCIEDAD ANONIMA DE CAPITAL VARIABLE, SOCIEDAD FINANCIERA DE OBJETO MULTIPLE, ENTIDAD NO REGULADA');
$templateProcessor->setValue('notaria_num', '151');
$templateProcessor->setValue('notaria_cd', 'CIUDAD DE MÉXICO');
$templateProcessor->setValue('notario', 'LIC. CECILIO GONZALEZ MARQUEZ');
$templateProcessor->setValue('libro', '5340');
$templateProcessor->setValue('escritura', '240840');

// Limpiar nombre para el archivo final
$nombreLimpio = str_replace(' ', '_', $datos['demandado']);
$nombreArchivoFinal = 'Demanda_' . $nombreLimpio . '.docx';

$rutaTemporal = tempnam(sys_get_temp_dir(), 'word') . '.docx';
$templateProcessor->saveAs($rutaTemporal);

// ESCUDO 3: Borramos basura en memoria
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
