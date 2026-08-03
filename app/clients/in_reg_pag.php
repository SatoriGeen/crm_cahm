<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Validar sesión
if (!isset($_SESSION['usuario'], $_SESSION['id_usuario'])) {
    http_response_code(403);
    echo '<script>alert("Sesión expirada. Inicia sesión de nuevo."); window.location="../../index.php";</script>';
    exit;
}

// ✅ Leer y validar entradas
$id_cuenta          = isset($_GET['id'])                 ? (int)$_GET['id']                                        : 0;
$fecha_ps           = isset($_POST['fecha_ps'])          ? trim($_POST['fecha_ps'])                                 : '';
$hora_pago_ps       = isset($_POST['hora_pago_ps'])      ? trim($_POST['hora_pago_ps'])                             : '';
$folio_ps           = isset($_POST['folio_ps'])          ? trim($_POST['folio_ps'])                                 : '';
$cuenta_pago_ps     = isset($_POST['cuenta_pago_ps'])    ? trim($_POST['cuenta_pago_ps'])                           : '';
$tipo_pago          = isset($_POST['tipo_pago'])         ? trim($_POST['tipo_pago'])                                : '';
$fecha_pendiente_ps = isset($_POST['fecha_pendiente_ps'])? trim($_POST['fecha_pendiente_ps'])                       : '';

// ✅ Convertir montos a float ANTES de usarlos (corrige el TypeError de number_format con string vacío)
$monto_ps_raw        = isset($_POST['monto_ps'])          ? str_replace(',', '', trim($_POST['monto_ps']))          : '0';
$monto_pendiente_raw = isset($_POST['monto_pendiente_ps'])? str_replace(',', '', trim($_POST['monto_pendiente_ps'])): '0';

$monto_ps           = (float)$monto_ps_raw;
$monto_pendiente_ps = (float)$monto_pendiente_raw;

// ✅ Validación de negocio: el monto principal debe ser mayor a cero
if ($monto_ps <= 0) {
    echo '<script>alert("El monto del pago no puede ser cero o vacío."); history.back();</script>';
    exit;
}

// ✅ Ahora sí es seguro llamar a number_format (son float garantizados)
$monto_ps_formato          = '$' . number_format($monto_ps, 2, '.', ',');
$monto_pendiente_ps_formato = '$' . number_format($monto_pendiente_ps, 2, '.', ',');

$usuario  = $_SESSION['usuario'];
$u        = (int)$_SESSION['id_usuario'];

$accion   = 11;
$resultado = 42;

$comentario_parts = [
    "Fecha: '$fecha_ps'",
    "Monto: '$monto_ps_formato'",
    "Siguiente pago: '$fecha_pendiente_ps'",
    "Monto pendiente: '$monto_pendiente_ps_formato'",
    "Cuenta: '$cuenta_pago_ps'"
];
$comentario = "Nuevo Registro de Pago | " . implode(" | ", $comentario_parts);

// ✅ Formato correcto para MySQL DATETIME (sin "a" am/pm)
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s");

// ✅ Obtener expediente ANTES de la lógica condicional (evita variable fuera de scope)
$stmtExp = $conexion->prepare("SELECT expediente_cu FROM CUENTAS WHERE id_cuenta = ? LIMIT 1");
$stmtExp->bind_param("i", $id_cuenta);
$stmtExp->execute();
$expRow           = $stmtExp->get_result()->fetch_assoc();
$stmtExp->close();
$expediente_numero = $expRow['expediente_cu'] ?? '';

// 1. ✅ Prepared Statement: Llamada al stored procedure de pago
$stmtPago = $conexion->prepare(
    "CALL SP_PAGOSEG(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);
if (!$stmtPago) {
    error_log('[in_reg_pag.php] Prepare SP_PAGOSEG falló: ' . $conexion->error);
    echo '<script>alert("Error interno al registrar el pago."); history.back();</script>';
    exit;
}
$stmtPago->bind_param(
    "issdsssisd",
    $id_cuenta, $fecha_ps, $hora_pago_ps, $monto_ps, $folio_ps,
    $cuenta_pago_ps, $tipo_pago, $u, $monto_pendiente_ps, $fecha_pendiente_ps
);
$insert = $stmtPago->execute();
$stmtPago->close();
while ($conexion->more_results()) {
    $conexion->next_result();
}

// 2a. ✅ Recuperar el id_pago recién creado por SP_PAGOSEG
//     No usamos LAST_INSERT_ID() porque los SP remotos pueden resetearlo.
//     Buscamos el registro más reciente de esta cuenta con la misma fecha de pago.
$id_pago_segac_nuevo = 0;
if ($insert) {
    $stmtGetId = $conexion->prepare(
        "SELECT id_pago FROM HISTORICO_PAGOS_SEGAC 
         WHERE id_cuenta = ? AND fecha_ps = ? 
         ORDER BY id_pago DESC LIMIT 1"
    );
    $stmtGetId->bind_param("is", $id_cuenta, $fecha_ps);
    $stmtGetId->execute();
    $rowId = $stmtGetId->get_result()->fetch_assoc();
    $stmtGetId->close();
    $id_pago_segac_nuevo = (int)($rowId['id_pago'] ?? 0);
}

// 2b. ✅ Insertar en PAGOS_PENDIENTES si hay próximo pago
$id_pago_pendiente_nuevo = 0;
if ($id_pago_segac_nuevo > 0 && !empty($fecha_pendiente_ps) && $monto_pendiente_ps > 0) {
    $stmtPend = $conexion->prepare(
        "INSERT INTO PAGOS_PENDIENTES (id_cuenta, id_pago_segac, fecha_pp, monto_pp)
         VALUES (?, ?, ?, ?)"
    );
    if ($stmtPend) {
        $stmtPend->bind_param("iisd", $id_cuenta, $id_pago_segac_nuevo, $fecha_pendiente_ps, $monto_pendiente_ps);
        $stmtPend->execute();
        $id_pago_pendiente_nuevo = (int)$conexion->insert_id;
        $stmtPend->close();
    }
}

// 3. ✅ Verificar que la acción existe
$stmtCheck = $conexion->prepare("SELECT id_accion FROM ACCIONES WHERE id_accion = ? LIMIT 1");
$stmtCheck->bind_param("i", $accion);
$stmtCheck->execute();
$exists = $stmtCheck->get_result()->num_rows;
$stmtCheck->close();

if ($exists > 0) {
    // 4. ✅ Insertar en GESTIONES
    $stmtGes = $conexion->prepare("CALL SP_GESTION(?, ?, ?, ?, ?, ?)");
    $stmtGes->bind_param("iiisss", $u, $id_cuenta, $accion, $resultado, $DateAndTime, $comentario);
    $inserta = $stmtGes->execute();
    $stmtGes->close();
    while ($conexion->more_results()) {
        $conexion->next_result();
    }

    if ($inserta) {
        // 5. ✅ Crear tarea de seguimiento vinculada al pago pendiente
        if (!empty($fecha_pendiente_ps) && $id_pago_pendiente_nuevo > 0) {
            $usuario_asignado = 'HEMJ870304';
            $descripcion_tarea = "SEGUIMIENTO DE PAGO PENDIENTE: " . $monto_pendiente_ps_formato;
            $estatus_tarea     = 'PENDIENTE';
            $tipo_tarea        = 'Seguimiento de Pago';

            // ✅ INSERT en TAREAS con vínculo al id del pago pendiente
            $stmtTarea = $conexion->prepare(
                "INSERT INTO TAREAS 
                    (id_cuenta, expediente_cu, descripcion_tarea, estatus_tarea,
                     tipo_tarea, fecha_tarea, usuario_asignado_a_tarea,
                     fecha_inp_usuario, usuario_ingreso, id_pago_pendiente)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            if ($stmtTarea) {
                $stmtTarea->bind_param(
                    "issssssssi",
                    $id_cuenta, $expediente_numero, $descripcion_tarea, $estatus_tarea,
                    $tipo_tarea, $fecha_pendiente_ps, $usuario_asignado,
                    $DateAndTime, $usuario, $id_pago_pendiente_nuevo
                );
                $stmtTarea->execute();
                $stmtTarea->close();
            }
        }

        echo '<script>alert("El pago se registró correctamente y se asignó tarea de seguimiento."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_numero) . '&buscar=Buscar";</script>';
    } else {
        error_log('[in_reg_pag.php] SP_GESTION falló para id_cuenta=' . $id_cuenta . ': ' . $conexion->error);
        echo '<script>alert("Error al registrar la gestión del pago."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_numero) . '";</script>';
    }
} else {
    error_log('[in_reg_pag.php] Acción id=' . $accion . ' no encontrada en ACCIONES.');
    echo '<script>alert("La acción especificada no existe."); window.location="../../views/clients/datos_personales.php?expediente=' . urlencode($expediente_numero) . '";</script>';
}

mysqli_close($conexion);
