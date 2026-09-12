<?php
if (isset($_POST['limpiar_datos_proceso_uno'])) {
    $idDemanda = intval($_POST['id_demanda_limpiar']);

    // Obtener el id_cuenta relacionado con la demanda
    $consultaCuenta = mysqli_query($conexion, "SELECT id_cuenta FROM DEMANDAS_P WHERE ID_DEMANDA = $idDemanda");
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
        $queryUpdate = mysqli_query($conexion, "UPDATE DEMANDAS_P SET FLAG_ONE = 'Limpio' WHERE ID_DEMANDA = $idDemanda");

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



<div class="modal fade modal-xl" id="actualizarProcesoUno<?php echo $demandamOne['ID_DEMANDA'] ?? '';  ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">
                    Actualizar Proceso 1 - <span class="text-primary"><?= htmlspecialchars($datos['nombre_cu'] ?? '') ?></span> <small class="text-muted">(Exp: <?= htmlspecialchars($expediente ?? '') ?>)</small>
                </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <?php
                $id_p_one = $demandamOne['ID_DEMANDA'];
                ?>
                <!-- formulario para guardar cambios -->
                <form action="../../app/clients/act_demanda_one.php?id=<?= $demandamOne['ID_DEMANDA'] ?? ''; ?>" method="post">
                    <?php
                    $query = mysqli_query($conexion, "SELECT * FROM VISTA_DEMANDAS_P WHERE ID_DEMANDA='$id_p_one' AND FLAG_ONE = 'En proceso' ORDER BY FECHA_INP_USUARIO DESC ");
                    $proceso_uno = mysqli_fetch_assoc($query);
                    
                    // -- LÓGICA DE JUZGADOS --
                    $estado_pre_p1 = "";
                    $municipio_pre_p1 = "";
                    $id_juzgado_pre_p1 = "";
                    $nombre_juzgado_pre_p1 = $proceso_uno['JUZGADO_DE_INGRESO'] ?? '';

                    if (!empty($nombre_juzgado_pre_p1)) {
                        $nombre_busqueda = mysqli_real_escape_string($conexion, $nombre_juzgado_pre_p1);
                        $sql_cat = "SELECT * FROM CATALOGO_JUZGADOS WHERE juzgado_asignado = '$nombre_busqueda' OR juzgado_principal = '$nombre_busqueda' LIMIT 1";
                        $query_cat = mysqli_query($conexion, $sql_cat);
                        
                        if ($query_cat && $fila_cat = mysqli_fetch_assoc($query_cat)) {
                            $estado_pre_p1 = $fila_cat['estado_juzgado'];
                            $municipio_pre_p1 = $fila_cat['municipio_juzgado'];
                            $id_juzgado_pre_p1 = $fila_cat['id_juzgado'];
                            $nombre_juzgado_pre_p1 = $fila_cat['juzgado_asignado'];
                        }
                    }
                    ?>



                    <div class="row">

                        <div class="col mb-3">
                            <label class="form-label mt-4">Tipo Procedimiento</label>

                            <select name="TIPO_PROCEDIMIENTO" id="procesoja" class="form-select" required>
                                <option value="">Selecciona</option>
                                <option value="Ordinario" <?php echo (($proceso_uno['TIPO_PROCEDIMIENTO'] ?? '') == 'Ordinario') ? 'selected' : ''; ?>>Ordinario</option>
                                <option value="Federal" <?php echo (($proceso_uno['TIPO_PROCEDIMIENTO'] ?? '') == 'Federal') ? 'selected' : ''; ?>>Federal</option>
                                <option value="J.A" <?php echo (($proceso_uno['TIPO_PROCEDIMIENTO'] ?? '') == 'J.A') ? 'selected' : ''; ?>>J.A</option>
                            </select>
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Fecha de audiencia</label>
                            <input type="date" class="form-control" name="FECHA_AUDICENCIA" value="<?= $proceso_uno['FECHA_AUDICENCIA'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Hora</label>
                            <input type="time" name="HORA_JA" class="form-control" value="<?= $proceso_uno['HORA_JA'] ?? ''; ?>">
                        </div>

                    </div>

                    <div class="row">

                        <div class="col mb-3">
                            <label class="form-label mt-4">Lic. a cargo</label>
                            <input type="text" name="LIC_A_CARGO" class="form-control" value="<?= $proceso_uno['LIC_A_CARGO'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Proceso</label>
                            <select name="PROCESO" id="PROCESO" class="form-select" required>
                                <option value="">Selecciona</option>
                                <option value="M. Preparatorios" <?php echo (($proceso_uno['PROCESO'] ?? '') == 'M. Preparatorios') ? 'selected' : ''; ?>>M. Preparatorios</option>
                                <option value="E. Mercantil" <?php echo (($proceso_uno['PROCESO'] ?? '') == 'E. Mercantil') ? 'selected' : ''; ?>>E. Mercantil</option>
                                <option value="J.A" <?php echo (($proceso_uno['PROCESO'] ?? '') == 'J.A') ? 'selected' : ''; ?>>J.A</option>
                            </select>
                        </div>


                        <div class="col mb-3">
                            <label class="form-label mt-4">Abogado a cargo</label>
                            <input type="text" class="form-control" name="ABOGADO_ASIGNADO" placeholder="Ingrese el nombre del abogado asignado" required value="<?= $proceso_uno['ABOGADO_ASIGNADO'] ?? ''; ?>">
                        </div>

                    </div>

                    <div class="row">

                        <div class="col mb-3">
                            <label class="form-label mt-4">Fecha de ingreso</label>
                            <input type="date" class="form-control" name="FECHA_DE_INGRESO" required value="<?= $proceso_uno['FECHA_DE_INGRESO'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Direccion del escrito inicial</label>
                            <input type="text" class="form-control" name="DIRECCION_ESCRITO" placeholder="Ingrese la direccion del escrito inicial" required value="<?= $proceso_uno['DIRECCION_ESCRITO'] ?? ''; ?>">
                        </div>

                        <!-- nuevos -->

                        <div class="col mb-3">
                            <label class="form-label mt-4">Fecha firma del pagare</label>
                            <input type="date" class="form-control" name="FECHA_FIRMA_PAGARE" required value="<?= $proceso_uno['FECHA_FIRMA_PAGARE'] ?? ''; ?>">
                        </div>

                    </div>

                    <div class="row">

                        <div class="col mb-3">
                            <label class="form-label mt-4">Interes moratorio %</label>
                            <input type="number" class="form-control" name="INTERES_MORATORIO" placeholder="Ingrese el porcentaje" required step="any" value="<?= $proceso_uno['INTERES_MORATORIO'] ?? ''; ?>">

                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Interes ordinario %</label>
                            <input type="number" class="form-control" name="INTERES_ORDINARIO" placeholder="Ingrese el porcentaje" required step="any" value="<?= $proceso_uno['INTERES_ORDINARIO'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Fecha endoso pagare</label>
                            <input type="date" class="form-control" name="FECHA_ENDOSO_PAG" required value="<?= $proceso_uno['FECHA_ENDOSO_PAG'] ?? ''; ?>">
                        </div>

                    </div>

                    <div class="row">

                        <div class="col mb-3">
                            <label class="form-label mt-4">Tipo endoso</label>
                            <select name="TIPO_ENDOSO" id="" class="form-select" required>
                                <option value="">Selecciona</option>
                                <option value="Propiedad" <?php echo (($proceso_uno['TIPO_ENDOSO'] ?? '') == 'Propiedad') ? 'selected' : ''; ?>>Propiedad</option>
                                <option value="Procuracion" <?php echo (($proceso_uno['TIPO_ENDOSO'] ?? '') == 'Procuracion') ? 'selected' : ''; ?>>Procuración</option>
                            </select>
                        </div>


                        <div class="col mb-3">
                            <label class="form-label mt-4">Fecha del endoso en propiedad o procuración</label>
                            <input type="date" class="form-control" name="FECHA_ENDOSO_PROP" required value="<?= $proceso_uno['FECHA_ENDOSO_PROP'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Beneficiario del endoso</label>
                            <input type="text" class="form-control" name="BENEFICIARIO_ENDOSO" placeholder="Ingrese el beneficiario del endoso" required value="<?= $proceso_uno['BENEFICIARIO_ENDOSO'] ?? ''; ?>">
                        </div>

                    </div>

                    <!-- Datos bloquedos al tener J.A -->

                    <div class="row">

                        <div class="col mb-3">
                            <label class="form-label mt-4">Suerte principal del escrito inicial</label>
                            <input type="number" class="form-control" name="VALOR_PAGARE" placeholder="Ingrese el monto" step="any" value="<?= $proceso_uno['VALOR_PAGARE'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Fecha vencimiento del pagare</label>
                            <input type="date" class="form-control" name="FECHA_VENC_PAGARE" value="<?= $proceso_uno['FECHA_VENC_PAGARE'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">Autorizados para acudir a diligencias</label>
                            <input type="text" class="form-control" name="P_AUT" placeholder="Ingrese las personas autorizadas" required value="<?= $proceso_uno['P_AUT'] ?? ''; ?>">
                        </div>

                    </div>

                    <div class="row">

                        <div class="col mb-3">
                            <label class="form-label mt-4">Actor</label>
                            <input type="text" class="form-control" name="ACTOR_DEM" placeholder="Ingrese el nombre del actor" required value="<?= $proceso_uno['ACTOR_DEM'] ?? ''; ?>">
                        </div>

                        <div class="col mb-3">
                            <label class="form-label mt-4">No. Expediente</label>
                            <input type="text" class="form-control" name="EXPEDIENTE" placeholder="Ingrese el expediente" required value="<?= $proceso_uno['EXPEDIENTE'] ?? ''; ?>">
                        </div>


                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label mt-4">Estado de ingreso</label>
                            <select id="select-estado-proceso1_<?= $id_p_one ?>" class="form-select">
                                <option value="">Selecciona</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label mt-4">Municipio de ingreso</label>
                            <select id="select-municipio-proceso1_<?= $id_p_one ?>" class="form-select" disabled>
                                <option value="">Selecciona estado primero</option>
                            </select>
                            <input type="hidden" name="LUGAR_DE_INGRESO" id="lugar_ingreso_hidden_proceso1_<?= $id_p_one ?>" value="<?= htmlspecialchars($proceso_uno['LUGAR_DE_INGRESO'] ?? ''); ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label mt-4">Juzgado de ingreso</label>
                            <select id="select-juzgado-proceso1_<?= $id_p_one ?>" class="form-select" disabled required>
                                <option value="">Selecciona municipio</option>
                            </select>
                            <input type="hidden" name="JUZGADO_DE_INGRESO" id="juzgado_ingreso_hidden_proceso1_<?= $id_p_one ?>" value="<?= htmlspecialchars($nombre_juzgado_pre_p1); ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col mb-3">
                            <label class="form-label mt-4">Fecha de proxima revision</label>
                            <input type="date" class="form-control" name="FECHA_PROX_REVISION_P1" required value="<?= $proceso_uno['FECHA_PROX_REVISION_P1'] ?? ''; ?>">
                        </div>
                        <div class="col mb-3">
                            <label class="form-label mt-4">Comentarios</label>
                            <input type="text" class="form-control" name="COMENTARIOS_DEM1" placeholder="Ingrese su comentario" value="<?= $proceso_uno['COMENTARIOS_DEM1'] ?? ''; ?>">
                        </div>
                    </div>


            </div>
            <div class="modal-footer d-flex justify-content-end gap-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <input type="submit" class="btn btn-success" value="Guardar">
                <button type="button"
                    class="btn btn-danger"
                    onclick="cerrarModalYabrirOffcanvas('actualizarProcesoUno<?= $demandamOne['ID_DEMANDA'] ?? ''; ?>', 'elimDatProceso<?= $demandamOne['ID_DEMANDA'] ?? ''; ?>')">
                    Eliminar datos
                </button>
            </div>

        </div>
        </form> <!-- Cierre del formulario -->
    </div>
</div>

<!-- Offcanvas para eliminar datos -->
<div class="offcanvas offcanvas-bottom" tabindex="-1" id="elimDatProceso<?= $demandamOne['ID_DEMANDA'] ?? ''; ?>" aria-labelledby="elimDatProcesoLabel">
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
                <input type="hidden" name="id_demanda_limpiar" value="<?= $proceso_uno['ID_DEMANDA'] ?? ''; ?>">
                <div class="d-flex justify-content-center gap-3">
                    <button type="submit" name="limpiar_datos_proceso_uno" class="btn btn-danger px-4">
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
        const id_p_one = "<?= $id_p_one ?>";
        const estadoSelect = document.getElementById("select-estado-proceso1_" + id_p_one);
        const municipioSelect = document.getElementById("select-municipio-proceso1_" + id_p_one);
        const juzgadoSelect = document.getElementById("select-juzgado-proceso1_" + id_p_one);
        const nombreJuzgadoHidden = document.getElementById("juzgado_ingreso_hidden_proceso1_" + id_p_one);
        const lugarIngresoHidden = document.getElementById("lugar_ingreso_hidden_proceso1_" + id_p_one);

        if (!estadoSelect) return;

        const estadoDB = "<?= $estado_pre_p1 ?>";
        const municipioDB = "<?= $municipio_pre_p1 ?>";
        const juzgadoID_DB = "<?= $id_juzgado_pre_p1 ?>";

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
            lugarIngresoHidden.value = "";
        });

        municipioSelect.addEventListener("change", function() {
            cargarJuzgados(estadoSelect.value, this.value, null);
            nombreJuzgadoHidden.value = "";
            lugarIngresoHidden.value = this.value;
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
