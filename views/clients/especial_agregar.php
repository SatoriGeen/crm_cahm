<!-- Modal -->
<div class="modal fade modal-xl" id="especial<?php  echo $busqueda['id_busqueda'];?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">
            Agregar a cuenta especial - <span class="text-primary"><?= htmlspecialchars($datos['nombre_cu'] ?? '') ?></span> <small class="text-muted">(Exp: <?= htmlspecialchars($expediente ?? '') ?>)</small>
        </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
  
        <!-- formulario  para guardar busquedas -->
        <form action="../../app/clients/in_esp.php?id=<?= $id=$busqueda['id_busqueda']; ?>" method="post">

          <div class="row">
            <!--  input  fecha inicio -->
            <div class="col mb-3">
              <label  class="form-label mt-4">Fecha de alta</label>
              <input type="date" class="form-control" name="fecha_inicio" required>  
            </div>
        
            <!-- input   contacto -->
            <div class="col mb-3">
              <label  class="form-label mt-4">Contacto</label>
              <select name="contacto" id="" class="form-select" required>
                <option value=""></option>
                <option value="contacto">Contacto</option>
                <option value="sin contacto">Sin contacto</option>
              </select>
            </div>

            <!-- input   estrategia -->
            <div class="col mb-3">
              <label  class="form-label mt-4">Estrategia</label>
              <select name="estrategia" id="" class="form-select" required>
                <option value=""></option>
                <option value="especial">especial</option>
                <option value="whatssapp">whatssapp</option>
                <option value="blaster">blaster</option>
                <option value="justicia alternativa">justicia alternativa</option>
                <option value="mensaje de texto">mensaje de texto</option>
                <option value="demanda">demanda</option>
              </select>
            </div>

            <!--  input correo  -->
            <div class="col mb-3">
              <label  class="form-label mt-4">Correo</label>
              
              
              
              
          <input  type="text" class="form-control" name="correo" minlength="1" maxlength="500"  placeholder="Ingresa el correo" value="<?= $bsq['correo_bsq']; ?>">  
            </div> 

          </div>

          <div class="row">
          
            <!--   input telefono 1 -->
            <div class="col mb-3">
              <label  class="form-label mt-4">Teléfono trabajo  1</label>
              <input type="number" class="form-control" name="telefono1" minlength="10" maxlength="10"  placeholder="Ingrese el telefono" value="<?= $bsq['telefono1_bsq']; ?>">  
            </div>

            <!--   input telefono 2 -->
            <div class="col mb-3">
              <label  class="form-label mt-4">Teléfono trabajo 2</label>
              <input type="number" class="form-control" name="telefono2" minlength="10" maxlength="10""  placeholder="Ingrese el telefono" value="<?= $bsq['telefono2_bsq']; ?>">  
            </div>

            <!--   input telefono 3 -->
            <div class="col mb-3">
              <label  class="form-label mt-4">Teléfono trabajo  3</label>
              <input type="number" class="form-control" name="telefono3" minlength="10" maxlength="10"  placeholder="Ingrese el telefono" value="<?= $bsq['telefono3_bsq']; ?>">  
            </div>

            <!--   input telefono 4 -->
            <div class="col mb-3">
              <label  class="form-label mt-4">Teléfono trabjo 4</label>
              <input type="number" class="form-control" name="telefono4" minlength="10" maxlength="10" placeholder="Ingrese el telefono" value="<?= $bsq['telefono4_bsq']; ?>">  
            </div>

            <!--   input telefono 5 -->
            <div class="col mb-3">
              <label  class="form-label mt-4">Teléfono trabajo 5</label>
              <input type="number" class="form-control" name="telefono5" minlength="10" maxlength="10" placeholder="Ingrese el telefono" value="<?= $bsq['telefono5_bsq']; ?>">  
            </div>

          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
          </div>

        </form>

      </div>
    </div>
  </div>
</div>
