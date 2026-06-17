
   <!--modal para insertar usuarios  -->
   <div class="offcanvas offcanvas-start" tabindex="-1" id="usuarios" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasExampleLabel">Registrar usuario</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <form action="../../app/users/in_user.php" method="post">
        <div class="row">

       
        
<!-- funcion para mostrar los roles desde la db -->
       <div class="form-group">
       <label  class="form-label mt-4">Selecciona el rol</label>
        <select class="form-select" id="inputGroupSelect01" name="rol">
        <option selected>Selecciona...</option>
            <?php 
            /* este while  recorre todos los datos existentes llamados por el metodo mysqli_query, sirve para 
            mostrar un  listado de opciones en este formulario */
            $roles=mysqli_query($conexion,"SELECT * FROM ROLES");
            while($rol=mysqli_fetch_assoc($roles)){
            ?>
           
            <option value="<?php  echo $rol['id_rol']; ?>"><?php  echo $rol['nom_rol']; ?></option>

            <?php } ?>
      </select>
      </div>


      <div class="form-group">
          <label  class="form-label mt-4">Usuario </label>
          <input type="text"   class="form-control" name="usuario" minlength="1" maxlength="30"  placeholder="Ingresa el usuario">  
        </div>  
        <br>

        <div class="form-group">
          <label  class="form-label mt-4">Nombre </label>
          <input type="text"   class="form-control" name="nombre" minlength="1" maxlength="30"  placeholder="Ingresa el nombre">  
        </div>  
        <br>

        <div class="form-group">
          <label  class="form-label mt-4">Apellido paterno </label>
          <input type="text"   class="form-control" name="apellidop" minlength="1" maxlength="50"  placeholder="Ingresa el apellido paterno">  
        </div>  
        <br>

        <div class="form-group">
          <label  class="form-label mt-4">Apellido materno </label>
          <input type="text"   class="form-control" name="apellidom" minlength="1" maxlength="50"  placeholder="Ingresa el apellido materno">  
        </div>  
        <br>

        <div class="form-group">
          <label  class="form-label mt-4">CURP </label>
          <input type="text"   class="form-control" name="curp" minlength="1" maxlength="18"  placeholder="Ingresa el curp">  
        </div>  
        <br>

        <div class="form-group">
          <label  class="form-label mt-4">RFC </label>
          <input type="text"   class="form-control" name="rfc" minlength="1" maxlength="15"  placeholder="Ingresa el rfc">  
        </div>  
        <br>

        <div class="form-group">
          <label  class="form-label mt-4">Cuenta bancaria </label>
          <input type="text"   class="form-control" name="cuentab" minlength="1" maxlength="30"  placeholder="Ingresa la cuenta bancaria">  
        </div>  
        <br>


        <div class="form-group">
          <label  class="form-label mt-4">Contraseña </label>
          <input type="password"   class="form-control" name="password" minlength="1" maxlength="30"  placeholder="Ingresa la contraseña">  
        </div>  
        <br>

        <div class="form-group">
          <label  class="form-label mt-4">Salario</label>
          <input type="text"   class="form-control" name="salario" minlength="1" maxlength="30"  placeholder="Ingresa el salario">  
        </div>  
        <br>


        <div class="form-group">
        <br> <br><br><br>
        <input type="submit" value="guardar" name="insert" class="btn btn-success">
        </div>
        
        </div>

    </form>

    <div>
      
    </div>
  </div>
</div>

   <!--modal para insertarusuarios -->