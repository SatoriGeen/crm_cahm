<?php
require_once("../../config/conexion.php");

session_start();
if(!isset($_SESSION['rol'])){
  echo '<script> window.location="../../index.php"; </script>';
    session_destroy();
    die();
}else if($_SESSION['estado']!=1){
  echo '<script> window.location="../../index.php"; </script>';
    session_destroy();
    die();
}

?>

<?php

include ("../inc/links.php");
include ("../inc/navbar.php");

?>
 <script>
  document.addEventListener("DOMContentLoaded",()=>{
    const milisegundos=5*10000;
    setInterval(()=>{
        fetch("../refresh.php");
    },milisegundos);

});
</script>
<br>

<section class="container p-5 ">


<!-- boton buscar  datos -->
<div class="col-lg-4">
    <form action="datos_personales.php" method="get" class="">
    <div class="form-group">
        <div class="input-group mb-3">
      <input type="text" class="form-control" name="expediente" placeholder="expediente">
      <input type="submit" name="buscar" value="Buscar" class="btn btn-primary">
      </div>
    </div>
    </form>
    </div>
<!-- fin boton buscar  datos -->



</section>


<?php
include ("../inc/scripts.php");
?>