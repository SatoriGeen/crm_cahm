


--ROLES TABLE---


--insertar roles

DELIMITER //

CREATE PROCEDURE SP_IN_ROL(IN sp_nom_rol VARCHAR(30))
   BEGIN
   INSERT INTO ROLES VALUES(default,sp_nom_rol);

END //

--actualizar rol 

DELIMITER //

CREATE PROCEDURE SP_UP_ROL(IN sp_id_rol INT(11),sp_nom_rol VARCHAR(30))
   BEGIN
   UPDATE ROLES SET nom_rol=sp_nom_rol WHERE id_rol=sp_id_rol;

   END //

--ELIMIAR ROL 
DELIMITER //

CREATE PROCEDURE SP_DEL_ROL(IN sp_id_rol INT(11))
BEGIN 
DELETE FROM ROLES WHERE id_rol=sp_id_rol;

END//

--ROLES TABLE FIN---



--USUARIOS TABLE --
   -- insetar usuario

   DELIMITER //
   CREATE PROCEDURE SP_IN_USUARIO(IN sp_id_rol INT(11),sp_usuario VARCHAR(30),
   sp_nom_u VARCHAR(30),sp_apellidop_u VARCHAR(50),sp_apellidom_u VARCHAR(50),
   sp_curp_u VARCHAR(18), sp_rfc_u VARCHAR(15),sp_cuenta_bancaria_u VARCHAR(30),
   sp_password_u VARCHAR(250),sp_activo_u BOOLEAN,sp_salario_u DECIMAL(8,2),sp_fecha DATETIME )
           BEGIN
            INSERT INTO USUARIOS VALUES(
               default,sp_id_rol,sp_usuario,sp_nom_u,sp_apellidop_u,sp_apellidom_u,
               sp_curp_u,sp_rfc_u,sp_cuenta_bancaria_u,sp_password_u,sp_activo_u,sp_salario_u,
               sp_fecha );
END //

DELIMITER;


DELIMITER //

   CREATE PROCEDURE SP_ACUMULADO(
      IN sp_id_cuenta INT,
      IN sp_id_usuario INT,
      IN sp_capital_insoluto_cre FLOAT,
      IN sp_bucket_cre VARCHAR(50),
      IN sp_fecha_negociacion DATE,
      IN sp_monto_negociado INT,
      IN sp_tipo_convenio VARCHAR(10),
      IN sp_frecuencia_pago VARCHAR(10),
      IN sp_fecha_prom DATE
   )
   BEGIN
      INSERT INTO ACUMULADO (
         id_cuenta,
         id_usuario,
         capital_insoluto_cre,
         bucket_cre,
         fecha_negociacion,
         monto_negociado,
         tipo_convenio,
         frecuencia_pago,
         fecha_prom
      )
      VALUES (
         sp_id_cuenta,
         sp_id_usuario,
         sp_capital_insoluto_cre,
         sp_bucket_cre,
         sp_fecha_negociacion,
         sp_monto_negociado,
         sp_tipo_convenio,
         sp_frecuencia_pago,
         sp_fecha_prom
      );
   END //

DELIMITER ;





--actualizar usuario 
DELIMITER //
CREATE PROCEDURE SP_UP_USUARIO(IN sp_id_u INT(11),sp_usuario VARCHAR(30),
   sp_nom_u VARCHAR(30),sp_apellidop_u VARCHAR(50),sp_apellidom_u VARCHAR(50),
   sp_curp_u VARCHAR(18), sp_rfc_u VARCHAR(15),sp_cuenta_bancaria_u VARCHAR(30),
   sp_salario_u DECIMAL(8,2))
            BEGIN
               UPDATE USUARIOS SET usuario=sp_usuario, nom_u=sp_nom_u,
               apellidop_u=sp_apellidop_u, apellidom_u=sp_apellidom_u,curp_u=sp_curp_u,rfc_u=sp_rfc_u,
               cuenta_bancaria_u=sp_cuenta_bancaria_u,
               salario_u=sp_salario_u WHERE id_usuario=sp_id_u;
            
            END //
            DELIMITER;

--eliminar usuario
DELIMITER //

CREATE PROCEDURE SP_DEL_USUARIO(IN sp_id INT(11))
    BEGIN
    DELETE  FROM USUARIOS WHERE id_usuario=sp_id;
     END //
     DELIMITER;

--stored procedure de login
DELIMITER //

CREATE PROCEDURE SP_LOGIN (IN sp_user  VARCHAR(30),sp_password VARCHAR(250))
    BEGIN
        SELECT * FROM USUARIOS WHERE
 usuario= sp_user AND password_u=sp_password; 
 
 END //
 DELIMITER;


--vista usuario
CREATE VIEW vistausuario  AS SELECT  USUARIOS.id_usuario,USUARIOS.id_rol,ROLES.nom_rol,
USUARIOS.usuario,USUARIOS.nom_u,USUARIOS.apellidop_u,USUARIOS.apellidom_u,USUARIOS.curp_u,
USUARIOS.rfc_u,USUARIOS.cuenta_bancaria_u,USUARIOS.password_u,USUARIOS.activo_u,USUARIOS.salario_u,USUARIOS.fecha_creacion_u
  FROM USUARIOS INNER JOIN  ROLES  ON USUARIOS.id_rol=ROLES.id_rol;

--USUARIOS TABLE FIN --


--CUENTAS  TABLE--
--view de datos personales

CREATE VIEW vistadatoscuenta AS SELECT CUENTAS.id_cuenta,CUENTAS.id_operacion,CUENTAS.id_cliente,CARTERAS.nom_car,
SUCURSALES.contacto_suc,SUCURSALES.correo_suc, SUCURSALES.direccion_suc,
CUENTAS.expediente_cu,CUENTAS.vencimiento_cu,CUENTAS.activo_cu,CUENTAS.datos_bancarios_cu,CUENTAS.nombre_cu,CUENTAS.rfc_cu,CUENTAS.curp_cu,
CUENTAS.nss_cu,CUENTAS.fecha_nacimiento_cu,CUENTAS.edad_cu,CUENTAS.direccion_cu,CUENTAS.tel1_cu,CUENTAS.tel2_cu,
CUENTAS.cel_cu,CUENTAS.compania_cu,CUENTAS.dir_trab_cu,CUENTAS.jefe_cu,CUENTAS.puesto_cu,CUENTAS.tel_trab1_cu,
CUENTAS.tel_trab2_cu,CUENTAS.extencion_trabajo,CUENTAS.liquidacion,
AVALES.nom_av, AVALES.rfc_av,AVALES.parentesco_av,AVALES.calle_av, AVALES.num_ext_av,
AVALES.num_int_av,AVALES.colonia_av, AVALES.municipio_av,AVALES.estado_av,AVALES.cp_av,
AVALES.comentario_av,AVALES.tel1_av,AVALES.tel2_av,AVALES.cel_av,
AVALES.razon_social_av,AVALES.compania_av,AVALES.dir_trab_av,AVALES.jefe_av,
AVALES.puesto_av,AVALES.tel_trab1_av,AVALES.tel_trab2_av,AVALES.ext_trab_av,
COSOLICITANTES.nom_col,COSOLICITANTES.rfc_col,COSOLICITANTES.parentesco_col,COSOLICITANTES.calle_col,
COSOLICITANTES.num_ext_col,COSOLICITANTES.num_int_col,COSOLICITANTES.colonia_col,COSOLICITANTES.municipio_col,
COSOLICITANTES.estado_col,COSOLICITANTES.cp_col,COSOLICITANTES.comentario_col,COSOLICITANTES.tel1_col,
COSOLICITANTES.tel2_col,COSOLICITANTES.cel_col,COSOLICITANTES.razon_social_col,COSOLICITANTES.compania_col,
COSOLICITANTES.dir_trab_col,COSOLICITANTES.tel_trab1_col, COSOLICITANTES.tel_trab2_col,
COSOLICITANTES.ext_trab_col,
CREDITOS.vencimiento_cre,CREDITOS.capital_insoluto_cre,CREDITOS.capital_vencido_cre,CREDITOS.dias_sin_movimiento_cre,CREDITOS.dias_vencidos_cre,
CREDITOS.gastos_cobranza_cre,CREDITOS.iva_gastos_cobranza_cre,CREDITOS.capital_contable_cre,CREDITOS.moratorios_cre,CREDITOS.interes_ordinario_cre,
CREDITOS.iva_interes_ordinario_cre,CREDITOS.iva_interes_moratorio_cre,CREDITOS.total_adeudo_cre,CREDITOS.monto_vencido_cre,CREDITOS.fecha_asignacion_cre,
CREDITOS.bucket_cre,CREDITOS.producto_cre,CREDITOS.tipo_credito_cre,CREDITOS.plazo_pago_cre,CREDITOS.periodo_cre,CREDITOS.monto_cre,CREDITOS.pagos_realizados_cre,
CREDITOS.pago_mensual_cre,CREDITOS.pago_actual_cre,CREDITOS.monto_batir_cre,CREDITOS.monto_corrient_cre,CREDITOS.monto_contener_cre
 FROM CUENTAS INNER JOIN CARTERAS ON CUENTAS.id_cartera=CARTERAS.id_cartera 
INNER JOIN SUCURSALES ON CUENTAS.id_sucursal=SUCURSALES.id_sucursal 
INNER JOIN AVALES ON AVALES.id_cuenta=CUENTAS.id_cuenta
INNER JOIN COSOLICITANTES ON COSOLICITANTES.id_cuenta=CUENTAS.id_cuenta
INNER JOIN CREDITOS ON CREDITOS.id_cuenta=CUENTAS.id_cuenta; 



--views de datos referencia
CREATE VIEW vistareferencias AS SELECT CUENTAS.expediente_cu,REFERENCIAS.nom_ref,REFERENCIAS.tel_ref,
REFERENCIAS.calle_ref,REFERENCIAS.num_ext_ref,REFERENCIAS.num_int_ref,REFERENCIAS.colonia_ref,
REFERENCIAS.municipio_ref,REFERENCIAS.estado_ref,REFERENCIAS.cp_ref,REFERENCIAS.comentario_ref,REFERENCIAS.parentesco_ref
 FROM REFERENCIAS INNER JOIN CUENTAS ON REFERENCIAS.id_cuenta=CUENTAS.id_cuenta;


--view de historico de pagos
CREATE VIEW  vistahispagos AS SELECT CUENTAS.expediente_cu,HISTORICOS_PAGOS.id_hispago,
 HISTORICOS_PAGOS.monto_hp,HISTORICOS_PAGOS.fecha_hp,HISTORICOS_PAGOS.sucursal_hp FROM HISTORICOS_PAGOS
 INNER JOIN  CUENTAS ON HISTORICOS_PAGOS.id_cuenta=CUENTAS.id_cuenta;



--vista  historigo de gestiones
CREATE VIEW vistagestiones AS SELECT GESTIONES.id_gestion,CUENTAS.nombre_cu,CUENTAS.expediente_cu,CUENTAS.id_operacion,
GESTIONES.id_usuario,USUARIOS.usuario,GESTIONES.id_cuenta,ACCIONES.clave_ac,RESULTADOS.clave_re,GESTIONES.fecha_ges,GESTIONES.comentario_ges 
FROM  GESTIONES INNER JOIN USUARIOS ON GESTIONES.id_usuario=USUARIOS.id_usuario INNER JOIN ACCIONES ON  
GESTIONES.id_accion=ACCIONES.id_accion  INNER JOIN RESULTADOS ON GESTIONES.id_resultado=RESULTADOS.id_resultado
 INNER JOIN CUENTAS ON GESTIONES.id_cuenta=CUENTAS.id_cuenta;


--vista historico de busquedas
  CREATE VIEW vistabusquedas AS SELECT BUSQUEDAS.id_busqueda,CUENTAS.expediente_cu,USUARIOS.id_usuario,USUARIOS.usuario,CUENTAS.id_cuenta,
  ACCIONES.clave_ac,RESULTADOS.clave_re,
  BUSQUEDAS.institucion_bsq,BUSQUEDAS.curp_bsq,BUSQUEDAS.nss_bsq,BUSQUEDAS.fecha_alta_bsq,BUSQUEDAS.fecha_baja_bsq,
  BUSQUEDAS.salario_diario_bsq,BUSQUEDAS.salario_mensual_bsq,BUSQUEDAS.beneficiario1_bsq,BUSQUEDAS.beneficiario2_bsq,BUSQUEDAS.beneficiario3_bsq,BUSQUEDAS.beneficiario4_bsq,
  BUSQUEDAS.beneficiario5_bsq,BUSQUEDAS.compania_bsq,BUSQUEDAS.calle_bsq,BUSQUEDAS.num_ext_bsq,BUSQUEDAS.num_int_bsq,BUSQUEDAS.colonia_bsq,BUSQUEDAS.cp_bsq,BUSQUEDAS.municipio_bsq,
  BUSQUEDAS.estado_bsq,BUSQUEDAS.horario_bsq,BUSQUEDAS.telefono1_bsq,BUSQUEDAS.telefono2_bsq,BUSQUEDAS.telefono3_bsq,BUSQUEDAS.telefono4_bsq,BUSQUEDAS.telefono5_bsq,BUSQUEDAS.telefono6_bsq, 
  BUSQUEDAS.telefono7_bsq,BUSQUEDAS.telefono8_bsq,BUSQUEDAS.telefono9_bsq,BUSQUEDAS.telefono10_bsq,BUSQUEDAS.extencion_bsq,
  BUSQUEDAS.correo_bsq,BUSQUEDAS.fecha_bsq,BUSQUEDAS.comentario_bsq,BUSQUEDAS.entidad_bsq,BUSQUEDAS.link_bsq,BUSQUEDAS.fecha_especial_bsq,BUSQUEDAS.contacto_bsq,BUSQUEDAS.estrategia_bsq
   FROM BUSQUEDAS INNER JOIN USUARIOS ON  
 BUSQUEDAS.id_usuario=USUARIOS.id_usuario INNER JOIN ACCIONES ON  BUSQUEDAS.id_accion=ACCIONES.id_accion 
 INNER JOIN RESULTADOS ON BUSQUEDAS.id_resultado=RESULTADOS.id_resultado
 INNER JOIN CUENTAS ON BUSQUEDAS.id_cuenta=CUENTAS.id_cuenta;
 --view especiales

CREATE  VIEW  vistaespeciales  AS SELECT ESPECIALES.id_especial,USUARIOS.usuario,ESPECIALES.id_cuenta, CUENTAS.expediente_cu,
 ESPECIALES.correo_es,ESPECIALES.fecha_inicio_es,CUENTAS.nombre_cu,ESPECIALES.estrategia_es,ESPECIALES.contacto_es,
 ESPECIALES.direccion_es,ESPECIALES.tel1_es,ESPECIALES.tel2_es,ESPECIALES.cel_es,ESPECIALES.compania_es,
ESPECIALES.direct_trab_es,ESPECIALES.puesto_es,ESPECIALES.horario_es,ESPECIALES.tel1_trab_es,
 ESPECIALES.tel2_trab_es,ESPECIALES.extrabajo_es,ESPECIALES.fecha_es FROM ESPECIALES
  INNER JOIN CUENTAS ON  ESPECIALES.id_cuenta=CUENTAS.id_cuenta
  INNER JOIN USUARIOS ON ESPECIALES.id_usuario=USUARIOS.id_usuario;
 

--BUSQUEDAS TABLE--

--stored procedure de insertar busqueda
 DELIMITER //

 CREATE PROCEDURE SP_BUSQUEDA(IN id_usuario INT(11), id_cuenta INT(11), id_accion INT(11),
    id_resultado INT(11),institucion_bsq VARCHAR(50),curp_bsq  VARCHAR(18),nss_bsq VARCHAR(15),
    fecha_alta_bsq DATE,fecha_baja_bsq DATE,salario_diario_bsq FLOAT(15,2 ),salario_mensual_bsq FLOAT(25,2),
    beneficiario1_bsq TEXT,beneficiario2_bsq TEXT,beneficiario3_bsq TEXT,beneficiario4_bsq TEXT,
    beneficiario5_bsq TEXT,compania_bsq VARCHAR(100),calle_bsq VARCHAR(100),num_ext_bsq VARCHAR(20),
    num_int_bsq VARCHAR(20),colonia_bsq VARCHAR(100),cp_bsq VARCHAR(20),municipio_bsq VARCHAR(100),
    estado_bsq VARCHAR(100),horario_bsq TEXT,telefono1_bsq VARCHAR(10),telefono2_bsq VARCHAR(10),telefono3_bsq VARCHAR(10),
    telefono4_bsq VARCHAR(10),telefono5_bsq VARCHAR(10),telefono6_bsq VARCHAR(10),telefono7_bsq VARCHAR(10),telefono8_bsq VARCHAR(10),
    telefono9_bsq VARCHAR(10),telefono10_bsq VARCHAR(10),extencion_bsq VARCHAR(50),correo_bsq VARCHAR(100),fecha_bsq DATETIME,
    comentario_bsq TEXT,entidad_bsq TEXT,link_bsq TEXT,fecha_especial_bsq DATE,contacto_bsq VARCHAR(30),estrategia_bsq VARCHAR(50))
      BEGIN 
         INSERT INTO BUSQUEDAS VALUES(default,id_usuario,id_cuenta,id_accion,id_resultado,
        institucion_bsq,curp_bsq,nss_bsq,fecha_alta_bsq,fecha_baja_bsq,salario_diario_bsq,salario_mensual_bsq,
        beneficiario1_bsq,beneficiario2_bsq,beneficiario3_bsq,beneficiario4_bsq,
        beneficiario5_bsq,compania_bsq,calle_bsq,num_ext_bsq,num_int_bsq,colonia_bsq,cp_bsq,municipio_bsq,
        estado_bsq,horario_bsq,telefono1_bsq,telefono2_bsq,telefono3_bsq,telefono4_bsq,telefono5_bsq,telefono6_bsq, 
        telefono7_bsq,telefono8_bsq,telefono9_bsq,telefono10_bsq,extencion_bsq,correo_bsq,fecha_bsq,comentario_bsq,entidad_bsq,
        link_bsq,fecha_especial_bsq,contacto_bsq,estrategia_bsq);
      END //

--stored procedure de eliminar busqueda

DELIMITER //

CREATE PROCEDURE SP_DEL_BSQ(IN sp_id INT(11))
   BEGIN
   DELETE FROM BUSQUEDAS WHERE id_busqueda=sp_id;
      END //


--GESTIONES  TABLE--


--stored procedure de agregar gestion
DELIMITER //
CREATE PROCEDURE SP_GESTION(IN sp_id_usuario INT(11), sp_id_cuenta INT(11),sp_id_accion INT(11),
sp_id_resultado INT(11),sp_fecha DATETIME, sp_comentario TEXT)
      BEGIN
         INSERT INTO GESTIONES VALUES(default,sp_id_usuario,sp_id_cuenta,sp_id_accion,sp_id_resultado,
         sp_fecha,sp_comentario);

         END //

--stored procedure de eliminar gestion
DELIMITER //

CREATE PROCEDURE SP_ELIMINAR_GESTION(IN sp_id INT(11))
   BEGIN
   DELETE FROM GESTIONES WHERE id_gestion=sp_id;
      END //




 
 



--stored procedure de insertar   especial

DELIMITER //
 CREATE PROCEDURE SP_IN_ESPECIAL(IN sp_id_cuenta INT(11),sp_id_usuario INT(11),sp_correo TEXT,
 sp_fecha TEXT, sp_estrategia TEXT,sp_contacto TEXT, sp_direc TEXT,sp_tel1 TEXT,sp_tel2 TEXT,
 sp_cel TEXT, sp_compania TEXT, sp_dirtr TEXT, sp_puesto TEXT, sp_horario TEXT,sp_tel1tr TEXT, sp_tel2tr TEXT,
 sp_ext TEXT,sp_fecha_esp DATETIME)
   
   BEGIN
      INSERT INTO ESPECIALES VALUES (
         default,sp_id_cuenta,sp_id_usuario,sp_correo ,
 sp_fecha, sp_estrategia ,sp_contacto , sp_direc ,sp_tel1 ,sp_tel2 ,
 sp_cel , sp_compania , sp_dirtr , sp_puesto , sp_horario ,sp_tel1tr , sp_tel2tr ,
 sp_ext,sp_fecha_esp);

 END //

 --SONDEO
  DELIMITER //
    CREATE PROCEDURE  SONDEO()
    BEGIN
    SELECT * FROM vistabusquedas WHERE vistabusquedas.id_cuenta NOT IN (SELECT id_cuenta FROM GESTIONES);
    END //

    --ACCIONES
   
--stored procedure de insertar  accion 
DELIMITER //
CREATE PROCEDURE SP_IN_AC(sp_nom_ac VARCHAR(50),sp_clave_ac VARCHAR(50))
   BEGIN
   INSERT INTO ACCIONES VALUES (default,sp_nom_ac,sp_clave_ac);

END //   

--stored de actualioar accion
DELIMITER //
CREATE PROCEDURE SP_UP_AC(sp_id_ac INT(11),sp_nom_ac VARCHAR(50),sp_clave_ac VARCHAR(50))
   BEGIN
   UPDATE ACCIONES SET nom_ac=sp_nom_ac, clave_ac=sp_clave_ac WHERE id_accion=sp_id_ac;

END //  


--RESULTADOS

--stored procedure de insertar  accion 
DELIMITER //
CREATE PROCEDURE SP_IN_RE(sp_nom_re VARCHAR(50),sp_clave_re VARCHAR(50))
   BEGIN
   INSERT INTO RESULTADOS VALUES (default,sp_nom_re,sp_clave_re);

END //   

--stored de actualioar accion
DELIMITER //
CREATE PROCEDURE SP_UP_RE(sp_id_re INT(11),sp_nom_re VARCHAR(50),sp_clave_re VARCHAR(50))
   BEGIN
   UPDATE RESULTADOS SET nom_re=sp_nom_re, clave_re=sp_clave_re WHERE id_resultado=sp_id_re;

END //  


-- stored para acumulado

DELIMITER //

   CREATE PROCEDURE SP_ACUMULADO(
      IN sp_id_cuenta INT,
      IN sp_id_usuario INT,
      IN sp_capital_insoluto_cre FLOAT,
      IN sp_bucket_cre VARCHAR(50),
      IN sp_fecha_negociacion DATE,
      IN sp_monto_negociado INT,
      IN sp_tipo_convenio VARCHAR(10),
      IN sp_frecuencia_pago VARCHAR(10),
      IN sp_plazo_pago INT,
      IN sp_fecha_prom DATETIME
   )
   BEGIN
      INSERT INTO ACUMULADO (
         id_cuenta,
         id_usuario,
         capital_insoluto_cre,
         bucket_cre,
         fecha_negociacion,
         monto_negociado,
         tipo_convenio,
         frecuencia_pago,
         plazo_pago,
         fecha_prom
      )
      VALUES (
         sp_id_cuenta,
         sp_id_usuario,
         sp_capital_insoluto_cre,
         sp_bucket_cre,
         sp_fecha_negociacion,
         sp_monto_negociado,
         sp_tipo_convenio,
         sp_frecuencia_pago,
         sp_plazo_pago,
         sp_fecha_prom
      );
   END //


DELIMITER //

   CREATE PROCEDURE SP_PAGOS_PENDIENTES(
      IN sp_id_pago INT,
      IN sp_id_cuenta INT,
      IN sp_id_acumulado INT,
      IN sp_fecha_pp DATE,
      IN sp_monto_pp FLOAT
   )
   BEGIN
      INSERT INTO PAGOS_PENDIENTES(
         id_pago,
         id_cuenta,
         id_acumulado,
         fecha_pp,
         monto_pp
      )
      VALUES(
         sp_id_pago,
         sp_id_cuenta,
         sp_id_acumulado,
         sp_fecha_pp,
         sp_monto_pp
      );
   END //

DELIMITER ;

-- en construccion

DELIMITER //

   CREATE PROCEDURE SP_HISTORICO_PAGOS_SEGAC(
      IN id_pago INT(11) UNSIGNED AUTO_INCREMENT  PRIMARY KEY,
      id_cuenta INT(11) UNSIGNED,
      fecha_ps DATE,
      hora_pago_ps TIME,
      monto_ps FLOAT,
      folio_ps TEXT,
      cuenta_pago_ps TEXT,
   )