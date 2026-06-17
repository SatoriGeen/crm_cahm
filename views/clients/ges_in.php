<!-- modal para realizar gestiones -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="gestion" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasExampleLabel">Realizar Búsqueda de cliente</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <form action="../../app/clients/in_ges.php?id=<?php echo $id; ?>" method="POST">
    <div class="row">
    <div class="form-group">
      <label for="exampleSelect1" class="form-label mt-4">Acción</label>
      
      <select class="form-select" name="accion" required>
      <option value="" >Selecciona</option>
      <?php 
      $ac=mysqli_query($conexion,"SELECT * FROM ACCIONES");
      while($accion=mysqli_fetch_array($ac)){
      ?>
        <option value="<?php echo $accion[0]; ?>"> <?php echo $accion[2]; ?></option>
        <?php }?>
      </select>
      
    </div>


    <div class="form-group">
      <label for="exampleSelect1" class="form-label mt-4">Resultado</label>
      <select class="form-select" name="resultado" required>
      <option value="" >Selecciona</option>
        <?php 
        $re=mysqli_query($conexion,"SELECT * FROM RESULTADOS");
        while($resultado=mysqli_fetch_array($re)){
        ?>
        <option value="<?php echo $resultado[0]; ?>"><?php  echo $resultado[2]; ?></option>
        <?php }?>
      </select>
    </div>

    <div class="form-group">
          <label  class="form-label mt-4">Comentario</label>
          <textarea class="form-control" name="comentario" rows="3" required></textarea>
        </div>  

    <div>
        <br><br><br><br>
    <input type="submit" value="guardar gestión" class="btn btn-success">

    </div>
    
        

    </div>
    </form>
  </div>
</div>


<!-- fin modal para realizar gestiones -->