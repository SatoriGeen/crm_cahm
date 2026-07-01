<?php
require_once("../../config/conexion.php");


session_start();
if (!isset($_SESSION['rol']) || (int)$_SESSION['rol'] !== 1) {
    echo '<script> window.location="../../index.php"; </script>';
    session_destroy();
    die();
} else if ($_SESSION['estado'] != 1) {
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
<section class="container-sm p-5 ">



      <div class="d-flex flex-row">
<div class="btn-group" role="group" aria-label="Basic example">
  <button type="button" class="btn btn-success" data-bs-toggle="offcanvas" href="#agregar-ac" role="button" aria-controls="offcanvasExample">Registrar Accion</button>
   <?php  include('accion_in.php'); ?>

    </div>
    </div> <br>
      
    <div class="table-responsive">
    <table class="ml-10" id="actable">
    <thead>
        <tr>
            <th>Configuraciones</th>
            <th>id</th>
            <th>Nombre</th>
            <th>Clave</th>
        </tr>
        
    </thead>
    <tbody>
       <?php 
         $query=mysqli_query($conexion,"SELECT * FROM ACCIONES");
         while($accion=mysqli_fetch_assoc($query)){

         
       ?>
        <tr>
            <td>

           
              <!-- boton actualizar -->
  <button class="btn btn-secondary"  data-bs-toggle="offcanvas" role="button" aria-controls="offcanvasExample"
           href="#actualizar<?php echo $accion['id_accion'];?>">
           <span class="material-symbols-outlined">
          update
          </span>
          

        </button> 

        <?php   include('accion_up.php');    ?>
            </td>
            <td><?php   echo $accion['id_accion'] ?></td>
            <td><?php   echo $accion['nom_ac'] ?></td></td>
            <td><?php   echo $accion['clave_ac'] ?></td></td>
            <td></td>
        </tr>

        <?php } ?>
    </tbody>
</table>
</div>

<script>
  var myTable = document.querySelector("#actable");
    var dataTable = new DataTable(myTable);
</script>

  









<?php
include ("../inc/scripts.php")
?>

</section>