<?php
require_once("../../config/conexion.php");


session_start();
if(!isset($_SESSION['rol'])){
  echo '<script> window.location="../../index.php"; </script>';
    session_destroy();
    die();
}else if((int)$_SESSION['estado'] !== 1){
  echo '<script> window.location="../../index.php"; </script>';
  session_destroy();
  die();
} else if ((int)$_SESSION['rol'] !== 1) {
  echo '<script>alert("Sin permisos para esta vista."); window.location="../../index.php";</script>';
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
  
    <!-- opciones  roles -->
   
    <div class="d-flex flex-row">
<div class="btn-group" role="group" aria-label="Basic example">
  <button type="button" class="btn btn-success" data-bs-toggle="offcanvas" href="#roles" role="button" aria-controls="offcanvasExample">Registrar Rol</button>
    </div>
    </div> <br>

    <?php include("roles_in.php"); ?>
  

<!-- fin opciones  roles -->


<!-- tabla  roles -->

    <div class="card text-center">
  <div class="card-header">
    ROLES
  </div>
  <div class="card-body">

  <div class="table-responsive">
<table id="roltable" class="table  table-bordered">
    <thead>
        <tr>
            <th>Acciones</th>
            <th>ID</th>
            <th>NOMBRE</th>
            
        </tr>
    </thead>
    <tbody>
        <?php 
         $rol_q=mysqli_query($conexion,"SELECT * FROM ROLES");
      
         while($rol=mysqli_fetch_assoc($rol_q)){
        
        ?>
        <tr>
            <td>

              <!-- boton actualizar -->
  <button class="btn btn-secondary"  data-bs-toggle="offcanvas" role="button" aria-controls="offcanvasExample"
           href="#actualizar<?php echo $rol['id_rol'];?>">
           <span class="material-symbols-outlined">
          update
          </span>
        </button> 

  <!-- boton eliminar -->
  <button class="btn btn-danger"  data-bs-toggle="modal"
           data-bs-target="#eliminar<?php echo $rol['id_rol'];?>">
           <span class="material-symbols-outlined">
            delete_forever</span>
        </button>

          <?php include("roles_up.php"); ?>

        <!-- modal de elimiar rol -->
           <!-- Modal -->
           <div class="modal" tabindex="-1" id="eliminar<?php echo $rol['id_rol']?>">
     <div class="modal-dialog modal-dialog-scrollable">
     <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Desea eliminar este usuario?</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
      </div>
      <div class="modal-body">
       si lo elimina no podra recuperar la información
       </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <a href="../../app/users/del_rol.php?id=<?php echo $rol['id_rol']; ?>" class="link">
         <button type="button" class="btn btn-danger">Elimninar</button> </a>
         </div>
          </div>
            </div>
           </div>
<!-- fin  modal de elimiar rol -->

            </td>

            <td><?php  echo $rol['id_rol']; ?></td>
            <td><?php  echo $rol['nom_rol']; ?></td>
        </tr>
        <?php  } ?>
    </tbody>
  </table>
</div>

  <script src="../../public/js/tables.js" onload="rolesTables()"></script>
    
  </div>
  <div class="card-footer text-muted">
    
  </div>
</div>


<!-- fin tabla  roles -->

</section>

<?php
include ("../inc/scripts.php")
?>
