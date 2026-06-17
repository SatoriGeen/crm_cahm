
   <!--modal para insertar roles  -->
   <div class="offcanvas offcanvas-start" tabindex="-1" id="actualizar<?php echo $rol['id_rol'];?>" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasExampleLabel">Actualizar rol</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <form action="../../app/users/up_rol.php?id=<?php echo $rol['id_rol'];?>" method="post">
        <div class="row">

       
        <div class="form-group">
          <label  class="form-label mt-4">Nombre del rol</label>
          <input type="text" value="<?php echo $rol['nom_rol'];?>" class="form-control" name="rol" minlength="1" maxlength="30"  placeholder="Ingresa el rol">  
        </div>  

       
        
        <div class="form-group">
        <br> <br><br><br>
        <input type="submit" value="guardar" name="update" class="btn btn-success">
        </div>
        
        </div>

    </form>

    <div>
      
    </div>
  </div>
</div>

   <!--modal para insertar roles  -->