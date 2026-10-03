<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once("../../config/conexion.php");

// 1. DETECCIÓN DEL ID
$id_cuenta_consulta = 0;
if (isset($id) && !empty($id)) {
    $id_cuenta_consulta = mysqli_real_escape_string($conexion, $id);
} elseif (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_cuenta_consulta = mysqli_real_escape_string($conexion, $_GET['id']);
}

// 2. VARIABLES DE PRE-LLENADO
$pre_expediente = "";
$pre_usuario = "";
$pre_estado = "";
$pre_municipio = "";
$pre_id_juzgado = "";
$pre_nombre_juzgado = "";
$asignar_usuario_default = "";

// 3. CONSULTA DE DATOS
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

<div class="offcanvas offcanvas-start" tabindex="-1" id="demandaone" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasExampleLabel">Proceso demanda</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">

        <form action="../../app/clients/dem_one.php?id=<?php echo $id_cuenta_consulta; ?>" method="POST">

            <div class="col mb-3">
                <label class="form-label mt-4">Tipo Procedimiento</label>
                <select name="TIPO_PROCEDIMIENTO" id="procesoja" class="form-select" required>
                    <option value="">Selecciona</option>
                    <option value="Ordinario">Ordinario</option>
                    <option value="Federal">Federal</option>
                    <option value="J.A">J.A</option>
                </select>
            </div>

            <div id="siProp" style="display:none;">
                <div class="col mb-3">
                    <label class="form-label mt-4">Fecha de audiencia</label>
                    <input type="date" class="form-control" name="FECHA_AUDICENCIA">
                </div>
                <div class="col mb-3">
                    <label class="form-label mt-4">Hora</label>
                    <input type="time" name="HORA_JA" class="form-control">
                </div>
                <div class="col mb-3">
                    <label class="form-label mt-4">Lic. a cargo</label>
                    <input type="text" name="LIC_A_CARGO" class="form-control">
                </div>
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Proceso</label>
                <select name="PROCESO" id="PROCESO" class="form-select" required>
                    <option value="">Selecciona</option>
                    <option value="M. Preparatorios">M. Preparatorios</option>
                    <option value="E. Mercantil">E. Mercantil</option>
                    <option value="J.A">J.A</option>
                </select>
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Abogado a cargo</label>
                <select name="ABOGADO_ASIGNADO" class="form-select" required>
                    <option value="">Selecciona</option>
                    <option value="HEMR890328">Rubén Hernández Moreno</option>
                    <option value="PEGE850701">Esther Margarita Pérez Gonzalez</option>
                    <option value="AICB050703">Braulio Alpizar Castillo</option>
                    <option value="SaulDamian">Saul Damian Macouzet Calixto</option>
                    <option value="HEMJ870304">José Hernandez Moreno</option>
                </select>
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Fecha de ingreso</label>
                <input type="date" class="form-control" name="FECHA_DE_INGRESO" required>
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Direccion del escrito inicial</label>
                <input type="text" class="form-control" name="DIRECCION_ESCRITO" placeholder="Ingrese la direccion del escrito inicial" required>
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Fecha firma del pagare</label>
                <input type="date" class="form-control" name="FECHA_FIRMA_PAGARE" required>
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Interes moratorio %</label>
                <input type="number" class="form-control" name="INTERES_MORATORIO" placeholder="Ingrese el porcentaje" required step="any">
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Interes ordinario %</label>
                <input type="number" class="form-control" name="INTERES_ORDINARIO" placeholder="Ingrese el porcentaje" required step="any">
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Fecha endoso pagare</label>
                <input type="date" class="form-control" name="FECHA_ENDOSO_PAG" required>
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Tipo endoso</label>
                <select name="TIPO_ENDOSO" id="" class="form-select" required>
                    <option value="">Selecciona</option>
                    <option value="Propiedad">Propiedad</option>
                    <option value="Procuracion">Procuración</option>
                </select>
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Fecha del endoso en propiedad o procuración</label>
                <input type="date" class="form-control" name="FECHA_ENDOSO_PROP" required>
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Beneficiario del endoso</label>
                <input type="text" class="form-control" name="BENEFICIARIO_ENDOSO" placeholder="Ingrese el beneficiario del endoso" required>
            </div>

            <div id="ocultari" style="display:none;">
                <div class="col mb-3">
                    <label class="form-label mt-4">Suerte principal del escrito inicial</label>
                    <input type="number" class="form-control" name="VALOR_PAGARE" placeholder="Ingrese el monto" step="any">
                </div>
                <div class="col mb-3">
                    <label class="form-label mt-4">Fecha vencimiento del pagare</label>
                    <input type="date" class="form-control" name="FECHA_VENC_PAGARE">
                </div>
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Autorizados para acudir a diligencias</label>
                <input type="text" class="form-control" name="P_AUT" placeholder="Ingrese las personas autorizadas" required>
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Actor</label>
                <input type="text" class="form-control" name="ACTOR_DEM" placeholder="Ingrese el nombre del actor" required>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label mt-4">Estado</label>
                    <select id="select-estado_one" class="form-select" required>
                        <option value="">Cargando...</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label mt-4">Municipio</label>
                    <select id="select-municipio_one" name="municipio_juzgado" class="form-select" required disabled>
                        <option value="">Selecciona un estado primero</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label mt-4">Juzgado</label>
                    <select name="juzgado_tarea" id="select-juzgado_one" class="form-select" disabled required>
                        <option value="">Selecciona un municipio primero</option>
                    </select>

                    <input type="hidden" name="id_juzgado_fk" id="id_juzgado_fk_hidden" value="<?= htmlspecialchars($pre_id_juzgado) ?>">
                </div>
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">No. Expediente</label>
                <input type="text" class="form-control" name="EXPEDIENTE"
                    value="<?= htmlspecialchars($pre_expediente); ?>"
                    placeholder="Ingrese el expediente" required>
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Fecha de proxima revision</label>
                <input type="date" class="form-control" name="FECHA_PROX_REVISION_P1" required>
            </div>

            <div class="col mb-3">
                <label class="form-label mt-4">Comentarios</label>
                <input type="text" class="form-control" name="COMENTARIOS_DEM1" placeholder="Ingrese su comentario">
            </div>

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


            <div class="col mb-3">
                <label class="form-label mt-4">¿Asignar usuario?</label>
                <select name="asignar_usuario" id="procesoMost_one" class="form-select">
                    <option value="">Selecciona</option>
                    <option value="Sí" <?= ($asignar_usuario_default == 'Sí') ? 'selected' : '' ?>>Sí</option>
                    <option value="No">No</option>
                </select>
            </div>

            <div id="siEleccion_one" style="display: <?= ($asignar_usuario_default == 'Sí') ? 'block' : 'none' ?>;">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label mt-4">Usuario</label>
                        <select name="usuario_asignado_a_tarea" id="usuario_asignado_select_one" class="form-select">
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
        const prop = document.getElementById('procesoja');
        const siProp = document.getElementById('siProp');
        const noProp = document.getElementById('noProp');
        const opcultari = document.getElementById('ocultari');

        if (prop) {
            prop.addEventListener('change', function() {
                const val = prop.value;
                if (val === 'J.A') {
                    if (siProp) siProp.style.display = 'block';
                } else {
                    if (siProp) siProp.style.display = 'none';
                }

                if (val === 'Federal' || val === 'Ordinario') {
                    if (opcultari) opcultari.style.display = 'block';
                } else {
                    if (opcultari) opcultari.style.display = 'none';
                }

                if (noProp) noProp.style.display = 'none';
            });
        }
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const selectProceso_one = document.getElementById('procesoMost_one');
        const divSiEleccion_one = document.getElementById('siEleccion_one');
        const selectUsuario_one = document.getElementById('usuario_asignado_select_one');

        function toggleUsuario() {
            if (selectProceso_one.value === 'Sí') {
                divSiEleccion_one.style.display = 'block';
                if (selectUsuario_one) selectUsuario_one.disabled = false;
            } else {
                divSiEleccion_one.style.display = 'none';
                if (selectUsuario_one) selectUsuario_one.disabled = true;
            }
        }

        if (selectProceso_one) {
            selectProceso_one.addEventListener('change', toggleUsuario);
            toggleUsuario();
        }
    });
</script>

<script>
    // LÓGICA DE CASCADA Y SINCRONIZACIÓN ID/NOMBRE
    document.addEventListener("DOMContentLoaded", function() {
        const estadoSelect_one = document.getElementById("select-estado_one");
        const municipioSelect_one = document.getElementById("select-municipio_one");
        const juzgadoSelect_one = document.getElementById("select-juzgado_one");

        // Referencia al Input Oculto del ID
        const idJuzgadoHidden = document.getElementById("id_juzgado_fk_hidden");

        const preEstado = "<?= $pre_estado ?>";
        const preMunicipio = "<?= $pre_municipio ?>";
        const preIdJuzgado = "<?= $pre_id_juzgado ?>";

        fetch("../../app/clients/get_estados.php")
            .then(res => res.json())
            .then(estados => {
                estadoSelect_one.innerHTML = '<option value="">Selecciona</option>';
                estados.forEach(estado => {
                    const isSelected = (preEstado && estado === preEstado) ? 'selected' : '';
                    estadoSelect_one.innerHTML += `<option value="${estado}" ${isSelected}>${estado}</option>`;
                });

                if (preEstado && preEstado !== "") {
                    cargarMunicipios(preEstado);
                }
            })
            .catch(err => console.error("Error cargando estados:", err));

        estadoSelect_one.addEventListener("change", function() {
            cargarMunicipios(this.value);
        });

        function cargarMunicipios(estado) {
            municipioSelect_one.disabled = true;
            juzgadoSelect_one.disabled = true;
            municipioSelect_one.innerHTML = '<option value="">Cargando...</option>';
            juzgadoSelect_one.innerHTML = '<option value="">Selecciona un municipio primero</option>';

            if (estado) {
                fetch(`../../app/clients/get_municipios.php?estado=${encodeURIComponent(estado)}`)
                    .then(res => res.json())
                    .then(municipios => {
                        municipioSelect_one.disabled = false;
                        municipioSelect_one.innerHTML = '<option value="">Selecciona</option>';

                        municipios.forEach(m => {
                            const isSelected = (preMunicipio && m === preMunicipio) ? 'selected' : '';
                            municipioSelect_one.innerHTML += `<option value="${m}" ${isSelected}>${m}</option>`;
                        });

                        if (preMunicipio && estadoSelect_one.value === preEstado) {
                            cargarJuzgados(estado, preMunicipio);
                        }
                    });
            }
        }

        municipioSelect_one.addEventListener("change", function() {
            const estado = estadoSelect_one.value;
            cargarJuzgados(estado, this.value);
        });

        function cargarJuzgados(estado, municipio) {
            juzgadoSelect_one.disabled = true;
            juzgadoSelect_one.innerHTML = '<option value="">Cargando...</option>';

            if (municipio) {
                fetch(`../../app/clients/get_juzgados.php?estado=${encodeURIComponent(estado)}&municipio=${encodeURIComponent(municipio)}`)
                    .then(res => res.json())
                    .then(juzgados => {
                        juzgadoSelect_one.disabled = false;
                        juzgadoSelect_one.innerHTML = '<option value="">Selecciona</option>';

                        let encontrado = false;
                        juzgados.forEach(j => {
                            // Comparación para pre-llenar
                            const isSelected = (preIdJuzgado && j.id == preIdJuzgado) ? 'selected' : '';
                            if (isSelected) encontrado = true;

                            // Value = NOMBRE (Visible/Texto)
                            // data-id = ID (Oculto/FK)
                            juzgadoSelect_one.innerHTML += `<option value="${j.nombre}" data-id="${j.id}" ${isSelected}>${j.nombre}</option>`;
                        });

                        // Si pre-llenamos, forzamos el valor en el hidden
                        if (encontrado && estadoSelect_one.value === preEstado && municipioSelect_one.value === preMunicipio) {
                            idJuzgadoHidden.value = preIdJuzgado;
                        }
                    });
            }
        }

        // --- MAGIA: Al cambiar, actualiza el ID oculto ---
        juzgadoSelect_one.addEventListener("change", function() {
            const selectedOption = juzgadoSelect_one.options[juzgadoSelect_one.selectedIndex];
            // Extraer el ID del atributo data-id
            const realID = selectedOption.getAttribute('data-id');
            // Ponerlo en el input oculto
            idJuzgadoHidden.value = realID ? realID : '';
        });
    });
</script>