<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once("../../config/conexion.php");

// --- 1. DETECCIÓN DE ID ---
$id_cuenta_consulta = 0;
if (isset($id) && !empty($id)) {
    $id_cuenta_consulta = mysqli_real_escape_string($conexion, $id);
} elseif (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_cuenta_consulta = mysqli_real_escape_string($conexion, $_GET['id']);
}

// --- 2. VARIABLES DE PRE-LLENADO ---
$pre_expediente = "";
$pre_usuario = "";
$pre_estado = "";
$pre_municipio = "";
$pre_id_juzgado = "";
$pre_nombre_juzgado = "";
$asignar_usuario_default = "";

// --- 3. CONSULTA PODEROSA ---
if ($id_cuenta_consulta != 0) {
    $sql_last = "SELECT 
                    T.expediente_juzgado, 
                    T.usuario_asignado_a_tarea, 
                    T.id_juzgado_fk,
                    C.estado_juzgado, 
                    C.municipio_juzgado,
                    C.juzgado_principal 
                 FROM TAREAS T
                 LEFT JOIN CATALOGO_JUZGADOS C ON T.id_juzgado_fk = C.id_juzgado
                 WHERE T.id_cuenta = '$id_cuenta_consulta' 
                 ORDER BY T.id_tarea DESC 
                 LIMIT 1";

    $res_last = mysqli_query($conexion, $sql_last);

    if ($res_last && mysqli_num_rows($res_last) > 0) {
        $last_task = mysqli_fetch_assoc($res_last);

        $pre_expediente = $last_task['expediente_juzgado'] ?? '';
        $pre_usuario = $last_task['usuario_asignado_a_tarea'] ?? '';

        if (!empty($pre_usuario)) {
            $asignar_usuario_default = "Sí";
        }

        $pre_id_juzgado = $last_task['id_juzgado_fk'] ?? '';
        $pre_estado = $last_task['estado_juzgado'] ?? '';
        $pre_municipio = $last_task['municipio_juzgado'] ?? '';
        $pre_nombre_juzgado = $last_task['juzgado_principal'] ?? '';
    }
}

// Obtener usuarios
$usuarios = [];
$sql = "SELECT usuario, CONCAT(nom_u, ' ', apellidop_u, ' ', apellidom_u) AS nombre_completo 
        FROM USUARIOS 
        WHERE activo_u
        ORDER BY nombre_completo ASC";
$resultado = mysqli_query($conexion, $sql);

if ($resultado && mysqli_num_rows($resultado) > 0) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $usuarios[] = [
            'usuario' => $fila['usuario'],
            'nombre' => $fila['nombre_completo']
        ];
    }
}
?>

<div class="offcanvas offcanvas-start" tabindex="-1" id="demandathree" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasExampleLabel">Proceso demanda</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <form action="../../app/clients/dem_three.php?id=<?php echo $id_cuenta_consulta; ?>" method="POST">
            <div class="col mb-3">
                <label class="form-label mt-4">Se notifica</label>
                <select name="NOTIFICADO" id="condi" class="form-select" required>
                    <option value="">Selecciona</option>
                    <option value="Sí">Sí</option>
                    <option value="No">No</option>
                    <option value="Negociación">Negociación</option>
                </select>
            </div>

            <div id="resp" style="display:none;">
                <div class="col-md-6 mb-3">
                    <button type="button" class="btn btn-warning w-100" data-bs-toggle="offcanvas" data-bs-target="#demandatwo" aria-controls="demandatwo">Proceso 2</button>
                </div>
                <div class="col mb-3">
                    <label class="form-label mt-4">Causa</label>
                    <input type="text" name="CAUSA" class="form-control">
                </div>
            </div>

            <div id="respSi" style="display:none;">
                <div class="col mb-3">
                    <label class="form-label mt-4">Se deja carta para contacto con CAHM</label>
                    <select name="CARTA_CONTACTO" id="dec" class="form-select">
                        <option value="">Selecciona</option>
                        <option value="Sí">Sí</option>
                        <option value="No">No</option>
                    </select>
                </div>
                <div class="col mb-3">
                    <label class="form-label mt-4">Se llega a acuerdo con actuario para notificar</label>
                    <select name="ACUERDO_ACTUARIO" id="decn" class="form-select">
                        <option value="">Selecciona</option>
                        <option value="Sí">Sí</option>
                        <option value="No">No</option>
                    </select>
                </div>
            </div>

            <div id="respNeg" style="display:none;">
                <div class="col mb-3">
                    <label class="form-label mt-4">Tipo convenio</label>
                    <input type="text" name="TIPO_CONVENIO_P3" class="form-control">
                </div>
            </div>

            <hr>
            <h5 class="mt-3">Registro de Tarea</h5>

            <div class="row">
                <div class="col mb-3">
                    <label class="form-label mt-4">Comentarios</label>
                    <input type="text" name="COMENTARIOS_DEM3" class="form-control">
                </div>

                <div class="col mb-3">
                    <label class="form-label mt-4">Expediente</label>
                    <input type="text" class="form-control" name="expediente_juzgado"
                        value="<?= htmlspecialchars($pre_expediente) ?>"
                        minlength="1" maxlength="30" placeholder="Ingresa el expediente" autocomplete="off">
                </div>

                <div class="col mb-3">
                    <label class="form-label mt-4">Fecha de próxima revisión</label>
                    <input type="date" class="form-control" name="FECHA_PROX_REVISION_P3" required>
                </div>
            </div>

            <div class="row">
                <div class="col mb-3">
                    <label class="form-label mt-4">Tipo tarea</label>
                    <select name="tipo_tarea" class="form-select" required>
                        <option value="">Selecciona</option>
                        <option value="Presencial">Presencial</option>
                        <option value="Remota/En línea">Remota/En línea</option>
                    </select>
                </div>
            <div class="col mb-3">
                <label class="form-label mt-4">Prioridad</label>
                <select name="prioridad_tarea" class="form-select" required>
                    <option value="Normal">Normal</option>
                    <option value="Baja">Baja</option>
                    <option value="Media">Media</option>
                    <option value="Alta">Alta</option>
                </select>
            </div>


                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label mt-4">Estado</label>
                        <select id="select-estado_three" class="form-select" required>
                            <option value="">Cargando...</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label mt-4">Municipio</label>
                        <select id="select-municipio_three" name="municipio_juzgado" class="form-select" required disabled>
                            <option value="">Selecciona un estado primero</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label mt-4">Juzgado</label>
                        <select name="juzgado_tarea" id="select-juzgado_three" class="form-select" disabled required>
                            <option value="">Selecciona un municipio primero</option>
                        </select>

                        <input type="hidden" name="id_juzgado_fk" id="id_juzgado_fk_hidden_three" value="<?= htmlspecialchars($pre_id_juzgado) ?>">
                    </div>
                </div>


                <div class="col mb-3">
                    <label class="form-label mt-4">¿Asignar usuario?</label>
                    <select name="asignar_usuario" id="procesoMost_three" class="form-select">
                        <option value="">Selecciona</option>
                        <option value="Sí" <?= ($asignar_usuario_default == 'Sí') ? 'selected' : '' ?>>Sí</option>
                        <option value="No">No</option>
                    </select>
                </div>

            </div>

            <div id="siEleccion_three" style="display: <?= ($asignar_usuario_default == 'Sí') ? 'block' : 'none' ?>;">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label mt-4">Usuario</label>
                        <select name="usuario_asignado_a_tarea" id="usuario_asignado_select_three" class="form-select">
                            <option value="">Selecciona</option>
                            <?php foreach ($usuarios as $u): ?>
                                <option value="<?= htmlspecialchars($u['usuario']) ?>"
                                    <?= ($u['usuario'] == $pre_usuario) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($u['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>


            <div>
                <br><br><br><br>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <input type="submit" value="Guardar" class="btn btn-success w-100">
                    </div>
                    <div class="col-md-6 mb-3">
                        <button type="button" class="btn btn-danger w-100" data-bs-toggle="offcanvas" href="#desistir" role="button" aria-controls="offcanvasExample">Desistir</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const notifi = document.getElementById('condi');
        const notiFields = document.getElementById('resp');
        const chiFields = document.getElementById('respSi');
        const negFields = document.getElementById('respNeg');

        if (notifi) {
            notifi.addEventListener('change', function() {
                notiFields.style.display = 'none';
                chiFields.style.display = 'none';
                negFields.style.display = 'none';

                if (notifi.value === 'No') {
                    notiFields.style.display = 'block';
                } else if (notifi.value === 'Sí') {
                    chiFields.style.display = 'block';
                } else if (notifi.value === 'Negociación') {
                    negFields.style.display = 'block';
                }
            });
        }
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const selectProceso_three = document.getElementById('procesoMost_three');
        const divSiEleccion_three = document.getElementById('siEleccion_three');
        const selectUsuario_three = document.getElementById('usuario_asignado_select_three');

        function toggleUsuario() {
            if (selectProceso_three.value === 'Sí') {
                divSiEleccion_three.style.display = 'block';
                if (selectUsuario_three) selectUsuario_three.disabled = false;
            } else {
                divSiEleccion_three.style.display = 'none';
                if (selectUsuario_three) selectUsuario_three.disabled = true;
            }
        }

        if (selectProceso_three) {
            selectProceso_three.addEventListener('change', toggleUsuario);
            toggleUsuario();
        }
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const estadoSelect_three = document.getElementById("select-estado_three");
        const municipioSelect_three = document.getElementById("select-municipio_three");
        const juzgadoSelect_three = document.getElementById("select-juzgado_three");
        // Input Oculto
        const idJuzgadoHidden_three = document.getElementById("id_juzgado_fk_hidden_three");

        // Valores desde PHP
        const preEstado = "<?= $pre_estado ?>";
        const preMunicipio = "<?= $pre_municipio ?>";
        const preIdJuzgado = "<?= $pre_id_juzgado ?>";

        // Cargar Estados
        fetch("../../app/clients/get_estados.php")
            .then(res => res.json())
            .then(estados => {
                estadoSelect_three.innerHTML = '<option value="">Selecciona</option>';
                estados.forEach(estado => {
                    const isSelected = (preEstado && estado === preEstado) ? 'selected' : '';
                    estadoSelect_three.innerHTML += `<option value="${estado}" ${isSelected}>${estado}</option>`;
                });

                if (preEstado && preEstado !== "") {
                    cargarMunicipios(preEstado);
                }
            })
            .catch(err => console.error("Error cargando estados:", err));

        estadoSelect_three.addEventListener("change", function() {
            cargarMunicipios(this.value);
        });

        function cargarMunicipios(estado) {
            municipioSelect_three.disabled = true;
            juzgadoSelect_three.disabled = true;
            municipioSelect_three.innerHTML = '<option value="">Cargando...</option>';
            juzgadoSelect_three.innerHTML = '<option value="">Selecciona un municipio primero</option>';

            if (estado) {
                fetch(`../../app/clients/get_municipios.php?estado=${encodeURIComponent(estado)}`)
                    .then(res => res.json())
                    .then(municipios => {
                        municipioSelect_three.disabled = false;
                        municipioSelect_three.innerHTML = '<option value="">Selecciona</option>';

                        municipios.forEach(m => {
                            const isSelected = (preMunicipio && m === preMunicipio) ? 'selected' : '';
                            municipioSelect_three.innerHTML += `<option value="${m}" ${isSelected}>${m}</option>`;
                        });

                        if (preMunicipio && estadoSelect_three.value === preEstado) {
                            cargarJuzgados(estado, preMunicipio);
                        }
                    });
            }
        }

        municipioSelect_three.addEventListener("change", function() {
            const estado = estadoSelect_three.value;
            cargarJuzgados(estado, this.value);
        });

        function cargarJuzgados(estado, municipio) {
            juzgadoSelect_three.disabled = true;
            juzgadoSelect_three.innerHTML = '<option value="">Cargando...</option>';

            if (municipio) {
                fetch(`../../app/clients/get_juzgados.php?estado=${encodeURIComponent(estado)}&municipio=${encodeURIComponent(municipio)}`)
                    .then(res => res.json())
                    .then(juzgados => {
                        juzgadoSelect_three.disabled = false;
                        juzgadoSelect_three.innerHTML = '<option value="">Selecciona</option>';

                        let encontrado = false;
                        juzgados.forEach(j => {
                            // Comparar ID vs ID
                            const isSelected = (preIdJuzgado && j.id == preIdJuzgado) ? 'selected' : '';
                            if (isSelected) encontrado = true;

                            // Value = NOMBRE, Data-ID = ID
                            juzgadoSelect_three.innerHTML += `<option value="${j.nombre}" data-id="${j.id}" ${isSelected}>${j.nombre}</option>`;
                        });

                        // Forzar el valor en el hidden si se autoseleccionó
                        if (encontrado && estadoSelect_three.value === preEstado && municipioSelect_three.value === preMunicipio) {
                            idJuzgadoHidden_three.value = preIdJuzgado;
                        }
                    });
            }
        }

        // EVENTO: Actualizar hidden al cambiar manualmente
        juzgadoSelect_three.addEventListener("change", function() {
            const selectedOption = juzgadoSelect_three.options[juzgadoSelect_three.selectedIndex];
            const realID = selectedOption.getAttribute('data-id');
            idJuzgadoHidden_three.value = realID ? realID : '';
        });
    });
</script>