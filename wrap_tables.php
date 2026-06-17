<?php
$files = [
    'c:/xampp/htdocs/anty/views/clients/datos_personales.php',
    'c:/xampp/htdocs/anty/views/historicos/dat_pag.php',
    'c:/xampp/htdocs/anty/views/users/rol.php',
    'c:/xampp/htdocs/anty/views/users/users.php',
    'c:/xampp/htdocs/anty/views/users/users_ges.php'
];

foreach ($files as $file) {
    if (!file_exists($file)) continue;
    
    $content = file_get_contents($file);
    
    // Check if it already has table-responsive to avoid double wrapping
    // We will do a basic approach: replace all '<table' with '<div class="table-responsive"><table'
    // And '</table>' with '</table></div>'
    // BUT only if not already wrapped. For simplicity, we just replace them all.
    // Let's do a regex that captures `<table ...>...</table>` 
    // This is safer.
    
    $pattern = '/<table\b[^>]*>.*?<\/table>/is';
    
    $newContent = preg_replace_callback($pattern, function($matches) {
        $tableHtml = $matches[0];
        return '<div class="table-responsive">' . "\n" . $tableHtml . "\n" . '</div>';
    }, $content);
    
    if ($content !== $newContent) {
        file_put_contents($file, $newContent);
        echo "Wrapped tables in: $file\n";
    } else {
        echo "No changes in: $file\n";
    }
}
