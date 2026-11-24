<?php
require_once("../../config/conexion.php");
session_start();

if (!isset($_SESSION['usuario'])) {
    echo '<script>window.location.href="../../index.php";</script>';
    exit();
}

$usuario = $_SESSION['usuario'];

$res_usuario = mysqli_query($conexion, "SELECT id_usuario FROM USUARIOS WHERE usuario='$usuario'");
$row_usuario = mysqli_fetch_assoc($res_usuario);
$id_usuario = $row_usuario['id_usuario'] ?? null;

$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id_tarea"]) && $_POST["accion"] === "completada_con_direccion") {

    $id_tarea = intval($_POST["id_tarea"]);
    $comentarios = trim($_POST["comentarios_completada"]);

    // Obtenemos info de la tarea para el log
    $query = mysqli_query($conexion, "SELECT * FROM TAREAS WHERE id_tarea = $id_tarea");
    $tarea = mysqli_fetch_assoc($query);
    $id_cuenta = $tarea['id_cuenta'];

    // 1. ACTUALIZAR LA TAREA A "HECHA"
    $stmt = $conexion->prepare("UPDATE TAREAS SET estatus_tarea = 'HECHA', comentarios_tarea = ? WHERE id_tarea = ?");
    $stmt->bind_param("si", $comentarios, $id_tarea);
    $stmt->execute();
    $stmt->close();

    // 2. RECOPILAR DATOS DE LA DIRECCIÓN
    $calle = mysqli_real_escape_string($conexion, $_POST['calle'] ?? '');
    $no_ext = mysqli_real_escape_string($conexion, $_POST['no_exterior'] ?? '');
    $no_int = mysqli_real_escape_string($conexion, $_POST['no_interior'] ?? '');
    $colonia = mysqli_real_escape_string($conexion, $_POST['colonia'] ?? '');
    $cp = mysqli_real_escape_string($conexion, $_POST['cp'] ?? '');
    $mun_dir = mysqli_real_escape_string($conexion, $_POST['municipio_alcaldia'] ?? '');
    $est_dir = mysqli_real_escape_string($conexion, $_POST['estado'] ?? '');
    $entre = mysqli_real_escape_string($conexion, $_POST['entre_calles'] ?? '');
    $coord = mysqli_real_escape_string($conexion, $_POST['coordenadas'] ?? '');
    $tipo_dir = mysqli_real_escape_string($conexion, $_POST['tipo_dir'] ?? '');
    $ref = mysqli_real_escape_string($conexion, $_POST['referencias'] ?? '');

    // 3. OBTENER DIRECCIÓN ANTERIOR
    $check_dir = mysqli_query($conexion, "SELECT * FROM TAREAS_DIRECCIONES WHERE id_tarea_fk = $id_tarea");
    $dir_old = mysqli_fetch_assoc($check_dir);

    // 4. ACTUALIZAR O INSERTAR EN LA TABLA DE DIRECCIONES
    if ($check_dir && mysqli_num_rows($check_dir) > 0) {
        // Ya existía, actualizamos
        mysqli_query($conexion, "UPDATE TAREAS_DIRECCIONES SET 
            calle='$calle', no_exterior='$no_ext', no_interior='$no_int', colonia='$colonia', 
            cp='$cp', municipio_alcaldia='$mun_dir', estado='$est_dir', entre_calles='$entre', 
            coordenadas='$coord', tipo_dir='$tipo_dir', referencias='$ref' 
            WHERE id_tarea_fk = $id_tarea");
    } else {
        // No existía, creamos
        mysqli_query($conexion, "INSERT INTO TAREAS_DIRECCIONES 
            (id_tarea_fk, calle, no_exterior, no_interior, colonia, cp, municipio_alcaldia, estado, entre_calles, coordenadas, tipo_dir, referencias) 
            VALUES 
            ($id_tarea, '$calle', '$no_ext', '$no_int', '$colonia', '$cp', '$mun_dir', '$est_dir', '$entre', '$coord', '$tipo_dir', '$ref')");
    }

    // 5. GUARDAR EN EL HISTORIAL (LOG)
    $cambios = [];
    if ($tarea['estatus_tarea'] != 'HECHA') $cambios[] = "Estatus: '{$tarea['estatus_tarea']}' -> 'HECHA'";
    if ($tarea['comentarios_tarea'] != $comentarios) $cambios[] = "Comentarios: '{$tarea['comentarios_tarea']}' -> '$comentarios'";
    
    if (!$dir_old) {
        $cambios[] = "Dirección: [No existía] -> Guardada";
    } else {
        if (($dir_old['calle'] ?? '') != $calle) $cambios[] = "Calle: '{$dir_old['calle']}' -> '$calle'";
        if (($dir_old['no_exterior'] ?? '') != $no_ext) $cambios[] = "No Ext: '{$dir_old['no_exterior']}' -> '$no_ext'";
        if (($dir_old['colonia'] ?? '') != $colonia) $cambios[] = "Colonia: '{$dir_old['colonia']}' -> '$colonia'";
        if (($dir_old['municipio_alcaldia'] ?? '') != $mun_dir) $cambios[] = "Municipio: '{$dir_old['municipio_alcaldia']}' -> '$mun_dir'";
        if (($dir_old['estado'] ?? '') != $est_dir) $cambios[] = "Estado: '{$dir_old['estado']}' -> '$est_dir'";
        if (($dir_old['tipo_dir'] ?? '') != $tipo_dir) $cambios[] = "Tipo: '{$dir_old['tipo_dir']}' -> '$tipo_dir'";
    }

    $comentario = "Actualización Tarea Dir ID $id_tarea | " . implode(" | ", $cambios);

    $accion_gestion = 12;
    $resultado_gestion = 53;
    $comentario_sql = mysqli_real_escape_string($conexion, $comentario);

    mysqli_query($conexion, "CALL SP_GESTION('$id_usuario', '$id_cuenta', '$accion_gestion', '$resultado_gestion', '$DateAndTime', '$comentario_sql')");
    if (mysqli_more_results($conexion)) {
        mysqli_next_result($conexion);
    }

    // --- REDIRECCIÓN FORZADA AL EXPEDIENTE CORRECTO CON FALLBACK ANTIPANTALLA EN BLANCO ---
    if (!empty($tarea['expediente_cu'])) {
        $expediente = urlencode($tarea['expediente_cu']);
        $url_destino = "../../views/clients/datos_personales.php?expediente=" . $expediente . "&buscar=Buscar&mensaje=calificada_dir";
    } else {
        $url_destino = "../../views/users/home.php?mensaje=calificada_dir";
    }

    if (!headers_sent()) {
        header("Location: " . $url_destino);
    }
    echo "<!DOCTYPE html><html><head><meta charset='utf-8'>";
    echo "<meta http-equiv='refresh' content='0;url=" . htmlspecialchars($url_destino, ENT_QUOTES, "UTF-8") . "'>";
    echo "<script>window.location.href = " . json_encode($url_destino) . ";</script>";
    echo "</head><body>";
    echo "<p>Tarea calificada. Redirigiendo... Si no carga automáticamente, <a href='" . htmlspecialchars($url_destino, ENT_QUOTES, "UTF-8") . "'>haz clic aquí</a>.</p>";
    echo "</body></html>";
    exit();
} else {
    echo "Solicitud no válida.";
}
