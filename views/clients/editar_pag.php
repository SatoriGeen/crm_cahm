<!-- Modal -->
<div class="modal fade modal-xl" id="editarpag<?php echo $pagseg['id_pago']; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">
            Editar pago - <span class="text-primary"><?= htmlspecialchars($datos['nombre_cu'] ?? '') ?></span> <small class="text-muted">(Exp: <?= htmlspecialchars($expediente ?? '') ?>)</small>
        </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <!-- formulario  para guardar busquedas -->
        <form action="../../app/clients/edit_act.php?id=<?= $id = $pagseg['id_pago']; ?>" method="post">

          <div class="row">

            <div class="col mb-3">
              <label class="form-label mt-4">Fecha de pago</label>
              <input type="date" class="form-control" name="fecha_ps" required value="<?= $pagseg['fecha_ps']; ?>">
            </div>

            <!--  Monto pagado -->

            <div class="col mb-3">
              <label class="form-label mt-4">Monto pagado</label>
              <input type="number" class="form-control" name="monto_ps" minlength="10" maxlength="10" placeholder="ingresa monto" value="<?= $pagseg['monto_ps']; ?>">
            </div>

            <!--  Folio -->

            <div class="col mb-3">
              <label class="form-label mt-4">Folio</label>
              <input type="text" class="form-control" name="folio_ps" placeholder="Ingrese el folio" value="<?= $pagseg['folio_ps']; ?>">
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
                <option value="Pagado">Pagado</option>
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