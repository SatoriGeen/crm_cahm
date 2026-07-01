<?php
$file_path = 'c:/xampp/htdocs/anty/views/clients/datos_personales.php';
$content = file_get_contents($file_path);

// Regex to match: || $_SESSION['usuario'] == "USERNAME"
// It accounts for optional whitespace and single/double quotes around the username.
$pattern = '/\|\|\s*\$_SESSION\[\'usuario\'\]\s*==\s*[\'"][A-Z0-9]+[\'"]/';

// Perform the replacement
$new_content = preg_replace($pattern, '', $content);

// Save back to the file
file_put_contents($file_path, $new_content);

echo "Limpieza completada en datos_personales.php. Se eliminaron las restricciones hardcodeadas.";
?>
