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

                    // -- LÓGICA DE JUZGADOS --
                    $estado_pre_p2 = "";
                    $municipio_pre_p2 = "";
                    $id_juzgado_pre_p2 = "";
                    $nombre_juzgado_pre_p2 = $proceso_dos['JUZGADO'] ?? '';

                    if (!empty($nombre_juzgado_pre_p2)) {
                        $nombre_busqueda = mysqli_real_escape_string($conexion, $nombre_juzgado_pre_p2);
                        $sql_cat = "SELECT * FROM CATALOGO_JUZGADOS WHERE juzgado_asignado = '$nombre_busqueda' OR juzgado_principal = '$nombre_busqueda' LIMIT 1";
                        $query_cat = mysqli_query($conexion, $sql_cat);
                        
                        if ($query_cat && $fila_cat = mysqli_fetch_assoc($query_cat)) {
                            $estado_pre_p2 = $fila_cat['estado_juzgado'];
                            $municipio_pre_p2 = $fila_cat['municipio_juzgado'];
                            $id_juzgado_pre_p2 = $fila_cat['id_juzgado'];
                            $nombre_juzgado_pre_p2 = $fila_cat['juzgado_asignado'];
                        }
                    }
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
                            <label class="form-label mt-4">Fecha ingreso de exhorto</label>
                            <input type="date" class="form-control" name="FECHA_IN_EXHORTO" value="<?= $proceso_dos['FECHA_IN_EXHORTO'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Fecha fin exhorto</label>
                            <input type="date" class="form-control" name="FIN_EXHORTO" value="<?= $proceso_dos['FIN_EXHORTO'] ?? ''; ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label mt-4">Estado del Juzgado</label>
                            <select id="select-estado-proceso2_<?= $id_p_two ?>" class="form-select">
                                <option value="">Selecciona</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label mt-4">Municipio del Juzgado</label>
                            <select id="select-municipio-proceso2_<?= $id_p_two ?>" class="form-select" disabled>
                                <option value="">Selecciona estado primero</option>
                            </select>
                            <input type="hidden" name="LUGAR" id="lugar_hidden_proceso2_<?= $id_p_two ?>" value="<?= htmlspecialchars($proceso_dos['LUGAR'] ?? ''); ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label mt-4">Juzgado</label>
                            <select id="select-juzgado-proceso2_<?= $id_p_two ?>" class="form-select" disabled>
                                <option value="">Selecciona municipio</option>
                            </select>
                            <input type="hidden" name="JUZGADO" id="juzgado_hidden_proceso2_<?= $id_p_two ?>" value="<?= htmlspecialchars($nombre_juzgado_pre_p2); ?>">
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

        document.addEventListener("DOMContentLoaded", function() {
            const id_p_two = "<?= $id_p_two ?>";
            const estadoSelect = document.getElementById("select-estado-proceso2_" + id_p_two);
            const municipioSelect = document.getElementById("select-municipio-proceso2_" + id_p_two);
            const juzgadoSelect = document.getElementById("select-juzgado-proceso2_" + id_p_two);
            const nombreJuzgadoHidden = document.getElementById("juzgado_hidden_proceso2_" + id_p_two);
            const lugarHidden = document.getElementById("lugar_hidden_proceso2_" + id_p_two);

            if (!estadoSelect) return;

            const estadoDB = "<?= $estado_pre_p2 ?>";
            const municipioDB = "<?= $municipio_pre_p2 ?>";
            const juzgadoID_DB = "<?= $id_juzgado_pre_p2 ?>";

            fetch("../../app/clients/get_estados.php")
                .then(res => res.json())
                .then(estados => {
                    estadoSelect.innerHTML = '<option value="">Selecciona</option>';
                    estados.forEach(est => {
                        const isSelected = (est === estadoDB) ? 'selected' : '';
                        estadoSelect.innerHTML += `<option value="${est}" ${isSelected}>${est}</option>`;
                    });
                    if (estadoDB) cargarMunicipios(estadoDB, municipioDB, juzgadoID_DB);
                });

            function cargarMunicipios(estado, munActual, juzIDActual) {
                municipioSelect.disabled = true;
                juzgadoSelect.disabled = true;
                municipioSelect.innerHTML = '<option value="">Cargando...</option>';

                fetch(`../../app/clients/get_municipios.php?estado=${encodeURIComponent(estado)}`)
                    .then(res => res.json())
                    .then(municipios => {
                        municipioSelect.disabled = false;
                        municipioSelect.innerHTML = '<option value="">Selecciona</option>';
                        municipios.forEach(m => {
                            const isSelected = (m === munActual) ? 'selected' : '';
                            municipioSelect.innerHTML += `<option value="${m}" ${isSelected}>${m}</option>`;
                        });
                        if (munActual) cargarJuzgados(estado, munActual, juzIDActual);
                    });
            }

            function cargarJuzgados(estado, municipio, juzIDActual) {
                juzgadoSelect.disabled = true;
                juzgadoSelect.innerHTML = '<option value="">Cargando...</option>';

                fetch(`../../app/clients/get_juzgados.php?estado=${encodeURIComponent(estado)}&municipio=${encodeURIComponent(municipio)}`)
                    .then(res => res.json())
                    .then(juzgados => {
                        juzgadoSelect.disabled = false;
                        juzgadoSelect.innerHTML = '<option value="">Selecciona</option>';
                        juzgados.forEach(j => {
                            let idVal = (typeof j === 'object') ? j.id : j;
                            let nombreVal = (typeof j === 'object') ? j.nombre : j;
                            const isSelected = (String(idVal) === String(juzIDActual)) ? 'selected' : '';
                            juzgadoSelect.innerHTML += `<option value="${idVal}" ${isSelected}>${nombreVal}</option>`;
                        });
                    });
            }

            estadoSelect.addEventListener("change", function() {
                cargarMunicipios(this.value, null, null);
                juzgadoSelect.innerHTML = '<option value="">Selecciona municipio primero</option>';
                juzgadoSelect.disabled = true;
                nombreJuzgadoHidden.value = "";
                lugarHidden.value = "";
            });

            municipioSelect.addEventListener("change", function() {
                cargarJuzgados(estadoSelect.value, this.value, null);
                nombreJuzgadoHidden.value = "";
                lugarHidden.value = this.value;
            });

            juzgadoSelect.addEventListener("change", function() {
                if (juzgadoSelect.selectedIndex > 0) {
                    nombreJuzgadoHidden.value = juzgadoSelect.options[juzgadoSelect.selectedIndex].text;
                } else {
                    nombreJuzgadoHidden.value = "";
                }
            });
        });
    </script>
