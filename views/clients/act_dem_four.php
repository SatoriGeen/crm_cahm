<?php
if (isset($_POST['limpiar_datos_proceso_cinco'])) {
    $idDemanda = intval($_POST['id_demanda_limpiar']);

    // Obtener el id_cuenta relacionado con la demanda
    $consultaCuenta = mysqli_query($conexion, "SELECT id_cuenta FROM DEMANDAS_P4 WHERE ID_DEMANDA = $idDemanda");
    $cuenta = mysqli_fetch_assoc($consultaCuenta);
    $idCuenta = $cuenta['id_cuenta'] ?? null;

    // Obtener el expediente asociado
    $expediente = null;
    if ($idCuenta) {
        $consultaExp = mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta = $idCuenta");
        $res = mysqli_fetch_assoc($consultaExp);
        $expediente = $res['expediente_cu'] ?? null;
    }

    // Actualizar FLAG_ONE si todo es válido
    if ($expediente) {
        $queryUpdate = mysqli_query($conexion, "UPDATE DEMANDAS_P4 SET FLAG_FOUR = 'Limpio' WHERE ID_DEMANDA = $idDemanda");

        if ($queryUpdate) {
            echo "<script>
                alert('Proceso marcado como limpio.');
                window.location = '../../views/clients/datos_personales.php?expediente=$expediente&buscar=Buscar';
            </script>";
        } else {
            echo "<script>alert('Error al limpiar el proceso.');</script>";
        }
    } else {
        echo "<script>alert('No se encontró el expediente asociado.');</script>";
    }
}
?>


<div class="modal fade modal-xl" id="actualizarProcesoCinco<?php echo $demandamFour['ID_DEMANDA'] ?? '';  ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">
                    Actualizar Proceso 5 - <span class="text-primary"><?= htmlspecialchars($datos['nombre_cu'] ?? '') ?></span> <small class="text-muted">(Exp: <?= htmlspecialchars($expediente ?? '') ?>)</small>
                </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <?php
                $id_p_five = $demandamFour['ID_DEMANDA'];
                ?>
                <!-- formulario para guardar cambios -->
                <form action="../../app/clients/act_demanda_four.php?id=<?= $demandamFour['ID_DEMANDA'] ?? ''; ?>" method="post">
                    <?php
                    $query = mysqli_query($conexion, "SELECT * FROM VISTA_DEMANDAS_P4 WHERE ID_DEMANDA='$id_p_five'");
                    $proceso_cinco = mysqli_fetch_assoc($query);
                    ?>

                    <div class="row">

                        <div class="col mb-3">
                            <label class="form-label mt-4">Fecha de publicacion</label>
                            <input type="date" class="form-control" name="FECHA_PUBLICACION" required value="<?= $demandamFour['FECHA_PUBLICACION'] ?? ''; ?>">
                        </div>

                        <!-- Tipo proceso -->
                        <div class="col mb-3">
                            <label class="form-label mt-4">Contestó en 8 días</label>
                            <select name="CONTESTA_EN_8_DIAS" id="aprev" class="form-select" required>
                                <option value="">Selecciona</option>
                                <option value="Si" <?= ($demandamFour['CONTESTA_EN_8_DIAS'] ?? '') == 'Si' ? 'selected' : ''; ?>>Si</option>
                                <option value="No" <?= ($demandamFour['CONTESTA_EN_8_DIAS'] ?? '') == 'No' ? 'selected' : ''; ?>>No</option>
                            </select>
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Fecha de promocion por rebeldia</label>
                            <input type="date" class="form-control" name="FECHA_PROM_REB" value="<?= $demandamFour['FECHA_PROM_REB'] ?? ''; ?>">
                        </div>

                    </div>

                    <div class="row">

                        <div class="col mb-3">
                            <label class="form-label mt-4">Acción</label>
                            <select name="ACCION" id="cuenta_pago_ps" class="form-select">
                                <option value="">Selecciona</option>
                                <option value="Embargo de bienes" <?= ($demandamFour['ACCION'] ?? '') == 'Embargo de bienes' ? 'selected' : ''; ?>>Embargo de bienes</option>
                                <option value="Cuentas bancarias" <?= ($demandamFour['ACCION'] ?? '') == 'Cuentas bancarias' ? 'selected' : ''; ?>>Cuentas bancarias</option>
                                <option value="Retención de salario" <?= ($demandamFour['ACCION'] ?? '') == 'Retención de salario' ? 'selected' : ''; ?>>Retención de salario</option>
                            </select>
                        </div>


                        <div class="col mb-3">
                            <label class="form-label mt-4">Causa</label>
                            <input type="text" class="form-control" name="CAUSA" placeholder="Ingrese la causa" value="<?= $demandamFour['CAUSA'] ?? ''; ?>">
                        </div>

                    </div>


                    <div class="row">

                        <div class="col mb-3">
                            <label class="form-label mt-4">Fecha de proxima revision</label>
                            <input type="date" class="form-control" name="FECHA_PROX_REVISION_P4" required value="<?= $demandamFour['FECHA_PROX_REVISION_P4'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Comentarios</label>
                            <input type="text" name="COMENTARIOS_DEM4" class="form-control" value="<?= $demandamFour['COMENTARIOS_DEM4'] ?? ''; ?>">
                        </div>

                    </div>

                    <div class="modal-footer d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <input type="submit" class="btn btn-success" value="Guardar">
                        <button type="button"
                            class="btn btn-danger"
                            onclick="cerrarModalYabrirOffcanvas('actualizarProcesoUno<?= $demandamFour['ID_DEMANDA'] ?? ''; ?>', 'elimDatProceso<?= $demandamFour['ID_DEMANDA'] ?? ''; ?>')">
                            Eliminar datos
                        </button>
                    </div>
            </div>
            </form> <!-- Cierre del formulario -->
        </div>
    </div>



    <!-- Offcanvas para eliminar datos -->
    <div class="offcanvas offcanvas-bottom" tabindex="-1" id="elimDatProceso<?= $demandamFour['ID_DEMANDA'] ?? ''; ?>" aria-labelledby="elimDatProcesoLabel">
        <div class="offcanvas-body d-flex justify-content-center align-items-center" style="min-height: 40vh; background-color: #f8f9fa;">
            <div class="p-4 rounded shadow" style="max-width: 500px; width: 100%; background-color: #ffffff;">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                    <h5 class="mb-0">
                        <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i> Confirmar eliminación
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
                </div>
                <p class="fs-5 text-center">¿Estás seguro de que deseas <strong class="text-danger">"Limpiar estos datos?"</strong>?</p>
                <form method="POST" action="" class="text-center mt-4">
                    <input type="hidden" name="id_demanda_limpiar" value="<?= $demandamFour['ID_DEMANDA'] ?? ''; ?>">
                    <div class="d-flex justify-content-center gap-3">
                        <button type="submit" name="limpiar_datos_proceso_cinco" class="btn btn-danger px-4">
                            <i class="bi bi-trash3-fill me-1"></i> Sí, limpiar
                        </button>
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="offcanvas">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>



    <script>
        function cerrarModalYabrirOffcanvas(modalId, offcanvasId) {
            // Cierra el modal principal
            const modalEl = document.getElementById(modalId);
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) {
                modal.hide();
            }

            // Espera un poco para evitar conflicto visual
            setTimeout(() => {
                const offcanvasEl = document.getElementById(offcanvasId);
                const offcanvas = new bootstrap.Offcanvas(offcanvasEl);
                offcanvas.show();
            }, 300);
        }
    </script>
