<div class="modal fade" id="pagDem<?php echo $row['id_cuenta']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Pagos realizados</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <?php

                $id = $row['id_cuenta'];
                $cons_DAT = "SELECT FECHA_DE_INGRESO FROM DATOS_CUENTAS WHERE id_cuenta = $id ORDER BY FECHA_DE_INGRESO DESC LIMIT 1";

                $resultado_DAT = mysqli_query($conexion, $cons_DAT);
                $fecha_INGRE = mysqli_fetch_assoc($resultado_DAT)['FECHA_DE_INGRESO'];

                $id = $row['id_cuenta'];
                $cons = "SELECT * FROM VISTA_ESTATUS_PAGOS WHERE id_cuenta = $id ORDER BY fecha_hp ASC";
                $resultado = mysqli_query($conexion, $cons);
                $fecha_pag = mysqli_fetch_assoc($resultado)['fecha_hp'];

                // Consulta para obtener el expediente_cu
                $cons_do = "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta = $id";
                $resultado_do = mysqli_query($conexion, $cons_do);
                $expediente_cu = mysqli_fetch_assoc($resultado_do)['expediente_cu'];

                // Definir el porcentaje predeterminado basado en las primeras letras de expediente_cu
                $porcentaje_default = 15; // Por defecto 15%
                if (substr($expediente_cu, 0, 4) == "LEGA" || substr($expediente_cu, 0, 4) == "SEGA") {
                    $porcentaje_default = 15; // LEGA O SEGAC: 15%
                } elseif (substr($expediente_cu, 0, 1) == "A") {
                    $porcentaje_default = 12; // AEF 12%
                }

                if (mysqli_num_rows($resultado) > 0) {
                    // Inicia la tabla solo una vez
                    echo "<table class='table table-bordered' style='width: 100%; table-layout: fixed;'>";
                    echo "<thead><tr>
                            <th style='width: 20%;'>FECHA</th>
                            <th style='width: 20%;'>MONTO</th>
                            <th style='width: 20%;'>ESTATUS</th>
                            <th style='width: 20%;'>PORCENTAJE</th>
                            <th style='width: 10%;'></th>
                        </tr>
                    </thead><tbody>";




                    // INICIO WHILE

                    while ($row_pago = mysqli_fetch_assoc($resultado)) {
                        // formato para ambos
                        if (new DateTime($row_pago['fecha_hp']) > new DateTime($fecha_INGRE)) {
                ?>
                            <tr>

                                <td><?php echo date('Y-m-d', strtotime($row_pago['fecha_hp'])) ?></td>
                                <td id="monto_<?php echo $row_pago['id_hispago']; ?>"><?php echo $row_pago['monto_hp']; ?></td> <!-- Asignar el monto al td -->
                                <?php if ($row_pago['estatus_pago'] == 1) { ?>
                                    <td><?php echo 'Pagado' ?></td>
                                <?php } else { ?>
                                    <td><?php echo 'No pagado' ?></td>
                                <?php } ?>
                                <!-- formulario para el pago -->
                                <form action="../../app/clients/valida_estatus_pagado.php?id=<?php echo $row_pago['id_hispago']; ?>" method="POST">
                                    <td>
                                        <div class="col mb-3">
                                            <label class="form-label mt-4">Porcentaje</label>
                                            <input type="number" id="porcentaje_<?php echo $row_pago['id_hispago']; ?>" class="form-control" name="porcino" placeholder="%<?php echo $porcentaje_default; ?>" required>
                                        </div>
                                    </td>
                                    <td>
                                        <div id="montoCalculado_<?php echo $row_pago['id_hispago']; ?>" class="mb-3"></div>
                                        <input type="hidden" id="montoFinal_<?php echo $row_pago['id_hispago']; ?>" name="monto_final">
                                        <?php if ($row_pago['estatus_pago'] != 1 || $row_pago['estatus_pago'] == 0) { ?>
                                            <button type="submit" class="btn btn-success">Pagar</button>
                                        <?php } else { ?>
                                            <a></a>
                                        <?php } ?>
                                    </td>
                                </form> <!-- Cerrar formulario aquí -->
                            </tr>

                <?php
                        }
                    }

                    // FIN WHILE

                    echo "</tbody></table>";  // Cierra la tabla después de todas las filas
                } else {
                    echo "<p>No se encontraron pagos.</p>";
                }
                ?>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Seleccionamos todos los inputs de porcentaje
        const porcentajeInputs = document.querySelectorAll('[id^="porcentaje_"]');

        porcentajeInputs.forEach(input => {
            input.addEventListener('input', function() {
                const idPago = this.id.split('_')[1]; // Extraemos el ID del pago
                const montoOriginal = parseFloat(document.querySelector(`#monto_${idPago}`).innerText); // Obtener monto original
                const porcentaje = parseFloat(this.value) || 0; // Aseguramos que el valor sea numérico

                if (!isNaN(montoOriginal) && !isNaN(porcentaje)) {
                    // Calcular el monto multiplicado por el porcentaje
                    const montoCalculado = (montoOriginal * (porcentaje / 100)).toFixed(2);

                    // Actualizar el campo de monto calculado en el formulario
                    document.querySelector(`#montoCalculado_${idPago}`).innerText = "Monto calculado: " + montoCalculado;

                    // Establecer el valor del monto calculado en el campo oculto
                    document.querySelector(`#montoFinal_${idPago}`).value = montoCalculado;
                } else {
                    // En caso de que no haya valores numéricos válidos
                    document.querySelector(`#montoCalculado_${idPago}`).innerText = "Monto calculado: 0";
                    document.querySelector(`#montoFinal_${idPago}`).value = 0;
                }
            });
        });
    });
</script>