<?php
/**
 * config/config.php
 * Carga las constantes de configuración desde credentials.php (no versionado).
 * Nunca colocar credenciales directamente en este archivo.
 */

$credentialsFile = __DIR__ . '/credentials.php';

if (!file_exists($credentialsFile)) {
    error_log('[config.php] CRÍTICO: No existe el archivo credentials.php. Copiar credentials.example.php.');
    http_response_code(503);
    die('Error de configuración del servidor. Contacte al administrador.');
}

require_once $credentialsFile;
