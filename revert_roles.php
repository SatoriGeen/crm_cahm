<?php
$files = [
    'app/clients/del_bsq.php',
    'app/users/del_user.php',
    'app/users/in_user.php',
    'app/users/pass_user.php',
    'app/users/rol_user.php',
    'app/users/status_user.php',
    'app/users/up_rol.php',
    'app/users/up_user.php',
    'views/historicos/agregar_juzgados.php',
    'views/historicos/dat_pag.php'
];

foreach ($files as $file) {
    $path = "c:/xampp/htdocs/anty/" . $file;
    if (file_exists($path)) {
        $content = file_get_contents($path);
        
        $content = str_replace(
            '!in_array((int)$_SESSION[\'rol\'], [1, 7])', 
            '(int)$_SESSION[\'rol\'] !== 1', 
            $content
        );
        
        file_put_contents($path, $content);
        echo "Reverted $file\n";
    }
}
?>
