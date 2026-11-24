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

$jurisdiccion = $datos['jurisdiccion'] ?? 'edomex';
if ($jurisdiccion === 'cdmx') {
    $rutaPlantilla = '../../plantillas/plantilla_demanda_segac_cdmx.docx';
} else {
    $rutaPlantilla = '../../plantillas/plantilla_demanda_segac.docx';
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
    return $dia . " del mes de " . $meses[$mes_num] . " del a" . chr(195) . chr(177) . "o " . $anio;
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
    'meses', 'años_meses', 'dias', // a veces viene en datos['anios_meses']
    'endosatarios_ratifican', 'endosatarios_pendientes'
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
// Estado y variables de jurisdiccion (CDMX vs Estado de Mexico)
$estadoRaw = $datos['estado'] ?? '';
$esCdmx = ($jurisdiccion === 'cdmx') || 
          (strpos(strtoupper($estadoRaw), 'CIUDAD') !== false) || 
          (strpos(strtoupper($estadoRaw), 'CDMX') !== false);

if ($esCdmx) {
    $estadoFormateado = 'Ciudad de México';
    $estadoMayus = 'CIUDAD DE MÉXICO';
    $tipoMunicipio = 'Alcaldía';
    $tipoMunicipioMayus = 'ALCALDÍA';
    $artTipoMunicipio = 'la Alcaldía';
} elseif (!empty($estadoRaw) && strpos(strtoupper($estadoRaw), 'MEXICO') === false && strpos(strtoupper($estadoRaw), 'EDOMEX') === false) {
    $estadoFormateado = mb_convert_case(mb_strtolower($estadoRaw, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
    $estadoMayus = mb_strtoupper($estadoRaw, 'UTF-8');
    $tipoMunicipio = 'Municipio';
    $tipoMunicipioMayus = 'MUNICIPIO';
    $artTipoMunicipio = 'el Municipio';
} else {
    $estadoFormateado = 'Estado de México';
    $estadoMayus = 'ESTADO DE MÉXICO';
    $tipoMunicipio = 'Municipio';
    $tipoMunicipioMayus = 'MUNICIPIO';
    $artTipoMunicipio = 'el Municipio';
}

$templateProcessor->setValue('estado', $estadoFormateado);
$templateProcessor->setValue('estado_mayus', $estadoMayus);
$templateProcessor->setValue('ESTADO', $estadoMayus);
$templateProcessor->setValue('tipo_municipio', $tipoMunicipio);
$templateProcessor->setValue('tipo_municipio_mayus', $tipoMunicipioMayus);
$templateProcessor->setValue('art_tipo_municipio', $artTipoMunicipio);

// RFC, CURP y NSS (textos dinamicos y directos)
$texto_rfc = !empty($datos['rfc_demandado']) ? ', con Registro Federal de Contribuyentes (RFC): ' . trim($datos['rfc_demandado']) : '';
$texto_curp = !empty($datos['curp_demandado']) ? ', con Clave Unica de Registro de Poblacion (CURP): ' . trim($datos['curp_demandado']) : '';
$texto_nss = !empty($datos['nss_demandado']) ? ', con Número de Seguridad Social (NSS): ' . trim($datos['nss_demandado']) : '';

$templateProcessor->setValue('texto_rfc', $texto_rfc);
$templateProcessor->setValue('texto_curp', $texto_curp);
$templateProcessor->setValue('texto_nss', $texto_nss);

$nssLimpio = !empty($datos['nss_demandado']) ? trim($datos['nss_demandado']) : '';
$templateProcessor->setValue('nss_demandado', $nssLimpio);
$templateProcessor->setValue('nss', $nssLimpio);
$templateProcessor->setValue('rfc_demandado', !empty($datos['rfc_demandado']) ? trim($datos['rfc_demandado']) : '');
$templateProcessor->setValue('curp_demandado', !empty($datos['curp_demandado']) ? trim($datos['curp_demandado']) : '');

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


// ==========================================
// DOCUMENTACION ADICIONAL (Hechos 3 y 4)
// ==========================================
$docsSeleccionados = $datos['docs_seleccionados'] ?? [];
$tieneTablaAmort   = in_array('tabla_amort',       $docsSeleccionados);
$tieneSolicitud    = in_array('solicitud_credito',  $docsSeleccionados);
$tieneFormato      = in_array('formato_visita',     $docsSeleccionados);
$tieneIne          = in_array('ine',                $docsSeleccionados);
$tieneCheque       = in_array('cheque',             $docsSeleccionados);
$tieneComprobante  = in_array('comprobante',        $docsSeleccionados);

$fechaInicioAmort  = $datos['fecha_inicio_amort']  ?? '';
$periodicidadAmort = $datos['periodicidad_amort']  ?? '';
$fechaChequeRaw    = $datos['fecha_cheque']         ?? '';
$tipoComprobante   = $datos['tipo_comprobante']     ?? '';
$emisorComprobante = $datos['emisor_comprobante']   ?? '';

// --- HECHO 3: Parrafo de amortizacion + documentos adjuntos en hecho 3 ---
$textDocsHecho3 = '';
if ($tieneTablaAmort || $tieneSolicitud || $tieneFormato || $tieneIne || $tieneCheque) {
    $partes = [];
    if ($tieneTablaAmort) {
        $base = 'De igual forma, se aclara a su Senoria que la relacion juridica se robustece con la solicitud de credito que se adjunta al presente ocurso como anexo.';
        if (!empty($fechaInicioAmort) && !empty($periodicidadAmort)) {
            $fechaInicioFmt = formatearFechaLarga($fechaInicioAmort);
            $base .= ' Si bien el documento base de la accion no establece que el inicio de las amortizaciones comenzaria el dia ' . $fechaInicioFmt . ' con una periodicidad de ' . $periodicidadAmort . ', omitiendo plasmar de forma literal la cantidad liquida de cada abono sucesivo, dicha circunstancia queda plenamente subsanada, integrada y perfeccionada mediante la Tabla de Amortizacion que se adjunta, la cual constituye un binomio indisoluble con el pagare de merito.';
        }
        $partes[] = $base;
    }

    $docsExhibidos = [];
    if ($tieneSolicitud)   $docsExhibidos[] = 'copia de la solicitud de credito';
    if ($tieneFormato)     $docsExhibidos[] = '"FORMATO DE VISITA A DOMICILIO"';
    if ($tieneIne)         $docsExhibidos[] = 'copia cotejada de la credencial para votar, documental que contiene la firma autografa del demandado';
    if ($tieneCheque) {
        $fmtCheque = !empty($fechaChequeRaw) ? ', de fecha ' . formatearFechaLarga($fechaChequeRaw) : '';
        $docsExhibidos[] = 'copia del cheque emitido por la institucion BBVA BANCOMER' . $fmtCheque . ', documental que contiene la firma autografa del demandado, su nombre y la leyenda expresa "Recibi Cheque Original"';
    }

    if (!empty($docsExhibidos)) {
        $intro = (!empty($partes)) ? ' Aunado a lo anterior, y para acreditar de manera fehaciente la solicitud de dicho prestamo, se exhibe ' : 'Para acreditar la solicitud de prestamo, se exhibe ';
        $partes[] = $intro . implode(', y se exhibe ', $docsExhibidos) . '.';
    }

    if ($tieneTablaAmort && !empty($datos['vencimiento_final_credito'])) {
        $fechaVencFmt = formatearFechaLarga($datos['vencimiento_final_credito']);
        $partes[] = 'En consecuencia, en dicha tabla se desglosan con absoluta precision los montos y las fechas de los pagos periodicos, concatenando la exigibilidad de la obligacion y fijando de manera indubitable como fecha de vencimiento final del credito el dia ' . $fechaVencFmt . '; razon por la cual la presente accion cambiaria directa se ejercita plenamente dentro del termino legal de tres anos aplicable a la via ejecutiva mercantil.';
    }

    $textDocsHecho3 = ' ' . implode(' ', $partes);
}
$templateProcessor->setValue('texto_docs_hecho3', $textDocsHecho3);

// --- HECHO 4 / GESTIONES: Insercion de documentos de identidad dentro del parrafo de gestiones ---
$textDocsGestiones = '';
if ($tieneIne || $tieneComprobante) {
    $docsIdentidad = [];
    if ($tieneIne) {
        $docsIdentidad[] = 'la copia de la credencial para votar (INE)';
    }
    if ($tieneComprobante) {
        $textoComp = 'el comprobante de domicilio';
        if (!empty($emisorComprobante)) $textoComp .= ' emitido por ' . strtoupper($emisorComprobante);
        if (!empty($tipoComprobante))   $textoComp .= ' (Comprobante de pago de ' . strtoupper($tipoComprobante) . ')';
        $docsIdentidad[] = $textoComp;
    }
    $textDocsGestiones = ' - identidad y ubicacion que quedan plenamente acreditadas con ' . implode(' y ', $docsIdentidad) . ', documentales que se anexan al presente libelo- ';
}
$templateProcessor->setValue('texto_docs_gestiones', $textDocsGestiones);

// Limpiar nombre para el archivo final
$nombreDemandado = !empty($datos['demandado']) ? $datos['demandado'] : 'Documento';
$nombreLimpio = str_replace(' ', '_', $nombreDemandado);
$prefijo = ($jurisdiccion === 'cdmx') ? 'SEGAC_CDMX_' : 'SEGAC_EDOMEX_';
$nombreArchivoFinal = $prefijo . $nombreLimpio . '.docx';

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
