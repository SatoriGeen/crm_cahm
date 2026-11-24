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

$jurisdiccion = $datos['jurisdiccion'] ?? '';
if (empty($jurisdiccion) && !empty($datos['estado'])) {
    $textoEst = strtoupper($datos['estado']);
    $jurisdiccion = ((strpos($textoEst, 'MEXICO') !== false && strpos($textoEst, 'CIUDAD') !== false) || strpos($textoEst, 'CDMX') !== false) ? 'cdmx' : 'edomex';
}
if ($jurisdiccion !== 'cdmx') {
    $jurisdiccion = 'edomex';
}

switch($tipoDoc) {
    case 'escrito_inicial':
        if ($jurisdiccion === 'cdmx') {
            $rutaPlantilla = '../../plantillas/plantilla_escrito_inicial_cdmx.docx';
        } else {
            $rutaPlantilla = '../../plantillas/plantilla_escrito_inicial.docx';
        }
        break;
    case 'demanda':
        $rutaPlantilla = '../../plantillas/plantilla_demanda.docx';
        break;
    case 'demanda_segac':
        if ($jurisdiccion === 'cdmx') {
            $rutaPlantilla = '../../plantillas/plantilla_demanda_segac_cdmx.docx';
        } else {
            $rutaPlantilla = '../../plantillas/plantilla_demanda_segac.docx';
        }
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
    'meses', 'años_meses', 'expediente_interno', 'tipo_expediente', 
    'actor', 'expediente', 'promovente', 'caracter', 'peticion',
    'endosatarios_ratifican', 'endosatarios_pendientes'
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
if (!empty($datos['anios_meses'])) {
    // Sanitizar texto corrupto proveniente de caché JS
    $saneado = str_replace(['aos', 'aos', "\xEF\xBF\xBD"], 'años', $datos['anios_meses']);
    $saneado = mb_convert_encoding($saneado, 'UTF-8', 'UTF-8'); // Limpia caracteres inválidos extra
    $templateProcessor->setValue('años_meses', $saneado);
    $templateProcessor->setValue('anios_meses', $saneado);
} else {
    $templateProcessor->setValue('años_meses', '');
    $templateProcessor->setValue('anios_meses', '');
}
if (!empty($datos['meses'])) {
    $templateProcessor->setValue('meses', $datos['meses']);
} else {
    $templateProcessor->setValue('meses', '');
}

// Municipio normalizado
if (!empty($datos['municipio'])) {
    $templateProcessor->setValue('municipio', mb_convert_case(mb_strtolower($datos['municipio'], 'UTF-8'), MB_CASE_TITLE, 'UTF-8'));
} else {
    $templateProcessor->setValue('municipio', '');
}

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

// Variables de configuración de periodo (exclusivas de pagare_cb)
if (isset($datos['dias_pago'])) {
    $templateProcessor->setValue('dias_pago', $datos['dias_pago']);
}
if (isset($datos['periodo_dias'])) {
    $templateProcessor->setValue('periodo_dias', $datos['periodo_dias']);
}

// Fechas

// Extraemos las fechas del payload
$fechaFirmaPagare = formatearFechaLarga(isset($datos['fecha_firma_pagare']) ? $datos['fecha_firma_pagare'] : '');
$fechaMora = formatearFechaLarga(isset($datos['fecha_firma']) ? $datos['fecha_firma'] : ''); // Nota: fecha_firma en el payload es la fecha de Mora
$fechaIngresoDemanda = formatearFechaLarga(isset($datos['fecha_ingreso_demanda']) ? $datos['fecha_ingreso_demanda'] : '');
$fechaEndosoSec = formatearFechaLarga(isset($datos['fecha_endoso_secundarios']) ? $datos['fecha_endoso_secundarios'] : '');
$fechaVencFinal = formatearFechaLarga(isset($datos['vencimiento_final_credito']) ? $datos['vencimiento_final_credito'] : '');

// Asignaciones de fechas exactas
if ($fechaFirmaPagare) {
    $templateProcessor->setValue('fecha_firma_pagare', $fechaFirmaPagare);
    $templateProcessor->setValue('fecha_firma', $fechaFirmaPagare); // alias para Escrito Inicial y formato_pagare_AEF
    $templateProcessor->setValue('firma_fecha', $fechaFirmaPagare); // alias
} else {
    // Si dejaron en blanco, limpiamos para no tener literales feas en el word
    $templateProcessor->setValue('fecha_firma_pagare', '');
    $templateProcessor->setValue('fecha_firma', '');
    $templateProcessor->setValue('firma_fecha', '');
}

if ($fechaMora) {
    $templateProcessor->setValue('fecha_mora', $fechaMora); // Variable exclusiva para mora
} else {
    $templateProcessor->setValue('fecha_mora', '');
}

if ($fechaIngresoDemanda) {
    $templateProcessor->setValue('fecha_ingreso_demanda', $fechaIngresoDemanda);
} else {
    $templateProcessor->setValue('fecha_ingreso_demanda', '');
}

if ($fechaEndosoSec) {
    $templateProcessor->setValue('fecha_endoso_secundarios', $fechaEndosoSec);
} else {
    $templateProcessor->setValue('fecha_endoso_secundarios', '');
}

if ($fechaVencFinal) {
    $templateProcessor->setValue('vencimiento_final_credito', $fechaVencFinal);
} else {
    $templateProcessor->setValue('vencimiento_final_credito', '');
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

    // Listado dinamico de documentos exhibidos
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
    $textDocsGestiones = ' —identidad y ubicacion que quedan plenamente acreditadas con ' . implode(' y ', $docsIdentidad) . ', documentales que se anexan al presente libelo—';
}
$templateProcessor->setValue('texto_docs_gestiones', $textDocsGestiones);


// Limpiar nombre para el archivo final
$nombreDemandado = !empty($datos['demandado']) ? $datos['demandado'] : 'Documento';
$nombreLimpio = str_replace(' ', '_', $nombreDemandado);
if ($tipoDoc === 'escrito_inicial') {
    $prefijo = ($jurisdiccion === 'cdmx') ? 'ESCRITO_INICIAL_CDMX_' : 'ESCRITO_INICIAL_EDOMEX_';
    $nombreArchivoFinal = $prefijo . $nombreLimpio . '.docx';
} else {
    $prefix = strtoupper($tipoDoc);
    $nombreArchivoFinal = $prefix . '_' . $nombreLimpio . '.docx';
}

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
