<?php
// ✅ Orden correcto: iniciar sesión → limpiar → destruir → redirigir
session_start();
session_unset();    // Limpia todas las variables de sesión de la memoria
session_destroy();  // Destruye el archivo de sesión en el servidor

// ✅ Limpiar la cookie de sesión del navegador
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"],   $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// ✅ Redirección con header() — no depende de JavaScript
header("Location: ../../index.php");
exit;
