
   <!--modal para insertar usuarios  -->
   <div class="offcanvas offcanvas-start" tabindex="-1" id="del<?php echo $user['id_usuario'];?>" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasExampleLabel">Actualizar usuario</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <form action="../../app/users/up_user.php?id=<?php echo $user['id_usuario'];?>" method="post">
        <div class="row">

       


      <div class="form-group">
          <label  class="form-label mt-4">Usuario </label>
          <input type="text"  value="<?php echo $user['usuario'];?>"  class="form-control" name="usuario" minlength="1" maxlength="30"  placeholder="Ingresa el usuario">  
        </div>  
        <br>

        <div class="form-group">
          <label  class="form-label mt-4">Nombre </label>
          <input type="text"  value="<?php echo $user['nom_u'];?>"   class="form-control" name="nombre" minlength="1" maxlength="30"  placeholder="Ingresa el nombre">  
        </div>  
        <br>

        <div class="form-group">
          <label  class="form-label mt-4">Apellido paterno </label>
          <input type="text" value="<?php echo $user['apellidop_u'];?>"  class="form-control" name="apellidop" minlength="1" maxlength="50"  placeholder="Ingresa el apellido paterno">  
        </div>  
        <br>

        <div class="form-group">
          <label  class="form-label mt-4">Apellido materno </label>
          <input type="text"  value="<?php echo $user['apellidom_u'];?>"  class="form-control" name="apellidom" minlength="1" maxlength="50"  placeholder="Ingresa el apellido materno">  
        </div>  
        <br>

        <div class="form-group">
          <label  class="form-label mt-4">CURP </label>
          <input type="text"  value="<?php echo $user['curp_u'];?>"  class="form-control" name="curp" minlength="1" maxlength="18"  placeholder="Ingresa el curp">  
        </div>  
        <br>

        <div class="form-group">
          <label  class="form-label mt-4">RFC </label>
          <input type="text" value="<?php echo $user['rfc_u'];?>"   class="form-control" name="rfc" minlength="1" maxlength="15"  placeholder="Ingresa el rfc">  
        </div>  
        <br>

        <div class="form-group">
          <label  class="form-label mt-4">Cuenta bancaria </label>
          <input type="text"  value="<?php echo $user['cuenta_bancaria_u'];?>"  class="form-control" name="cuentab" minlength="1" maxlength="30"  placeholder="Ingresa la cuenta bancaria">  
        </div>  
        <br>


        <div class="form-group">
          <label  class="form-label mt-4">Salario</label>
          <input type="text"  value="<?php echo $user['salario_u'];?>"  class="form-control" name="salario" minlength="1" maxlength="30"  placeholder="Ingresa el salario">  
        </div>  
        <br>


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

   <!--modal para insertar usuarios -->