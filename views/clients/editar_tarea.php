<?php
require_once("../../config/conexion.php");
session_start();

$usuario = $_SESSION['usuario'];
$query = mysqli_query($conexion, "SELECT * FROM USUARIOS WHERE usuario='$usuario'");
$us = mysqli_fetch_assoc($query);
$u = $us['id_usuario'];

$date = date('Y-m-d H:i:s');
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a");

if (!isset($_GET['id_tarea'])) {
    echo "ID de tarea no proporcionado.";
    exit();
}

$id_tarea = (int) $_GET['id_tarea'];

// Capturar la URL de origen para saber a dónde regresar después de guardar

// Obtener la tarea
$query = mysqli_query($conexion, "SELECT * FROM TAREAS WHERE id_tarea = $id_tarea");
$tarea = mysqli_fetch_assoc($query);

if (!$tarea) {
    echo "Tarea no encontrada.";
    exit();
}

// Obtener la dirección SOLO si existe y de forma 100% segura
$query_dir = mysqli_query($conexion, "SELECT * FROM TAREAS_DIRECCIONES WHERE id_tarea_fk = $id_tarea");

if ($query_dir && mysqli_num_rows($query_dir) > 0) {
    $direccion = mysqli_fetch_assoc($query_dir);
} else {
    // Si no era de Confirmar Dirección, creamos un arreglo vacío para que PHP no marque error
    $direccion = [];
}

// Variables de dirección (Si no existen en el arreglo, quedan en blanco)
$pre_calle = $direccion['calle'] ?? '';
$pre_no_ext = $direccion['no_exterior'] ?? '';
$pre_no_int = $direccion['no_interior'] ?? '';
$pre_colonia = $direccion['colonia'] ?? '';
$pre_cp = $direccion['cp'] ?? '';
$pre_municipio_dir = $direccion['municipio_alcaldia'] ?? '';
$pre_estado_dir = $direccion['estado'] ?? '';
$pre_entre = $direccion['entre_calles'] ?? '';
$pre_coord = $direccion['coordenadas'] ?? '';
$pre_tipo_dir = $direccion['tipo_dir'] ?? '';
$pre_ref = $direccion['referencias'] ?? '';

// --- LÓGICA HÍBRIDA: RECUPERAR DATOS DEL CATÁLOGO ---
$estado_pre = "";
$municipio_pre = "";
$id_juzgado_pre = "";
$nombre_juzgado_pre = "";

if (!empty($tarea['id_juzgado_fk'])) {
    $id_busqueda = $tarea['id_juzgado_fk'];
    $sql_cat = "SELECT * FROM CATALOGO_JUZGADOS WHERE id_juzgado = '$id_busqueda' LIMIT 1";
    $query_cat = mysqli_query($conexion, $sql_cat);

    if ($fila_cat = mysqli_fetch_assoc($query_cat)) {
        $estado_pre = $fila_cat['estado_juzgado'];
        $municipio_pre = $fila_cat['municipio_juzgado'];
        $id_juzgado_pre = $fila_cat['id_juzgado'];
        $nombre_juzgado_pre = $fila_cat['juzgado_asignado'];
    }
} elseif (!empty($tarea['juzgado_tarea'])) {
    $nombre_busqueda = mysqli_real_escape_string($conexion, $tarea['juzgado_tarea']);
    $sql_cat = "SELECT * FROM CATALOGO_JUZGADOS WHERE juzgado_asignado = '$nombre_busqueda' OR juzgado_principal = '$nombre_busqueda' LIMIT 1";
    $query_cat = mysqli_query($conexion, $sql_cat);

    if ($fila_cat = mysqli_fetch_assoc($query_cat)) {
        $estado_pre = $fila_cat['estado_juzgado'];
        $municipio_pre = $fila_cat['municipio_juzgado'];
        $id_juzgado_pre = $fila_cat['id_juzgado'];
        $nombre_juzgado_pre = $fila_cat['juzgado_asignado'];
    } else {
        $nombre_juzgado_pre = $tarea['juzgado_tarea'];
    }
}

$query_id = mysqli_query($conexion, "SELECT id_cuenta FROM TAREAS WHERE id_tarea = $id_tarea");
$id_cuenta = ($query_id && mysqli_num_rows($query_id) > 0) ? mysqli_fetch_assoc($query_id)['id_cuenta'] : null;

// Obtener usuarios
$usuarios = [];
$sql_u = "SELECT usuario, CONCAT(nom_u, ' ', apellidop_u, ' ', apellidom_u) AS nombre_completo FROM USUARIOS WHERE activo_u ORDER BY nombre_completo ASC";
$resultado_u = mysqli_query($conexion, $sql_u);
if ($resultado_u && mysqli_num_rows($resultado_u) > 0) {
    while ($fila = mysqli_fetch_assoc($resultado_u)) {
        $usuarios[] = ['usuario' => $fila['usuario'], 'nombre' => $fila['nombre_completo']];
    }
}

// --- PROCESAR ACTUALIZACIÓN (POST) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Escapar las variables principales para la consulta
    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion_tarea']);
    $tipo = mysqli_real_escape_string($conexion, $_POST['tipo_tarea']);
    $id_juzgado_nuevo = isset($_POST['juzgado_tarea_id']) && is_numeric($_POST['juzgado_tarea_id']) ? $_POST['juzgado_tarea_id'] : 'NULL';
    $nombre_juzgado_nuevo = mysqli_real_escape_string($conexion, $_POST['nombre_juzgado_texto']);
    $exp_juzgado = mysqli_real_escape_string($conexion, $_POST['expediente_juzgado']);

    // --- NUEVO CAMPO CAPTURADO ---
    $numero_exhorto = mysqli_real_escape_string($conexion, $_POST['numero_exhorto'] ?? '');
    $secretaria = mysqli_real_escape_string($conexion, $_POST['secretaria'] ?? '');
    $fecha_ultima_publicacion = mysqli_real_escape_string($conexion, $_POST['fecha_ultima_publicacion'] ?? '');

    $fecha = $_POST['fecha_tarea'];
    $usuario_asig = mysqli_real_escape_string($conexion, $_POST['usuario_asignado_a_tarea']);
    $comentarios = mysqli_real_escape_string($conexion, $_POST['comentarios_tarea']);
    $estatus = mysqli_real_escape_string($conexion, $_POST['estatus_tarea']);
    $prioridad_tarea = mysqli_real_escape_string($conexion, $_POST['prioridad_tarea'] ?? 'Normal');
    $url_redireccion = $_POST['url_origen'] ?? '';

    // 2. Escapar y asignar variables de dirección para usarlas en la comparación e inserción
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
    $ref = mysqli_real_escape_string($conexion, $_POST['referencias_dir'] ?? '');

    // --- 3. LÓGICA DE AUDITORÍA: COMPARAR VIEJO VS NUEVO ---
    $cambios = [];

    // Tarea Principal
    if ($tarea['descripcion_tarea'] != $_POST['descripcion_tarea']) $cambios[] = "Desc: '{$tarea['descripcion_tarea']}' -> '{$_POST['descripcion_tarea']}'";
    if ($tarea['tipo_tarea'] != $_POST['tipo_tarea']) $cambios[] = "Tipo: '{$tarea['tipo_tarea']}' -> '{$_POST['tipo_tarea']}'";
    if (($tarea['prioridad_tarea'] ?? 'Normal') != $prioridad_tarea) $cambios[] = "Prioridad: '" . ($tarea['prioridad_tarea'] ?? 'Normal') . "' -> '$prioridad_tarea'";
    if ($tarea['juzgado_tarea'] != $_POST['nombre_juzgado_texto']) $cambios[] = "Juzgado: '{$tarea['juzgado_tarea']}' -> '{$_POST['nombre_juzgado_texto']}'";
    if ($tarea['expediente_juzgado'] != $_POST['expediente_juzgado']) $cambios[] = "Expediente: '{$tarea['expediente_juzgado']}' -> '{$_POST['expediente_juzgado']}'";

    // --- LÓGICA DE CAMBIO PARA EL NUEVO CAMPO ---
    if (($tarea['numero_exhorto'] ?? '') != ($_POST['numero_exhorto'] ?? '')) $cambios[] = "Exhorto: '" . ($tarea['numero_exhorto'] ?? '') . "' -> '{$_POST['numero_exhorto']}'";
    if (($tarea['secretaria'] ?? '') != ($_POST['secretaria'] ?? '')) $cambios[] = "Secretaría: '" . ($tarea['secretaria'] ?? '') . "' -> '{$_POST['secretaria']}'";
    if (($tarea['fecha_ultima_publicacion'] ?? '') != ($_POST['fecha_ultima_publicacion'] ?? '')) $cambios[] = "Últ. Pub: '" . ($tarea['fecha_ultima_publicacion'] ?? '') . "' -> '{$_POST['fecha_ultima_publicacion']}'";

    if ($tarea['fecha_tarea'] != $_POST['fecha_tarea']) $cambios[] = "Fecha: '{$tarea['fecha_tarea']}' -> '{$_POST['fecha_tarea']}'";
    if ($tarea['usuario_asignado_a_tarea'] != $_POST['usuario_asignado_a_tarea']) $cambios[] = "Asignado a: '{$tarea['usuario_asignado_a_tarea']}' -> '{$_POST['usuario_asignado_a_tarea']}'";
    if ($tarea['comentarios_tarea'] != $_POST['comentarios_tarea']) $cambios[] = "Notas: '{$tarea['comentarios_tarea']}' -> '{$_POST['comentarios_tarea']}'";
    if ($tarea['estatus_tarea'] != $_POST['estatus_tarea']) $cambios[] = "Estatus: '{$tarea['estatus_tarea']}' -> '{$_POST['estatus_tarea']}'";

    // Direcciones (Solo evaluamos si es tipo Confirmar Dirección)
    if ($_POST['tipo_tarea'] === 'Confirmar Dirección') {
        if ($pre_calle != $_POST['calle']) $cambios[] = "Calle: '$pre_calle' -> '{$_POST['calle']}'";
        if ($pre_no_ext != $_POST['no_exterior']) $cambios[] = "No. Ext: '$pre_no_ext' -> '{$_POST['no_exterior']}'";
        if ($pre_colonia != $_POST['colonia']) $cambios[] = "Colonia: '$pre_colonia' -> '{$_POST['colonia']}'";
        if ($pre_municipio_dir != $_POST['municipio_alcaldia']) $cambios[] = "Municipio: '$pre_municipio_dir' -> '{$_POST['municipio_alcaldia']}'";
        if ($pre_estado_dir != $_POST['estado']) $cambios[] = "Estado: '$pre_estado_dir' -> '{$_POST['estado']}'";
        if ($pre_tipo_dir != $_POST['tipo_dir']) $cambios[] = "Tipo de Domicilio: '$pre_tipo_dir' -> '{$_POST['tipo_dir']}'";
    } elseif ($tarea['tipo_tarea'] === 'Confirmar Dirección' && $_POST['tipo_tarea'] !== 'Confirmar Dirección') {
        $cambios[] = "[Se eliminó la dirección vinculada al cambiar el tipo de tarea]";
    }

    // Armar el comentario final
    if (count($cambios) > 0) {
        $comentario = "Cambios en ID TAREA: $id_tarea | " . implode(" | ", $cambios);
    } else {
        $comentario = "Se actualizó la tarea ID $id_tarea (Clic a guardar sin modificar datos).";
    }
    // --------------------------------------------------------

    // 4. ACTUALIZAR TAREA PRINCIPAL (NUEVO CAMPO AGREGADO A LA CONSULTA)
    $fecha_pub_val = !empty($fecha_ultima_publicacion) ? "'$fecha_ultima_publicacion'" : "NULL";
    $sql_update = "UPDATE TAREAS SET 
        descripcion_tarea = '$descripcion', tipo_tarea = '$tipo',
        prioridad_tarea = '$prioridad_tarea',
        juzgado_tarea = '$nombre_juzgado_nuevo', id_juzgado_fk = $id_juzgado_nuevo, 
        expediente_juzgado = '$exp_juzgado', 
        numero_exhorto = '$numero_exhorto', 
        secretaria = '$secretaria',
        fecha_ultima_publicacion = $fecha_pub_val,
        fecha_tarea = '$fecha',
        usuario_asignado_a_tarea = '$usuario_asig', comentarios_tarea = '$comentarios',
        estatus_tarea = '$estatus' WHERE id_tarea = $id_tarea";
    $update = mysqli_query($conexion, $sql_update);

    // 5. ACTUALIZAR O INSERTAR DIRECCIÓN SI ES TIPO "CONFIRMAR DIRECCIÓN"
    if ($tipo === 'Confirmar Dirección') {
        $check_dir = mysqli_query($conexion, "SELECT id_tarea_fk FROM TAREAS_DIRECCIONES WHERE id_tarea_fk = $id_tarea");

        if ($check_dir && mysqli_num_rows($check_dir) > 0) {
            mysqli_query($conexion, "UPDATE TAREAS_DIRECCIONES SET 
                calle='$calle', no_exterior='$no_ext', no_interior='$no_int', colonia='$colonia', 
                cp='$cp', municipio_alcaldia='$mun_dir', estado='$est_dir', entre_calles='$entre', 
                coordenadas='$coord', tipo_dir='$tipo_dir', referencias='$ref' 
                WHERE id_tarea_fk = $id_tarea");
        } else {
            mysqli_query($conexion, "INSERT INTO TAREAS_DIRECCIONES 
                (id_tarea_fk, calle, no_exterior, no_interior, colonia, cp, municipio_alcaldia, estado, entre_calles, coordenadas, tipo_dir, referencias) 
                VALUES 
                ($id_tarea, '$calle', '$no_ext', '$no_int', '$colonia', '$cp', '$mun_dir', '$est_dir', '$entre', '$coord', '$tipo_dir', '$ref')");
        }
    } else {
        mysqli_query($conexion, "DELETE FROM TAREAS_DIRECCIONES WHERE id_tarea_fk = $id_tarea");
    }

    if ($update) {
        $accion = 12;
        $resultado = 53;

        // El SP_GESTION AHORA INSERTA LA CADENA DINÁMICA DE CAMBIOS
        mysqli_query($conexion, "CALL SP_GESTION('$u', '$id_cuenta', '$accion', '$resultado', '$DateAndTime', '" . mysqli_real_escape_string($conexion, $comentario) . "')");

        // --- REDIRECCIÓN FORZADA AL EXPEDIENTE CORRECTO ---
        // Ya no confiamos en de dónde venía el usuario, lo mandamos exactamente 
        // al expediente_cu al que pertenece esta tarea.
        header("Location: ../../views/clients/datos_personales.php?expediente=" . urlencode($tarea['expediente_cu']) . "&buscar=Buscar&mensaje=editada");
        exit();
    } else {
        $error = "Error al actualizar la tarea: " . mysqli_error($conexion);
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Editar Tarea #<?php echo $tarea['id_tarea']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            max-width: 800px;
            margin: 40px auto;
            box-shadow: 0 4px 15px rgba(31, 59, 115, 0.3);
            border-radius: 12px;
        }

        .card-header {
            background-color: #1f3b73;
            color: white;
            font-weight: 700;
            font-size: 1.5rem;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            text-align: center;
            padding: 1.5rem;
        }

        label {
            font-weight: 600;
            color: #1f3b73;
        }

        .btn-save {
            background-color: #1f3b73;
            color: white;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        .btn-save:hover {
            background-color: #162b54;
            color: white;
        }
    </style>
</head>

<body>
    <div class="card">
        <div class="card-header">
            Editar Tarea #<?php echo $tarea['id_tarea']; ?> - Exp: <?php echo htmlspecialchars($tarea['expediente_cu']); ?>
        </div>
        <div class="card-body p-4">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label for="descripcion_tarea" class="form-label">Descripción</label>
                    <textarea id="descripcion_tarea" name="descripcion_tarea" class="form-control" rows="2" required><?php echo htmlspecialchars($tarea['descripcion_tarea']); ?></textarea>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label mt-2">Tipo tarea</label>
                        <select name="tipo_tarea" id="tipo_tarea_select" class="form-select" required>
                            <option value="">Selecciona</option>
                            <option value="Presencial" <?php if ($tarea['tipo_tarea'] == 'Presencial') echo 'selected'; ?>>Presencial</option>
                            <option value="Remota/En línea" <?php if ($tarea['tipo_tarea'] == 'Remota/En línea') echo 'selected'; ?>>Remota/En línea</option>
                            <option value="Confirmar Dirección" <?php if ($tarea['tipo_tarea'] == 'Confirmar Dirección') echo 'selected'; ?>>Confirmar Dirección</option>
                            <option value="Seguimiento de Pago" <?php if ($tarea['tipo_tarea'] == 'Seguimiento de Pago') echo 'selected'; ?>>Seguimiento de Pago</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label mt-2">Prioridad</label>
                        <select name="prioridad_tarea" id="prioridad_tarea" class="form-select" required>
                            <option value="Normal" <?php if (($tarea['prioridad_tarea'] ?? 'Normal') == 'Normal') echo 'selected'; ?>>Normal</option>
                            <option value="Baja" <?php if (($tarea['prioridad_tarea'] ?? '') == 'Baja') echo 'selected'; ?>>Baja</option>
                            <option value="Media" <?php if (($tarea['prioridad_tarea'] ?? '') == 'Media') echo 'selected'; ?>>Media</option>
                            <option value="Alta" <?php if (($tarea['prioridad_tarea'] ?? '') == 'Alta') echo 'selected'; ?>>Alta</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-12">
                        <label for="estatus_tarea" class="form-label mt-2">Estatus</label>
                        <select id="estatus_tarea" name="estatus_tarea" class="form-select" required>
                            <option value="Pendiente" <?php if (strtolower($tarea['estatus_tarea']) == 'pendiente') echo 'selected'; ?>>Pendiente</option>
                            <option value="Hecha" <?php if (strtolower($tarea['estatus_tarea']) == 'hecha') echo 'selected'; ?>>Hecha</option>
                        </select>
                    </div>
                </div>

                <div id="divDireccion" style="display: none; background-color: #f1f4f9; padding: 20px; border-radius: 8px; margin-top: 20px; border: 1px solid #dee2e6;">
                    <h6 class="mb-3 text-primary border-bottom pb-2">Detalles de la Dirección a Confirmar</h6>
                    <div class="row g-2">
                        <div class="col-md-6"><label class="form-label small">Calle</label><input type="text" class="form-control form-control-sm dir-req" name="calle" value="<?= htmlspecialchars($pre_calle) ?>"></div>
                        <div class="col-md-3"><label class="form-label small">No. Ext.</label><input type="text" class="form-control form-control-sm dir-req" name="no_exterior" value="<?= htmlspecialchars($pre_no_ext) ?>"></div>
                        <div class="col-md-3"><label class="form-label small">No. Int.</label><input type="text" class="form-control form-control-sm" name="no_interior" value="<?= htmlspecialchars($pre_no_int) ?>"></div>

                        <div class="col-md-4 mt-2"><label class="form-label small">Colonia</label><input type="text" class="form-control form-control-sm dir-req" name="colonia" value="<?= htmlspecialchars($pre_colonia) ?>"></div>
                        <div class="col-md-2 mt-2"><label class="form-label small">C.P.</label><input type="text" class="form-control form-control-sm dir-req" name="cp" maxlength="5" value="<?= htmlspecialchars($pre_cp) ?>"></div>
                        <div class="col-md-3 mt-2"><label class="form-label small">Municipio/Alcaldía</label><input type="text" class="form-control form-control-sm dir-req" name="municipio_alcaldia" value="<?= htmlspecialchars($pre_municipio_dir) ?>"></div>
                        <div class="col-md-3 mt-2"><label class="form-label small">Estado</label><input type="text" class="form-control form-control-sm dir-req" name="estado" value="<?= htmlspecialchars($pre_estado_dir) ?>"></div>

                        <div class="col-md-4 mt-2"><label class="form-label small">Entre calles</label><input type="text" class="form-control form-control-sm" name="entre_calles" value="<?= htmlspecialchars($pre_entre) ?>"></div>
                        <div class="col-md-4 mt-2"><label class="form-label small">Coordenadas</label><input type="text" class="form-control form-control-sm" name="coordenadas" value="<?= htmlspecialchars($pre_coord) ?>"></div>
                        <div class="col-md-4 mt-2">
                            <label class="form-label small">Tipo de dirección</label>
                            <select name="tipo_dir" class="form-select form-select-sm dir-req">
                                <option value="">Selecciona</option>
                                <option value="Domicilio particular" <?= $pre_tipo_dir == 'Domicilio particular' ? 'selected' : '' ?>>Domicilio particular</option>
                                <option value="Trabajo" <?= $pre_tipo_dir == 'Trabajo' ? 'selected' : '' ?>>Trabajo / Empleo</option>
                                <option value="Comercio propio" <?= $pre_tipo_dir == 'Comercio propio' ? 'selected' : '' ?>>Comercio propio / PYME</option>
                                <option value="Aval" <?= $pre_tipo_dir == 'Aval' ? 'selected' : '' ?>>Aval / Referencia</option>
                                <option value="Otro" <?= $pre_tipo_dir == 'Otro' ? 'selected' : '' ?>>Otro</option>
                            </select>
                        </div>
                        <div class="col-12 mt-2">
                            <label class="form-label small">Referencias Extras</label>
                            <input type="text" class="form-control form-control-sm" name="referencias_dir" value="<?= htmlspecialchars($pre_ref) ?>">
                        </div>
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <label class="form-label">Secretaría</label>
                        <input type="text" name="secretaria" class="form-control" value="<?php echo htmlspecialchars($tarea['secretaria'] ?? ''); ?>" />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Fecha Última Publicación</label>
                        <input type="date" name="fecha_ultima_publicacion" class="form-control" value="<?php echo htmlspecialchars($tarea['fecha_ultima_publicacion'] ?? ''); ?>" />
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-md-3">
                        <label class="form-label">Exp. Juzgado</label>
                        <input type="text" name="expediente_juzgado" class="form-control" value="<?php echo htmlspecialchars($tarea['expediente_juzgado']); ?>" />
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">No. Exhorto</label>
                        <input type="text" name="numero_exhorto" class="form-control" value="<?php echo htmlspecialchars($tarea['numero_exhorto'] ?? ''); ?>" />
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Fecha</label>
                        <input type="date" name="fecha_tarea" class="form-control" value="<?php echo htmlspecialchars($tarea['fecha_tarea']); ?>" required />
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Usuario Asignado</label>
                        <select name="usuario_asignado_a_tarea" class="form-select">
                            <option value="">Selecciona</option>
                            <?php foreach ($usuarios as $u): ?>
                                <option value="<?= htmlspecialchars($u['usuario']) ?>" <?php if ($tarea['usuario_asignado_a_tarea'] == $u['usuario']) echo 'selected'; ?>>
                                    <?= htmlspecialchars($u['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-md-4">
                        <label class="form-label">Estado</label>
                        <select id="select-estado" class="form-select">
                            <option value="">Selecciona</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Municipio</label>
                        <select id="select-municipio" class="form-select" disabled>
                            <option value="">Selecciona estado primero</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Juzgado</label>
                        <select name="juzgado_tarea_id" id="select-juzgado" class="form-select" disabled required>
                            <option value="">Selecciona municipio</option>
                        </select>
                        <input type="hidden" name="nombre_juzgado_texto" id="nombre_juzgado_texto" value="<?php echo htmlspecialchars($nombre_juzgado_pre); ?>">
                    </div>
                </div>

                <div class="mb-4 mt-4">
                    <label class="form-label">Comentarios / Notas</label>
                    <textarea name="comentarios_tarea" class="form-control" rows="2"><?php echo htmlspecialchars($tarea['comentarios_tarea']); ?></textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="../../views/clients/datos_personales.php?expediente=<?php echo urlencode($tarea['expediente_cu']); ?>&buscar=Buscar" class="btn btn-outline-secondary px-4">Cancelar</a>
                    <button type="submit" class="btn btn-save px-5">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // --- MOSTRAR/OCULTAR DIRECCIÓN ---
            const selectTipo = document.getElementById('tipo_tarea_select');
            const divDir = document.getElementById('divDireccion');
            const reqFields = document.querySelectorAll('.dir-req');

            function toggleDir() {
                if (selectTipo.value === 'Confirmar Dirección') {
                    divDir.style.display = 'block';
                    reqFields.forEach(f => f.setAttribute('required', 'required'));
                } else {
                    divDir.style.display = 'none';
                    reqFields.forEach(f => f.removeAttribute('required'));
                }
            }
            selectTipo.addEventListener('change', toggleDir);
            toggleDir(); // Validar al cargar

            // --- CARGA DE JUZGADOS ---
            const estadoSelect = document.getElementById("select-estado");
            const municipioSelect = document.getElementById("select-municipio");
            const juzgadoSelect = document.getElementById("select-juzgado");
            const nombreJuzgadoHidden = document.getElementById("nombre_juzgado_texto");

            const estadoDB = "<?php echo $estado_pre; ?>";
            const municipioDB = "<?php echo $municipio_pre; ?>";
            const juzgadoID_DB = "<?php echo $id_juzgado_pre; ?>";

            fetch("../../app/clients/get_estados.php")
                .then(res => res.json())
                .then(estados => {
                    estadoSelect.innerHTML = '<option value="">Selecciona</option>';
                    estados.forEach(est => {
                        const isSelected = (est === estadoDB) ? 'selected' : '';
                        estadoSelect.innerHTML += `<option value="${est}" ${isSelected}>${est}</option>`;
                    });
                    if (estadoDB) cargarMunicipios(estadoDB, municipioDB, juzgadoID_DB);
                });

            function cargarMunicipios(estado, munActual, juzIDActual) {
                municipioSelect.disabled = true;
                juzgadoSelect.disabled = true;
                municipioSelect.innerHTML = '<option value="">Cargando...</option>';

                fetch(`../../app/clients/get_municipios.php?estado=${encodeURIComponent(estado)}`)
                    .then(res => res.json())
                    .then(municipios => {
                        municipioSelect.disabled = false;
                        municipioSelect.innerHTML = '<option value="">Selecciona</option>';
                        municipios.forEach(m => {
                            const isSelected = (m === munActual) ? 'selected' : '';
                            municipioSelect.innerHTML += `<option value="${m}" ${isSelected}>${m}</option>`;
                        });
                        if (munActual) cargarJuzgados(estado, munActual, juzIDActual);
                    });
            }

            function cargarJuzgados(estado, municipio, juzIDActual) {
                juzgadoSelect.disabled = true;
                juzgadoSelect.innerHTML = '<option value="">Cargando...</option>';

                fetch(`../../app/clients/get_juzgados.php?estado=${encodeURIComponent(estado)}&municipio=${encodeURIComponent(municipio)}`)
                    .then(res => res.json())
                    .then(juzgados => {
                        juzgadoSelect.disabled = false;
                        juzgadoSelect.innerHTML = '<option value="">Selecciona</option>';
                        juzgados.forEach(j => {
                            let idVal = (typeof j === 'object') ? j.id : j;
                            let nombreVal = (typeof j === 'object') ? j.nombre : j;
                            const isSelected = (String(idVal) === String(juzIDActual)) ? 'selected' : '';
                            juzgadoSelect.innerHTML += `<option value="${idVal}" ${isSelected}>${nombreVal}</option>`;
                        });
                    });
            }

            estadoSelect.addEventListener("change", function() {
                cargarMunicipios(this.value, null, null);
                juzgadoSelect.innerHTML = '<option value="">Selecciona municipio primero</option>';
                juzgadoSelect.disabled = true;
                nombreJuzgadoHidden.value = "";
            });

            municipioSelect.addEventListener("change", function() {
                cargarJuzgados(estadoSelect.value, this.value, null);
                nombreJuzgadoHidden.value = "";
            });

            juzgadoSelect.addEventListener("change", function() {
                nombreJuzgadoHidden.value = juzgadoSelect.options[juzgadoSelect.selectedIndex].text;
            });
        });
    </script>
</body>

</html>