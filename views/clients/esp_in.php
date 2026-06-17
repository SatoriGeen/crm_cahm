<!-- modal para realizar especiales -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="especial" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasExampleLabel">Agregar cliente a especial</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <form action="../../app/clients/in_esp.php?id=<?php echo $id; ?>" method="POST">
    <div class="row">
    <div class="form-group">
    
      <label for="exampleSelect1" class="form-label mt-4">Correo</label>
      <input type="text" class="form-control" name="correo" minlength="1" maxlength="500" 
       placeholder="Ingresa el correo" >
       
    </div>

    <div class="form-group">
      <label for="exampleSelect1" class="form-label mt-4">Fecha de inicio</label>
      <input type="date" class="form-control" name="fecha" >
    </div>


    <div class="form-group">
      <label for="exampleSelect1" class="form-label mt-4">ESTRATEGIA</label>
      <select class="form-select" name="estrategia">
        
        <option value="Especial">Especial </option>
        <option value="J.A. Domicilio">J.A. Domicilio </option>
        <option value="J.A. Empleo">J.A. Empleo </option>
        <option value="WhatsApp">WhatsApp</option>
        <option value="Carteo">Carteo </option>
        <option value="Correo Electrónico">Correo Electrónico</option>
      </select>
    </div>



   

    <div class="form-group">
      <label for="exampleSelect1" class="form-label mt-4">Contacto</label>
      <select class="form-select" name="contacto">    
        <option value="CONTACTO">CONTACTO</option>
        <option value="SONDEO SIN CONTACTO">SONDEO SIN CONTACTO </option>
        <option value="SIN CONTACTO">SIN CONTACTO </option>
      </select>
    </div> 



    <div class="form-group">
      <label for="exampleSelect1" class="form-label mt-4">Dirección</label>
      <input type="text" class="form-control" name="direccion" minlength="1" maxlength="500" 
       placeholder="Ingresa la dirección">
    </div>

    <div class="form-group">
      <label for="exampleSelect1" class="form-label mt-4">Telefono 1</label>
      <input type="text" class="form-control" name="tel1" minlength="1" maxlength="500" 
       placeholder="Ingresa el telefono">
    </div>

    <div class="form-group">
      <label for="exampleSelect1" class="form-label mt-4">Telefono 2</label>
      <input type="text" class="form-control" name="tel2" minlength="1" maxlength="500" 
       placeholder="Ingresa el telefono">
    </div>


    <div class="form-group">
      <label for="exampleSelect1" class="form-label mt-4">Celular </label>
      <input type="text" class="form-control" name="cel" minlength="1" maxlength="500" 
       placeholder="Ingresa el celular">
    </div>

    <div class="form-group">
    
      <label for="exampleSelect1" class="form-label mt-4">Compañia</label>
      <input type="text" class="form-control" name="compania" minlength="1" maxlength="500" 
       placeholder="Ingresa la compania">
    
    </div>


    <div class="form-group">
    
      <label for="exampleSelect1" class="form-label mt-4">Dirección del trabajo</label>
      <input type="text" class="form-control" name="dirtrab" minlength="1" maxlength="500" 
       placeholder="Ingresa la dirección del trabajo">
    
    </div>

    <div class="form-group">
      <label for="exampleSelect1" class="form-label mt-4">Puesto</label>
      <input type="text" class="form-control" name="puesto" minlength="1" maxlength="500" 
       placeholder="Ingresa el puesto">
    </div>


    <div class="form-group">
      <label for="exampleSelect1" class="form-label mt-4">Horario</label>
      <select class="form-select" name="horario1">
        
        <option value="L">L </option>
        <option value="M">M </option>
        <option value="MI">MI </option>
        <option value="J">J </option>
        <option value="V">V </option>
        <option value="S">S </option>
        <option value="D">D </option>
        
      </select>


      <select class="form-select" name="horario2">
        <option value="L">L </option>
        <option value="M">M </option>
        <option value="MI">MI </option>
        <option value="J">J </option>
        <option value="V">V </option>
        <option value="S">S </option>
        <option value="D">D </option>
      </select>

      <select class="form-select" name="horario3">
        <option value="07"> 07 </option>
        <option value="08"> 08 </option>
        <option value="09"> 09 </option>
        <option value="10"> 10 </option>
        <option value="11"> 11 </option>
        <option value="12"> 12 </option>
        <option value="13"> 13 </option>
        <option value="14"> 14 </option>
        <option value="15"> 15 </option>
        <option value="16"> 16 </option>
        <option value="17"> 17 </option>
        <option value="18"> 18 </option>
        <option value="19"> 19 </option>
        <option value="20"> 20 </option>
        <option value="21"> 21 </option>
        <option value="22"> 22 </option>
      </select>

      <select class="form-select" name="horario4">
        <option value="07"> 07 </option>
        <option value="08"> 08 </option>
        <option value="09"> 09 </option>
        <option value="10"> 10 </option>
        <option value="11"> 11 </option>
        <option value="12"> 12 </option>
        <option value="13"> 13 </option>
        <option value="14"> 14 </option>
        <option value="15"> 15 </option>
        <option value="16"> 16 </option>
        <option value="17"> 17 </option>
        <option value="18"> 18 </option>
        <option value="19"> 19 </option>
        <option value="20"> 20 </option>
        <option value="21"> 21 </option>
        <option value="22"> 22 </option>
      </select>
    </div> 


    <div class="form-group">
      <label for="exampleSelect1" class="form-label mt-4">Telefono 1 del trabajo</label>
      <input type="text" class="form-control" name="tel1tr" minlength="1" maxlength="500" 
       placeholder="Ingresa el telefono">
    </div>

    <div class="form-group">
      <label for="exampleSelect1" class="form-label mt-4">Telefono 2 del trabajo</label>
      <input type="text" class="form-control" name="tel2tr" minlength="1" maxlength="500" 
       placeholder="Ingresa el telefono">
    </div>

    <div class="form-group">
      <label for="exampleSelect1" class="form-label mt-4">Extención del trabajo</label>
      <input type="text" class="form-control" name="ext" minlength="1" maxlength="500" 
       placeholder="Ingresa la extención">
    </div>



    

    <div>
        <br><br><br><br>
    <input type="submit" value="guardar" class="btn btn-success">

    </div>
    
        

    </div>
    </form>
  </div>
</div>


<!-- fin modal para realizar especiales-->
