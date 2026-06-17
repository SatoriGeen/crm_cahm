<?php
    $id;
    $servername = "162.241.61.215";
    $username = "cahmcomm_admin";
    $password = "CAHMadmin2022";
    $dbname = "cahmcomm_db_cahm";
    
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Verificar conexión
    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }

    $sql = "SELECT COUNT(*) AS count_exorto FROM DEMANDAS_P WHERE FLAG_ONE = 'En proceso' AND id_cuenta = $id ";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $count_exorto = $row['count_exorto'];

        // Mostrar el botón del proceso 2 si hay datos en la columna EXORTO
        $mostrar_proceso2 = ($count_exorto > 0);
    } else {
        // por defecto, no mostrar el botón del proceso 2 si no hay resultados es decir, NOT NULL
        $mostrar_proceso2 = false;
    }

    $sql_previene = "SELECT COUNT(*) AS count_previene FROM DEMANDAS_P2 WHERE FLAG_TWO = 'En proceso' AND id_cuenta = $id";
    $result_previene = $conn->query($sql_previene);

    if ($result_previene->num_rows > 0) {
        $row_previene = $result_previene->fetch_assoc();
        $count_previene = $row_previene['count_previene'];

        // Mostrar el botón del proceso 3 si hay datos en la columna PREVIENE
        $mostrar_proceso3 = ($count_previene > 0);
    } else {
        // Por defecto, no mostrar el botón del proceso 3 si no hay resultados
        $mostrar_proceso3 = false;
    }

    $sql_cita = "SELECT COUNT(*) AS count_fecha FROM DEMANDAS_PACT WHERE FLAG_ACT = 'En proceso' AND id_cuenta = $id";
    $result_cita = $conn->query($sql_cita);

    if ($result_cita->num_rows > 0) {
        $row_cita = $result_cita->fetch_assoc();
        $count_cita = $row_cita['count_fecha'];

        // Mostrar el botón del proceso 3 si hay datos en la columna PREVIENE
        $mostrar_proceso4 = ($count_cita > 0);
    } else {
        // Por defecto, no mostrar el botón del proceso 3 si no hay resultados
        $mostrar_proceso4 = false;
    }

     $sql_notificado = "SELECT COUNT(*) AS count_notificado FROM DEMANDAS_P3 WHERE FLAG_THREE = 'En proceso' AND id_cuenta = $id";
     $result_notificado = $conn->query($sql_notificado);
 
     if ($result_notificado->num_rows > 0) {
         $row_notificado = $result_notificado->fetch_assoc();
         $count_notificado = $row_notificado['count_notificado'];
 
         // Mostrar el botón del proceso 4 si hay datos en la columna NOTIFICADO
         $mostrar_proceso5 = ($count_notificado > 0);
     } else {
         // Por defecto, no mostrar el botón del proceso 4 si no hay resultados
         $mostrar_proceso5 = false;
     }
?>

<div class="offcanvas offcanvas-start" tabindex="-1" id="demanda" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasExampleLabel">Proceso demanda</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="container mt-3">
            <div class="row mb-3">
                <div class="col-md-6 mb-3">
                    <button type="button" class="btn btn-warning w-100" data-bs-toggle="offcanvas" href="#demandaone" role="button" aria-controls="offcanvasExample">Proceso 1</button>
                </div>
                <?php if ($mostrar_proceso2): ?>
                    <div class="col-md-6 mb-3">
                        <button type="button" class="btn btn-warning w-100" data-bs-toggle="offcanvas" href="#demandatwo" role="button" aria-controls="offcanvasExample">Proceso 2</button>
                    </div>
                <?php endif; ?>
            </div>
            <div class="row mb-3">
                <?php if ($mostrar_proceso3): ?>
                    <div class="col-md-6 mb-3">
                        <button type="button" class="btn btn-warning w-100" data-bs-toggle="offcanvas" href="#demandafive" role="button" aria-controls="offcanvasExample">Proceso 3</button>
                    </div>
                <?php endif; ?>
                <?php if ($mostrar_proceso4): ?>
                    <div class="col-md-6 mb-3">
                        <button type="button" class="btn btn-warning w-100" data-bs-toggle="offcanvas" href="#demandathree" role="button" aria-controls="offcanvasExample">Proceso 4</button>
                    </div>
                <?php endif; ?>
            </div>
            <div class="row mb-3">
                <?php if ($mostrar_proceso5): ?>
                    <div class="col-md-6 mb-3">
                        <button type="button" class="btn btn-warning w-100" data-bs-toggle="offcanvas" href="#demandafour" role="button" aria-controls="offcanvasExample">Proceso 5</button>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php
            include("demanda_in_one.php");
            include("demanda_in_datos_act.php");
            include("demanda_in_two.php");
            include("demanda_in_three.php");
            include("demanda_in_four.php");
        ?>

    </div>
</div>