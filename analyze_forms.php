<?php
$views_dir = 'c:/xampp/htdocs/anty/views/';
$app_dir = 'c:/xampp/htdocs/anty/app/';
$base_dir = 'c:/xampp/htdocs/anty/';

function getFiles($dir) {
    $results = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $results[] = $file->getPathname();
        }
    }
    return $results;
}

$view_files = getFiles($views_dir);
$report = [];

foreach ($view_files as $file) {
    $content = file_get_contents($file);
    // Find forms
    if (preg_match_all('/<form[^>]+action=["\']([^"\']+)["\'][^>]*>(.*?)<\/form>/is', $content, $matches, PREG_SET_ORDER)) {
        foreach ($matches as $match) {
            $action = $match[1];
            $form_content = $match[2];
            
            // Skip self-referencing or empty actions (#)
            if ($action === '#' || empty(trim($action))) continue;
            
            // Resolve path
            $target_file = realpath(dirname($file) . '/' . $action);
            
            $file_short = str_replace($base_dir, '', str_replace('\\', '/', $file));
            $target_short = $target_file ? str_replace($base_dir, '', str_replace('\\', '/', $target_file)) : $action;
            
            if (!$target_file || !file_exists($target_file)) {
                $report[] = "[ERROR] Archivo no encontrado: '$target_short' llamado desde '$file_short'";
                continue;
            }
            
            // Extract input names
            preg_match_all('/(?:<input|<select|<textarea)[^>]+name=["\']([^"\']+)["\']/is', $form_content, $input_matches);
            $frontend_inputs = array_unique($input_matches[1]);
            
            // Read target file
            $target_content = file_get_contents($target_file);
            
            // Extract expected POST/GET variables
            preg_match_all('/\$_(?:POST|GET)\[["\']([^"\']+)["\']\]/is', $target_content, $post_matches);
            $backend_inputs = array_unique($post_matches[1]);
            
            $missing_in_frontend = array_diff($backend_inputs, $frontend_inputs);
            
            if (!empty($missing_in_frontend)) {
                // Filter out standard ones that might not come from form directly or are optional
                $filtered = [];
                foreach ($missing_in_frontend as $m) {
                    // Check if it's conditionally checked like isset($_POST['btn'])
                    if (!in_array($m, ['btn_filtrar', 'btn_todas', 'buscar', 'insert', 'update', 'delete', 'codigo', 'usuario', 'expediente'])) {
                        $filtered[] = $m;
                    }
                }
                if (!empty($filtered)) {
                    $report[] = "[WARN] Posible desconexión en '$target_short' (desde '$file_short'): Backend espera [" . implode(', ', $filtered) . "] pero no se encontraron en el html.";
                }
            }
        }
    }
}

if (empty($report)) {
    echo "¡Todo parece estar perfectamente conectado! No se encontraron errores de enlaces rotos ni variables faltantes evidentes.\n";
} else {
    echo implode("\n", $report) . "\n";
}
?>
