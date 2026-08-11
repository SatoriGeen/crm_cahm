<?php
// Iniciamos el buffer
ob_start();

require_once 'vendor/autoload.php';

// Limpiamos caracteres especiales
\PhpOffice\PhpWord\Settings::setOutputEscapingEnabled(true);

$inputJSON = file_get_contents('php://input');
$datos = json_decode($inputJSON, true);

if (!$datos) {
    die("Error: No se recibieron datos del documento.");
}

$tipoDoc = $datos['tipo_documento'] ?? '';
$rutaPlantilla = '';

switch($tipoDoc) {
    case 'escrito_inicial':
        $rutaPlantilla = '../../plantillas/plantilla_escrito_inicial.docx';
        break;
    case 'demanda':
        $rutaPlantilla = '../../plantillas/plantilla_demanda.docx';
        break;
    case 'demanda_segac':
        $rutaPlantilla = '../../plantillas/plantilla_demanda_segac.docx';
        break;
    case 'promocion':
        $rutaPlantilla = '../../plantillas/plantilla_promocion.docx';
        break;
    case 'pagare':
        $rutaPlantilla = '../../plantillas/formato_pagare_AEF.docx';
        break;
    case 'pagare_cb':
        $rutaPlantilla = '../../plantillas/formato_pagare_AEF_codigoBarras.docx';
        break;
    default:
        die("Error: Tipo de documento no reconocido ($tipoDoc).");
}

if (!file_exists($rutaPlantilla)) {
    die("Error: No se encontró la plantilla en $rutaPlantilla. Por favor súbela.");
}

$templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor($rutaPlantilla);

// ==========================================
// MÁGIA DE FORMATO (Fechas y Monedas)
// ==========================================

function formatearFechaLarga($fecha_string) {
    if (empty($fecha_string)) return '';
    $meses = ['', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    $timestamp = strtotime($fecha_string);
    $dia = date('d', $timestamp);
    $mes_num = (int)date('m', $timestamp);
    $anio = date('Y', $timestamp);
    return $dia . ' del mes de ' . $meses[$mes_num] . ' del año ' . $anio;
}

function formatoMoneda($numero) {
    return number_format((float)$numero, 2, '.', ',');
}

function formatoPorcentaje($numero) {
    return number_format((float)$numero, 2, '.', '');
}

// Variables generales que aplican a casi todos
$varsComunes = [
    'expediente_cu', 'juzgado', 'demandado', 'domicilio_demandado', 
    'domicilio_embargo', 'titular_original', 'primer_endosante',
    'meses', 'años_meses', 'expediente_interno', 'tipo_expediente', 
    'actor', 'expediente', 'promovente', 'caracter', 'peticion'
];

foreach ($varsComunes as $var) {
    if (isset($datos[$var])) {
        $templateProcessor->setValue($var, $datos[$var]);
    } else {
        $templateProcessor->setValue($var, ''); // Default a vacío si no existe
    }
}
// Alias manuales para demanda y promocion
if (isset($datos['domicilio_dem'])) {
    $templateProcessor->setValue('domicilio_dem', $datos['domicilio_dem']);
}
if (isset($datos['tasa_ordinaria'])) {
    $templateProcessor->setValue('tasa_ordinaria', $datos['tasa_ordinaria']);
}
if (isset($datos['tasa_mora_mensual'])) {
    $templateProcessor->setValue('tasa_mora_mensual', formatoPorcentaje($datos['tasa_mora_mensual']));
}
if (isset($datos['anios_meses'])) {
    $templateProcessor->setValue('años_meses', $datos['anios_meses']);
}

// Municipio normalizado
if (!empty($datos['municipio'])) {
    $templateProcessor->setValue('municipio', mb_convert_case(mb_strtolower($datos['municipio'], 'UTF-8'), MB_CASE_TITLE, 'UTF-8'));
}

// Estado (plain text — usado en Pagaré y cualquier doc futuro)
if (!empty($datos['estado'])) {
    $templateProcessor->setValue('estado', $datos['estado']);
}

// Variables de configuración de periodo (exclusivas de pagare_cb)
if (isset($datos['dias_pago'])) {
    $templateProcessor->setValue('dias_pago', $datos['dias_pago']);
}
if (isset($datos['periodo_dias'])) {
    $templateProcessor->setValue('periodo_dias', $datos['periodo_dias']);
}

// Fechas
$fechasAFormatear = [
    'fecha_firma_pagare' => 'fecha_firma_pagare',
    'fecha_firma' => 'fecha_firma', // mora
    'fecha_ingreso_demanda' => 'fecha_ingreso_demanda',
    'fecha_endoso_secundarios' => 'fecha_endoso_secundarios',
    'vencimiento_final_credito' => 'vencimiento_final_credito'
];

foreach ($fechasAFormatear as $key => $varName) {
    if (!empty($datos[$key])) {
        $fechaFormato = formatearFechaLarga($datos[$key]);
        $templateProcessor->setValue($varName, $fechaFormato);
        if ($key === 'fecha_firma') {
            $templateProcessor->setValue('fecha_mora', $fechaFormato); // Alias
            $templateProcessor->setValue('firma_fecha', $fechaFormato); // Alias
        }
        // Para el Pagaré: fecha_firma_pagare también rellena ${fecha_firma} de la plantilla
        if ($key === 'fecha_firma_pagare' && in_array($tipoDoc, ['pagare', 'pagare_cb'])) {
            $templateProcessor->setValue('fecha_firma', $fechaFormato); // Alias exclusivo para Pagaré
        }
    }
}

// Monedas
$monedasAFormatear = [
    'suerte_principal' => ['suerte_principal', 'suerte_principal_letra'],
    'monto_int_mensual' => ['monto_int_mensual', ''],
    'monto_int_calculado' => ['monto_int_calculado', 'monto_int_calculado_letra'],
    'total' => ['total', 'total_letra'],
    // Alias para la demanda
    'principal' => ['principal', 'principal_letra'],
    'int_mensual' => ['int_mensual', ''],
    'int_total' => ['int_total', 'int_total_letra']
];

foreach ($monedasAFormatear as $key => $nombres) {
    if (isset($datos[$key])) {
        $templateProcessor->setValue($nombres[0], formatoMoneda($datos[$key]));
        if (!empty($nombres[1]) && isset($datos[$nombres[1]])) {
            $templateProcessor->setValue($nombres[1], $datos[$nombres[1]]);
        }
    }
}

// Porcentajes
if (isset($datos['porcentaje_anual'])) {
    $templateProcessor->setValue('porcentaje_anual', formatoPorcentaje($datos['porcentaje_anual']));
    if (isset($datos['porcentaje_anual_letra'])) {
        $templateProcessor->setValue('porcentaje_anual_letra', $datos['porcentaje_anual_letra']);
    }
}
if (isset($datos['porcentaje_mensual'])) {
    $templateProcessor->setValue('porcentaje_mensual', number_format((float)$datos['porcentaje_mensual'], 4, '.', ''));
}

// Datos específicos (Aval manual)
if (!empty($datos['ingreso_futuro_aval'])) {
    $templateProcessor->setValue('INGRESO_FUTURO_AVAL', $datos['ingreso_futuro_aval']);
} else {
    $templateProcessor->setValue('INGRESO_FUTURO_AVAL', ''); // Si no hay aval, lo dejamos vacío
}

// Bloques condicionales (Tabla de amortización)
$incluyeTabla = $datos['incluye_tabla'] ?? 'si';

try {
    if ($incluyeTabla === 'no') {
        $templateProcessor->cloneBlock('bloque_tabla_hechos', 0, true, false);
    } else {
        $templateProcessor->cloneBlock('bloque_tabla_hechos', 1, true, false);
    }
} catch (\Exception $e) {
    // Ignorar si el bloque no existe en la plantilla
}

try {
    if ($incluyeTabla === 'no') {
        $templateProcessor->cloneBlock('bloque_tabla_pruebas', 0, true, false);
    } else {
        $templateProcessor->cloneBlock('bloque_tabla_pruebas', 1, true, false);
    }
} catch (\Exception $e) {
    // Ignorar si el bloque no existe en la plantilla
}

// Limpiar nombre para el archivo final
$nombreDemandado = !empty($datos['demandado']) ? $datos['demandado'] : 'Documento';
$nombreLimpio = str_replace(' ', '_', $nombreDemandado);
$prefix = strtoupper($tipoDoc);
$nombreArchivoFinal = $prefix . '_' . $nombreLimpio . '.docx';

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
