--cracion de base de datos de cahm 
CREATE DATABASE   cahmdb; 
USE  cahm_db;
USE cahmcomm_crm;
--CRREACION DE TABLAS DE LA BASE DE DATOS
 

--tabla rol 
CREATE TABLE ROLES(
    id_rol INT(11) UNSIGNED  AUTO_INCREMENT NOT NULL  PRIMARY KEY,
    nom_rol VARCHAR(30)
);

--tabla usuarios

CREATE TABLE USUARIOS(
id_usuario INT(11) UNSIGNED AUTO_INCREMENT NOT NULL   PRIMARY KEY,
id_rol INT(11) UNSIGNED,
usuario VARCHAR(30),
nom_u VARCHAR(30),
apellidop_u VARCHAR  (50),
apellidom_u VARCHAR  (50),
curp_u VARCHAR(18),
rfc_u VARCHAR(15),
cuenta_bancaria_u VARCHAR(30),
password_u VARCHAR(250),
activo_u BOOLEAN,
salario_u DECIMAL(8,2),
fecha_creacion_u DATETIME,
FOREIGN KEY (id_rol) REFERENCES ROLES (id_rol)
);

--tabla asistencia

CREATE TABLE ASISTENCIAS(
    id_asistencia INT(11)  UNSIGNED AUTO_INCREMENT NOT NULL  PRIMARY KEY,
    id_usuario INT(11) UNSIGNED,
    fecha_entrada DATETIME,
    fecha_salida DATETIME,
    FOREIGN KEY (id_usuario) REFERENCES USUARIOS (id_usuario)
);

--tabla  cartera
CREATE TABLE CARTERAS(
    id_cartera INT(11) UNSIGNED AUTO_INCREMENT NOT NULL  PRIMARY KEY, 
    nom_car VARCHAR(30),
    activo_car BOOLEAN
);
--tabla sucursal
CREATE TABLE SUCURSALES(
    id_sucursal INT(11)  UNSIGNED   NOT NULL PRIMARY KEY,
    id_cartera INT(11) UNSIGNED, 
    contacto_suc TEXT,
    correo_suc VARCHAR(50),
    direccion_suc TEXT,
    FOREIGN KEY(id_cartera) REFERENCES CARTERAS(id_cartera)
);



--tabla  cuenta
CREATE TABLE CUENTAS(
id_cuenta INT(11)    UNSIGNED NOT NULL PRIMARY KEY ,
id_operacion INT(11) UNSIGNED,
id_cliente INT (11) UNSIGNED,
id_cartera INT(11) UNSIGNED,
id_sucursal INT(11) UNSIGNED,
expediente_cu VARCHAR(30), 
vencimiento_cu TEXT, 
activo_cu BIT , 
datos_bancarios_cu  TEXT,
nombre_cu TEXT,
rfc_cu  VARCHAR(20), 
curp_cu VARCHAR(20) ,
nss_cu VARCHAR(20),
fecha_nacimiento_cu TEXT,
edad_cu VARCHAR(10),
direccion_cu TEXT,
tel1_cu  VARCHAR(15),
tel2_cu VARCHAR(15),
cel_cu VARCHAR (15),
compania_cu TEXT,
dir_trab_cu TEXT,
jefe_cu VARCHAR(80),
puesto_cu VARCHAR(80),
tel_trab1_cu  VARCHAR(15),
tel_trab2_cu VARCHAR(15),
extencion_trabajo VARCHAR(10),
liquidacion TEXT,
FOREIGN KEY (id_cartera) REFERENCES CARTERAS (id_cartera),
FOREIGN KEY(id_sucursal) REFERENCES SUCURSALES (id_sucursal)
 );

 --tabla credito
 CREATE TABLE CREDITOS(
    id_credito INT(11) UNSIGNED NOT NULL PRIMARY KEY,
    id_cuenta INT(11) UNSIGNED,
    vencimiento_cre TEXT,
    capital_insoluto_cre FLOAT,
    capital_vencido_cre FLOAT,
    dias_sin_movimiento_cre FLOAT,
    dias_vencidos_cre FLOAT,
    gastos_cobranza_cre FLOAT, 
    iva_gastos_cobranza_cre FLOAT,
    capital_contable_cre FLOAT,
    moratorios_cre FLOAT,
    interes_ordinario_cre FLOAT,
    iva_interes_ordinario_cre FLOAT,
    iva_interes_moratorio_cre FLOAT,
    total_adeudo_cre FLOAT,
    monto_vencido_cre FLOAT,
    fecha_asignacion_cre  TEXT,
    bucket_cre VARCHAR(50),
    producto_cre VARCHAR(50),
    tipo_credito_cre VARCHAR(50),
    plazo_pago_cre FLOAT,
    periodo_cre VARCHAR(50),
    monto_cre FLOAT,
    pagos_realizados_cre FLOAT,
    pago_mensual_cre FLOAT,
    pago_actual_cre FLOAT, 
    monto_batir_cre TEXT,
    monto_corrient_cre TEXT,
    monto_contener_cre TEXT,
FOREIGN KEY  (id_cuenta) REFERENCES CUENTAS (id_cuenta)
);

--tabla referencia
 CREATE TABLE  REFERENCIAS(
    id_referencia INT(11)UNSIGNED  NOT NULL  PRIMARY KEY,
    id_cuenta INT(11) UNSIGNED,
    nom_ref VARCHAR(80),
    tel_ref VARCHAR(20),
    calle_ref TEXT,
     num_ext_ref TEXT,
     num_int_ref TEXT,
     colonia_ref TEXT,
     municipio_ref TEXT,
     estado_ref TEXT,
     cp_ref TEXT,
     comentario_ref TEXT,
    parentesco_ref VARCHAR(30),
    FOREIGN KEY(id_cuenta) REFERENCES CUENTAS(id_cuenta)
 );

 --tabla aval 

 CREATE TABLE AVALES(
    id_aval INT(11) UNSIGNED  NOT NULL PRIMARY KEY,
    id_cuenta INT(11) UNSIGNED,
    nom_av VARCHAR(80),
    rfc_av VARCHAR(20),
    parentesco_av VARCHAR(30),
    calle_av TEXT,
     num_ext_av TEXT,
     num_int_av TEXT,
     colonia_av TEXT,
     municipio_av TEXT,
     estado_av TEXT,
     cp_av TEXT,
     comentario_av TEXT,
    tel1_av VARCHAR(20),
    tel2_av VARCHAR(20),
    cel_av VARCHAR(20),
    razon_social_av TEXT,
    compania_av TEXT,
    dir_trab_av TEXT,
    jefe_av VARCHAR(50),
    puesto_av VARCHAR(50),
    tel_trab1_av VARCHAR(20),
    tel_trab2_av VARCHAR(20),
    ext_trab_av VARCHAR(20),
    FOREIGN KEY (id_cuenta) REFERENCES CUENTAS(id_cuenta)
 );

--tabla cosolicitante
 CREATE TABLE COSOLICITANTES(
    id_cosolicitante INT(11)UNSIGNED NOT NULL   PRIMARY KEY,
    id_cuenta INT(11) UNSIGNED,
    nom_col VARCHAR(80),
    rfc_col VARCHAR(20),
    parentesco_col VARCHAR(30),
    calle_col TEXT,
     num_ext_col TEXT,
     num_int_col TEXT,
     colonia_col TEXT,
     municipio_col TEXT,
     estado_col TEXT,
     cp_col TEXT,
     comentario_col TEXT,
    tel1_col VARCHAR(30),
    tel2_col VARCHAR(30),
    cel_col VARCHAR(20),
    razon_social_col TEXT,
    compania_col TEXT,
    dir_trab_col TEXT,
    tel_trab1_col VARCHAR(20),
    tel_trab2_col VARCHAR(20),
    ext_trab_col VARCHAR(20),
    FOREIGN KEY (id_cuenta) REFERENCES CUENTAS(id_cuenta)
 );

  --tabla  historicos_pagos

   CREATE TABLE HISTORICOS_PAGOS(
      id_hispago  INT(11) UNSIGNED  AUTO_INCREMENT NOT NULL PRIMARY KEY,
      id_cuenta INT(11) UNSIGNED,
      monto_hp  TEXT,
      fecha_hp TEXT,
      sucursal_hp TEXT,
      FOREIGN KEY (id_cuenta) REFERENCES CUENTAS(id_cuenta)
   );


 --tabla accion
 CREATE TABLE ACCIONES (
    id_accion INT(11) UNSIGNED AUTO_INCREMENT  NOT NULL  PRIMARY KEY,
    nom_ac VARCHAR(50),
    clave_ac VARCHAR(50)
 );

 --tabla resultado
 CREATE TABLE RESULTADOS(
    id_resultado INT(11)UNSIGNED AUTO_INCREMENT NOT NULL  PRIMARY KEY,
    nom_re VARCHAR(50), 
    clave_re VARCHAR(50)
 );

 

 --tabla busqueda
 CREATE TABLE BUSQUEDAS(
    id_busqueda INT(11) UNSIGNED AUTO_INCREMENT  NOT NULL  PRIMARY KEY,
    id_usuario INT(11) UNSIGNED,
    id_cuenta INT(11) UNSIGNED,
    id_accion INT(11) UNSIGNED,
    id_resultado INT(11) UNSIGNED,
    institucion_bsq VARCHAR(50),
    curp_bsq  VARCHAR(18),
    nss_bsq  VARCHAR(15),
    fecha_alta_bsq  DATE,
    fecha_baja_bsq  DATE,
    salario_diario_bsq  FLOAT(10,2 ),
    salario_mensual_bsq  FLOAT(25,2),
    beneficiario1_bsq  TEXT,
    beneficiario2_bsq  TEXT,
    beneficiario3_bsq  TEXT,
    beneficiario4_bsq  TEXT,
    beneficiario5_bsq  TEXT,
    compania_bsq  VARCHAR(100),
    calle_bsq  VARCHAR(100),
    num_ext_bsq  VARCHAR(20),
    num_int_bsq  VARCHAR(20),
    colonia_bsq  VARCHAR(100),
    cp_bsq  VARCHAR(20),
    municipio_bsq  VARCHAR(100),
    estado_bsq VARCHAR(100),
    horario_bsq  TEXT,
    telefono1_bsq  VARCHAR(10),
    telefono2_bsq  VARCHAR(10),
    telefono3_bsq  VARCHAR(10),
    telefono4_bsq  VARCHAR(10),
    telefono5_bsq  VARCHAR(10),
    telefono6_bsq  VARCHAR(10),
    telefono7_bsq  VARCHAR(10),
    telefono8_bsq  VARCHAR(10),
    telefono9_bsq  VARCHAR(10),
    telefono10_bsq VARCHAR(10),
    extencion_bsq  VARCHAR(50),
    correo_bsq  VARCHAR(100),
    fecha_bsq  DATETIME,
    comentario_bsq  TEXT,
    entidad_bsq TEXT,
    link_bsq TEXT,
    fecha_especial_bsq DATE,
    contacto_bsq VARCHAR(30),
    estrategia_bsq VARCHAR(50),
    FOREIGN KEY (id_usuario) REFERENCES USUARIOS(id_usuario),
    FOREIGN KEY (id_cuenta) REFERENCES CUENTAS(id_cuenta),
    FOREIGN KEY (id_accion) REFERENCES  ACCIONES(id_accion),
    FOREIGN KEY (id_resultado)  REFERENCES  RESULTADOS(id_resultado)
 );

 --tabla gestiones
  CREATE TABLE GESTIONES(
      id_gestion INT(11)UNSIGNED  AUTO_INCREMENT  NOT NULL  PRIMARY KEY,
      id_usuario INT(11) UNSIGNED,
      id_cuenta INT(11) UNSIGNED,
      id_accion INT(11) UNSIGNED,
      id_resultado INT (11) UNSIGNED,
      fecha_ges DATETIME, 
      comentario_ges TEXT,
      FOREIGN KEY (id_usuario) REFERENCES USUARIOS(id_usuario),
      FOREIGN KEY (id_cuenta) REFERENCES CUENTAS(id_cuenta),
      FOREIGN KEY (id_accion) REFERENCES ACCIONES(id_accion),
      FOREIGN KEY (id_resultado)  REFERENCES  RESULTADOS(id_resultado)
  );

   --tabla especiales
   CREATE  TABLE ESPECIALES(
      id_especial INT(11) UNSIGNED AUTO_INCREMENT NOT NULL PRIMARY KEY,
      id_cuenta INT(11) UNSIGNED,
      id_usuario INT(11) UNSIGNED,
      correo_es  TEXT,
      fecha_inicio_es TEXT,
      estrategia_es TEXT,
      contacto_es TEXT, 
      direccion_es TEXT,
      tel1_es TEXT, 
      tel2_es TEXT, 
      cel_es TEXT,
      compania_es TEXT,
      direct_trab_es TEXT,
      puesto_es TEXT,
      horario_es TEXT,
      tel1_trab_es TEXT,
      tel2_trab_es TEXT,
      extrabajo_es TEXT,
      fecha_es DATETIME, 
      FOREIGN KEY (id_cuenta) REFERENCES CUENTAS(id_cuenta),
      FOREIGN KEY (id_usuario) REFERENCES USUARIOS(id_usuario)
   );

  --tabla pagos 
   CREATE TABLE PAGOS_PENDIENTES(
      id_pago INT(11) UNSIGNED AUTO_INCREMENT  PRIMARY KEY,
      id_cuenta INT(11) UNSIGNED,
      id_acumulado INT(11) UNSIGNED,
      fecha_pp DATE,
      monto_pp FLOAT,
      FOREIGN KEY (id_acumulado) REFERENCES ACUMULADO(id_acumulado),
      FOREIGN KEY (id_cuenta) REFERENCES CUENTAS(id_cuenta)
   );

   ---------- tabla propuesta para acumulado

   CREATE TABLE ACUMULADO (
      id_acumulado INT(11) UNSIGNED AUTO_INCREMENT NOT NULL PRIMARY KEY,
      id_cuenta INT(11) UNSIGNED,
      id_usuario INT(11) UNSIGNED,
      capital_insoluto_cre FLOAT,
      bucket_cre VARCHAR(50),
      fecha_negociacion DATE,
      monto_negociado INT(11),
      tipo_convenio VARCHAR(10),
      frecuencia_pago VARCHAR(10),
      plazo_pago int(11),
      fecha_prom DATE,
      FOREIGN KEY (id_usuario) REFERENCES USUARIOS(id_usuario),
      FOREIGN KEY (id_cuenta) REFERENCES CUENTAS(id_cuenta)
);

   --- tabla popuesta para pagos de negociaciones


   CREATE TABLE HISTORICO_PAGOS_SEGAC (
      id_pago INT(11) UNSIGNED AUTO_INCREMENT  PRIMARY KEY,
      id_cuenta INT(11) UNSIGNED,
      fecha_ps DATE,
      hora_pago_ps TIME,
      monto_ps FLOAT,
      folio_ps TEXT,
      cuenta_pago_ps TEXT,
      FOREIGN KEY (id_cuenta) REFERENCES CUENTAS(id_cuenta)
   );