<?php 
require_once ("../../config/conexion.php");

if(isset($_POST['update'])){

$datos=[$_POST['name'],$_POST['clave']];

$query=mysqli_query($conexion,"CALL SP_IN_RE('$datos[0]','$datos[0]')"); 

if($query==true){
    echo '<script> alert("los datos  se resgistraron");
window.location="../../views/clients/resultado.php"; </script>';

}else{
    echo '<script> alert(" no se pudo registrar");
window.location="../../views/clients/resultado.php"; </script>';

}


}else{

    print("No puedes insertar datos tramposo :)");
}

