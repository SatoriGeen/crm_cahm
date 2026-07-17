<?php
if (isset($_POST['limpiar_datos_proceso_dos'])) {
    $idDemanda = intval($_POST['id_demanda_limpiar']);

    // Obtener el id_cuenta relacionado con la demanda
    $consultaCuenta = mysqli_query($conexion, "SELECT id_cuenta FROM DEMANDAS_P2 WHERE ID_DEMANDA = $idDemanda");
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
        $queryUpdate = mysqli_query($conexion, "UPDATE DEMANDAS_P2 SET FLAG_TWO = 'Limpio' WHERE ID_DEMANDA = $idDemanda");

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

<div class="modal fade modal-xl" id="actualizarProcesoDos<?php echo $demandamTwo['ID_DEMANDA'] ?? '';  ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">
                    Actualizar Proceso 2 - <span class="text-primary"><?= htmlspecialchars($datos['nombre_cu'] ?? '') ?></span> <small class="text-muted">(Exp: <?= htmlspecialchars($expediente ?? '') ?>)</small>
                </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <?php
                $id_p_two = $demandamTwo['ID_DEMANDA'];
                ?>
                <!-- formulario para guardar cambios -->
                <form action="../../app/clients/act_demanda_two.php?id=<?= $demandamTwo['ID_DEMANDA'] ?? ''; ?>" method="post">
                    <?php
                    $query = mysqli_query($conexion, "SELECT * FROM VISTA_DEMANDAS_P2 WHERE ID_DEMANDA='$id_p_two'");
                    $proceso_dos = mysqli_fetch_assoc($query);
                    ?>

                    <div class="row">

                        <div class="col mb-3">
                            <label class="form-label mt-4">Folio cita</label>
                            <input type="text" name="FOLIO_CITA" class="form-control" value="<?= $proceso_dos['FOLIO_CITA'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Fecha folio cita</label>
                            <input type="date" class="form-control" name="FECHA_CITA_FOLIO" value="<?= $proceso_dos['FECHA_CITA_FOLIO'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Exhorto</label>
                            <select name="EXHORTO" id="cuenta_pago_ps" class="form-select">
                                <option value="">Selecciona</option>
                                <option value="Si" <?= ($proceso_dos['EXHORTO'] ?? '') == 'Si' ? 'selected' : ''; ?>>Si</option>
                                <option value="No" <?= ($proceso_dos['EXHORTO'] ?? '') == 'No' ? 'selected' : ''; ?>>No</option>
                            </select>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col mb-3">
                            <label class="form-label mt-4">Lugar</label>
                            <input type="text" name="LUGAR" class="form-control" value="<?= $proceso_dos['LUGAR'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Juzgado</label>
                            <input type="text" name="JUZGADO" class="form-control" value="<?= $proceso_dos['JUZGADO'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Fecha ingreso de exhorto</label>
                            <input type="date" class="form-control" name="FECHA_IN_EXHORTO" value="<?= $proceso_dos['FECHA_IN_EXHORTO'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Fecha fin exhorto</label>
                            <input type="date" class="form-control" name="FIN_EXHORTO" value="<?= $proceso_dos['FIN_EXHORTO'] ?? ''; ?>">
                        </div>

                    </div>


                    <div class="row">

                        <div class="col mb-3">
                            <label class="form-label mt-4">No. Exhorto</label>
                            <input type="text" name="EXPEDIENTE_EXHORTO" class="form-control" value="<?= $proceso_dos['EXPEDIENTE_EXHORTO'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Fecha de autorizacion para cédula de notificación</label>
                            <input type="date" class="form-control" name="FECHA_CEDULA" id="fechaCedula" value="<?= $proceso_dos['FECHA_CEDULA'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Previene</label>
                            <select name="PREVIENE" id="prev" class="form-select" required>
                                <option value="">Selecciona</option>
                                <option value="Si" <?= ($proceso_dos['PREVIENE'] ?? '') == 'Si' ? 'selected' : ''; ?>>Si</option>
                                <option value="No" <?= ($proceso_dos['PREVIENE'] ?? '') == 'No' ? 'selected' : ''; ?>>No</option>
                            </select>
                        </div>


                    </div>


                    <div class="row">

                        <div class="col mb-3">
                            <label class="form-label mt-4">Causa</label>
                            <input type="text" name="CAUSA" class="form-control" value="<?= $proceso_dos['CAUSA'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Fecha de respuesta</label>
                            <input type="date" class="form-control" name="FECHA_RESPUESTA_CAUSA" value="<?= $proceso_dos['FECHA_RESPUESTA_CAUSA'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Comentario</label>
                            <input type="text" name="COMENTARIO_DEM" class="form-control" value="<?= $proceso_dos['COMENTARIO_DEM'] ?? ''; ?>">
                        </div>

                    </div>


                    <div class="row">

                        <div class="col mb-3">
                            <label class="form-label mt-4">Fecha de próxima revisión</label>
                            <input type="date" class="form-control" name="FECHA_PROX_REVISION_P2" required value="<?= $proceso_dos['FECHA_PROX_REVISION_P2'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Comentarios</label>
                            <input type="text" name="COMENTARIOS_DEM2" class="form-control" value="<?= $proceso_dos['COMENTARIOS_DEM2'] ?? ''; ?>">
                        </div>

                    </div>

                    <div class="modal-footer d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <input type="submit" class="btn btn-success" value="Guardar">
                        <button type="button"
                            class="btn btn-danger"
                            onclick="cerrarModalYabrirOffcanvas('actualizarProcesoUno<?= $demandamTwo['ID_DEMANDA'] ?? ''; ?>', 'elimDatProceso<?= $demandamTwo['ID_DEMANDA'] ?? ''; ?>')">
                            Eliminar datos
                        </button>
                    </div>

            </div>
            </form> <!-- Cierre del formulario -->
        </div>
    </div>


    <!-- Offcanvas para eliminar datos -->
    <div class="offcanvas offcanvas-bottom" tabindex="-1" id="elimDatProceso<?= $demandamTwo['ID_DEMANDA'] ?? ''; ?>" aria-labelledby="elimDatProcesoLabel">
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
                    <input type="hidden" name="id_demanda_limpiar" value="<?= $proceso_dos['ID_DEMANDA'] ?? ''; ?>">
                    <div class="d-flex justify-content-center gap-3">
                        <button type="submit" name="limpiar_datos_proceso_dos" class="btn btn-danger px-4">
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
