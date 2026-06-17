<?php 
require_once ("../../config/conexion.php");

session_start();
$usuario=$_SESSION['usuario'];

$date = date('Y-m-d H:i:s');
$Object = new DateTime();
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a");

$query=mysqli_query($conexion,"SELECT * FROM USUARIOS WHERE usuario='$usuario'");
$us=mysqli_fetch_assoc($query);
$u =  $us['id_usuario'];

$accion = 7;

$id=$_GET['id'];
$resultado=$_POST['resultado'];
$institucion=$_POST['institucion'];
$curp=$_POST['curp'];
$nss=$_POST['nss'];
$fecha_alta=$_POST['fecha_alta'];
$fecha_baja=$_POST['fecha_baja'];
$salario_diario=$_POST['salario_diario'];
//validar el salario mensual
if(empty($salario_diario)){
    $salario_mensual=0;
}else{
    $salario_mensual=$salario_diario*30;
}
$beneficiario1=$_POST['beneficiario1'];
$beneficiario2=$_POST['beneficiario2'];
$beneficiario3=$_POST['beneficiario3'];
$beneficiario4=$_POST['beneficiario4'];
$beneficiario5=$_POST['beneficiario5'];
$compania=$_POST['compania'];
$calle=$_POST['calle'];
$num_ext=$_POST['num_ext'];
$num_int=$_POST['num_int'];
$colonia=$_POST['colonia'];
$cp=$_POST['cp'];
$municipio=$_POST['municipio'];
$estado=$_POST['estado'];
$horario1_fecha1=$_POST['horario1_fecha1'];
$horario1_fecha2=$_POST['horario1_fecha2'];
$horario1_dia1=$_POST['horario1_dia1'];
$horario1_dia2=$_POST['horario1_dia2'];
$horario2_fecha1=$_POST['horario2_fecha1'];
$horario2_dia1=$_POST['horario2_dia1'];
$horario2_dia2=$_POST['horario2_dia2'];
$horario3_fecha1=$_POST['horario3_fecha1'];
$horario3_dia1=$_POST['horario3_dia1'];
$horario3_dia2=$_POST['horario3_dia2'];

if(  empty($horario1_fecha1) && empty($horario1_fecha2) && empty($horario1_dia1) && empty($horario1_dia2)  && empty($horario2_fecha1) && empty($horario2_dia1)  && empty($horario2_dia2) && empty($horario3_fecha1) && empty($horario3_dia1) && empty($horario3_dia2)){
    $horario="";
}
elseif( empty($horario2_fecha1) && empty($horario2_dia1)  && empty($horario2_dia2) && empty($horario3_fecha1) && empty($horario3_dia1) && empty($horario3_dia2)){
    $horario=$horario1_fecha1." A ".$horario1_fecha2."  ".$horario1_dia1." A ".$horario1_dia2;
}elseif(!empty($horario2_fecha1) && !empty($horario2_dia1)  && !empty($horario2_dia2) && empty($horario3_fecha1) && empty($horario3_dia1) && empty($horario3_dia2)){

    $horario=$horario1_fecha1." A ".$horario1_fecha2."  ".$horario1_dia1." A ".$horario1_dia2." ".
    $horario2_fecha1." ".$horario2_dia1." A ".$horario2_dia2;

}elseif(empty($horario2_fecha1) && empty($horario2_dia1)  && empty($horario2_dia2) && !empty($horario3_fecha1) && !empty($horario3_dia1) && !empty($horario3_dia2)){
    $horario=$horario1_fecha1." A ".$horario1_fecha2."  ".$horario1_dia1." A ".$horario1_dia2." ".
    $horario3_fecha1." ".$horario3_dia1." A ".$horario3_dia2;


}elseif(!empty($horario2_fecha1) && !empty($horario2_dia1)  && !empty($horario2_dia2) && !empty($horario3_fecha1) && !empty($horario3_dia1) && !empty($horario3_dia2)){

    $horario=$horario1_fecha1." A ".$horario1_fecha2."  ".$horario1_dia1." A ".$horario1_dia2." ".
$horario2_fecha1." ".$horario2_dia1." A ".$horario2_dia2." ".$horario3_fecha1." ".$horario3_dia1." A ".$horario3_dia2;

}

$telefono1=$_POST['telefono1'];
$telefono2=$_POST['telefono2'];
$telefono3=$_POST['telefono3'];
$telefono4=$_POST['telefono4'];
$telefono5=$_POST['telefono5'];
$telefono6=$_POST['telefono6'];
$telefono7=$_POST['telefono7'];
$telefono8=$_POST['telefono8'];
$telefono9=$_POST['telefono9'];
$telefono10=$_POST['telefono10'];

$extension=$_POST['extension'];
$correo=$_POST['correo'];
$comentario=$_POST['comentario'];
$entidad=$_POST['entidad'];
$link=$_POST['link'];


$date = date('Y-m-d H:i:s');
$Object = new DateTime();  
$Object->setTimezone(new DateTimeZone('America/Mexico_City'));
$DateAndTime = $Object->format("Y-m-d H:i:s a"); 



try{

    if(empty($horario)){
        $query="UPDATE BUSQUEDAS  SET  id_resultado='$resultado',institucion_bsq='$institucion',curp_bsq='$curp',nss_bsq='$nss',fecha_alta_bsq='$fecha_alta',fecha_baja_bsq='$fecha_baja',
        salario_diario_bsq='$salario_diario',salario_mensual_bsq='$salario_mensual',beneficiario1_bsq='$beneficiario1',beneficiario2_bsq='$beneficiario2',beneficiario3_bsq='$beneficiario3',beneficiario4_bsq='$beneficiario4',
        beneficiario5_bsq='$beneficiario5',compania_bsq='$compania',calle_bsq='$calle',num_ext_bsq='$num_ext',num_int_bsq='$num_int',colonia_bsq='$colonia',cp_bsq='$cp',municipio_bsq='$municipio',
        estado_bsq='$estado',telefono1_bsq='$telefono1',telefono2_bsq='$telefono2',telefono3_bsq='$telefono3',telefono4_bsq='$telefono4',telefono5_bsq='$telefono5',telefono6_bsq='$telefono6', 
        telefono7_bsq='$telefono7',telefono8_bsq='$telefono8',telefono9_bsq='$telefono9',telefono10_bsq='$telefono10',extencion_bsq='$extension',correo_bsq='$correo',comentario_bsq='$comentario',entidad='$entidad',link='$link' WHERE id_busqueda='$id' ";
        
       /* $query="UPDATE BUSQUEDAS  SET fecha_baja_bsq='$fecha_baja',salario_diario_bsq='$salario_diario',salario_mensual_bsq='$salario_mensual',
         calle_bsq='$calle',num_ext_bsq='$num_ext',num_int_bsq='$num_int',colonia_bsq='$colonia',cp_bsq='$cp',municipio_bsq='$municipio',
        estado_bsq='$estado',telefono1_bsq='$telefono1',telefono2_bsq='$telefono2',telefono3_bsq='$telefono3',telefono4_bsq='$telefono4',
        telefono5_bsq='$telefono5',telefono6_bsq='$telefono6',telefono7_bsq='$telefono7',telefono8_bsq='$telefono8',telefono9_bsq='$telefono9',
        telefono10_bsq='$telefono10',extencion_bsq='$extension',comentario_bsq=$comentario,entidad='$entidad',link='$link' WHERE id_busqueda='$id' "; */
    }else{
        $query="UPDATE BUSQUEDAS  SET  id_resultado='$resultado',institucion_bsq='$institucion',curp_bsq='$curp',nss_bsq='$nss',fecha_alta_bsq='$fecha_alta',fecha_baja_bsq='$fecha_baja',
        salario_diario_bsq='$salario_diario',salario_mensual_bsq='$salario_mensual',beneficiario1_bsq='$beneficiario1',beneficiario2_bsq='$beneficiario2',beneficiario3_bsq='$beneficiario3',beneficiario4_bsq='$beneficiario4',
        beneficiario5_bsq='$beneficiario5',compania_bsq='$compania',calle_bsq='$calle',num_ext_bsq='$num_ext',num_int_bsq='$num_int',colonia_bsq='$colonia',cp_bsq='$cp',municipio_bsq='$municipio',
        estado_bsq='$estado',horario_bsq='$horario',telefono1_bsq='$telefono1',telefono2_bsq='$telefono2',telefono3_bsq='$telefono3',telefono4_bsq='$telefono4',telefono5_bsq='$telefono5',telefono6_bsq='$telefono6', 
        telefono7_bsq='$telefono7',telefono8_bsq='$telefono8',telefono9_bsq='$telefono9',telefono10_bsq='$telefono10',extencion_bsq='$extension',correo_bsq='$correo',comentario_bsq='$comentario',entidad='$entidad',link='$link' WHERE id_busqueda='$id' ";
      
      /* $query="UPDATE BUSQUEDAS  SET fecha_baja_bsq='$fecha_baja',
      salario_diario_bsq='$salario_diario',salario_mensual_bsq='$salario_mensual',
      calle_bsq='$calle',num_ext_bsq='$num_ext',num_int_bsq='$num_int',colonia_bsq='$colonia',cp_bsq='$cp',municipio_bsq='$municipio',
      estado_bsq='$estado',horario_bsq='$horario',telefono1_bsq='$telefono1',telefono2_bsq='$telefono2',telefono3_bsq='$telefono3',telefono4_bsq='$telefono4',
      telefono5_bsq='$telefono5',telefono6_bsq='$telefono6', telefono7_bsq='$telefono7',telefono8_bsq='$telefono8',telefono9_bsq='$telefono9',
      telefono10_bsq='$telefono10',extencion_bsq='$extension',comentario_bsq=$comentario,entidad='$entidad',link='$link' WHERE id_busqueda='$id' "; */
    
    }
 
    $oldQuery = mysqli_query($conexion, "SELECT * FROM BUSQUEDAS WHERE id_busqueda='$id'");
    $oldRow = mysqli_fetch_assoc($oldQuery);

    $campos = [
        "Resultado" => ['old' => $oldRow['id_resultado'], 'new' => $resultado],
        "Institución" => ['old' => $oldRow['institucion_bsq'], 'new' => $institucion],
        "CURP" => ['old' => $oldRow['curp_bsq'], 'new' => $curp],
        "NSS" => ['old' => $oldRow['nss_bsq'], 'new' => $nss],
        "Fecha alta" => ['old' => $oldRow['fecha_alta_bsq'], 'new' => $fecha_alta],
        "Fecha baja" => ['old' => $oldRow['fecha_baja_bsq'], 'new' => $fecha_baja],
        "Salario diario" => ['old' => $oldRow['salario_diario_bsq'], 'new' => $salario_diario],
        "Salario mensual" => ['old' => $oldRow['salario_mensual_bsq'], 'new' => $salario_mensual],
        "Compañia" => ['old' => $oldRow['compania_bsq'], 'new' => $compania],
        "Calle" => ['old' => $oldRow['calle_bsq'], 'new' => $calle],
        "Núm. Ext." => ['old' => $oldRow['num_ext_bsq'], 'new' => $num_ext],
        "Núm. Int." => ['old' => $oldRow['num_int_bsq'], 'new' => $num_int],
        "Colonia" => ['old' => $oldRow['colonia_bsq'], 'new' => $colonia],
        "C.P." => ['old' => $oldRow['cp_bsq'], 'new' => $cp],
        "Municipio" => ['old' => $oldRow['municipio_bsq'], 'new' => $municipio],
        "Estado" => ['old' => $oldRow['estado_bsq'], 'new' => $estado],
        "Teléfono 1" => ['old' => $oldRow['telefono1_bsq'], 'new' => $telefono1],
        "Correo" => ['old' => $oldRow['correo_bsq'], 'new' => $correo],
        "Notas" => ['old' => $oldRow['comentario_bsq'], 'new' => $comentario],
        "Entidad" => ['old' => $oldRow['entidad'], 'new' => $entidad],
        "Link" => ['old' => $oldRow['link'], 'new' => $link],
    ];

    if (!empty($horario)) {
        $campos["Horario"] = ['old' => $oldRow['horario_bsq'], 'new' => $horario];
    }

    $comentario_parts = [];
    foreach ($campos as $etiqueta => $valores) {
        $old_val = trim((string)($valores['old'] ?? ''));
        $new_val = trim((string)$valores['new']);
        if ($old_val !== $new_val) {
            $old_val_str = $old_val === '' ? 'N/A' : $old_val;
            $new_val_str = $new_val === '' ? 'N/A' : $new_val;
            $comentario_parts[] = "$etiqueta: '$old_val_str' -> '$new_val_str'";
        }
    }

    if (empty($comentario_parts)) {
        $actComent = "Actualización Búsqueda | Sin cambios detectados";
    } else {
        $actComent = "Actualización Búsqueda | " . implode(" | ", $comentario_parts);
    }


    $prueba = mysqli_query($conexion, "SELECT id_cuenta FROM BUSQUEDAS WHERE id_busqueda='$id'");
    $id_cuenta_real = mysqli_fetch_assoc($prueba);

    // Verificar si $id_cuenta es un valor válido antes de ejecutar la consulta
    if ($id === '') {
        die('ID de cuenta no proporcionado o no válido.');
    }

    if(isset($id_cuenta_real['id_cuenta'])) {
        $id_cuenta_value = $id_cuenta_real['id_cuenta'];
        $red = mysqli_query($conexion, "SELECT expediente_cu FROM CUENTAS WHERE id_cuenta='$id_cuenta_value'");
    } else {
        die('Error al obtener el ID de cuenta real.');
    }

    $actualizar=mysqli_query($conexion,$query);
    $inserta = mysqli_query($conexion,"CALL SP_GESTION('$u','$id_cuenta_value','$accion','$resultado','$DateAndTime','$actComent')");

if($actualizar==true){

    $red=mysqli_query($conexion,"SELECT expediente_cu FROM vistabusquedas WHERE id_busqueda='$id'");
    $exp=mysqli_fetch_assoc($red);

    echo '<script> alert("la busqueda se actualizo");
window.location="../../views/clients/datos_personales.php?expediente='.$exp['expediente_cu'].'&buscar=Buscar"; </script>';

}else{
    echo '<script> alert("la busqueda no se pudo actualizar");
 window.location="../../views/clients/datos_personales.php?expediente='.$exp['expediente_cu'].'"; </script>';

}

}catch(Exception  $e){

    echo $e;

}

?>