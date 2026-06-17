<?php
$files = glob("c:/xampp/htdocs/anty/views/**/*.php");

foreach ($files as $file) {
    if (!is_file($file)) continue;
    
    $content = file_get_contents($file);
    $original = $content;
    
    // 1. Modals: Add modal-dialog-scrollable if missing
    // We match any class attribute containing modal-dialog
    $content = preg_replace_callback('/class="([^"]*modal-dialog[^"]*)"/is', function($m) {
        $classes = $m[1];
        if (strpos($classes, 'modal-dialog-scrollable') === false) {
            $classes .= ' modal-dialog-scrollable';
        }
        return 'class="' . trim($classes) . '"';
    }, $content);
    
    // 2. Grids: col-sm-4 -> col-12 col-md-4
    $content = str_replace('class="col-sm-4"', 'class="col-12 col-md-4"', $content);
    $content = str_replace("class='col-sm-4'", "class='col-12 col-md-4'", $content);
    
    // 3. Optional: general form grid fixes (col-sm-3, col-sm-6)
    $content = str_replace('class="col-sm-3"', 'class="col-12 col-md-3"', $content);
    $content = str_replace('class="col-sm-6"', 'class="col-12 col-md-6"', $content);
    $content = str_replace('class="col-sm-2"', 'class="col-12 col-md-2"', $content);

    if ($content !== $original) {
        file_put_contents($file, $content);
        echo "Refactored UI classes in: $file\n";
    }
}
echo "Done.\n";
