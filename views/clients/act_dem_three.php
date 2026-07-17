<?php
if (isset($_POST['limpiar_datos_proceso_cuatro'])) {
    $idDemanda = intval($_POST['id_demanda_limpiar']);

    // Obtener el id_cuenta relacionado con la demanda
    $consultaCuenta = mysqli_query($conexion, "SELECT id_cuenta FROM DEMANDAS_P3 WHERE ID_DEMANDA = $idDemanda");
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
        $queryUpdate = mysqli_query($conexion, "UPDATE DEMANDAS_P3 SET FLAG_THREE = 'Limpio' WHERE ID_DEMANDA = $idDemanda");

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

<div class="modal fade modal-xl" id="actualizarProcesoCuatro<?php echo $demandamThree['ID_DEMANDA'] ?? '';  ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">
                    Actualizar Proceso 3 - <span class="text-primary"><?= htmlspecialchars($datos['nombre_cu'] ?? '') ?></span> <small class="text-muted">(Exp: <?= htmlspecialchars($expediente ?? '') ?>)</small>
                </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <?php
                $id_p_four = $demandamThree['ID_DEMANDA'];
                ?>
                <!-- formulario para guardar cambios -->
                <form action="../../app/clients/act_demanda_three.php?id=<?= $demandamThree['ID_DEMANDA'] ?? ''; ?>" method="post">
                    <?php
                    $query = mysqli_query($conexion, "SELECT * FROM VISTA_DEMANDAS_P3 WHERE ID_DEMANDA='$id_p_four'");
                    $proceso_cuatro = mysqli_fetch_assoc($query);
                    ?>

                    <div class="row">

                        <div class="col mb-3">
                            <label class="form-label mt-4">Se notifica</label>
                            <select name="NOTIFICADO" id="condi" class="form-select" required>
                                <option value="">Selecciona</option>
                                <option value="Sí" <?= $demandamThree['NOTIFICADO'] ?? '' == 'Sí' ? 'selected' : ''; ?>>Sí</option>
                                <option value="No" <?= $demandamThree['NOTIFICADO'] ?? '' == 'No' ? 'selected' : ''; ?>>No</option>
                                <option value="Negociación" <?= $demandamThree['NOTIFICADO'] ?? '' == 'Negociación' ? 'selected' : ''; ?>>Negociación</option>
                            </select>
                        </div>


                        <div class="col mb-3">
                            <label class="form-label mt-4">Causa</label>
                            <input type="text" name="CAUSA" class="form-control" value="<?= $demandamThree['CAUSA'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Se deja carta para contacto con CAHM</label>
                            <select name="CARTA_CONTACTO" id="dec" class="form-select">
                                <option value="">Selecciona</option>
                                <option value="Sí" <?= $demandamThree['CARTA_CONTACTO'] ?? '' == 'Sí' ? 'selected' : ''; ?>>Sí</option>
                                <option value="No" <?= $demandamThree['CARTA_CONTACTO'] ?? '' == 'No' ? 'selected' : ''; ?>>No</option>
                            </select>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col mb-3">
                            <label class="form-label mt-4">Se llega a acuerdo con actuario para notificar</label>
                            <select name="ACUERDO_ACTUARIO" id="decn" class="form-select">
                                <option value="">Selecciona</option>
                                <option value="Sí" <?= $demandamThree['ACUERDO_ACTUARIO'] ?? '' == 'Sí' ? 'selected' : ''; ?>>Sí</option>
                                <option value="No" <?= $demandamThree['ACUERDO_ACTUARIO'] ?? '' == 'No' ? 'selected' : ''; ?>>No</option>
                            </select>
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Tipo convenio</label>
                            <input type="text" name="TIPO_CONVENIO_P3" class="form-control" value="<?= $demandamThree['TIPO_CONVENIO_P3'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Fecha de próxima revisión</label>
                            <input type="date" class="form-control" name="FECHA_PROX_REVISION_P3" required value="<?= $demandamThree['FECHA_PROX_REVISION_P3'] ?? ''; ?>">
                        </div>

                    </div>

                    <div class="row">

                        <div class="col mb-3">
                            <label class="form-label mt-4">Comentarios</label>
                            <input type="text" name="COMENTARIOS_DEM3" class="form-control" value="<?= $demandamThree['COMENTARIOS_DEM3'] ?? ''; ?>">
                        </div>

                    </div>

                    <div class="modal-footer d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <input type="submit" class="btn btn-success" value="Guardar">
                        <button type="button"
                            class="btn btn-danger"
                            onclick="cerrarModalYabrirOffcanvas('actualizarProcesoUno<?= $demandamThree['ID_DEMANDA'] ?? ''; ?>', 'elimDatProceso<?= $demandamThree['ID_DEMANDA'] ?? ''; ?>')">
                            Eliminar datos
                        </button>
                    </div>
            </div>
            </form> <!-- Cierre del formulario -->
        </div>
    </div>



    <!-- Offcanvas para eliminar datos -->
    <div class="offcanvas offcanvas-bottom" tabindex="-1" id="elimDatProceso<?= $demandamThree['ID_DEMANDA'] ?? ''; ?>" aria-labelledby="elimDatProcesoLabel">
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
                    <input type="hidden" name="id_demanda_limpiar" value="<?= $demandamThree['ID_DEMANDA'] ?? ''; ?>">
                    <div class="d-flex justify-content-center gap-3">
                        <button type="submit" name="limpiar_datos_proceso_cuatro" class="btn btn-danger px-4">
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
