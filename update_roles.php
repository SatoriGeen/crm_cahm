<?php
$files = [
    'app/clients/del_bsq.php',
    'app/clients/del_ges.php',
    'app/users/del_user.php',
    'app/users/in_user.php',
    'app/users/pass_user.php',
    'app/users/rol_user.php',
    'app/users/status_user.php',
    'app/users/up_rol.php',
    'app/users/up_user.php',
    'views/historicos/agregar_juzgados.php',
    'views/historicos/bsq_his.php',
    'views/historicos/dat_pag.php',
    'views/users/home.php',
    'views/users/todas_las_tareas.php',
    'views/users/rol.php',
    'views/users/users.php'
];

foreach ($files as $file) {
    $path = "c:/xampp/htdocs/anty/" . $file;
    if (file_exists($path)) {
        $content = file_get_contents($path);
        
        // Simple replacements for common patterns
        $content = str_replace(
            '(int)$_SESSION[\'rol\'] !== 1', 
            '!in_array((int)$_SESSION[\'rol\'], [1, 7])', 
            $content
        );
        $content = str_replace(
            '$_SESSION[\'rol\'] != 1', 
            '!in_array((int)$_SESSION[\'rol\'], [1, 7])', 
            $content
        );
        $content = str_replace(
            '$_SESSION[\'rol\']==1', 
            'in_array((int)$_SESSION[\'rol\'], [1, 7])', 
            $content
        );
        $content = str_replace(
            '$_SESSION[\'rol\'] == 1', 
            'in_array((int)$_SESSION[\'rol\'], [1, 7])', 
            $content
        );
        
        file_put_contents($path, $content);
        echo "Updated $file\n";
    }
}
?>
