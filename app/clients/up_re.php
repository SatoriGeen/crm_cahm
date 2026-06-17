<?php 

require_once ("../../config/conexion.php");

if(isset($_POST['update'])){

$datos=[$_POST['name'],$_POST['clave'],$_GET['id']];


$query=mysqli_query($conexion,"CALL SP_UP_RE($datos[2],'$datos[0]','$datos[1]')"); 

if($query==true){
    echo '<script> alert("los datos  se actualizaron");
window.location="../../views/clients/resultado.php"; </script>';

}else{
    echo '<script> alert(" no se pudo actualizar");
window.location="../../views/clients/resultado.php"; </script>';

}


}else{

    print("No puedes insertar datos tramposo :)");
}
