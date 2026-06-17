<!-- modal para realizar gestiones -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="registro" aria-labelledby="offcanvasExampleLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasExampleLabel">registrar pagos</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">


    <!-- formulario para guardar promesas -->
    <form action="../../app/clients/in_reg_pag.php?id=<?php echo $id; ?>" method="POST">

      <div class="col mb-3">
        <label class="form-label mt-4">Fecha de pago</label>
        <input type="date" class="form-control" name="fecha_ps" required>
      </div>

      <!--  Monto pagado -->

      <div class="col mb-3">
        <label class="form-label mt-4">Monto pagado</label>
        <input type="number" class="form-control" name="monto_ps" step="0.01" placeholder="ingresa monto">
      </div>

      <!--  Folio -->

      <div class="col mb-3">
        <label class="form-label mt-4">Folio</label>
        <input type="text" class="form-control" name="folio_ps" placeholder="Ingrese el folio">
      </div>

      <!--  cuenta donde se realiza el pago   -->

      <div class="col mb-3">
        <label class="form-label mt-4">Cuenta</label>
        <select name="cuenta_pago_ps" id="" class="form-select" required>
          <option value="">Selecciona</option>
          <option value="OXXO">CUENTA OXXO</option>
          <option value="NU">NU</option>
          <option value="1">CUENTA 1</option>
          <option value="2">CUENTA 2</option>
          <option value="3">CUENTA 3</option>
          <option value="4">CUENTA 4</option>
          <option value="5">CUENTA 5</option>
          <option value="pagado">Pagado</option>
          <option value="Efectivo">Efectivo</option>
          <option value="CUENTA E.C">CUENTA E.C</option>
          <option value="CUENTA R.S">CUENTA R.S</option>
          <option value="CUENTA R.V">CUENTA R.V</option>
          <option value="CUENTA C.H">CUENTA C.H</option>
        </select>
      </div>

      <div class="col mb-3">
        <label class="form-label mt-4">Tipo de pago</label>
        <select name="tipo_pago" id="" class="form-select" required>
          <option value="">Selecciona</option>
          <option value="BANCO">BANCO</option>
          <option value="OXXO">OXXO</option>
          <option value="TRANSFERENCIA">TRANSFERENCIA</option>
          <option value="EFECTIVO">EFECTIVO</option>
          <option value="OTRO">OTRO</option>
        </select>
      </div>

      <!-- Proximo pago "fecha" -->

      <div class="col mb-3">
        <label class="form-label mt-4">Fecha de próximo pago</label>
        <input type="date" class="form-control" name="fecha_pendiente_ps" required>
      </div>

      <!-- Proximo pago "monto" -->

      <div class="col mb-3">
        <label class="form-label mt-4">Monto de próximo pago</label>
        <input type="number" class="form-control" name="monto_pendiente_ps" step="0.01" placeholder="ingresa monto pendiente">
      </div>


      <div>
        <br><br><br><br>
        <input type="submit" value="guardar pago" class="btn btn-success">
      </div>

    </form>
  </div>
</div>