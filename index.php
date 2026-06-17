<?php
require_once("config/conexion.php");

ini_set("session.cookie_lifetime", "17200");
ini_set("session.gc_maxlifetime",  "17200");

session_start();

// Si ya tiene sesión activa, redirigir directo al home
if (isset($_SESSION['usuario'], $_SESSION['rol']) && $_SESSION['estado'] == 1) {
    header("Location: views/users/home.php");
    exit;
}

if (isset($_POST['usuario'], $_POST['password'])) {
    $usuario = trim($_POST['usuario']);
    $pass    = $_POST['password'];

    // ✅ Prepared Statement — protección total contra SQL Injection
    $stmt = $conexion->prepare(
        "SELECT id_usuario, usuario, password_u, id_rol, activo_u FROM USUARIOS WHERE usuario = ? LIMIT 1"
    );

    if ($stmt) {
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    } else {
        error_log('[index.php] Prepare fallido: ' . $conexion->error);
        $row = null;
    }

    if ($row && password_verify($pass, $row['password_u'])) {
        // Verificar que la cuenta esté activa
        if ((int)$row['activo_u'] !== 1) {
            echo '<script>alert("Tu cuenta está desactivada. Contacta al administrador."); window.location="index.php";</script>';
        } else {
            // ✅ Regenerar ID de sesión para prevenir Session Fixation
            session_regenerate_id(true);
            $_SESSION['usuario']    = $row['usuario'];
            $_SESSION['rol']        = (int)$row['id_rol'];
            $_SESSION['estado']     = (int)$row['activo_u'];
            $_SESSION['id_usuario'] = (int)$row['id_usuario'];
            header("Location: views/users/home.php");
            exit;
        }
    } else {
        // ✅ Mensaje genérico: no revela si el usuario existe o no
        echo '<script>alert("Credenciales incorrectas, intente de nuevo."); window.location="index.php";</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="shortcut icon" href="./public/img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="./public/css/login.css">
    <meta name="copyright" content="DerpyCranel, https://derpycranel.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a81368914c.js"></script>
    <!-- CSS Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">

    <title>Iniciar Sesión — CAHM</title>
</head>
<body class="text-center container">

<main class="form-signin w-100 m-auto">
    <!-- Formulario de inicio de sesión -->
    <form action="#" method="post">
        <img class="mb-4" src="./public/img/avatar.svg" alt="" width="72" height="57">
        <h1 class="h3 mb-3 fw-normal">Iniciar Sesión</h1>

        <div class="form-floating">
            <input type="text" class="form-control" id="floatingInput" placeholder="Usuario" name="usuario" autocomplete="username">
            <label for="floatingInput">Usuario</label>
        </div> <br>
        <div class="form-floating">
            <input type="password" class="form-control" id="floatingPassword" placeholder="Contraseña" name="password" autocomplete="current-password">
            <label for="floatingPassword">Contraseña</label>
        </div>

        <div class="checkbox mb-3">
            <label>
                <input type="checkbox" value="remember-me" onclick="mostrarContrasena()"> Mostrar contraseña
            </label>
        </div>
        <button class="w-100 btn btn-lg btn-warning" type="submit">Entrar</button>
        <p class="mt-5 mb-3 text-muted">© 2022</p>
    </form>
</main>

<script>
    function mostrarContrasena() {
        var tipo = document.getElementById("floatingPassword");
        tipo.type = (tipo.type === "password") ? "text" : "password";
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
<!-- JQUERY -->
<script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>