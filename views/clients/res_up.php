
   <!--modal para editar resultados  -->
   <div class="offcanvas offcanvas-start" tabindex="-1" id="actualizar<?php echo $resultado['id_resultado'];?>" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasExampleLabel">Actualizar resultado</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <form action="../../app/clients/up_re.php?id=<?php echo $resultado['id_resultado'];?>" method="post">
        <div class="row">

       
        <div class="form-group">
          <label  class="form-label mt-4">Nombre</label>
          <input type="text" value="<?php echo $resultado['nom_re'];?>" class="form-control" name="name" minlength="1" maxlength="30"  placeholder="Ingresa el nombre">  
        </div>  

        <div class="form-group">
          <label  class="form-label mt-4">Clave</label>
          <input type="text" value="<?php echo $resultado['clave_re'];?>" class="form-control" name="clave" minlength="1" maxlength="30"  placeholder="Ingresa la clave">  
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

   <!--modal  para editar resultados -->