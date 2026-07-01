<?php
$path = "c:/xampp/htdocs/anty/views/clients/datos_personales.php";
$content = file_get_contents($path);

// Replace the specific `$_SESSION['rol'] == 1 || $_SESSION['usuario']` instances
// that I added earlier for the panels.
$content = preg_replace(
    "/\\\$_SESSION\\['rol'\\] == 1 \\|\\| \\\$_SESSION\\['usuario'\\] == \"HEMJ870304\"/",
    "in_array((int)\$_SESSION['rol'], [1, 7]) || \$_SESSION['usuario'] == \"HEMJ870304\"",
    $content
);

$content = preg_replace(
    "/\\\$_SESSION\\['rol'\\] == 1 \\|\\| \\\$_SESSION\\['usuario'\\] == \"PEGE850701\"/",
    "in_array((int)\$_SESSION['rol'], [1, 7]) || \$_SESSION['usuario'] == \"PEGE850701\"",
    $content
);

$content = preg_replace(
    "/\\\$_SESSION\\['rol'\\] == 1 \\|\\| \\\$_SESSION\\['usuario'\\] == \"HEMR890328\"/",
    "in_array((int)\$_SESSION['rol'], [1, 7]) || \$_SESSION['usuario'] == \"HEMR890328\"",
    $content
);

// Specifically for line 138
$content = str_replace(
    "\$_SESSION['rol'] == 4 || \$_SESSION['rol'] == 1",
    "\$_SESSION['rol'] == 4 || in_array((int)\$_SESSION['rol'], [1, 7])",
    $content
);

file_put_contents($path, $content);
echo "Updated roles in datos_personales.php\n";
?>
