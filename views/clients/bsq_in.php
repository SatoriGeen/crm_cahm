




<!-- Modal -->
<div class="modal fade modal-xl" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">
            Realizar búsqueda - <span class="text-primary"><?= htmlspecialchars($datos['nombre_cu'] ?? '') ?></span> <small class="text-muted">(Exp: <?= htmlspecialchars($expediente ?? '') ?>)</small>
        </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!--   links para los de bsq -->
        <div>
         <h3>Links para busqueda</h3> <br>

        <div class="btn-group" role="group" aria-label="Basic example">
      
       <a class="p-2" href="https://www.gob.mx/curp/" target="_blank">
       <button type="button" class="btn btn-primary">Curp</button>
       </a> 

       <a class="p-2" href="https://serviciosdigitales.imss.gob.mx/gestionAsegurados-web-externo/asignacionNSS;JSESSIONIDASEGEXTERNO=QXCnmhnGglMScq1LtYu0zj3XjWXYdaABx6sUIq9gB1o8qYY3Xly0!-2010252977" target="_blank">
       <button type="button" class="btn btn-primary">Nss</button>
       </a>

       <a class="p-2" href="https://oficinavirtual.issste.gob.mx/Registro?returnurl=https%3a%2f%2foficinavirtual.issste.gob.mx%2fRegistro" target="_blank">
       <button type="button" class="btn btn-primary">Sinavid</button>
       </a>

       <a class="p-2" href="https://serviciosdigitales.imss.gob.mx/semanascotizadas-web/usuarios/IngresoAsegurado" target="_blank">
       <button type="button" class="btn btn-primary">Semanas cotizadas</button>
       </a>


       <a class="p-2" href="https://servidorespublicos.gob.mx/" target="_blank">
       <button type="button" class="btn btn-primary">Declaranet</button>
       </a>

       <a class="p-2" href="https://www.abctelefonos.com/" target="_blank">
       <button type="button" class="btn btn-primary">Directorio teléfonos</button>
       </a>


       <a class="p-2" href="https://serviciosdigitales.imss.gob.mx/gestionAsegurados-web-externo/vigencia" target="_blank">
       <button type="button" class="btn btn-primary">Vigencia de derechos</button>
       </a>

       <a class="p-2" href="https://www.mi-rfc.com.mx/consulta-rfc-homoclave" target="_blank">
       <button type="button" class="btn btn-primary">Consulta RFC</button>
       </a>




        </div>



        </div>
        <!-- formulario  para guardar busquedas -->
        <form action="../../app/clients/in_bsq.php?id=<?= $id; ?>" method="post">
        <div class="row">
        
            <!--  input  accion -->
            <div class="col mb-3">
              <label  class="form-label mt-4">Acción</label>
              <select class="form-select" name="accion" disabled required>
              <?php 
                $ac=mysqli_query($conexion,"SELECT * FROM ACCIONES WHERE id_accion=7 ");
                 while($accion=mysqli_fetch_array($ac)):
              ?>
                <option value="<?php echo $accion[0]; ?>"> <?php echo $accion[1]; ?></option>
              <?php endwhile; ?>
              </select>
            </div>
            
            <!-- input resultado -->
            <div class="col mb-3">
              <label for="exampleSelect1" class="form-label mt-4">Resultado</label>
              <select class="form-select" name="resultado" required>
                <option value="" >Selecciona</option>
                <?php 
                  $r=mysqli_query($conexion,"SELECT * FROM RESULTADOS WHERE id_resultado IN(18,20,21,22,23,24,35) ");
                  while($res=mysqli_fetch_array($r)):
                ?>
                <option value="<?php echo $res[0]; ?>"> <?php echo $res[2]; ?></option>
                <?php endwhile; ?>
              </select>
            </div>
            
            <!--  input  institucion -->
            <div class="col  mb-3">
              <label for="exampleSelect1" class="form-label mt-4">Institución</label>
              <select class="form-select" name="institucion" required>
                <option value="" >Selecciona</option>
                <option value="IMSS" >IMSS</option>
                <option value="SINAVID" >SINAVID</option>
                <option value="otros">Otros</option>
              </select>
            </div>

        </div>

        <div class="row">
          
          <!-- input curp -->
          <div class="col mb-3">
            <label  class="form-label mt-4">CURP</label>
            <input type="text" class="form-control" name="curp" minlength="1" maxlength="18"  placeholder="Ingresa el curp">  
          </div>
          
          <!-- input   nss -->
          <div class="col mb-3">
            <label  class="form-label mt-4">NSS</label>
            <input type="number" class="form-control" name="nss" minlength="1" maxlength="15"  placeholder="Ingresa el nss">  
          </div>
          
          <!--  input  fecha alta -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Fecha de alta</label>
            <input type="date" class="form-control" name="fecha_alta">  
          </div>
        
        </div>

        <div class="row">

          <!--  input  fecha  baja -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Fecha de baja</label>
            <input type="date" class="form-control" name="fecha_baja">  
          </div>

          <!--   input salario diario -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Salario diario</label>
            <input type="number" class="form-control" name="salario_diario"  step="any" maxlength="5"  placeholder="Ingresa el salario diario">  
          </div>

          <!-- input  entidad  -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Entidad</label>
            <input type="text" class="form-control" name="entidad"  step="any" maxlength="500"  placeholder="Ingresa la entidad">  
          </div>
          
          
        </div>

        <div class="row">
             <!--  input  beneficiarios -->
             <div class="col mb-3 w-100">
            <label  class="form-label mt-4">Beneficiario 1</label>
            <textarea class="form-control" name="beneficiario1" rows="3"></textarea>
          </div> 

             <!--  input  beneficiarios -->
             <div class="col mb-3 w-100">
            <label  class="form-label mt-4">Beneficiario 2</label>
            <textarea class="form-control" name="beneficiario2" rows="3"></textarea>
          </div> 

             <!--  input  beneficiarios -->
             <div class="col mb-3 w-100">
            <label  class="form-label mt-4">Beneficiario 3</label>
            <textarea class="form-control" name="beneficiario3" rows="3"></textarea>
          </div> 

             <!--  input  beneficiarios -->
             <div class="col mb-3 w-100">
            <label  class="form-label mt-4">Beneficiario 4</label>
            <textarea class="form-control" name="beneficiario4" rows="3"></textarea>
          </div> 

             <!--  input  beneficiarios -->
             <div class="col mb-3 w-100">
            <label  class="form-label mt-4">Beneficiario 5</label>
            <textarea class="form-control" name="beneficiario5" rows="3"></textarea>
          </div> 


        </div>

        <div class="row">
          

          <!-- input compañia -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Compañia</label>
            <input type="text" class="form-control" name="compania"  maxlength="100"  placeholder="Ingresa la compañia">  
          </div>  
          

          <!--  input  calle -->
          <div class="col  mb-3">
            <label  class="form-label mt-4">Calle</label>
            <input type="text" class="form-control" name="calle" maxlength="100"  placeholder="Ingresa la calle">  
          </div>  
          
          <!--  input  numero exterior -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Número exterior</label>
            <input type="text" class="form-control" name="num_ext"  maxlength="20"  placeholder="Ingresa el numero exterior">  
          </div>  
          
        </div>

        <div class="row">
          
          <!--  input numero interior  -->
          <div class="col  mb-3">
            <label  class="form-label mt-4">Número interior</label>
            <input type="text" class="form-control" name="num_int"  maxlength="20"  placeholder="Ingresa el número interior">  
          </div>  

          <!--  input  colonia -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Colonia</label>
            <input type="text" class="form-control" name="colonia"   maxlength="100"  placeholder="Ingresa la colonia">  
          </div>  
          
          <!-- input  cp -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Codigo postal</label>
            <input type="text" class="form-control" name="cp"  maxlength="20"  placeholder="Ingresa el codigo postal">  
          </div>  

        </div>

        <div class="row">
        
          <!--  input municipio -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Municipio</label>
            <input type="text" class="form-control" name="municipio"  maxlength="100"  placeholder="Ingresa el múnicipio">  
          </div>  
          
          <!--  input  estaso -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Estado</label>
            <input type="text" class="form-control" name="estado" maxlength="100"  placeholder="Ingresa el estado">  
          </div>  
          
        </div>

        <div class="row">
          
      
        <!--  inputs de  horarios de trabajo  -->
          <div class="col  mb-3">
            <label for="exampleSelect1" class="form-label mt-4">Horario</label>
            <select class="form-select" name="horario1_fecha1">
            <option value="">Selecciona</option>
                <?php  
          $dias=['Lunes','Martes','Miercoles','Jueves','Viernes','Sabado','Domingo'];
          $valor=['L','M','M','J','V','S','D'];
         for($i=0; $i<7;$i++):
           ?>
              <option value="<?=  $valor[$i];  ?>"> <?=  $dias[$i]; ?> </option>
              <?php  endfor; ?> 
            </select>

            <select class="form-select" name="horario1_fecha2">
            <option value="">Selecciona</option>
                <?php  
          $dias=['Lunes','Martes','Miercoles','Jueves','Viernes','Sabado','Domingo'];
          $valor=['L','M','M','J','V','S','D'];
         for($i=0; $i<7;$i++):
           ?>
              <option value="<?=  $valor[$i];  ?>"> <?=  $dias[$i]; ?> </option>
              <?php  endfor; ?> 
            </select>

            <select class="form-select" name="horario1_dia1">
            <option value="">Selecciona</option>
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

            <select class="form-select" name="horario1_dia2">
            <option value="">Selecciona</option>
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

          <!--  inputs de  horarios de trabajo  -->
          <div class="col  mb-3">
            <label for="exampleSelect1" class="form-label mt-4">Horario</label>
            <select class="form-select" name="horario2_fecha1">
            <option value="">Selecciona</option>
                <?php  
          $dias=['Lunes','Martes','Miercoles','Jueves','Viernes','Sabado','Domingo'];
          $valor=['L','M','M','J','V','S','D'];
         for($i=0; $i<7;$i++):
           ?>
              <option value="<?=  $valor[$i];  ?>"> <?=  $dias[$i]; ?> </option>
              <?php  endfor; ?> 
            </select>


            <select class="form-select" name="horario2_dia1">
              <option value="">Selecciona</option>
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

            <select class="form-select" name="horario2_dia2">
              <option value="">Selecciona</option>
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

          <!--  inputs de  horarios de trabajo  -->
          <div class="col  mb-3">
            <label for="exampleSelect1" class="form-label mt-4">Horario</label>
            <select class="form-select" name="horario3_fecha1">
            <option value="">Selecciona</option>
                <?php  
          $dias=['Lunes','Martes','Miercoles','Jueves','Viernes','Sabado','Domingo'];
          $valor=['L','M','M','J','V','S','D'];
         for($i=0; $i<7;$i++):
           ?>
              <option value="<?=  $valor[$i];  ?>"> <?=  $dias[$i]; ?> </option>
              <?php  endfor; ?> 
            </select>

            <select class="form-select" name="horario3_dia1">
            <option value="">Selecciona</option>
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

            <select class="form-select" name="horario3_dia2">
            <option value="">Selecciona</option>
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

        </div>

        <div class="row">
          
          <!--   input telefono 1 -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Teléfono 1</label>
            <input type="number" class="form-control" name="telefono1" minlength="10" maxlength="10"  placeholder="Ingrese el telefono">  
          </div>

          <!--   input telefono 2 -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Teléfono 2</label>
            <input type="number" class="form-control" name="telefono2" minlength="10" maxlength="10""  placeholder="Ingrese el telefono">  
          </div>

          <!--   input telefono 3 -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Teléfono 3</label>
            <input type="number" class="form-control" name="telefono3" minlength="10" maxlength="10"  placeholder="Ingrese el telefono">  
          </div>

          <!--   input telefono 4 -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Teléfono 4</label>
            <input type="number" class="form-control" name="telefono4" minlength="10" maxlength="10" placeholder="Ingrese el telefono">  
          </div>

          <!--   input telefono 5 -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Teléfono 5</label>
            <input type="number" class="form-control" name="telefono5" minlength="10" maxlength="10" placeholder="Ingrese el telefono">  
          </div>
        
        </div>

        <div class="row">
          
          <!--   input telefono 1 -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Teléfono 6</label>
            <input type="number" class="form-control" name="telefono6" minlength="10" maxlength="10"  placeholder="Ingrese el telefono">  
          </div>

          <!--   input telefono 2 -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Teléfono 7</label>
            <input type="number" class="form-control" name="telefono7" minlength="10" maxlength="10"  placeholder="Ingrese el telefono">  
          </div>

          <!--   input telefono 3 -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Teléfono 8</label>
            <input type="number" class="form-control" name="telefono8" minlength="10" maxlength="10"  placeholder="Ingrese el telefono">  
          </div>

          <!--   input telefono 4 -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Teléfono 9</label>
            <input type="number" class="form-control" name="telefono9" minlength="10" maxlength="10"  placeholder="Ingrese el telefono">  
          </div>

          <!--   input telefono 5 -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Teléfono 10</label>
            <input type="number" class="form-control" name="telefono10" minlength="10" maxlength="10"  placeholder="Ingrese el telefono">  
          </div>
        
        </div>


        <div class="row">
           <!-- input  extension -->
           <div class="col mb-3">
            <label  class="form-label mt-4">Extensión</label>
            <input type="text" class="form-control" name="extension" minlength="1" maxlength="500"  placeholder="Ingresa la extención">  
          </div>  
          
          <!--  input correo  -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Correo</label>
            <textarea name="correo" id=""  class="form-control"  rows="3"></textarea> 
          </div> 
          
          <!--  input comentario -->
          <div class="col mb-3 w-100">
            <label  class="form-label mt-4">Comentario</label>
            <textarea class="form-control" name="comentario" rows="3" ></textarea>
          </div>  

                    <!-- input  link  -->
          <div class="col mb-3">
            <label  class="form-label mt-4">Link</label>
            <textarea class="form-control" name="link" rows="3" ></textarea>
          </div>

        </div>

        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-success">Guardar</button>
        </form>
      </div>
    </div>
  </div>
</div>