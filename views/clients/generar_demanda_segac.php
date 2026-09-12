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

$rutaPlantilla = '../../plantillas/plantilla_demanda_segac.docx';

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
    'meses', 'años_meses', 'dias' // a veces viene en datos['anios_meses']
];

foreach ($varsComunes as $var) {
    if (isset($datos[$var])) {
        $templateProcessor->setValue($var, $datos[$var]);
    }
}
if (isset($datos['anios_meses'])) {
    $templateProcessor->setValue('años_meses', $datos['anios_meses']);
}

// Municipio normalizado
if (!empty($datos['municipio'])) {
    $templateProcessor->setValue('municipio', mb_convert_case(mb_strtolower($datos['municipio'], 'UTF-8'), MB_CASE_TITLE, 'UTF-8'));
} else {
    $templateProcessor->setValue('municipio', '');
}

// RFC y CURP (textos dinamicos)
$texto_rfc = !empty($datos['rfc_demandado']) ? ', con Registro Federal de Contribuyentes (RFC): ' . trim($datos['rfc_demandado']) : '';
$texto_curp = !empty($datos['curp_demandado']) ? ', con Clave Unica de Registro de Poblacion (CURP): ' . trim($datos['curp_demandado']) : '';
$templateProcessor->setValue('texto_rfc', $texto_rfc);
$templateProcessor->setValue('texto_curp', $texto_curp);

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
    } else {
        // Si no hay fecha, limpiamos para que no queden placeholders ${...} en el Word
        $templateProcessor->setValue($varName, '');
        if ($key === 'fecha_firma') {
            $templateProcessor->setValue('fecha_mora', '');
            $templateProcessor->setValue('firma_fecha', '');
        }
    }
}

// Monedas
$monedasAFormatear = [
    'suerte_principal' => ['suerte_principal', 'suerte_principal_letra'],
    'monto_int_mensual' => ['monto_int_mensual', ''],
    'monto_int_calculado' => ['monto_int_calculado', 'monto_int_calculado_letra'],
    'total' => ['total', 'total_letra']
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
    $templateProcessor->setValue('porcentaje_mensual', number_format((float)$datos['porcentaje_mensual'], 2, '.', ''));
}

// Variables de tiempo
if (!empty($datos['anios_meses'])) {
    $templateProcessor->setValue('años_meses', $datos['anios_meses']);
    $templateProcessor->setValue('anios_meses', $datos['anios_meses']);
} else {
    $templateProcessor->setValue('años_meses', '');
    $templateProcessor->setValue('anios_meses', '');
}
if (!empty($datos['meses'])) {
    $templateProcessor->setValue('meses', $datos['meses']);
} else {
    $templateProcessor->setValue('meses', '');
}
if (!empty($datos['dias'])) {
    $templateProcessor->setValue('dias', $datos['dias']);
} else {
    $templateProcessor->setValue('dias', '');
}

// Textos dinámicos para el Aval y gramática (Plural vs Singular)
$tieneAval = $datos['tiene_aval'] ?? 'no';
$nombreAval = $datos['ingreso_futuro_aval'] ?? '';
$demandado = $datos['demandado'] ?? '';

if ($tieneAval === 'si' && !empty($nombreAval)) {
    // Escenario con Aval (Plural)
    $textoIntro = 'C. ' . $demandado . ' en su calidad de obligado principal Y/O ' . $nombreAval . ' en su calidad de aval quienes se obligaron de manera solidaria y/o mancomunada, quienes tienen su domicilio en:';
    
    $textoHecho1 = 'las personas hoy demandadas C. ' . $demandado . ' en su calidad de obligado principal Y/O ' . $nombreAval . ' en su calidad de aval quienes se obligaron de manera solidaria y/o mancomunada, suscribieron';
    
    $textoHecho3 = 'las personas demandadas se han negado';
    
    $textoPruebas = 'C. ' . $demandado . ' en su calidad de obligado principal Y/O ' . $nombreAval . ' en su calidad de aval';
} else {
    // Escenario sin Aval (Singular)
    $textoIntro = 'C. ' . $demandado . ' en su calidad de obligado principal, quien se obligó al pago y tiene su domicilio en:';
    
    $textoHecho1 = 'la persona hoy demandada C. ' . $demandado . ' en su calidad de obligado principal, suscribió';
    
    $textoHecho3 = 'la persona demandada se ha negado';
    
    $textoPruebas = 'C. ' . $demandado . ' en su calidad de obligado principal';
}

$templateProcessor->setValue('texto_intro', $textoIntro);
$templateProcessor->setValue('texto_hecho1', $textoHecho1);
$templateProcessor->setValue('texto_hecho3', $textoHecho3);
$templateProcessor->setValue('texto_pruebas', $textoPruebas);

// Bloques condicionales (Tabla de amortización)
$incluyeTabla = $datos['incluye_tabla'] ?? 'si';
if ($incluyeTabla === 'no') {
    @$templateProcessor->cloneBlock('bloque_tabla_hechos', 0, true, false);
    @$templateProcessor->cloneBlock('bloque_tabla_pruebas', 0, true, false);
} else {
    // Si dice "si", dejamos el bloque con el texto borrando las etiquetas
    @$templateProcessor->cloneBlock('bloque_tabla_hechos', 1, true, false);
    @$templateProcessor->cloneBlock('bloque_tabla_pruebas', 1, true, false);
}

// Limpiar nombre para el archivo final
$nombreDemandado = !empty($datos['demandado']) ? $datos['demandado'] : 'Documento';
$nombreLimpio = str_replace(' ', '_', $nombreDemandado);
$nombreArchivoFinal = 'SEGAC_' . $nombreLimpio . '.docx';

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
