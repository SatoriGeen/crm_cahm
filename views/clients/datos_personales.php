<?php

require_once("../../config/conexion.php");

session_start();
if (!isset($_SESSION['rol'])) {
    echo '<script> window.location="../../index.php"; </script>';
    session_destroy();
    die();
} else if ($_SESSION['estado'] != 1) {
    echo '<script> window.location="../../index.php"; </script>';
    session_destroy();
    die();
}

?>

<?php

include("../inc/links.php");
include("../inc/navbar.php");

?>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const milisegundos = 5 * 10000;
        setInterval(() => {
            fetch("../refresh.php");
        }, milisegundos);

    });
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<br>

<section class="container-fluid px-3 px-md-5 py-4">

    <!-- boton buscar  datos -->
    <div class="col-12 col-md-6 col-lg-4">
        <form action="#" method="post" class="">
            <div class="form-group">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" name="expediente" placeholder="expediente">
                    <input type="submit" name="buscar" value="Buscar" class="btn btn-primary">
                </div>
            </div>
        </form>
    </div>
    <!-- fin boton buscar  datos -->
    <?php
    if (isset($_POST['buscar'])  || isset($_GET['buscar'])) {
        if (isset($_POST['expediente'])) {
            $expediente = $_POST['expediente'];
        } elseif (isset($_GET['expediente'])) {
            $expediente = $_GET['expediente'];
        }

        $query = mysqli_query($conexion, "SELECT * FROM vistadatoscuenta WHERE expediente_cu='$expediente'");
        $pers = mysqli_fetch_assoc($query);
        $va = mysqli_num_rows($query);
        //validacion  para encontrar expedientes
        if ($va == 0) {
            echo "NO SE ENCUENTRAN DATOS";
        } else {
            //menu donde se mostrara el resultado de las consultas
            $dat = mysqli_query($conexion, "SELECT * FROM vistadatoscuenta WHERE expediente_cu='$expediente'");
            $datos = mysqli_fetch_assoc($dat);
            $id = $datos['id_cuenta'];

            $usuario = $_SESSION['usuario'];

            $date = date('Y-m-d H:i:s');
            $Object = new DateTime();
            $Object->setTimezone(new DateTimeZone('America/Mexico_City'));
            $DateAndTime = $Object->format("Y-m-d H:i:s a");

            mysqli_query($conexion, "CALL RegistrarConsulta('$usuario', '$expediente', '$expediente', '$DateAndTime')");


    ?>

            <?php
            // 1. Buscamos los datos en la tabla DEMANDAS_P usando el expediente actual
            $query_demanda_p = mysqli_query($conexion, "
    SELECT VALOR_PAGARE, INTERES_MORATORIO, FECHA_FIRMA_PAGARE, FECHA_VENC_PAGARE, DIRECCION_ESCRITO 
    FROM DEMANDAS_P 
    WHERE id_cuenta = '$id' /* O la variable que contenga el ID de la cuenta en tu archivo */
    ORDER BY ID_DEMANDA DESC 
    LIMIT 1
");

            $datos_dem_p = mysqli_fetch_assoc($query_demanda_p);

            $pre_valor_pagare = isset($datos_dem_p['VALOR_PAGARE']) ? $datos_dem_p['VALOR_PAGARE'] : '';
            $pre_int_mora = isset($datos_dem_p['INTERES_MORATORIO']) ? $datos_dem_p['INTERES_MORATORIO'] : '';
            $pre_fecha_firma = isset($datos_dem_p['FECHA_FIRMA_PAGARE']) ? $datos_dem_p['FECHA_FIRMA_PAGARE'] : '';
            $pre_fecha_venc = isset($datos_dem_p['FECHA_VENC_PAGARE']) ? $datos_dem_p['FECHA_VENC_PAGARE'] : '';
            $pre_direccion = isset($datos_dem_p['DIRECCION_ESCRITO']) ? $datos_dem_p['DIRECCION_ESCRITO'] : '';
            
            // 1.5 Buscar dirección confirmada en las Tareas
            $query_tarea_dir = mysqli_query($conexion, "
                SELECT td.* 
                FROM TAREAS t 
                INNER JOIN TAREAS_DIRECCIONES td ON t.id_tarea = td.id_tarea_fk 
                WHERE t.id_cuenta = '$id' 
                AND t.tipo_tarea = 'Confirmar Direc' 
                AND t.estatus_tarea = 'Hecha' 
                ORDER BY t.id_tarea DESC 
                LIMIT 1
            ");
            
            if ($query_tarea_dir && mysqli_num_rows($query_tarea_dir) > 0) {
                $row_tarea_dir = mysqli_fetch_assoc($query_tarea_dir);
                $partes_dir = [];
                if (!empty(trim($row_tarea_dir['calle']))) $partes_dir[] = trim($row_tarea_dir['calle']);
                if (!empty(trim($row_tarea_dir['no_exterior']))) $partes_dir[] = "No. Ext. " . trim($row_tarea_dir['no_exterior']);
                if (!empty(trim($row_tarea_dir['no_interior']))) $partes_dir[] = "No. Int. " . trim($row_tarea_dir['no_interior']);
                if (!empty(trim($row_tarea_dir['colonia']))) $partes_dir[] = "Col. " . trim($row_tarea_dir['colonia']);
                if (!empty(trim($row_tarea_dir['municipio_alcaldia']))) $partes_dir[] = trim($row_tarea_dir['municipio_alcaldia']);
                if (!empty(trim($row_tarea_dir['estado']))) $partes_dir[] = trim($row_tarea_dir['estado']);
                if (!empty(trim($row_tarea_dir['cp']))) $partes_dir[] = "C.P. " . trim($row_tarea_dir['cp']);
                
                $dir_completa = implode(", ", $partes_dir);
                if (!empty($dir_completa)) {
                    $pre_direccion = $dir_completa;
                }
            }
            ?>

            <?php
            // 1. Consulta actualizada para traer toda la ubicación del juzgado
            $query_juzgado = mysqli_query($conexion, "
            SELECT t.expediente_juzgado, t.id_juzgado_fk, c.juzgado_asignado, c.estado_juzgado, c.municipio_juzgado 
            FROM TAREAS t 
            LEFT JOIN CATALOGO_JUZGADOS c ON t.id_juzgado_fk = c.id_juzgado 
            WHERE t.expediente_cu = '$expediente' 
            ORDER BY t.id_tarea DESC 
            LIMIT 1
            ");

            $datos_juz = mysqli_fetch_assoc($query_juzgado);

            $exp_real = isset($datos_juz['expediente_juzgado']) ? $datos_juz['expediente_juzgado'] : '';
            $id_juz_fk = isset($datos_juz['id_juzgado_fk']) ? $datos_juz['id_juzgado_fk'] : '';
            $nom_juz = isset($datos_juz['juzgado_asignado']) ? $datos_juz['juzgado_asignado'] : '';
            $est_juz = isset($datos_juz['estado_juzgado']) ? $datos_juz['estado_juzgado'] : '';
            $mun_juz = isset($datos_juz['municipio_juzgado']) ? $datos_juz['municipio_juzgado'] : '';
            ?>


            <?php
            //seccion de botones para realizar gestiones segun el rol
            if ($_SESSION['rol'] == 5 || $datos['activo_cu'] == 0) { ?>



            <?php } else { ?>

<div class="d-flex flex-wrap justify-content-end gap-2 mb-3">

    <div class="dropdown">
        <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            Vistas y Consultas
        </button>
        <ul class="dropdown-menu">
            <?php if ($_SESSION['rol'] == 4 || in_array((int)$_SESSION['rol'], [1, 7, 8])  ) { ?>
                <li><button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Búsqueda</button></li>
            <?php } ?>
            
            <li><button class="dropdown-item" type="button" data-bs-toggle="offcanvas" data-bs-target="#gestion">Gestión</button></li>
            <li><button class="dropdown-item" type="button" data-bs-toggle="offcanvas" data-bs-target="#demanda">Demanda</button></li>
        </ul>
    </div>

    <div class="dropdown">
        <button class="btn btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            Operaciones
        </button>
        <ul class="dropdown-menu">
            <?php if (in_array((int)$_SESSION['rol'], [1, 7, 8, 9])     ) { ?>
                <li><button class="dropdown-item" type="button" data-bs-toggle="offcanvas" data-bs-target="#registro">Registrar Pago</button></li>
            <?php } ?>
            
            <li><button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#tareas">Registrar tarea</button></li>
            
            <?php if (in_array((int)$_SESSION['rol'], [1, 3, 7, 8])    ) { ?>
                <li><button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#tareas_registradas" data-expediente="<?php echo $expediente; ?>">Tareas registradas</button></li>
            <?php } ?>
        </ul>
    </div>

    <?php if (in_array((int)$_SESSION['rol'], [1, 7, 8])    ) { ?>
    <div class="dropdown">
        <button class="btn btn-danger dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            Documentos Legales
        </button>
        <ul class="dropdown-menu">
            <li>
                <button class="dropdown-item" type="button" id="btnGenerarDoc" 
                    data-bs-toggle="modal"
                    data-expediente="<?php echo htmlspecialchars($exp_real); ?>" 
                    data-expediente-interno="<?php echo htmlspecialchars($expediente); ?>" 
                    data-id-cuenta="<?php echo htmlspecialchars($datos['id_cuenta']); ?>" 
                    data-demandado="<?php echo htmlspecialchars($datos['nombre_cu']); ?>"
                    data-rfc="<?php echo htmlspecialchars($datos['rfc_cu'] ?? ''); ?>"
                    data-curp="<?php echo htmlspecialchars($datos['curp_cu'] ?? ''); ?>" 
                    data-nss="<?php echo htmlspecialchars($datos['nss_cu'] ?? ''); ?>" 
                    data-estado="<?php echo htmlspecialchars($est_juz); ?>" 
                    data-municipio="<?php echo htmlspecialchars($mun_juz); ?>" 
                    data-id-juzgado="<?php echo htmlspecialchars($id_juz_fk); ?>">
                    Generar Promoción
                </button>
            </li>
            <li>
                <button class="dropdown-item" type="button" id="btnGenerarDemanda" 
                    data-demandado="<?php echo htmlspecialchars($datos['nombre_cu']); ?>"
                    data-rfc="<?php echo htmlspecialchars($datos['rfc_cu'] ?? ''); ?>"
                    data-curp="<?php echo htmlspecialchars($datos['curp_cu'] ?? ''); ?>" 
                    data-nss="<?php echo htmlspecialchars($datos['nss_cu'] ?? ''); ?>" 
                    data-estado="<?php echo htmlspecialchars($est_juz); ?>" 
                    data-municipio="<?php echo htmlspecialchars($mun_juz); ?>" 
                    data-id-juzgado="<?php echo htmlspecialchars($id_juz_fk); ?>" 
                    data-principal="<?php echo htmlspecialchars($pre_valor_pagare); ?>" 
                    data-tasa="<?php echo htmlspecialchars($pre_int_mora); ?>" 
                    data-fechafirma="<?php echo htmlspecialchars($pre_fecha_firma); ?>" 
                    data-fechamora="<?php echo htmlspecialchars($pre_fecha_venc); ?>" 
                    data-direccion="<?php echo htmlspecialchars($pre_direccion); ?>">
                    Generar Escrito Inicial AEF
                </button>
            </li>
            <li>
                <button class="dropdown-item" type="button" id="btnGenerarEscritoInicial" 
                    data-id-cuenta="<?php echo htmlspecialchars($datos['id_cuenta']); ?>"
                    data-expediente="<?php echo htmlspecialchars($expediente); ?>"
                    data-demandado="<?php echo htmlspecialchars($datos['nombre_cu']); ?>"
                    data-rfc="<?php echo htmlspecialchars($datos['rfc_cu'] ?? ''); ?>"
                    data-curp="<?php echo htmlspecialchars($datos['curp_cu'] ?? ''); ?>" 
                    data-nss="<?php echo htmlspecialchars($datos['nss_cu'] ?? ''); ?>" 
                    data-estado="<?php echo htmlspecialchars($est_juz); ?>" 
                    data-municipio="<?php echo htmlspecialchars($mun_juz); ?>" 
                    data-id-juzgado="<?php echo htmlspecialchars($id_juz_fk); ?>" 
                    data-principal="<?php echo htmlspecialchars($pre_valor_pagare); ?>" 
                    data-fechafirma="<?php echo htmlspecialchars($pre_fecha_firma); ?>" 
                    data-fechamora="<?php echo htmlspecialchars($pre_fecha_venc); ?>" 
                    data-direccion="<?php echo htmlspecialchars($pre_direccion); ?>">
                    Generar Escrito Inicial LEGA
                </button>
            </li>
            <li>
                <button class="dropdown-item" type="button" id="btnGenerarDemandaSegac" 
                    data-id-cuenta="<?php echo htmlspecialchars($datos['id_cuenta']); ?>"
                    data-expediente="<?php echo htmlspecialchars($expediente); ?>"
                    data-demandado="<?php echo htmlspecialchars($datos['nombre_cu']); ?>"
                    data-rfc="<?php echo htmlspecialchars($datos['rfc_cu'] ?? ''); ?>"
                    data-curp="<?php echo htmlspecialchars($datos['curp_cu'] ?? ''); ?>" 
                    data-nss="<?php echo htmlspecialchars($datos['nss_cu'] ?? ''); ?>" 
                    data-estado="<?php echo htmlspecialchars($est_juz); ?>" 
                    data-municipio="<?php echo htmlspecialchars($mun_juz); ?>" 
                    data-id-juzgado="<?php echo htmlspecialchars($id_juz_fk); ?>" 
                    data-principal="<?php echo htmlspecialchars($pre_valor_pagare); ?>" 
                    data-fechafirma="<?php echo htmlspecialchars($pre_fecha_firma); ?>" 
                    data-fechamora="<?php echo htmlspecialchars($pre_fecha_venc); ?>" 
                    data-direccion="<?php echo htmlspecialchars($pre_direccion); ?>">
                    Generar Escrito Inicial SEGAC
                </button>
            </li>
            <li>
                <button class="dropdown-item" type="button" id="btnGenerarPagare"
                    data-id-cuenta="<?php echo htmlspecialchars($datos['id_cuenta']); ?>"
                    data-expediente="<?php echo htmlspecialchars($expediente); ?>"
                    data-demandado="<?php echo htmlspecialchars($datos['nombre_cu']); ?>"
                    data-rfc="<?php echo htmlspecialchars($datos['rfc_cu'] ?? ''); ?>"
                    data-curp="<?php echo htmlspecialchars($datos['curp_cu'] ?? ''); ?>" 
                    data-nss="<?php echo htmlspecialchars($datos['nss_cu'] ?? ''); ?>"
                    data-estado="<?php echo htmlspecialchars($est_juz); ?>"
                    data-municipio="<?php echo htmlspecialchars($mun_juz); ?>"
                    data-principal="<?php echo htmlspecialchars($pre_valor_pagare); ?>"
                    data-fechafirma="<?php echo htmlspecialchars($pre_fecha_firma); ?>"
                    data-fechamora="<?php echo htmlspecialchars($pre_fecha_venc); ?>"
                    data-direccion="<?php echo htmlspecialchars($pre_direccion); ?>">
                    Generar Pagaré
                </button>
            </li>
            <li>
                <button class="dropdown-item" type="button" id="btnGenerarPagareCB"
                    data-id-cuenta="<?php echo htmlspecialchars($datos['id_cuenta']); ?>"
                    data-expediente="<?php echo htmlspecialchars($expediente); ?>"
                    data-demandado="<?php echo htmlspecialchars($datos['nombre_cu']); ?>"
                    data-rfc="<?php echo htmlspecialchars($datos['rfc_cu'] ?? ''); ?>"
                    data-curp="<?php echo htmlspecialchars($datos['curp_cu'] ?? ''); ?>" 
                    data-nss="<?php echo htmlspecialchars($datos['nss_cu'] ?? ''); ?>"
                    data-estado="<?php echo htmlspecialchars($est_juz); ?>"
                    data-municipio="<?php echo htmlspecialchars($mun_juz); ?>"
                    data-principal="<?php echo htmlspecialchars($pre_valor_pagare); ?>"
                    data-fechafirma="<?php echo htmlspecialchars($pre_fecha_firma); ?>"
                    data-fechamora="<?php echo htmlspecialchars($pre_fecha_venc); ?>"
                    data-direccion="<?php echo htmlspecialchars($pre_direccion); ?>">
                    Generar Pagaré (Cód. Barras)
                </button>
            </li>
        </ul>
    </div>
    
    <script src="demanda.js"></script>
    <script src="generar_documento.js?v=<?php echo time(); ?>"></script>
    <script src="pagare.js"></script>
    <script src="pagare_cb.js"></script>
    <script>const segacSessionId = "<?php echo session_id(); ?>";</script>
    <script src="demanda_segac.js?v=<?php echo time(); ?>"></script>
    <?php } ?>

</div>

            <?php

                include("demanda_in_datos_act.php");
                include("bsq_in.php");
                include("ges_in.php");
                include("acum_in.php");
                include("registrar_pago.php");
                include("demanda_in_one.php");
                include("demanda_in_two.php");
                include("demanda_in_three.php");
                include("demanda_in_four.php");
                include("demanda.php");
                include("desistir.php");
                include("calculo_interes.php");
                include("tareas.php");
                include("tareas_registradas.php");
            } ?>


            <h4><?php echo $datos['nombre_cu']; ?></h4>
            <h4><?php echo $datos['expediente_cu']; ?></h4>
            <p><strong>LIQUIDA CON:</strong>
                <span class="badge" style="background-color: #336699; color: white;">
                    <?php echo $datos['liquidacion']; ?>
                </span>
            </p><br>

            <?php //funcion para mostrar con nombre si la cuenta esta activa o no 
            if ($datos['activo_cu'] == 1) { ?> <h4><span class="badge bg-success">Activo</span></h4> <?php } else if ($datos['activo_cu'] == 0) { ?><h4><span class="badge bg-danger">Inactivo</span></h4> <?php } ?>

            <?php if (in_array((int)$_SESSION['rol'], [1, 7])  ) { ?>

                <form action="../../app/clients/activa_cuenta.php" method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $datos['id_cuenta']; ?>">
                    <button type="submit" class="btn btn-success">Activar cuenta</button>
                </form>

                <form action="../../app/clients/desactiva_cuenta.php" method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $datos['id_cuenta']; ?>">
                    <button type="submit" class="btn btn-danger">Desactivar cuenta</button>
                </form>

            <?php } ?>

            <!-- menu  donde se muestra las diferentes consultas como resultado -->
            <style>
            @media (max-width: 767.98px) {
                .nav-tabs-mobile {
                    flex-wrap: nowrap !important;
                    overflow-x: auto !important;
                    overflow-y: hidden !important;
                    white-space: nowrap !important;
                    padding-bottom: 5px;
                }
            }
            </style>
            <ul class="nav nav-tabs nav-tabs-mobile" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" data-bs-toggle="tab" href="#datos" aria-selected="true" role="tab">Datos personales</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#aval" aria-selected="false" role="tab" tabindex="-1">Aval</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#referencia" aria-selected="false" role="tab" tabindex="-1">Referencias</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#cosolicitante" aria-selected="false" role="tab" tabindex="-1">Cosolicitante</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#credito" aria-selected="false" role="tab" tabindex="-1">Crédito</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#pagos" aria-selected="false" role="tab" tabindex="-1">Histórico de pagos</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#gestiones" aria-selected="false" role="tab" tabindex="-1">Histórico de gestiones</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#busquedas" aria-selected="false" role="tab" tabindex="-1">Histórico de busquedas</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link fw-bold text-primary" data-bs-toggle="tab" href="#lineatiempo" aria-selected="false" role="tab" tabindex="-1">
                        <i class="bi bi-diagram-3"></i> Línea del Tiempo
                    </a>
                </li>

                <?php if (in_array((int)$_SESSION['rol'], [1, 7, 8, 9])     ) { ?>

                    <li class="nav-item" role="presentation">
                        <a class="nav-link" data-bs-toggle="tab" href="#pagseg" aria-selected="false" role="tab" tabindex="-1">Pagos registrados segac</a>
                    </li>

                <?php } ?>

                <?php if (in_array((int)$_SESSION['rol'], [1, 7, 8])      ) { ?>

                    <li class="nav-item" role="presentation">
                        <a class="nav-link" data-bs-toggle="tab" href="#demandas" aria-selected="false" role="tab" tabindex="-1">Proceso para demandas</a>
                    </li>

                <?php } ?>

            </ul>
            <!--  consultas generadas por el buscador-->
            <div id="myTabContent" class="tab-content">
                <!-- Datos personales-->
                <div class="tab-pane fade active show" id="datos" role="tabpanel">
                    <div class="row">

                        <div class="col-12 col-md-4">
                            <p><strong>NOMBRE: </strong> <?php echo $datos['nombre_cu']; ?> </p> <br>
                        </div>


                        <div class="col-12 col-md-4">
                            <p><strong>DATOS BANCARIOS: </strong> <?php echo $datos['datos_bancarios_cu']; ?></p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>CARTERA: </strong> <?php echo $datos['nom_car']; ?></p> <br>
                        </div>


                        <div class="col-12 col-md-4">
                            <p><strong>ID OPERACIÓN: </strong><?php echo $datos['id_operacion']; ?> </p> <br>
                        </div>



                        <div class="col-12 col-md-4">
                            <p><strong>EXPEDIENTE: </strong><?php echo $datos['expediente_cu']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>VENCIMIENTO </strong><?php echo $datos['vencimiento_cu']; ?> </p> <br>
                        </div>


                        <div class="col-12 col-md-4">
                            <p><strong>RFC: </strong> <?php echo $datos['rfc_cu']; ?></p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>CURP: </strong> <?php echo $datos['curp_cu']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>NSS: </strong> <?php echo $datos['nss_cu']; ?></p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>FECHA DE NACIMIENTO: </strong> <?php echo $datos['fecha_nacimiento_cu'];  ?></p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>EDAD: </strong> <?php echo $datos['edad_cu']; ?></p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>DIRECCIÓN: </strong> <?php echo $datos['direccion_cu']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>TELEFONO 1: </strong> <?php echo $datos['tel1_cu']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>TELEFONO 2: </strong> <?php echo $datos['tel2_cu']; ?></p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>CELULAR: </strong> <?php echo $datos['cel_cu'];  ?></p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>COMPAÑIA: </strong> <?php echo $datos['compania_cu']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>DIRECCIÓN DEL TRABAJO: </strong><?php echo $datos['dir_trab_cu']; ?></p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>JEFE: </strong> <?php echo $datos['jefe_cu']; ?></p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>PUESTO: </strong> <?php echo $datos['puesto_cu']; ?></p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>TELEFONO DEL TRABAJO 1: </strong> <?php echo $datos['tel_trab1_cu']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>TELEFONO DEL TRABAJO 2: </strong> <?php echo $datos['tel_trab2_cu'];  ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>EXTENSIÓN DEL TRABAJO: </strong> <?php echo $datos['extencion_trabajo']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>CONTACTO DE SUCURSAL: </strong> <?php echo $datos['contacto_suc']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>CORREO DE SUCURSAL: </strong> <?php echo $datos['correo_suc']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>DIRECCIÓN DE SUCURSAL: </strong> <?php echo $datos['direccion_suc']; ?> </p> <br>
                        </div>
                    </div>
                </div>
                <!-- fin  Datos personales-->
                <!-- Datos Aval-->
                <div class="tab-pane fade " id="aval" role="tabpanel">
                    <div class="row">

                        <div class="col-12 col-md-4">
                            <p><strong>NOMBRE: </strong><?php echo $datos['nom_av'];  ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>RFC: </strong><?php echo $datos['rfc_av']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>PARENTESCO: </strong><?php echo $datos['parentesco_av'];  ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>CALLE: </strong><?php echo $datos['calle_av']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>NUMERO EXTERIOR: </strong><?php echo $datos['num_ext_av']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>NUMERO INTERIOR: </strong><?php echo $datos['num_int_av']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>COLONIA: </strong><?php echo $datos['colonia_av']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>MUNICIPIO: </strong><?php echo $datos['municipio_av']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>ESTADO: </strong><?php echo $datos['estado_av']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>CÓDIGO POSTAL: </strong><?php echo $datos['cp_av'];  ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>COMENTARIO: </strong><?php echo $datos['comentario_av']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>TELEFONO 1: </strong><?php echo $datos['tel1_av']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>TELEFONO 2: </strong><?php echo $datos['tel2_av']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>CELULAR: </strong><?php echo $datos['cel_av']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>RAZON SOCIAL: </strong><?php echo $datos['razon_social_av']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>COMPANIA: </strong><?php echo $datos['compania_av']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>DIRECCION DEL TRABAJO: </strong><?php echo $datos['dir_trab_av']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>JEFE: </strong><?php echo $datos['jefe_av']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>PUESTO: </strong><?php echo $datos['puesto_av']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>TELEFONO 1 DEL TRABAJO: </strong><?php echo $datos['tel_trab1_av'];  ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>TELEFONO 2 DEL TRABAJO: </strong><?php echo $datos['tel_trab2_av']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>EXTENSIÓN DEL TRABAJO: </strong><?php echo $datos['ext_trab_av']; ?> </p> <br>
                        </div>

                    </div>
                </div>
                <!-- fin  Datos Aval-->
                <!-- Datos referencia-->
                <div class="tab-pane fade " id="referencia" role="tabpanel">

                    <div class="table-responsive">
<table id="reftable" class="table  table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>NOMBRE</th>
                                <th>TELEFONO</th>
                                <th>CALLE</th>
                                <th>NUMERO EXTERIOR</th>
                                <th>NUMERO INTERIOR</th>
                                <th>COLONIA</th>
                                <th>MUNICIPIO</th>
                                <th>ESTADO</th>
                                <th>CP</th>
                                <th>COMENTARIO</th>
                                <th>PARENTESCO</th>
                                </th>
                            </tr>

                        </thead>
                        <tbody>
                            <?php
                            $ref = mysqli_query($conexion, "SELECT * FROM vistareferencias WHERE expediente_cu='$expediente'");
                            while ($referencia = mysqli_fetch_assoc($ref)) {
                            ?>
                                <tr>
                                    <th><?php echo $referencia['nom_ref']; ?></th>
                                    <th><?php echo $referencia['tel_ref']; ?></th>
                                    <th><?php echo $referencia['calle_ref']; ?></th>
                                    <th><?php echo $referencia['num_ext_ref']; ?></th>
                                    <th><?php echo $referencia['num_int_ref']; ?></th>
                                    <th><?php echo $referencia['colonia_ref']; ?></th>
                                    <th><?php echo $referencia['municipio_ref']; ?></th>
                                    <th><?php echo $referencia['estado_ref']; ?></th>
                                    <th><?php echo $referencia['cp_ref']; ?></th>
                                    <th><?php echo $referencia['comentario_ref']; ?></th>
                                    <th><?php echo $referencia['parentesco_ref']; ?></th>
                                </tr>
                            <?php } ?>
                        </tbody>

                    </table>
</div>
                </div>

                <script>
                    var myTable = document.querySelector("#reftable");
                    var dataTable = new DataTable(myTable);
                </script>
                <!-- fin  Datos referencia-->



                <!-- Datos historico de pagos -->
                <div class="tab-pane fade" id="pagos" role="tabpanel">

                    <?php if (in_array((int)$_SESSION['rol'], [1, 7, 8])) { ?>
                        <div class="mb-2">
                            <a href="../../app/clients/excel_descargar_pagos.php?id=<?php echo $id; ?>" class="btn btn-success" role="button">Descargar</a>
                        </div>
                    <?php } ?>

                    <div class="table-responsive">
<table class="table table-sm">
                        <thead>
                            <tr class="table-light">
                                <th>NUM. PAGO</th>
                                <th>MONTO</th>
                                <th>FECHA</th>
                                <th>SUCURSAL</th>
                                <?php if ($_SESSION['rol'] == 1 ) { ?>
                                    <th>ACCIÓN</th>
                                <?php } ?>

                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $ref = mysqli_query($conexion, "SELECT * FROM vistahispagos WHERE expediente_cu='$expediente' ORDER BY fecha_hp ASC");
                            $numPagConsec = 0;
                            $totalMonto = 0;
                            $modales = ''; // Aquí almacenaremos los modales para mostrarlos después del tbody

                            while ($pag = mysqli_fetch_assoc($ref)) {
                                $numPagConsec++;
                                $totalMonto += $pag['monto_hp'];
                            ?>

                                <tr>
                                    <td><?php echo $numPagConsec; ?></td>
                                    <td><?php echo '$' . number_format($pag['monto_hp'], 2, '.', ','); ?></td>
                                    <td><?php echo $pag['fecha_hp']; ?></td>
                                    <td><?php echo $pag['sucursal_hp']; ?></td>
                                    <td>
                                        <?php if ($_SESSION['rol'] == 1 ) { ?>
                                            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#eliminarpagonorm<?php echo $pag['id_hispago']; ?>">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        <?php } ?>
                                    </td>
                                </tr>

                            <?php
                                // Agregar modal a la variable
                                if ($_SESSION['rol'] == 1 ) {
                                    $modales .= '
                    <div class="modal fade" tabindex="-1" id="eliminarpagonorm' . $pag['id_hispago'] . '">
                        <div class="modal-dialog modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">¿Desea eliminar este pago? - <span class="text-primary">' . htmlspecialchars($datos["nombre_cu"] ?? "") . '</span></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    Si lo elimina no podrá recuperar la información.
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                    <a href="../../app/clients/del_pag_norm.php?id=' . $pag['id_hispago'] . '" class="link">
                                        <button type="button" class="btn btn-danger">Eliminar</button>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>';
                                }
                            } ?>

                            <!-- Fila de total -->
                            <tr class="fw-bold">
                                <td colspan="1">TOTAL</td>
                                <td><?php echo '$' . number_format($totalMonto, 2, '.', ','); ?></td>
                                <td colspan="3"></td>
                            </tr>
                        </tbody>
                    </table>
</div>

                    <!-- Mostrar modales después de la tabla -->
                    <?php echo $modales; ?>

                </div>



                <!-- Datos cosolicitante-->
                <div class="tab-pane fade " id="cosolicitante" role="tabpanel">

                    <div class="row">

                        <div class="col-12 col-md-4">
                            <p><strong>NOMBRE: </strong><?php echo $datos['nom_col']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>RFC: </strong><?php echo $datos['rfc_col']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>PARENTESCO: </strong><?php echo $datos['parentesco_col']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>CALLE: </strong><?php echo $datos['calle_col']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>NUMERO EXTERIOR: </strong><?php echo $datos['num_ext_col']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>NUMERO INTERIOR: </strong><?php echo $datos['num_int_col']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>COLONIA: </strong><?php echo $datos['colonia_col']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>MUNICIPIO: </strong><?php echo $datos['municipio_col']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>ESTADO: </strong><?php echo $datos['estado_col'];  ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>CODIGO POSTAL: </strong><?php echo $datos['cp_col']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>COMENTARIO: </strong><?php echo $datos['comentario_col']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>TELEFONO 1: </strong><?php echo $datos['tel1_col']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>TELEFONO 2: </strong><?php echo $datos['tel2_col']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>CELULAR: </strong><?php echo $datos['cel_col']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>RAZON SOCIAL: </strong><?php echo $datos['razon_social_col'];  ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>COMPAÑIA: </strong><?php echo $datos['compania_col']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>DIRECCION_TRABAJO: </strong><?php echo $datos['dir_trab_col']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>TELEFONO 1 DEL TRABAJO: </strong><?php echo $datos['tel_trab1_col'];  ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>TELEFONO 2 DEL TRABAJO: </strong><?php echo $datos['tel_trab2_col']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>EXTENSIÓN DEL TRABAJO: </strong><?php echo $datos['ext_trab_col']; ?> </p> <br>
                        </div>

                    </div>

                </div>
                <!-- fin  Datos cosolicitante-->

                <!-- Datos credito-->
                <div class="tab-pane fade " id="credito" role="tabpanel">
                    <div class="row">

                        <div class="row">
                            <div>
                                <?php if (in_array((int)$_SESSION['rol'], [1, 7, 8])  ) { ?>
                                    <button type="button" class="btn btn-success" data-bs-toggle="offcanvas" href="#intereses" role="button" aria-controls="offcanvasExample">
                                        Cálculo de intereses
                                    </button>
                                <?php } ?>
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>TOTAL ADEUDO: </strong><?php echo '$' . number_format($datos['total_adeudo_cre'], 2, '.', ','); ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>CAPITAL INSOLUTO: </strong><?php echo '$' . number_format($datos['capital_insoluto_cre'], 2, '.', ','); ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>BUCKET: </strong><?php echo $datos['bucket_cre']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>DIAS SIN MOVIMIENTOS: </strong><?php echo $datos['dias_sin_movimiento_cre']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>PAGOS VENCIDOS: </strong><?php echo $datos['dias_vencidos_cre']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>PAGOS REALIZADOS: </strong><?php echo $datos['pagos_realizados_cre']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>TIPO DE CREDITO: </strong><?php echo $datos['tipo_credito_cre']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>FECHA ASIGNACIÓN: </strong><?php echo $datos['fecha_asignacion_cre'];  ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>VENCIMIENTO: </strong><?php echo $datos['vencimiento_cre']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p class=" bg-primary">
                            <h3><strong>PAYOFF: </strong><?php echo '$' . number_format($datos['pago_actual_cre'], 2, '.', ','); ?></h3> <br>
                            </p>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>CAPITAL VENCIDO: </strong><?php echo '$' . number_format($datos['capital_vencido_cre'], 2, '.', ','); ?> </p>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>MONTO VENCIDO: </strong><?php echo '$' . number_format($datos['monto_vencido_cre'], 2, '.', ','); ?> </p>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>PRODUCTO: </strong><?php echo $datos['producto_cre']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>PLAZO PAGO: </strong><?php echo $datos['plazo_pago_cre']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>PERIODO: </strong><?php echo $datos['periodo_cre']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>MONTO: </strong><?php echo '$' . number_format($datos['monto_cre'], 2, '.', ','); ?> </p>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>PAGO PERIODO: </strong><?php echo $datos['pago_mensual_cre']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>FECHA DISPOSICION: </strong><?php echo $datos['fecha_disposicion']; ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>GASTOS DE COBRANZA: </strong><?php echo '$' . number_format($datos['gastos_cobranza_cre'], 2, '.', ','); ?> </p>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>IVA GASTOS COBRANZA: </strong><?php echo '$' . number_format($datos['iva_gastos_cobranza_cre'], 2, '.', ','); ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>CAPITAL CONTABLE: </strong><?php echo '$' . number_format($datos['capital_contable_cre'], 2, '.', ','); ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>MORATORIOS: </strong><?php echo '$' . number_format($datos['moratorios_cre'], 2, '.', ','); ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>INTERES ORDINARIO: </strong><?php echo '$' . number_format($datos['interes_ordinario_cre'], 2, '.', ','); ?> </p> <br>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>IVA INTERES ORDINARIO: </strong><?php echo '$' . number_format($datos['iva_interes_ordinario_cre'], 2, '.', ','); ?> </p>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>IVA INTERES MORATORIO: </strong><?php echo '$' . number_format($datos['iva_interes_moratorio_cre'], 2, '.', ','); ?> </p>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>MONTO ABATIR: </strong><?php echo '$' . number_format($datos['monto_batir_cre'], 2, '.', ','); ?> </p>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>MONTO CORRIENTE: </strong><?php echo '$' . number_format($datos['monto_corrient_cre'], 2, '.', ','); ?> </p>
                        </div>

                        <div class="col-12 col-md-4">
                            <p><strong>MONTO A CONTENER: </strong><?php echo '$' . number_format($datos['monto_contener_cre'], 2, '.', ','); ?> </p>
                        </div>

                    </div>
                </div>
                <!-- fin  Datos credito-->

                <!-- datos historico de gestiones -->
                <div class="tab-pane fade" id="gestiones" role="tabpanel">

                    <div class="card mb-3 shadow-sm mt-3">
                        <div class="card-body bg-light">
                            <h6 class="card-title text-primary">
                                <span class="material-symbols-outlined align-middle" style="font-size: 18px;">filter_alt</span> Filtros de Búsqueda
                            </h6>
                            <div class="row g-2 mb-2">
                                <div class="col-md-2">
                                    <label class="form-label small text-muted mb-0">Tipo:</label>
                                    <select id="filtroTipo" class="form-select form-select-sm">
                                        <option value="">Todos</option>
                                        <option value="manual">Manuales</option>
                                        <option value="automatico">Sistema</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small text-muted mb-0">Usuario:</label>
                                    <select id="filtroUsuario" class="form-select form-select-sm">
                                        <option value="">Todos</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small text-muted mb-0">Acción:</label>
                                    <select id="filtroAccion" class="form-select form-select-sm">
                                        <option value="">Todas</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small text-muted mb-0">Resultado:</label>
                                    <select id="filtroResultado" class="form-select form-select-sm">
                                        <option value="">Todos</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small text-muted mb-0">Rango de Fechas:</label>
                                    <div class="input-group input-group-sm">
                                        <input type="date" id="fechaInicio" class="form-control" placeholder="Desde">
                                        <input type="date" id="fechaFin" class="form-control" placeholder="Hasta">
                                    </div>
                                </div>
                            </div>
                            <div class="row g-2">
                                <div class="col-md-12">
                                    <label class="form-label small text-muted mb-0">Buscar en comentario:</label>
                                    <input type="text" id="filtroTexto" class="form-control form-control-sm" placeholder="Escribe para buscar por palabras clave, folios o detalles...">
                                </div>
                            </div>
                            <div class="mt-2 text-end">
                                <button id="btnLimpiarFiltros" class="btn btn-sm btn-outline-secondary">Limpiar Filtros</button>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
<table class="table table-sm text-start" id="ges-tab">
                        <thead>
                            <tr class="table-light">
                                <th>OPCIONES</th>
                                <th>USUARIO</th>
                                <th>ACCIÓN</th>
                                <th>RESULTADO</th>
                                <th>FECHA</th>
                                <th>COMENTARIO</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Tu consulta original
                            $ges = mysqli_query($conexion, "SELECT * FROM vistagestiones WHERE expediente_cu='$expediente' ORDER BY fecha_ges DESC");
                            while ($gestiones = mysqli_fetch_assoc($ges)) {
                                $comentario_texto = $gestiones['comentario_ges'];
                                $clave_ac = trim($gestiones['clave_ac'] ?? '');
                                $clave_re = trim($gestiones['clave_re'] ?? '');
                                
                                $is_automatic = false;
                                
                                // Detección de mensajes de sistema antiguos y nuevos
                                if (strcasecmp($clave_ac, 'Sistemas') === 0) {
                                    $is_automatic = true;
                                } elseif (strcasecmp($clave_re, 'Edita pago') === 0 || strcasecmp($clave_re, 'Valida pago') === 0) {
                                    $is_automatic = true;
                                } elseif (strpos($comentario_texto, 'Se modifica pago') === 0 || strpos($comentario_texto, 'Se elimina pago') === 0 || strpos($comentario_texto, 'Se valida pago') === 0) {
                                    $is_automatic = true;
                                } elseif (strpos($comentario_texto, 'Cambios en ID TAREA:') === 0 || strpos($comentario_texto, 'Tarea registrada:') === 0 || strpos($comentario_texto, 'Se marca tarea como completada.') === 0 || strpos($comentario_texto, 'Se actualizan datos de tarea:') === 0 || strpos($comentario_texto, 'Se actualizó la tarea ID') === 0) {
                                    $is_automatic = true;
                                } elseif (strpos($comentario_texto, 'Previene: ') === 0 && strpos($comentario_texto, 'Exhorto: ') !== false) {
                                    $is_automatic = true;
                                } elseif (strpos($comentario_texto, 'Nombre actuario: ') === 0 && strpos($comentario_texto, 'Fecha de cita: ') !== false) {
                                    $is_automatic = true;
                                } elseif (strpos($comentario_texto, 'Actuario: ') === 0 && strpos($comentario_texto, 'Fecha cita: ') !== false) {
                                    $is_automatic = true;
                                } elseif (strpos($comentario_texto, 'Fecha cita: ') === 0 && strpos($comentario_texto, 'Fecha de próxima revisión: ') !== false) {
                                    $is_automatic = true;
                                } elseif (strpos($comentario_texto, 'SE ACTUALIZA BUSQUEDA:') === 0) {
                                    $is_automatic = true;
                                } elseif (strpos($comentario_texto, 'Generación de Promoción |') === 0) {
                                    $is_automatic = true;
                                } elseif (strpos($comentario_texto, ' | ') !== false && strpos($comentario_texto, ' -> ') !== false) {
                                    $is_automatic = true;
                                } elseif (stripos($gestiones['usuario'] ?? '', 'SISTEMA') !== false) {
                                    $is_automatic = true;
                                }

                                $data_tipo = $is_automatic ? 'automatico' : 'manual';
                                $badge_html = $is_automatic ? '<span class="badge bg-secondary mb-1"><i class="bi bi-robot"></i> Sistema</span><br>' : '<span class="badge bg-success mb-1"><i class="bi bi-person-fill"></i> Gestor</span><br>';
                            ?>
                                <tr data-tipo="<?php echo $data_tipo; ?>">
                                    <td>
                                        <?php if ($_SESSION['rol'] == 1) { ?>
                                            <button class="btn btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#eliminar<?php echo $gestiones['id_gestion']; ?>">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        <?php } ?>
                                    </td>
                                    <td><?php echo $gestiones['usuario']; ?></td>
                                    <td><?php echo $gestiones['clave_ac']; ?></td>
                                    <td><?php echo $gestiones['clave_re']; ?></td>
                                    <td><?php echo $gestiones['fecha_ges']; ?></td>
                                    <td>
                                        <?php echo $badge_html; ?>
                                        <?php echo $comentario_texto; ?>
                                    </td>
                                </tr>

                                <div class="modal fade" tabindex="-1" id="eliminar<?php echo $gestiones['id_gestion']; ?>">
                                    <div class="modal-dialog modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">¿Desea eliminar esta gestión? - <span class="text-primary">' . htmlspecialchars($datos["nombre_cu"] ?? "") . '</span></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                Si lo elimina no podrá recuperar la información.
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                                <a href="../../app/clients/del_ges.php?id=<?php echo $gestiones['id_gestion']; ?>" class="btn btn-danger">
                                                    Eliminar
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </tbody>
                    </table>
</div>


                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const tableId = "#ges-tab";
                            const myTable = document.querySelector(tableId);
                            if (!myTable) return;

                            // 1. CAPTURA DE DATOS ORIGINALES (Fuente de verdad)
                            // Guardamos las filas en un array permanente para no perder datos al paginar
                            const originalRows = Array.from(myTable.querySelectorAll("tbody tr"));

                            // 2. EXTRAER VALORES PARA SELECTS
                            const valuesUser = new Set();
                            const valuesAcc = new Set();
                            const valuesRes = new Set();

                            originalRows.forEach(row => {
                                const cells = row.cells;
                                if (cells.length >= 5) {
                                    if (cells[1].innerText.trim()) valuesUser.add(cells[1].innerText.trim());
                                    if (cells[2].innerText.trim()) valuesAcc.add(cells[2].innerText.trim());
                                    if (cells[3].innerText.trim()) valuesRes.add(cells[3].innerText.trim());
                                }
                            });

                            // Función auxiliar para llenar selects
                            const fillSelect = (id, set) => {
                                const select = document.getElementById(id);
                                Array.from(set).sort().forEach(val => {
                                    const opt = document.createElement("option");
                                    opt.value = val;
                                    opt.textContent = val;
                                    select.appendChild(opt);
                                });
                            };

                            fillSelect('filtroUsuario', valuesUser);
                            fillSelect('filtroAccion', valuesAcc);
                            fillSelect('filtroResultado', valuesRes);

                            // 3. INICIALIZAR LIBRERÍA
                            let dataTable = new DataTable(myTable, {
                                perPage: 25,
                                searchable: false // Usamos nuestros propios filtros
                            });

                            // 4. FUNCIÓN MAESTRA DE FILTRADO
                            function filterData() {
                                const fTipo = document.getElementById('filtroTipo').value;
                                const fUser = document.getElementById('filtroUsuario').value.toLowerCase();
                                const fAcc = document.getElementById('filtroAccion').value.toLowerCase();
                                const fRes = document.getElementById('filtroResultado').value.toLowerCase();
                                const fStart = document.getElementById('fechaInicio').value;
                                const fEnd = document.getElementById('fechaFin').value;
                                const fText = document.getElementById('filtroTexto').value.toLowerCase();

                                // Filtrar el array original
                                const filtered = originalRows.filter(row => {
                                    const cells = row.cells;
                                    const rTipo = row.getAttribute('data-tipo');
                                    const tUser = cells[1].innerText.toLowerCase();
                                    const tAcc = cells[2].innerText.toLowerCase();
                                    const tRes = cells[3].innerText.toLowerCase();
                                    const tDate = cells[4].innerText.split(' ')[0]; // Solo fecha, ignorar hora si existe
                                    const tComentario = cells[5].innerText.toLowerCase();

                                    // Lógica de validación
                                    const matchTipo = !fTipo || rTipo === fTipo;
                                    const matchUser = !fUser || tUser === fUser;
                                    const matchAcc = !fAcc || tAcc === fAcc;
                                    const matchRes = !fRes || tRes === fRes;
                                    const matchText = !fText || tComentario.includes(fText);

                                    let matchDate = true;
                                    if (fStart && tDate < fStart) matchDate = false;
                                    if (fEnd && tDate > fEnd) matchDate = false;

                                    return matchTipo && matchUser && matchAcc && matchRes && matchDate && matchText;
                                });

                                // RE-RENDERIZADO
                                // 1. Destruir tabla actual
                                dataTable.destroy();

                                // 2. Limpiar e insertar nuevas filas clonadas
                                const tbody = myTable.querySelector("tbody");
                                tbody.innerHTML = "";
                                filtered.forEach(row => {
                                    tbody.appendChild(row.cloneNode(true));
                                });

                                // 3. Reiniciar librería con los nuevos datos
                                dataTable = new DataTable(myTable, {
                                    perPage: 25,
                                    searchable: false
                                });
                            }

                            // 5. ESCUCHADORES DE EVENTOS
                            const inputs = ['filtroTipo', 'filtroUsuario', 'filtroAccion', 'filtroResultado', 'fechaInicio', 'fechaFin'];
                            inputs.forEach(id => {
                                document.getElementById(id).addEventListener('change', filterData);
                            });
                            document.getElementById('filtroTexto').addEventListener('input', filterData);

                            // Botón Limpiar
                            document.getElementById('btnLimpiarFiltros').addEventListener('click', function() {
                                inputs.forEach(id => document.getElementById(id).value = "");
                                document.getElementById('filtroTexto').value = "";

                                dataTable.destroy();
                                const tbody = myTable.querySelector("tbody");
                                tbody.innerHTML = "";
                                originalRows.forEach(row => tbody.appendChild(row.cloneNode(true)));

                                dataTable = new DataTable(myTable, {
                                    perPage: 25,
                                    searchable: false
                                });
                            });
                        });
                    </script>

                </div>

                <!--  fin datos historico de gestiones -->

                <!-- Pagos registrados SEGAC -->

                <div class="tab-pane fade" id="pagseg" role="tabpanel">
                    <div class="table-responsive">
<table class="table table-sm">
                        <thead>
                            <tr class="table-light">
                                <th></th>
                                <th>MONTO</th>
                                <th>FECHA</th>
                                <th>FOLIO</th>
                                <th>CUENTA</th>
                                <th>TIPO PAGO</th>
                                <th>ESTATUS</th>
                                <th>PRÓXIMO PAGO</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $usuarioActual = $_SESSION['usuario'];
                            $ref = mysqli_query($conexion, "
                                SELECT v.*, 
                                       PP.fecha_pp AS fecha_proximo_pago,
                                       PP.monto_pp AS monto_proximo_pago
                                FROM vistahiseg v
                                LEFT JOIN PAGOS_PENDIENTES PP ON PP.id_pago_segac = v.id_pago
                                WHERE v.expediente_cu='$expediente' 
                                ORDER BY v.fecha_ps DESC
                            ");
                            while ($pagseg = mysqli_fetch_assoc($ref)) {
                                // Verificar el usuario y el estatus
                                if ($usuarioActual === 'HEMJ870304' || $usuarioActual === 'HEMR890328') {
                            ?>
                                    <tr>
                                        <td>
                                            <?php if ($_SESSION['rol'] == 1) { ?>
                                                <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#eliminarpago<?php echo $pagseg['id_pago']; ?>">
                                                    <span class="material-symbols-outlined">delete</span>
                                                </button>

                                            <?php }
                                            include("editar_pag.php");
                                            if ($pagseg['estatus_ps'] !== 'Validado') { ?>
                                                <button type="button" class="btn btn-warning  m-2" data-bs-toggle="modal" data-bs-target="#editarpag<?php echo $pagseg['id_pago'];  ?>">
                                                    Editar
                                                </button>
                                            <?php } ?>
                                        </td>
                                        <td><?php echo $pagseg['monto_ps'] !== null ? '$' . number_format($pagseg['monto_ps'], 2, '.', ',') : ''; ?></td>
                                        <td><?php echo $pagseg['fecha_ps']; ?></td>
                                        <td><?php echo $pagseg['folio_ps']; ?></td>
                                        <td><?php echo $pagseg['cuenta_pago_ps']; ?></td>
                                        <td><?php echo $pagseg['tipo_pago']; ?></td>
                                        <td><?php echo $pagseg['estatus_ps']; ?></td>
                                        <td>
                                            <?php if (!empty($pagseg['fecha_proximo_pago']) && $pagseg['monto_proximo_pago'] > 0): ?>
                                                <span class="badge bg-info text-dark d-block mb-1">
                                                    <i class="bi bi-calendar-check"></i>
                                                    <?php echo date('d/m/Y', strtotime($pagseg['fecha_proximo_pago'])); ?>
                                                </span>
                                                <span class="fw-bold text-success small">
                                                    $<?php echo number_format($pagseg['monto_proximo_pago'], 2, '.', ','); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            if ($pagseg['estatus_ps'] !== 'Validado' && ($_SESSION['rol'] == 1 || $usuarioActual === 'HEMJ870304')) { // verifica si estatus esta "validado"
                                            ?>

                                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#validarpago<?php echo $pagseg['id_pago']; ?>">Validar</button>

                                            <?php } ?>
                                        </td>
                                    </tr>
                                    <!-- Modal de validar pago -->
                                    <div class="modal fade" tabindex="-1" id="validarpago<?php echo $pagseg['id_pago']; ?>">
                                        <div class="modal-dialog modal-dialog-scrollable">
                                            <div class="modal-content shadow-lg border-0">
                                                <div class="modal-header bg-success text-white">
                                                    <h5 class="modal-title" id="validaModalLabel"><i class="bi bi-check-circle"></i> Validar Pago - <span class="text-light">' . htmlspecialchars($datos["nombre_cu"] ?? "") . '</span></h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body bg-light">
                                                    <p class="mb-1">¿Estás seguro de que deseas validar este pago?</p>
                                                    <small class="text-muted">Verifica que el comprobante sea correcto. Una vez validado, se reflejará como ingreso confirmado.</small>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
                                                    <a href="../../app/clients/valida_pag.php?id=<?php echo $pagseg['id_pago']; ?>" class="link">
                                                        <button type="button" class="btn btn-success px-4">Sí, Validar</button>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal de eliminar pago -->
                                    <div class="modal" tabindex="-1" id="eliminarpago<?php echo $pagseg['id_pago']; ?>">
                                        <div class="modal-dialog modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">¿Desea eliminar este pago? - <span class="text-primary">' . htmlspecialchars($datos["nombre_cu"] ?? "") . '</span></h5>
                                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    Si lo elimina no podrá recuperar la información.
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                                    <?php
                                                    if ($pagseg['estatus_ps'] !== 'Validado' || $_SESSION['rol'] == 1) { ?>
                                                        <a href="../../app/clients/del_pag.php?id=<?php echo $pagseg['id_pago']; ?>" class="link">
                                                            <button type="button" class="btn btn-danger">Eliminar</button>
                                                        </a>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Fin modal de eliminar pago -->
                                <?php
                                } else if ($usuarioActual != 'HEMJ870304') {
                                ?>
                                    <tr>
                                        <td>

                                        </td>
                                        <td><?php echo '$' . number_format($pagseg['monto_ps'], 2, '.', ','); ?></td>
                                        <td><?php echo $pagseg['fecha_ps']; ?></td>
                                        <td><?php echo $pagseg['folio_ps']; ?></td>
                                        <td><?php echo $pagseg['cuenta_pago_ps']; ?></td>
                                        <td><?php echo $pagseg['tipo_pago']; ?></td>
                                        <td><?php echo $pagseg['estatus_ps']; ?></td>
                                        <td>
                                            <?php if (!empty($pagseg['fecha_proximo_pago']) && $pagseg['monto_proximo_pago'] > 0): ?>
                                                <span class="badge bg-info text-dark d-block mb-1">
                                                    <i class="bi bi-calendar-check"></i>
                                                    <?php echo date('d/m/Y', strtotime($pagseg['fecha_proximo_pago'])); ?>
                                                </span>
                                                <span class="fw-bold text-success small">
                                                    $<?php echo number_format($pagseg['monto_proximo_pago'], 2, '.', ','); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>

                                        </td>
                                    </tr>
                                <?php

                                }
                            } // Cierre del while
                            ?>
                        </tbody>
                    </table>
</div>
                </div>

                <!-- fin de PAGOS REGISTRADOS SEGAC-->



                <!-- INICIO PROCESO PARA DEMANDAS -->
                <?php if (in_array((int)$_SESSION['rol'], [1, 7, 8])) { ?>
                <div class="tab-pane fade" id="demandas" role="tabpanel">
                        <div class="table-responsive">
<table class="table table-sm" id="ges-tab">
                            <tbody>
                                <?php
                                $demandamOne = [];
                                $demandamTwo = [];
                                $demandamThree = [];
                                $demandamFour = [];
                                $demandamACT = [];

                                $valida_one = mysqli_query($conexion, "SELECT * FROM VISTA_DEMANDAS_P WHERE expediente_cu='$expediente' ORDER BY FECHA_INP_USUARIO DESC");
                                $flag_one = mysqli_fetch_assoc($valida_one);

                                $demandaEnProceso = false;

                                if (isset($flag_one['FLAG_ONE']) && $flag_one['FLAG_ONE'] === 'En proceso') {
                                    $demOne = mysqli_query($conexion, "SELECT * FROM VISTA_DEMANDAS_P WHERE expediente_cu='$expediente' ORDER BY FECHA_INP_USUARIO DESC");
                                    $demandamOne = mysqli_fetch_assoc($demOne);
                                    $demandaEnProceso = true;
                                }

                                $valida_two = mysqli_query($conexion, "SELECT * FROM VISTA_DEMANDAS_P2 WHERE expediente_cu='$expediente' ORDER BY FECHA_INP_USUARIO DESC");
                                $flag_two = mysqli_fetch_assoc($valida_two);

                                if (isset($flag_two['FLAG_TWO']) && $flag_two['FLAG_TWO'] === 'En proceso') {
                                    $demTwo = mysqli_query($conexion, "SELECT * FROM VISTA_DEMANDAS_P2 WHERE expediente_cu='$expediente' ORDER BY FECHA_INP_USUARIO DESC");
                                    $demandamTwo = mysqli_fetch_assoc($demTwo);
                                }

                                $valida_three = mysqli_query($conexion, "SELECT * FROM VISTA_DEMANDAS_P3 WHERE expediente_cu='$expediente' ORDER BY FECHA_INP_USUARIO DESC");
                                $flag_three = mysqli_fetch_assoc($valida_three);

                                if (isset($flag_three['FLAG_THREE']) && $flag_three['FLAG_THREE'] === 'En proceso') {
                                    $demThree = mysqli_query($conexion, "SELECT * FROM VISTA_DEMANDAS_P3 WHERE expediente_cu='$expediente' ORDER BY FECHA_INP_USUARIO DESC");
                                    $demandamThree = mysqli_fetch_assoc($demThree);
                                }

                                $valida_four = mysqli_query($conexion, "SELECT * FROM VISTA_DEMANDAS_P4 WHERE expediente_cu='$expediente' ORDER BY FECHA_INP_USUARIO DESC");
                                $flag_four = mysqli_fetch_assoc($valida_four);

                                if (isset($flag_four['FLAG_FOUR']) && $flag_four['FLAG_FOUR'] === 'En proceso') {
                                    $demFour = mysqli_query($conexion, "SELECT * FROM VISTA_DEMANDAS_P4 WHERE expediente_cu='$expediente' ORDER BY FECHA_INP_USUARIO DESC");
                                    $demandamFour = mysqli_fetch_assoc($demFour);
                                }

                                $valida_act = mysqli_query($conexion, "SELECT * FROM VISTA_DEMANDAS_PACT WHERE expediente_cu='$expediente' ORDER BY FECHA_INP_USUARIO DESC");
                                $flag_act = mysqli_fetch_assoc($valida_act);

                                if (isset($flag_act['FLAG_ACT']) && $flag_act['FLAG_ACT'] === 'En proceso') {
                                    $demACT = mysqli_query($conexion, "SELECT * FROM VISTA_DEMANDAS_PACT WHERE expediente_cu='$expediente' ORDER BY FECHA_INP_USUARIO DESC");
                                    $demandamACT = mysqli_fetch_assoc($demACT);
                                }
                                ?>

                                <div class="row">
                                    <div>
                                        <?php if (in_array((int)$_SESSION['rol'], [1, 7, 8])  ) { ?>
                                            <button type="button" class="btn btn-success" data-bs-toggle="offcanvas" href="#intereses" role="button" aria-controls="offcanvasExample">
                                                Cálculo de intereses
                                            </button>
                                        <?php } ?>
                                    </div>
                                </div>

                                <div class="mt-3 col-auto">
                                    <?php if (in_array((int)$_SESSION['rol'], [1, 7]) ) { ?>
                                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#actualizarProcesoUno<?php echo $demandamOne['ID_DEMANDA'] ?? ''; ?>">
                                            Actualizar Proceso 1
                                        </button>
                                    <?php } ?>
                                    <?php include('act_dem_one.php'); ?>
                                </div>

                                <div class="row mt-3">

                                    <div class="col-12 col-md-4">
                                        <p><strong>TIPO PROCEDIMIENTO: </strong><?php echo $demandamOne['TIPO_PROCEDIMIENTO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>PROCESO: </strong><?php echo $demandamOne['PROCESO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>FECHA DE INGRESO: </strong><?php echo $demandamOne['FECHA_DE_INGRESO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>JUZGADO DE INGRESO: </strong><?php echo $demandamOne['JUZGADO_DE_INGRESO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>ACTOR: </strong><?php echo $demandamOne['ACTOR_DEM'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p class="text-danger">
                                            <strong>No. EXPEDIENTE: </strong><?php echo $demandamOne['EXPEDIENTE'] ?? ''; ?>
                                        </p>
                                        <br>
                                    </div>

                                    <div class=" col-sm-4">
                                        <p><strong>LUGAR DE INGRESO: </strong><?php echo $demandamOne['LUGAR_DE_INGRESO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>LICENCIADO A CARGO: </strong><?php echo $demandamOne['LIC_A_CARGO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p class="text-danger">
                                            <strong>No. EXHORTO: </strong><?php echo $demandamTwo['EXPEDIENTE_EXHORTO'] ?? ''; ?>
                                        </p>
                                        <br>
                                    </div>


                                    <div class="col-12 col-md-4">
                                        <p><strong>FECHA DE AUDICENCIA: </strong><?php echo $demandamOne['FECHA_AUDICENCIA'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>HORA DE AUDICENCIA: </strong><?php echo $demandamOne['HORA_JA'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>ABOGADO ASIGNADO: </strong><?php echo $demandamOne['ABOGADO_ASIGNADO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>DIRECCION DEL ESCRITO: </strong><?php echo $demandamOne['DIRECCION_ESCRITO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>VALOR DEL PAGARE: </strong><?php echo $demandamOne['VALOR_PAGARE'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>FECHA VENCIMIENTO DEL PAGARE: </strong><?php echo $demandamOne['FECHA_VENC_PAGARE'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>PERSONA AUTORIZADA: </strong><?php echo $demandamOne['P_AUT'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>FECHA FIRMA DEL PAGARE: </strong><?php echo $demandamOne['FECHA_FIRMA_PAGARE'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>INTERES MORATORIO: </strong><?php echo $demandamOne['INTERES_MORATORIO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>INTERES ORDINARIO: </strong><?php echo $demandamOne['INTERES_ORDINARIO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>FECHA ENDOSO DEL PAGARE: </strong><?php echo $demandamOne['FECHA_ENDOSO_PAG'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>FECHA ENDOSO DEL PROPIETARIO: </strong><?php echo $demandamOne['FECHA_ENDOSO_PROP'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>BENEFICIARIO DEL ENDOSO: </strong><?php echo $demandamOne['BENEFICIARIO_ENDOSO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>TIPO ENDOSO: </strong><?php echo $demandamOne['TIPO_ENDOSO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>FECHA DE PROXIMA REVISION PROCESO 1: </strong><?php echo $demandamOne['FECHA_PROX_REVISION_P1'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>COMENTARIOS: </strong><?php echo $demandamOne['COMENTARIOS_DEM1'] ?? ''; ?></p><br>
                                    </div>

                                </div>

                                <hr>

                                <div class="col-auto">
                                    <?php if (in_array((int)$_SESSION['rol'], [1, 7]) ) { ?>
                                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#actualizarProcesoDos<?php echo $demandamTwo['ID_DEMANDA'] ?? ''; ?>">
                                            Actualizar Proceso 2
                                        </button>
                                    <?php } ?>
                                    <?php include('act_dem_two.php'); ?>
                                </div>


                                <!-- Datos de demandamTwo -->
                                <div class="row mt-3">

                                    <div class="col-12 col-md-4">
                                        <p><strong>PREVIENE: </strong><?php echo $demandamTwo['PREVIENE'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>CAUSA: </strong><?php echo $demandamTwo['CAUSA'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>EXHORTO: </strong><?php echo $demandamTwo['EXHORTO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>No. EXHORTO: </strong><?php echo $demandamTwo['EXPEDIENTE_EXHORTO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>LUGAR: </strong><?php echo $demandamTwo['LUGAR'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>JUZGADO: </strong><?php echo $demandamTwo['JUZGADO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>FECHA INGRESO EXHORTO: </strong><?php echo $demandamTwo['FECHA_IN_EXHORTO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>FECHA FIN EXHORTO: </strong><?php echo $demandamTwo['FIN_EXHORTO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>FECHA RESPUESTA CAUSA: </strong><?php echo $demandamTwo['FECHA_RESPUESTA_CAUSA'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>COMENTARIOS: </strong><?php echo $demandamTwo['COMENTARIO_DEM'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>FECHA CEDULA: </strong><?php echo $demandamTwo['FECHA_CEDULA'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>FECHA CITA FOLIO: </strong><?php echo $demandamTwo['FECHA_CITA_FOLIO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>FOLIO CITA: </strong><?php echo $demandamTwo['FOLIO_CITA'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>FECHA DE PROXIMA REVISION PROCESO 2: </strong><?php echo $demandamTwo['FECHA_PROX_REVISION_P2'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>COMENTARIOS: </strong><?php echo $demandamTwo['COMENTARIOS_DEM2'] ?? ''; ?></p><br>
                                    </div>

                                </div>


                                <hr>

                                <!-- Datos de demandamACT -->
                                <?php if (in_array((int)$_SESSION['rol'], [1, 7])    ) { ?>


                                    <div class="col-auto">
                                        <?php if (in_array((int)$_SESSION['rol'], [1, 7]) ) { ?>
                                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#actualizarProcesoTres<?php echo $demandamACT['ID_DEMANDA'] ?? ''; ?>">
                                                Actualizar Proceso 3
                                            </button>
                                        <?php } ?>
                                        <?php include('act_dem_datos_actu.php'); ?>
                                    </div>

                                    <div class="row mt-3">

                                        <div class="col-12 col-md-4">
                                            <p><strong>NOMBRE ACTUARIO: </strong><?php echo $demandamACT['NOMBRE_ACTUARIO'] ?? ''; ?></p><br>
                                        </div>

                                        <div class="col-12 col-md-4">
                                            <p><strong>TELEFONO ACTUARIO: </strong><?php echo $demandamACT['TELEFONO_ACTUARIO'] ?? ''; ?></p><br>
                                        </div>

                                        <div class="col-12 col-md-4">
                                            <p><strong>FECHA CITA: </strong><?php echo $demandamACT['FECHA_CITA'] ?? ''; ?></p><br>
                                        </div>

                                        <div class="col-12 col-md-4">
                                            <p><strong>HORA: </strong><?php echo $demandamACT['HORA'] ?? ''; ?></p><br>
                                        </div>

                                        <div class="col-12 col-md-4">
                                            <p><strong>FECHA RESPUESTA CITA: </strong><?php echo $demandamACT['FECHA_RESPUESTA_CITA'] ?? ''; ?></p><br>
                                        </div>

                                        <div class="col-12 col-md-4">
                                            <p><strong>FECHA DE PROXIMA REVISION PROCESO 3: </strong><?php echo $demandamACT['FECHA_PROX_REVISION_PACT'] ?? ''; ?></p><br>
                                        </div>
                                    </div>


                                    <hr>
                                <?php } ?>

                                <div class="col-auto">
                                    <?php if (in_array((int)$_SESSION['rol'], [1, 7]) ) { ?>
                                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#actualizarProcesoCuatro<?php echo $demandamThree['ID_DEMANDA'] ?? ''; ?>">
                                            Actualizar Proceso 4
                                        </button>
                                    <?php } ?>
                                    <?php
                                    include('act_dem_three.php');
                                    ?>
                                </div>

                                <!-- Datos de demandamThree -->
                                <div class="row mt-3">

                                    <div class="col-12 col-md-4">
                                        <p><strong>NOTIFICADO: </strong><?php echo $demandamThree['NOTIFICADO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>CAUSA: </strong><?php echo $demandamThree['CAUSA'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>CARTA CONTACTO: </strong><?php echo $demandamThree['CARTA_CONTACTO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>ACUERDO CON EL ACTUARIO: </strong><?php echo $demandamThree['ACUERDO_ACTUARIO'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>FECHA DE PROXIMA REVISION PROCESO 4: </strong><?php echo $demandamThree['FECHA_PROX_REVISION_P3'] ?? ''; ?></p><br>
                                    </div>

                                </div>


                                <hr>

                                <div class="col-auto">
                                    <?php if (in_array((int)$_SESSION['rol'], [1, 7]) ) { ?>
                                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#actualizarProcesoCinco<?php echo $demandamFour['ID_DEMANDA'] ?? ''; ?>">
                                            Actualizar Proceso 5
                                        </button>
                                    <?php } ?>
                                    <?php
                                    include('act_dem_four.php');
                                    ?>
                                </div>

                                <!-- Datos de demandamFour -->
                                <div class="row mt-3">

                                    <div class="col-12 col-md-4">
                                        <p><strong>CONTESTA EN 8 DIAS: </strong><?php echo $demandamFour['CONTESTA_EN_8_DIAS'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>ACCION: </strong><?php echo $demandamFour['ACCION'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>FECHA DE PUBLICACION: </strong><?php echo $demandamFour['FECHA_PUBLICACION'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>FECHA PROMOCION POR REBELDIA: </strong><?php echo $demandamFour['FECHA_PROM_REB'] ?? ''; ?></p><br>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <p><strong>FECHA DE PROXIMA REVISION PROCESO 5: </strong><?php echo $demandamFour['FECHA_PROX_REVISION_P4'] ?? ''; ?></p><br>
                                    </div>

                                </div>

                            </tbody>
                        </table>
                    </div>
                </div>
                <?php } ?>


                <!-- FIN PROCESO PARA DEMANDA -->


                <!-- datos historico de busquedas -->
                <div class="tab-pane fade " id="busquedas" role="tabpanel">



                    <div class="">
                        <div class="table-responsive">
<table class="table  table-bordered" id="bsq-tab">
                            <thead>
                                <tr>
                                    <th>Acciones</th>
                                    <th>Usuario</th>
                                    <th>Resultado</th>
                                    <th>Institución</th>
                                    <th>Empresa</th>
                                    <th>Fecha alta</th>
                                    <th>Fecha baja</th>
                                    <th>Salario diario</th>
                                    <th>Salario mensual</th>
                                    <th>Entidad</th>
                                    <th>Horario</th>
                                    <th>Dirección</th>
                                    <th>Teléfono</th>
                                    <th>Extensión</th>
                                    <th>Correo</th>
                                    <th>Curp</th>
                                    <th>Nss</th>
                                    <th>Beneficiario</th>
                                    <th>Fecha</th>
                                    <th>Comentario</th>
                                    <th>Link</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $bs = mysqli_query($conexion, "SELECT * FROM vistabusquedas WHERE expediente_cu='$expediente' 
            ORDER BY fecha_bsq  DESC ");
                                while ($busqueda = mysqli_fetch_assoc($bs)) {
                                ?>
                                    <tr>

                                        <td>

                                            <?php if ($_SESSION['rol'] == 4 || in_array((int)$_SESSION['rol'], [1, 7])): ?>
                                                <button type="button" class="btn btn-warning  m-2" data-bs-toggle="modal" data-bs-target="#actualizarbsq<?php echo $busqueda['id_busqueda'];  ?>">
                                                    Actualizar
                                                </button>
                                            <?php endif; ?>

                                            <br>

                                            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#especial<?php echo $busqueda['id_busqueda'];  ?>">
                                                Especial
                                            </button>

                                            <?php include('actualizar_bsq.php');
                                            include('especial_agregar.php');
                                            ?>

                                        </td>
                                        <td><?php echo $busqueda['usuario']; ?> </td>
                                        <td><?php echo $busqueda['clave_re']; ?> </td>
                                        <td><?php echo $busqueda['institucion_bsq']; ?> </td>
                                        <td> <?php echo $busqueda['compania_bsq']; ?></td>
                                        <td>
                                            <?php
                                            if ($busqueda['fecha_alta_bsq'] == '0000-00-00') { ?>
                                            <?php } else {
                                                echo $busqueda['fecha_alta_bsq'];
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            if ($busqueda['fecha_baja_bsq'] == '0000-00-00') { ?>

                                            <?php } else {
                                                echo $busqueda['fecha_baja_bsq'];
                                            }
                                            ?>
                                        </td>
                                        <td><?php echo "$" . $busqueda['salario_diario_bsq']; ?> </td>
                                        <td><?php echo "$" . $busqueda['salario_mensual_bsq']; ?> </td>
                                        <td><?php echo $busqueda['entidad']; ?> </td>
                                        <td><?php echo $busqueda['horario_bsq']; ?> </td>
                                        <td><?php echo $busqueda['calle_bsq'] . "," . $busqueda['num_ext_bsq'] . "," . $busqueda['num_int_bsq'] . "," . $busqueda['colonia_bsq'] . "," . $busqueda['cp_bsq'] . "," . $busqueda['municipio_bsq'] . "," . $busqueda['estado_bsq']; ?> </td>
                                        <td><?php echo $busqueda['telefono1_bsq'] . "  " . $busqueda['telefono2_bsq'] . "  " . $busqueda['telefono3_bsq'] . "  " . $busqueda['telefono4_bsq'] . "  " . $busqueda['telefono5_bsq'] . "  " . $busqueda['telefono6_bsq'] . "  " . $busqueda['telefono7_bsq'] . "  " . $busqueda['telefono8_bsq'] . "  " . $busqueda['telefono9_bsq'] . "  ---------- TELEFONOS ADICIONALES:" . $busqueda['telefono10_bsq']; ?></td>
                                        <td> <?php echo $busqueda['extencion_bsq']; ?> </td>
                                        <td><?php echo $busqueda['correo_bsq']; ?></td>
                                        <td><?php echo $busqueda['curp_bsq']; ?></td>
                                        <td> <?php echo $busqueda['nss_bsq']; ?></td>
                                        <td><?php echo $busqueda['beneficiario1_bsq'] . "  " . $busqueda['beneficiario2_bsq'] . "  " . $busqueda['beneficiario3_bsq'] . "  " . $busqueda['beneficiario4_bsq'] . "  " . $busqueda['beneficiario5_bsq']; ?></td>
                                        <td><?php echo $busqueda['fecha_bsq']; ?></td>
                                        <td><?php echo $busqueda['comentario_bsq']; ?></td>
                                        <td><?php echo $busqueda['link']; ?> </td>
                                    <?php  } ?>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> <!-- end tab-pane busquedas -->

            <script>
                var myTable = document.querySelector("#bsq-tab");
                var dataTable = new DataTable(myTable, {
                    perPage: 25, // Establezca el número de datos por página a 25
                });
            </script>
            <!--  FINAL DE LA  TABLA BSQ -->
            <!--  fin datos historico de busquedas-->

                    <!-- Datos Línea de Tiempo -->
                    <div class="tab-pane fade" id="lineatiempo" role="tabpanel">
                        <?php include("lineatiempo.php"); ?>
                    </div>
                    <!-- fin Línea de Tiempo -->
                </div>
                <!--  consultas generadas por el buscador-->
                <!-- fin menu  donde se muestra las diferentes consultas como resultado -->

        <?php
            //fin de la condicional isset[post] 
        }
    }
        ?>
</section>


<script>
    document.addEventListener('DOMContentLoaded', function() {

        const btnGenerarDoc = document.getElementById('btnGenerarDoc');

        if (btnGenerarDoc) {
            btnGenerarDoc.addEventListener('click', function() {

                let numExpediente = (this.getAttribute('data-expediente') || '').trim();
                let numExpedienteInterno = (this.getAttribute('data-expediente-interno') || '').trim();
                let idCuenta = (this.getAttribute('data-id-cuenta') || '').trim();
                let nombreDemandado = (this.getAttribute('data-demandado') || '').trim();
                let preEstado = (this.getAttribute('data-estado') || '').trim();
                let preMunicipio = (this.getAttribute('data-municipio') || '').trim();
                let preIdJuzgado = (this.getAttribute('data-id-juzgado') || '').trim();

                Swal.fire({
                    title: 'Datos para la Promoción',
                    width: '800px', // Hacemos la ventana más ancha para que quepan los 3 selects en fila
                    html: `
                    <form id="formDocumento" class="text-start" style="font-size: 14px;">
                        <div class="row"> 
                            <div class="col-md-4 mb-2">
                                <label class="form-label mb-0 fw-bold">Estado:</label>
                                <select id="f_estado" class="form-select form-select-sm"><option value="">Cargando...</option></select>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="form-label mb-0 fw-bold">Municipio:</label>
                                <select id="f_municipio" class="form-select form-select-sm" disabled><option value="">Selecciona</option></select>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="form-label mb-0 fw-bold">Juzgado:</label>
                                <select id="f_juzgado" class="form-select form-select-sm" disabled><option value="">Selecciona</option></select>
                            </div>
                            <div class="col-md-12 mb-2">
                                <label class="form-label mb-0 fw-bold">Actor:</label>
                                <select id="f_actor" class="form-select form-select-sm">
                                    <option value="JOSE HERNANDEZ MORENO">JOSE HERNANDEZ MORENO</option>
                                    <option value="APOYO ECONÓMICO FAMILIAR, S.A. DE C.V., SOFOM, E.N.R.">APOYO ECONÓMICO FAMILIAR, S.A. DE C.V., SOFOM, E.N.R.</option>
                                    <option value="RUBEN HERNANDEZ MORENO">RUBEN HERNANDEZ MORENO</option>
                                    <option value="JORGE EMERSON COLIN FIERRO">JORGE EMERSON COLIN FIERRO</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label mb-0 fw-bold">Demandado:</label>
                                <input type="text" id="f_demandado" class="form-control form-control-sm" value="${nombreDemandado}">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="form-label mb-0 fw-bold">Tipo:</label>
                                <select id="f_tipo_expediente" class="form-select form-select-sm">
                                    <option value="EXPEDIENTE">EXPEDIENTE</option>
                                    <option value="EXHORTO">EXHORTO</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="form-label mb-0 fw-bold">Número:</label>
                                <input type="text" id="f_expediente" class="form-control form-control-sm" value="${numExpediente}">
                            </div>
                            <div class="col-md-12 mb-2">
                                <label class="form-label mb-0 fw-bold">Nombre del Promovente:</label>
                                <select id="f_promovente" class="form-select form-select-sm">
                                    <option value="JOSE HERNANDEZ MORENO">JOSE HERNANDEZ MORENO</option>
                                    <option value="APOYO ECONÓMICO FAMILIAR, S.A. DE C.V., SOFOM, E.N.R.">APOYO ECONÓMICO FAMILIAR, S.A. DE C.V., SOFOM, E.N.R.</option>
                                    <option value="RUBEN HERNANDEZ MORENO">RUBEN HERNANDEZ MORENO</option>
                                    <option value="ALMA ROSA ALVAREZ SANTIAGO">ALMA ROSA ALVAREZ SANTIAGO</option>
                                    <option value="JAVIER ALPIZAR CERVANTES">JAVIER ALPIZAR CERVANTES</option>
                                    <option value="BRAULIO ALPIZAR CASTILLO">BRAULIO ALPIZAR CASTILLO</option>
                                    <option value="ESTHER MARGARITA PEREZ GONZALEZ">ESTHER MARGARITA PEREZ GONZALEZ</option>
                                    <option value="JOHAN LEONARDO JIMÉNEZ CARMONA">JOHAN LEONARDO JIMÉNEZ CARMONA</option>
                                    <option value="JORGE EMERSON COLIN FIERRO">JORGE EMERSON COLIN FIERRO</option>
                                    <option value="JOSE JULIO PEREZ OLIVARES">JOSE JULIO PEREZ OLIVARES</option>
                                </select>
                            </div>

                            <div class="col-md-12 mb-2">
                                <label class="form-label mb-0 fw-bold">Carácter / Personalidad:</label>
                                <select id="f_caracter" class="form-select form-select-sm">
                                    <option value="Endosatario en procuración">Endosatario en procuración</option>
                                    <option value="Beneficiario">Beneficiario</option>
                                    <option value="Apoderado legal">Apoderado legal</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-2">
                                <label class="form-label mb-0 fw-bold">Petición Principal (Vengo a...):</label>
                                <textarea id="f_peticion" class="form-control form-control-sm" rows="2"></textarea>
                            </div>
                        </div>
                    </form>
                    `,
                    showCancelButton: true,
                    confirmButtonColor: '#198754', // Verde Bootstrap para confirmar
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Generar y Descargar',
                    cancelButtonText: 'Cancelar',

                    // --- AQUÍ EMPIEZA LA MAGIA DE CARGAR LOS SELECTS (didOpen) ---
                    // --- AQUÍ EMPIEZA LA MAGIA DE CARGAR LOS SELECTS (didOpen) ---
                    didOpen: () => {
                        const estadoSelect = document.getElementById("f_estado");
                        const municipioSelect = document.getElementById("f_municipio");
                        const juzgadoSelect = document.getElementById("f_juzgado");

                        // 1. Cargar Estados
                        fetch("../../app/clients/get_estados.php")
                            .then(res => res.json())
                            .then(estados => {
                                let opciones = '<option value="">Selecciona</option>';
                                estados.forEach(estado => {
                                    opciones += `<option value="${estado}">${estado}</option>`;
                                });
                                estadoSelect.innerHTML = opciones;

                                // Si hay un estado pre-cargado, lo seleccionamos a la fuerza y cargamos sus municipios
                                if (preEstado) {
                                    estadoSelect.value = preEstado;
                                    cargarMunicipios(preEstado);
                                }
                            })
                            .catch(err => console.error("Error cargando estados:", err));

                        estadoSelect.addEventListener("change", function() {
                            cargarMunicipios(this.value);
                        });

                        // 2. Cargar Municipios
                        function cargarMunicipios(estado) {
                            municipioSelect.disabled = true;
                            juzgadoSelect.disabled = true;
                            municipioSelect.innerHTML = '<option value="">Cargando...</option>';
                            juzgadoSelect.innerHTML = '<option value="">Selecciona un municipio</option>';

                            if (estado) {
                                fetch(`../../app/clients/get_municipios.php?estado=${encodeURIComponent(estado)}`)
                                    .then(res => res.json())
                                    .then(municipios => {
                                        municipioSelect.disabled = false;
                                        let opciones = '<option value="">Selecciona</option>';
                                        municipios.forEach(m => {
                                            opciones += `<option value="${m}">${m}</option>`;
                                        });
                                        municipioSelect.innerHTML = opciones;

                                        // Si hay municipio pre-cargado y coincide el estado, seleccionamos y cargamos juzgados
                                        if (preMunicipio && estado === preEstado) {
                                            municipioSelect.value = preMunicipio;
                                            cargarJuzgados(estado, preMunicipio);
                                        }
                                    });
                            }
                        }

                        municipioSelect.addEventListener("change", function() {
                            cargarJuzgados(estadoSelect.value, this.value);
                        });

                        // 3. Cargar Juzgados
                        function cargarJuzgados(estado, municipio) {
                            juzgadoSelect.disabled = true;
                            juzgadoSelect.innerHTML = '<option value="">Cargando...</option>';

                            if (municipio) {
                                fetch(`../../app/clients/get_juzgados.php?estado=${encodeURIComponent(estado)}&municipio=${encodeURIComponent(municipio)}`)
                                    .then(res => res.json())
                                    .then(juzgados => {
                                        juzgadoSelect.disabled = false;
                                        let opciones = '<option value="">Selecciona</option>';
                                        juzgados.forEach(j => {
                                            opciones += `<option value="${j.id}">${j.nombre}</option>`;
                                        });
                                        juzgadoSelect.innerHTML = opciones;

                                        // Finalmente, si hay un juzgado pre-cargado, lo seleccionamos
                                        if (preIdJuzgado && municipio === preMunicipio) {
                                            juzgadoSelect.value = preIdJuzgado;
                                        }
                                    });
                            }
                        }
                    },
                    // --- FIN DE didOpen ---

                    // Esta función recolecta los datos justo cuando el usuario le da "Generar"
                    preConfirm: () => {
                        // Extraemos el TEXTO del juzgado seleccionado (El nombre), NO su ID numérico
                        const selectJuzgado = document.getElementById('f_juzgado');
                        const textoJuzgado = selectJuzgado.options[selectJuzgado.selectedIndex] ? selectJuzgado.options[selectJuzgado.selectedIndex].text : '';

                        const actor = document.getElementById('f_actor').value;
                        const demandado = document.getElementById('f_demandado').value;
                        const expediente = document.getElementById('f_expediente').value;
                        const tipo_expediente = document.getElementById('f_tipo_expediente').value;
                        const promovente = document.getElementById('f_promovente').value;
                        const caracter = document.getElementById('f_caracter').value;
                        const peticion = document.getElementById('f_peticion').value;

                        // Pequeña validación: Evitar que manden el formulario totalmente vacío o sin juzgado
                        if (!actor || !demandado || !peticion || textoJuzgado === "Selecciona" || textoJuzgado === "") {
                            Swal.showValidationMessage('Por favor llena todos los campos obligatorios (Actor, Demandado, Petición y Juzgado)');
                            return false;
                        }

                        // Empaquetamos todo en un objeto
                        return {
                            tipo_documento: 'promocion',
                            id_cuenta: idCuenta,
                            expediente_interno: numExpedienteInterno,
                            tipo_expediente: tipo_expediente,
                            juzgado: textoJuzgado, // Mandamos el nombre real
                            actor: actor,
                            demandado: demandado,
                            expediente: expediente,
                            promovente: promovente,
                            caracter: caracter,
                            peticion: peticion
                        };
                    }
                }).then((result) => {
                    if (result.isConfirmed) {

                        // Mostramos un mensaje de carga mientras PHP trabaja
                        Swal.fire({
                            title: 'Generando documento...',
                            text: 'Por favor espera un momento.',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        // se envian los datos de php
                        fetch('generar_documento.php', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify(result.value) // se envian los datos de los objetos
                            })
                            .then(response => {
                                if (!response.ok) throw new Error('Error al generar el documento');
                                return response.blob(); // se recibe archivo de datos binarios 
                            })
                            .then(blob => {
                                // Creamos un enlace temporal para forzar la descarga en el navegador
                                const url = window.URL.createObjectURL(blob);
                                const a = document.createElement('a');
                                a.style.display = 'none';
                                a.href = url;
                                // se le da nombre al archivo de descarga
                                a.download = `Promocion_${result.value.expediente_interno}_.docx`;
                                document.body.appendChild(a);
                                a.click();
                                window.URL.revokeObjectURL(url);

                                // Cerramos el mensaje de carga y mostramos éxito
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Documento generado',
                                    text: 'La descarga ha comenzado.',
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                Swal.fire('Error', 'Hubo un problema al generar el documento.', 'error');
                            });
                    }
                });
            });
        }
    });
</script>

<?php if (isset($_GET['seguimiento_id']) && is_numeric($_GET['seguimiento_id'])): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Esperamos a que los modales de bootstrap se inicialicen
    setTimeout(() => {
        const tareasModalEl = document.getElementById('tareas');
        if (tareasModalEl) {
            const tareaModal = new bootstrap.Modal(tareasModalEl);
            const tareaPreviaInput = document.getElementById('tarea_previa_id');
            const descInput = document.querySelector('input[name="descripcion_tarea"]');
            
            if (tareaPreviaInput) tareaPreviaInput.value = '<?= htmlspecialchars($_GET['seguimiento_id']) ?>';
            if (descInput) descInput.value = 'Seguimiento a Tarea #' + '<?= htmlspecialchars($_GET['seguimiento_id']) ?>' + ' - ';
            
            tareaModal.show();
        }
    }, 500); // Pequeño retraso para asegurar que jQuery/Bootstrap cargaron
});
</script>
<?php endif; ?>

<?php
include("../inc/scripts.php");
?>

