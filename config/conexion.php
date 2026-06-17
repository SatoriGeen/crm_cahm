<?php
/**
 * config/conexion.php
 * Establece y mantiene la conexión a la base de datos.
 * - Manejo robusto de errores (nunca expone detalles al navegador)
 * - Ping de reconexión automática si la conexión fue cortada por MySQL (wait_timeout)
 */

require_once __DIR__ . '/config.php';

/**
 * Crea una nueva conexión MySQLi.
 * En caso de fallo loguea internamente y devuelve 503 al cliente.
 */
function _db_crear_conexion(): mysqli {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

    if ($conn->connect_errno) {
        error_log('[conexion.php] Fallo al conectar a la BD: (' . $conn->connect_errno . ') ' . $conn->connect_error);
        http_response_code(503);
        die('<p style="font-family:sans-serif;text-align:center;margin-top:4rem;">⚠️ El servicio no está disponible temporalmente. Intente de nuevo en unos momentos.</p>');
    }

    $conn->set_charset(DB_CHARSET);
    return $conn;
}

// Conexión global
$conexion = _db_crear_conexion();

/**
 * Verifica si la conexión sigue activa y reconecta si es necesario.
 * Llamar antes de cualquier bloque de queries en páginas de larga ejecución.
 *
 * @global mysqli $conexion
 */
function db_verificar_conexion(): void {
    global $conexion;
    if (!$conexion->ping()) {
        $conexion->close();
        $conexion = _db_crear_conexion();
    }
}
