<?php
require_once("../../config/conexion.php");
?>

<div class="modal fade" id="tareas_registradas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header custom-blue">
                <h5 class="modal-title text-white">
                    <i class="bi bi-list-check me-2"></i>Tareas Registradas - <span class="text-light"><?= htmlspecialchars($datos['nombre_cu'] ?? '') ?></span> <small class="text-light">(Exp: <?= htmlspecialchars($expediente ?? '') ?>)</small>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body bg-light">
                <input type="hidden" id="expediente_actual_modal">

                <div class="card mb-3 shadow-sm border-0">
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-3"><input type="text" class="form-control form-control-sm filtro" data-campo="descripcion_tarea" placeholder="Descripción"></div>
                            <div class="col-md-2">
                                <select class="form-select form-select-sm filtro" data-campo="estatus_tarea">
                                    <option value="">Estatus...</option>
                                    <option value="Pendiente">Pendiente</option>
                                    <option value="HECHA">Hecha</option>
                                    <option value="Atrasada">Atrasada</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select class="form-select form-select-sm filtro" data-campo="tipo_tarea">
                                    <option value="">Tipo Tarea...</option>
                                    <option value="Presencial">Presencial</option>
                                    <option value="Remota/En línea">Remota/En línea</option>
                                    <option value="Confirmar Direc">Confirmar Dirección</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select class="form-select form-select-sm filtro" id="filtroSubtipoModal" data-campo="subtipo_tarea">
                                    <option value="">Sub-tipo...</option>
                                </select>
                            </div>
                            <div class="col-md-2"><input type="date" class="form-control form-control-sm filtro" data-campo="fecha_tarea"></div>
                            <div class="col-md-2">
                                <select class="form-select form-select-sm filtro" data-campo="prioridad_tarea">
                                    <option value="">Prioridad...</option>
                                    <option value="alta">Alta</option>
                                    <option value="media">Media</option>
                                    <option value="normal">Normal</option>
                                    <option value="baja">Baja</option>
                                </select>
                            </div>
                            <div class="col-md-3"><input type="text" class="form-control form-control-sm filtro" data-campo="usuario_asignado_a_tarea" placeholder="Asignado a (Usuario)"></div>

                            <div class="col-md-2"><input type="text" class="form-control form-control-sm filtro" data-campo="expediente_juzgado" placeholder="Exp. Juzgado"></div>
                            <div class="col-md-2"><input type="text" class="form-control form-control-sm filtro" data-campo="numero_exhorto" placeholder="No. Exhorto"></div>
                            <div class="col-12 mt-2">
                                <h6 class="text-primary fw-bold border-bottom pb-1" style="font-size: 0.9rem;">Catálogo de Juzgados</h6>
                            </div>

                            <div class="col-md-2">
                                <select id="ajaxEstadoJz" class="form-select form-select-sm filtro" data-campo="estado_juzgado">
                                    <option value="">Estado...</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select id="ajaxMunicipioJz" class="form-select form-select-sm filtro" data-campo="municipio_juzgado" disabled>
                                    <option value="">Municipio...</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select id="ajaxNombreJz" class="form-select form-select-sm filtro" data-campo="juzgado_tarea" disabled>
                                    <option value="">Juzgado...</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select id="ajaxNumJz" class="form-select form-select-sm filtro" data-campo="num_juzgado" disabled>
                                    <option value="">No. Juzgado...</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select id="ajaxPisoJz" class="form-select form-select-sm filtro" data-campo="num_piso" disabled>
                                    <option value="">Piso...</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-3 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <label class="small fw-bold text-muted mb-0">Mostrar:</label>
                                <select id="filtroLimite" class="form-select form-select-sm shadow-sm" style="width: 80px;">
                                    <option value="5">5</option>
                                    <option value="10" selected>10</option>
                                    <option value="20">20</option>
                                    <option value="50">50</option>
                                </select>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-secondary fw-bold shadow-sm" id="btn-limpiar-filtros"><i class="bi bi-eraser"></i> Limpiar</button>
                                <button class="btn btn-sm btn-primary fw-bold shadow-sm" id="btn-aplicar-filtros"><i class="bi bi-funnel"></i> Filtrar</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="contenedor-tareas">
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Cerrar Gestor</button>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="modalCompletarDireccion" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-check-circle"></i> Validar y Completar Tarea de Dirección - <span class="text-light"><?= htmlspecialchars($datos['nombre_cu'] ?? '') ?></span> <small class="text-light">(Exp: <?= htmlspecialchars($expediente ?? '') ?>)</small></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="../../app/clients/calificar_tarea_direccion.php">
                <div class="modal-body bg-light p-4">
                    <input type="hidden" name="id_tarea" id="modalDir_id_tarea">
                    <input type="hidden" name="accion" value="completada_con_direccion">

                    <div class="row g-2 mb-3">
                        <div class="col-md-6"><label class="form-label small fw-bold">Calle</label><input type="text" class="form-control form-control-sm" name="calle" id="modalDir_calle" required></div>
                        <div class="col-md-3"><label class="form-label small fw-bold">No. Ext.</label><input type="text" class="form-control form-control-sm" name="no_exterior" id="modalDir_noext" required></div>
                        <div class="col-md-3"><label class="form-label small fw-bold">No. Int.</label><input type="text" class="form-control form-control-sm" name="no_interior" id="modalDir_noint"></div>

                        <div class="col-md-4 mt-2"><label class="form-label small fw-bold">Colonia</label><input type="text" class="form-control form-control-sm" name="colonia" id="modalDir_colonia" required></div>
                        <div class="col-md-2 mt-2"><label class="form-label small fw-bold">C.P.</label><input type="text" class="form-control form-control-sm" name="cp" id="modalDir_cp" maxlength="5" required></div>
                        <div class="col-md-3 mt-2"><label class="form-label small fw-bold">Municipio</label><input type="text" class="form-control form-control-sm" name="municipio_alcaldia" id="modalDir_municipio" required></div>
                        <div class="col-md-3 mt-2"><label class="form-label small fw-bold">Estado</label><input type="text" class="form-control form-control-sm" name="estado" id="modalDir_estado" required></div>

                        <div class="col-md-4 mt-2"><label class="form-label small fw-bold">Entre calles</label><input type="text" class="form-control form-control-sm" name="entre_calles" id="modalDir_entre"></div>
                        <div class="col-md-4 mt-2"><label class="form-label small fw-bold">Coordenadas Reales</label><input type="text" class="form-control form-control-sm" name="coordenadas" id="modalDir_coordenadas"></div>
                        <div class="col-md-4 mt-2">
                            <label class="form-label small fw-bold">Tipo de dirección</label>
                            <select name="tipo_dir" id="modalDir_tipodir" class="form-select form-select-sm" required>
                                <option value="">Selecciona</option>
                                <option value="Domicilio particular">Domicilio particular</option>
                                <option value="Trabajo">Trabajo / Empleo</option>
                                <option value="Comercio propio">Comercio propio / PYME</option>
                                <option value="Aval">Aval / Referencia</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                        <div class="col-12 mt-2"><label class="form-label small fw-bold">Referencias Extras</label><input type="text" class="form-control form-control-sm" name="referencias" id="modalDir_referencias"></div>
                    </div>
                    <div class="mb-2 border-top pt-3">
                        <label class="form-label text-success fw-bold">Comentarios de Conclusión (Obligatorio)</label>
                        <textarea name="comentarios_completada" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success fw-bold"><i class="bi bi-save"></i> Guardar y Completar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .custom-blue {
        background-color: #1f3b73 !important;
        color: #fff;
    }

    .pagination .page-link {
        color: #1f3b73;
    }

    .pagination .page-item.active .page-link {
        background-color: #1f3b73;
        border-color: #1f3b73;
        color: #fff;
    }

    .modal-backdrop.show:nth-of-type(even) {
        z-index: 1055 !important;
    }
</style>

<script>
    // 1. CARGA INICIAL DEL MODAL Y AJAX
    document.getElementById('tareas_registradas').addEventListener('show.bs.modal', function(event) {
        let button = event.relatedTarget;
        let expediente = button.getAttribute('data-expediente');

        document.getElementById('expediente_actual_modal').value = expediente;
        document.getElementById('expediente_modal_titulo').textContent = expediente;

        cargarTareas(1);
    });

    function cargarTareas(pagina = 1) {
        let expediente = document.getElementById('expediente_actual_modal').value;
        let filtros = {};

        document.querySelectorAll("#tareas_registradas .filtro").forEach(input => {
            if (input.value.trim() !== "") {
                if (input.tagName === 'SELECT' && input.options[input.selectedIndex].text !== 'Todos' && input.id !== 'ajaxEstadoJz' && input.id !== 'ajaxMunicipioJz' && !input.id.includes('ajax')) {
                    filtros[input.getAttribute("data-campo")] = input.value.trim();
                } else if (input.tagName === 'SELECT' && input.id.includes('ajax')) {
                    filtros[input.getAttribute("data-campo")] = input.options[input.selectedIndex].text;
                    if (filtros[input.getAttribute("data-campo")] === "Estado..." || filtros[input.getAttribute("data-campo")] === "Municipio..." || filtros[input.getAttribute("data-campo")] === "Juzgado..." || filtros[input.getAttribute("data-campo")] === "No. Juzgado..." || filtros[input.getAttribute("data-campo")] === "Piso...") delete filtros[input.getAttribute("data-campo")];
                } else {
                    filtros[input.getAttribute("data-campo")] = input.value.trim();
                }
            }
        });

        let limite = document.getElementById('filtroLimite').value;
        let params = new URLSearchParams({
            expediente,
            pagina,
            limite,
            ...filtros
        });
        document.getElementById("filtroLimite").addEventListener("change", function() {
            cargarTareas(1);
        });

        document.getElementById("contenedor-tareas").innerHTML = "<div class='text-center py-5'><div class='spinner-border text-primary' role='status'></div><p class='mt-2'>Cargando tareas...</p></div>";

        fetch("tareas_ajax.php?" + params.toString())
            .then(res => res.text())
            .then(html => {
                document.getElementById("contenedor-tareas").innerHTML = html;
                document.querySelectorAll(".paginador-link").forEach(link => {
                    link.addEventListener("click", function(e) {
                        e.preventDefault();
                        cargarTareas(this.getAttribute("data-pagina"));
                    });
                });
            });
    }

    // BOTONES DE FILTRO
    document.getElementById("btn-aplicar-filtros").addEventListener("click", function() {
        cargarTareas(1);
    });
    document.getElementById("btn-limpiar-filtros").addEventListener("click", function() {
        document.querySelectorAll("#tareas_registradas .filtro").forEach(f => f.value = "");
        resetAjaxSelect(document.getElementById("ajaxMunicipioJz"), "Municipio...");
        resetAjaxSelect(document.getElementById("ajaxNombreJz"), "Juzgado...");
        resetAjaxSelect(document.getElementById("ajaxNumJz"), "No. Juzgado...");
        resetAjaxSelect(document.getElementById("ajaxPisoJz"), "Piso...");
        cargarTareas(1);
    });

    // 2. LÓGICA DEL CATÁLOGO EN CASCADA PARA ESTE MODAL
    const ajaxEstado = document.getElementById("ajaxEstadoJz");
    const ajaxMun = document.getElementById("ajaxMunicipioJz");
    const ajaxJuz = document.getElementById("ajaxNombreJz");
    const ajaxNum = document.getElementById("ajaxNumJz");
    const ajaxPiso = document.getElementById("ajaxPisoJz");

    fetch("../../app/clients/get_estados.php").then(res => res.json()).then(est => {
        ajaxEstado.innerHTML = '<option value="">Estado...</option>';
        est.forEach(e => ajaxEstado.innerHTML += `<option value="${e}">${e}</option>`);
    });

    ajaxEstado.addEventListener("change", function() {
        resetAjaxSelect(ajaxMun, "Municipio...");
        resetAjaxSelect(ajaxJuz, "Juzgado...");
        resetAjaxSelect(ajaxNum, "No. Juzgado...");
        resetAjaxSelect(ajaxPiso, "Piso...");
        if (this.value) {
            ajaxMun.disabled = false;
            ajaxMun.innerHTML = '<option value="">Cargando...</option>';
            fetch(`../../app/clients/get_municipios.php?estado=${encodeURIComponent(this.value)}`).then(r => r.json()).then(muns => {
                ajaxMun.innerHTML = '<option value="">Municipio...</option>';
                muns.forEach(m => ajaxMun.innerHTML += `<option value="${m}">${m}</option>`);
            });
        }
    });

    ajaxMun.addEventListener("change", function() {
        resetAjaxSelect(ajaxJuz, "Juzgado...");
        resetAjaxSelect(ajaxNum, "No. Juzgado...");
        resetAjaxSelect(ajaxPiso, "Piso...");
        if (this.value) {
            ajaxJuz.disabled = false;
            ajaxJuz.innerHTML = '<option value="">Cargando...</option>';
            fetch(`../../app/clients/get_juzgados.php?estado=${encodeURIComponent(ajaxEstado.value)}&municipio=${encodeURIComponent(this.value)}`).then(r => r.json()).then(juzs => {
                ajaxJuz.innerHTML = '<option value="">Juzgado...</option>';
                juzs.forEach(j => ajaxJuz.innerHTML += `<option value="${j.id}">${j.nombre}</option>`);
            });
        }
    });

    ajaxJuz.addEventListener("change", function() {
        resetAjaxSelect(ajaxNum, "No. Juzgado...");
        resetAjaxSelect(ajaxPiso, "Piso...");
        if (this.value) {
            ajaxNum.disabled = false;
            ajaxPiso.disabled = false;
            fetch(`../../app/clients/get_numeros_juzgado.php?nombre=${encodeURIComponent(this.options[this.selectedIndex].text)}`).then(r => r.json()).then(nums => {
                ajaxNum.innerHTML = '<option value="">No. Juzgado...</option>';
                nums.forEach(n => ajaxNum.innerHTML += `<option value="${n}">${n}</option>`);
            });
            fetch(`../../app/clients/get_pisos_juzgado.php?nombre=${encodeURIComponent(this.options[this.selectedIndex].text)}`).then(r => r.json()).then(pisos => {
                ajaxPiso.innerHTML = '<option value="">Piso...</option>';
                pisos.forEach(p => ajaxPiso.innerHTML += `<option value="${p}">${p}</option>`);
            });
        }
    });

    // Cargar subtipos al cambiar tipo_tarea
    document.querySelector('#tareas_registradas .filtro[data-campo="tipo_tarea"]').addEventListener('change', function() {
        var tipo = this.value;
        var sel = document.getElementById('filtroSubtipoModal');
        sel.innerHTML = '<option value="">Sub-tipo...</option>';
        if (tipo) {
            fetch('../../app/clients/get_subtipos_tarea.php?tipo=' + encodeURIComponent(tipo))
                .then(r => r.json())
                .then(data => {
                    let items = Array.isArray(data) ? data : (data[tipo] || []);
                    items.forEach(function(st) {
                        const val = (typeof st === 'object' && st !== null) ? (st.nombre_subtipo || st.nombre) : st;
                        if (val) {
                            sel.innerHTML += '<option value="' + val + '">' + val + '</option>';
                        }
                    });
                })
                .catch(err => console.error('Error cargando subtipos en modal:', err));
        }
    });

    function resetAjaxSelect(obj, txt) {
        if (obj) {
            obj.disabled = true;
            obj.innerHTML = `<option value="">${txt}</option>`;
        }
    }

    // 3. DELEGACIÓN PARA ABRIR MODAL DE DIRECCIONES
    document.addEventListener('click', function(e) {
        const btnModalDir = e.target.closest('.btn-abrir-modal-dir');
        if (btnModalDir) {
            e.preventDefault();
            document.getElementById('modalDir_id_tarea').value = btnModalDir.getAttribute('data-id');
            document.getElementById('modalDir_calle').value = btnModalDir.getAttribute('data-calle');
            document.getElementById('modalDir_noext').value = btnModalDir.getAttribute('data-noext');
            document.getElementById('modalDir_noint').value = btnModalDir.getAttribute('data-noint');
            document.getElementById('modalDir_colonia').value = btnModalDir.getAttribute('data-colonia');
            document.getElementById('modalDir_cp').value = btnModalDir.getAttribute('data-cp');
            document.getElementById('modalDir_municipio').value = btnModalDir.getAttribute('data-municipio');
            document.getElementById('modalDir_estado').value = btnModalDir.getAttribute('data-estado');
            document.getElementById('modalDir_entre').value = btnModalDir.getAttribute('data-entre');
            document.getElementById('modalDir_coordenadas').value = btnModalDir.getAttribute('data-coordenadas');
            document.getElementById('modalDir_tipodir').value = btnModalDir.getAttribute('data-tipodir');
            document.getElementById('modalDir_referencias').value = btnModalDir.getAttribute('data-referencias');

            let dropdownMenu = btnModalDir.closest('.dropdown-menu');
            if (dropdownMenu) dropdownMenu.classList.remove('show');

            new bootstrap.Modal(document.getElementById('modalCompletarDireccion')).show();
        }
    });
</script>