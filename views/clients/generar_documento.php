<?php
session_start();
require_once("../../config/conexion.php");
// Si usas Composer, asegúrate de incluir el autoload
require_once 'vendor/autoload.php';
// 1. Recibir los datos enviados por JavaScript (Fetch API los envía como JSON)
$inputJSON = file_get_contents('php://input');
$datos = json_decode($inputJSON, true);

if (!$datos) {
    die("Error: No se recibieron datos.");
}

// 2. Ruta a tu plantilla de Word
$rutaPlantilla = '../../plantillas/plantilla_promocion.docx';
$templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor($rutaPlantilla);

// 3. Reemplazar las variables en el documento Word
// El primer parámetro es el nombre de la variable (sin ${}), el segundo es el valor a insertar
$templateProcessor->setValue('juzgado', $datos['juzgado']);
$templateProcessor->setValue('actor', $datos['actor']);
$templateProcessor->setValue('demandado', $datos['demandado']);
$templateProcessor->setValue('tipo_expediente', $datos['tipo_expediente'] ?? 'EXPEDIENTE');
$templateProcessor->setValue('expediente', $datos['expediente']);
$templateProcessor->setValue('expediente_interno', $datos['expediente_interno'] ?? '');
$templateProcessor->setValue('promovente', $datos['promovente']);
$templateProcessor->setValue('caracter', $datos['caracter']);
$templateProcessor->setValue('peticion', $datos['peticion']);
$templateProcessor->setValue('autorizados', $datos['autorizados']);

// 4. Guardar el archivo temporalmente
$nombreArchivoFinal = 'Promocion_' . ($datos['expediente_interno'] ?? '') . '_.docx';
$rutaTemporal = tempnam(sys_get_temp_dir(), 'word') . '.docx';
$templateProcessor->saveAs($rutaTemporal);

// 4.5 Registrar automáticamente la gestión del sistema
if (isset($datos['id_cuenta']) && !empty($datos['id_cuenta']) && isset($_SESSION['id_usuario'])) {
    $u = (int)$_SESSION['id_usuario'];
    $id_cuenta = (int)$datos['id_cuenta'];
    $DateAndTime = date('Y-m-d H:i:s');
    $accion = 9; // Legal
    $resultado = 40; // Proceso de Demanda
    
    $tipo = $datos['tipo_expediente'] ?? 'EXPEDIENTE';
    $texto_comentario = "Generación de Promoción | Tipo: " . $tipo . " | Juzgado: " . $datos['juzgado'] . " | Actor: " . $datos['actor'] . " | Promovente: " . $datos['promovente'] . " | Petición: " . $datos['peticion'];
    $comentario = mysqli_real_escape_string($conexion, $texto_comentario);
    
    mysqli_query($conexion, "CALL SP_GESTION('$u','$id_cuenta','$accion','$resultado','$DateAndTime','$comentario')");
}

// 5. Forzar la descarga del archivo
header('Content-Description: File Transfer');
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header('Content-Disposition: attachment; filename="' . $nombreArchivoFinal . '"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header('Pragma: public');
header('Content-Length: ' . filesize($rutaTemporal));

flush();
readfile($rutaTemporal);

// 6. Eliminar el archivo temporal del servidor para no ocupar espacio
unlink($rutaTemporal);
exit;
