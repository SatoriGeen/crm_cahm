<?php
require_once ("../../config/conexion.php");
header("Content-Type: application/vnd.ms-excel; charset=iso-8859-1");
header("Content-Disposition: attachment; filename=especiales.xls");
?>


<table class=""  id="table">
        <thead>
            <tr class="">
        <th>USUARIO</th>
        <th>ID CUENTA</th>
        <th>EXPEDIENTE</th>
        <th>CORREO</th>
        <th>FECHA INICIO</th>
        <th>NOMBRE</th>
        <th>ESTRATEGIA</th>
        <th>CONTACTO</th>
        <th>DIRECCIÓN</th>
        <th>TEL 1</th>
        <th>TEL 2</th>
        <th>CEL</th>
        <th>COMPANIA</th>
        <th>DIRECCIÓN TRABAJO</th>
        <th>PUESTO</th>
        <th>HORARIO</th>
        <th>TEL 1 TRABAJO</th>
        <th>TEL 2 TRABAJO</th>
        <th>EXT</th>
            </tr>
        </thead>
        <tbody>
        <?php
            $ges=mysqli_query($conexion,"SELECT * FROM  vistaespeciales ORDER BY fecha_es  DESC");
           while($esp=mysqli_fetch_assoc($ges)){
            ?>
            <tr>
                <td><?php echo $esp['usuario']; ?></td>
                <td><?php echo $esp['id_cuenta']; ?></td>
                <td><?php echo $esp['expediente_cu']; ?></td>
                <td><?php echo $esp['correo_es']; ?></td>
                <td><?php echo $esp['fecha_inicio_es']; ?></td>
                <td><?php echo $esp['nombre_cu']; ?></td>
                <td><?php echo $esp['estrategia_es']; ?></td>
                <td><?php echo $esp['contacto_es']; ?></td>
                <td><?php echo $esp['direccion_es']; ?></td>
                <td><?php echo $esp['tel1_es']; ?></td>
                <td><?php echo $esp['tel2_es']; ?></td>
                <td><?php echo $esp['cel_es']; ?></td>
                <td><?php echo $esp['compania_es']; ?></td>
                <td><?php echo $esp['direct_trab_es']; ?></td>
                <td><?php echo $esp['puesto_es']; ?></td>
                <td><?php echo $esp['horario_es']; ?></td>
                <td><?php echo $esp['tel1_trab_es']; ?></td>
                <td><?php echo $esp['tel2_trab_es']; ?></td>
                <td><?php echo $esp['extrabajo_es']; ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>  