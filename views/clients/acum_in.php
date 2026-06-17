<!-- modal para realizar gestiones -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="acumulado" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasExampleLabel">Promesa de pago</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        

          <!-- formulario para guardar promesas -->
          <form action="../../app/clients/in_acum.php?id=<?php echo $id; ?>" method="POST">



          <?php 
          $re=mysqli_query($conexion,"SELECT id_cuenta FROM ACUMULADO where id_cuenta = $id");
          
          if(mysqli_fetch_array($re)==NULL){
          ?>
          
          <!--  input  Fecha de negociacion -->
          
          <div class="col mb-3">
            <label  class="form-label mt-4">Fecha de negociación</label>
            <input type="date" class="form-control" name="fecha_negociacion" required>  
          </div>

            <!--  Monto negociado -->

          <div class="col mb-3">
            <label  class="form-label mt-4">Monto negociado</label>
            <input type="number" class="form-control" name="monto_negociado" minlength="10" maxlength="10" placeholder="Ingrese el monto negociado">
          </div>

          <!-- tipo convenio --->
          <!--<div class="col  mb-3">
            <label for="exampleSelect1" class="form-label mt-4">Tipo convenio</label>
              <select class="form-select" name="tipo_convenio" required>
              <option value="" >SELECCIONAR</option>
              <option value="PT" >PT</option>
              <option value="PPAR" >PPAR</option>
            </select>
          </div>-->

          <div class="col  mb-3">
            <label for="exampleSelect1" class="form-label mt-4">Frecuencia de pagos</label>
              <select class="form-select" name="frecuencia_pago" required>
              <option value="" >Seleccionar</option>
              <option value="SEMANAL" >Semanal</option>
              <option value="QUINCENAL" >Quincenal</option>
              <option value="MENSUAL" >Mensual</option>
            </select>
          </div>

            <!--  Plazo pago -->

          <div class="col mb-3">
            <label  class="form-label mt-4">Plazo pago</label>
            <input type="number" class="form-control" name="plazo_pago" minlength="10" maxlength="10" placeholder="Ingrese el plazo de pago">  
          </div>

            <!--  fecha primer pago -->

          <div class="col mb-3">
            <label  class="form-label mt-4">Fecha primer pago</label>
            <input type="date" class="form-control" name="fecha_negociacion" required>  
          </div>

            <!--  Monto negociado -->
            
          <div class="col mb-3">
            <label  class="form-label mt-4">Monto primer pago</label>
            <input type="number" class="form-control" name="monto_negociado" minlength="10" maxlength="10" placeholder="Ingrese el monto negociado">  
          </div>

          

        
          <?php
          }
          else{
            ?>
            
          <div class="col mb-3">
            <label  class="form-label mt-4">Fecha pago</label>
            <input type="date" class="form-control" name="fecha_negociacion" required>  
          </div>

            <!--  Monto negociado -->
            
          <div class="col mb-3">
            <label  class="form-label mt-4">Monto pago</label>
            <input type="number" class="form-control" name="monto_negociado" minlength="10" maxlength="10" placeholder="Ingrese el monto negociado">  
          </div>


          <?php
          }
          
          ?>
        

          <div>
            <br><br><br><br>
            <input type="submit" value="guardar negociacion" class="btn btn-success">
          </div>

        </form>
    </div>
</div>