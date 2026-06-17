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

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id_tarea"])) {
    $id_tarea = intval($_POST["id_tarea"]);
    $accion = $_POST["accion"];

    $query = mysqli_query($conexion, "SELECT * FROM TAREAS WHERE id_tarea = $id_tarea");
    $tarea = mysqli_fetch_assoc($query);
    $id_cuenta = $tarea['id_cuenta'];

    if ($accion === "completada") {
        $comentarios = trim($_POST["comentarios_completada"]);

        $stmt = $conexion->prepare("UPDATE TAREAS SET estatus_tarea = 'HECHA', comentarios_tarea = ? WHERE id_tarea = ?");
        $stmt->bind_param("si", $comentarios, $id_tarea);
        $stmt->execute();
        $stmt->close();

        $comentario = "Se marca tarea como completada.\n\n"
            . "**Datos anteriores:**\n"
            . "- Estatus: " . $tarea['estatus_tarea'] . "\n"
            . "- Comentarios: " . $tarea['comentarios_tarea'] . "\n\n"
            . "**Nuevos datos:**\n"
            . "- Estatus: HECHA\n"
            . "- Comentarios: $comentarios";
    } elseif ($accion === "posponer") {
        $nueva_fecha = $_POST["nueva_fecha"];
        $motivo = trim($_POST["motivo_aplazo"]);

        $stmt = $conexion->prepare("UPDATE TAREAS SET fecha_tarea = ?, comentarios_tarea = ?, estatus_tarea = 'Pendiente' WHERE id_tarea = ?");
        $stmt->bind_param("ssi", $nueva_fecha, $motivo, $id_tarea);
        $stmt->execute();
        $stmt->close();

        $comentario = "Se pospone tarea.\n\n"
            . "**Datos anteriores:**\n"
            . "- Fecha: " . $tarea['fecha_tarea'] . "\n"
            . "- Comentarios: " . $tarea['comentarios_tarea'] . "\n\n"
            . "**Nuevos datos:**\n"
            . "- Nueva fecha: $nueva_fecha\n"
            . "- Motivo del aplazo: $motivo\n"
            . "- Estatus: Pendiente";
    }

    $accion_gestion = 12;
    $resultado_gestion = 53;
    $comentario_sql = mysqli_real_escape_string($conexion, $comentario);

    mysqli_query($conexion, "CALL SP_GESTION('$id_usuario', '$id_cuenta', '$accion_gestion', '$resultado_gestion', '$DateAndTime', '$comentario_sql')");

    // --- REDIRECCIÓN INTELIGENTE ---
    // --- REDIRECCIÓN FORZADA AL EXPEDIENTE CORRECTO ---
    // Eliminamos la dependencia de HTTP_REFERER que causa el problema de rutas cruzadas.
    // Usamos el expediente_cu directamente de la base de datos.

    if (!empty($tarea['expediente_cu'])) {
        $expediente = urlencode($tarea['expediente_cu']);
        header("Location: ../../views/clients/datos_personales.php?expediente=" . $expediente . "&buscar=Buscar&mensaje=calificada");
    } else {
        // Fallback seguro en caso de que la tarea no tenga un expediente asignado
        header("Location: ../../views/users/home.php?mensaje=calificada");
    }
    exit();
}
