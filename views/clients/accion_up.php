
   <!--modal para editar resultados  -->
   <div class="offcanvas offcanvas-start" tabindex="-1" id="actualizar<?php echo $accion['id_accion'];?>" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasExampleLabel">Actualizar Accion</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <form action="../../app/clients/up_accion.php?id=<?php echo $accion['id_accion'];?>" method="post">
        <div class="row">

       
        <div class="form-group">
          <label  class="form-label mt-4">Nombre </label>
          <input type="text" value="<?php echo $accion['nom_ac'];?>" class="form-control" name="name" minlength="1" maxlength="30"  placeholder="Ingresa el nombre">  
        </div>  

        <div class="form-group">
          <label  class="form-label mt-4">Clave</label>
          <input type="text" value="<?php echo $accion['clave_ac'];?>" class="form-control" name="clave" minlength="1" maxlength="30"  placeholder="Ingresa la clave">  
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