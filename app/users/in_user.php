<?php
require_once("../../config/conexion.php");
session_start();

// ✅ Validar sesión y que sea administrador (rol 1)
if (!isset($_SESSION['rol'], $_SESSION['estado']) || (int)$_SESSION['estado'] !== 1 || (int)$_SESSION['rol'] !== 1) {
    echo '<script>alert("Sin permisos para esta acción."); window.location="../../views/users/users.php";</script>';
    exit;
}

if (isset($_POST['insert'])) {
    // ✅ Leer y sanitizar entradas
    $rol       = isset($_POST['rol'])       ? (int)trim($_POST['rol'])        : 0;
    $usuario   = isset($_POST['usuario'])   ? trim($_POST['usuario'])          : '';
    $nombre    = isset($_POST['nombre'])    ? trim($_POST['nombre'])           : '';
    $apellidop = isset($_POST['apellidop']) ? trim($_POST['apellidop'])        : '';
    $apellidom = isset($_POST['apellidom']) ? trim($_POST['apellidom'])        : '';
    $curp      = isset($_POST['curp'])      ? strtoupper(trim($_POST['curp'])) : '';
    $rfc       = isset($_POST['rfc'])       ? strtoupper(trim($_POST['rfc']))  : '';
    $cuentab   = isset($_POST['cuentab'])   ? trim($_POST['cuentab'])          : '';
    $password  = isset($_POST['password'])  ? $_POST['password']               : '';
    $activo    = 1;
    $salario   = isset($_POST['salario'])   ? (float)str_replace(',', '', $_POST['salario']) : 0.0;

    // Validaciones básicas
    if (empty($usuario) || empty($password) || strlen($password) < 6) {
        echo '<script>alert("Usuario o contraseña inválidos (mínimo 6 caracteres)."); window.location="../../views/users/users.php";</script>';
        exit;
    }

    // ✅ Formato correcto de fecha para MySQL DATETIME
    $Object = new DateTime();
    $Object->setTimezone(new DateTimeZone('America/Mexico_City'));
    $DateAndTime = $Object->format("Y-m-d H:i:s");

    // ✅ Prepared Statement: validación de usuario duplicado
    $stmtCheck = $conexion->prepare("SELECT usuario FROM USUARIOS WHERE usuario = ? LIMIT 1");
    $stmtCheck->bind_param("s", $usuario);
    $stmtCheck->execute();
    $existe = $stmtCheck->get_result()->num_rows;
    $stmtCheck->close();

    if ($existe > 0) {
        echo '<script>alert("El usuario ya existe, ingrese uno diferente."); window.location="../../views/users/users.php";</script>';
        exit;
    }

    // ✅ Hash con costo 12 (más seguro que 10)
    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

    // ✅ Prepared Statement para el stored procedure
    $stmt = $conexion->prepare(
        "CALL SP_IN_USUARIO(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    if (!$stmt) {
        error_log('[in_user.php] Prepare SP_IN_USUARIO falló: ' . $conexion->error);
        echo '<script>alert("Error interno al crear el usuario."); window.location="../../views/users/users.php";</script>';
        exit;
    }

    $stmt->bind_param("issssssssdss",
        $rol, $usuario, $nombre, $apellidop, $apellidom,
        $curp, $rfc, $cuentab, $hash, $activo, $salario, $DateAndTime
    );
    $val = $stmt->execute();
    $stmt->close();
    while ($conexion->more_results()) {
        $conexion->next_result();
    }

    if ($val) {
        echo '<script>alert("Datos guardados correctamente."); window.location="../../views/users/users.php";</script>';
    } else {
        error_log('[in_user.php] SP_IN_USUARIO falló: ' . $conexion->error);
        echo '<script>alert("Ocurrió un error al guardar."); window.location="../../views/users/users.php";</script>';
    }
}
