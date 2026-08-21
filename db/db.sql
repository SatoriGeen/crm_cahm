-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 21-08-2026 a las 09:37:21
-- Versión del servidor: 5.7.44-48
-- Versión de PHP: 8.4.24

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `cahmcomm_db_cahm`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ACCIONES`
--

CREATE TABLE `ACCIONES` (
  `id_accion` int(11) UNSIGNED NOT NULL,
  `nom_ac` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `clave_ac` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ACUMULADO`
--

CREATE TABLE `ACUMULADO` (
  `id_acumulado` int(11) UNSIGNED NOT NULL,
  `id_cuenta` int(11) UNSIGNED DEFAULT NULL,
  `id_usuario` int(11) UNSIGNED DEFAULT NULL,
  `capital_insoluto_cre` float DEFAULT NULL,
  `bucket_cre` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `fecha_negociacion` date DEFAULT NULL,
  `monto_negociado` int(11) DEFAULT NULL,
  `tipo_convenio` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `frecuencia_pago` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `plazo_pago` int(11) DEFAULT NULL,
  `fecha_prom` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ASISTENCIAS`
--

CREATE TABLE `ASISTENCIAS` (
  `id_asistencia` int(11) UNSIGNED NOT NULL,
  `id_usuario` int(11) UNSIGNED DEFAULT NULL,
  `fecha_entrada` datetime DEFAULT NULL,
  `fecha_salida` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `AVALES`
--

CREATE TABLE `AVALES` (
  `id_aval` int(11) UNSIGNED NOT NULL,
  `id_cuenta` int(11) UNSIGNED DEFAULT NULL,
  `nom_av` varchar(80) COLLATE utf8_unicode_ci DEFAULT NULL,
  `rfc_av` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `parentesco_av` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `calle_av` text COLLATE utf8_unicode_ci,
  `num_ext_av` text COLLATE utf8_unicode_ci,
  `num_int_av` text COLLATE utf8_unicode_ci,
  `colonia_av` text COLLATE utf8_unicode_ci,
  `municipio_av` text COLLATE utf8_unicode_ci,
  `estado_av` text COLLATE utf8_unicode_ci,
  `cp_av` text COLLATE utf8_unicode_ci,
  `comentario_av` text COLLATE utf8_unicode_ci,
  `tel1_av` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tel2_av` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `cel_av` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `razon_social_av` text COLLATE utf8_unicode_ci,
  `compania_av` text COLLATE utf8_unicode_ci,
  `dir_trab_av` text COLLATE utf8_unicode_ci,
  `jefe_av` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `puesto_av` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tel_trab1_av` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tel_trab2_av` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `ext_trab_av` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `BUSQUEDAS`
--

CREATE TABLE `BUSQUEDAS` (
  `id_busqueda` int(11) UNSIGNED NOT NULL,
  `id_usuario` int(11) UNSIGNED DEFAULT NULL,
  `id_cuenta` int(11) UNSIGNED DEFAULT NULL,
  `id_accion` int(11) UNSIGNED DEFAULT NULL,
  `id_resultado` int(11) UNSIGNED DEFAULT NULL,
  `institucion_bsq` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `curp_bsq` varchar(18) COLLATE utf8_unicode_ci DEFAULT NULL,
  `nss_bsq` varchar(15) COLLATE utf8_unicode_ci DEFAULT NULL,
  `fecha_alta_bsq` date DEFAULT NULL,
  `fecha_baja_bsq` date DEFAULT NULL,
  `salario_diario_bsq` float(10,2) DEFAULT NULL,
  `salario_mensual_bsq` float(25,2) DEFAULT NULL,
  `beneficiario1_bsq` text COLLATE utf8_unicode_ci,
  `beneficiario2_bsq` text COLLATE utf8_unicode_ci,
  `beneficiario3_bsq` text COLLATE utf8_unicode_ci,
  `beneficiario4_bsq` text COLLATE utf8_unicode_ci,
  `beneficiario5_bsq` text COLLATE utf8_unicode_ci,
  `compania_bsq` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `calle_bsq` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `num_ext_bsq` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `num_int_bsq` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `colonia_bsq` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `cp_bsq` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `municipio_bsq` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `estado_bsq` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `horario_bsq` text COLLATE utf8_unicode_ci,
  `telefono1_bsq` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `telefono2_bsq` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `telefono3_bsq` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `telefono4_bsq` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `telefono5_bsq` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `telefono6_bsq` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `telefono7_bsq` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `telefono8_bsq` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `telefono9_bsq` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `telefono10_bsq` text COLLATE utf8_unicode_ci,
  `extencion_bsq` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `correo_bsq` text COLLATE utf8_unicode_ci,
  `fecha_bsq` datetime DEFAULT NULL,
  `comentario_bsq` text COLLATE utf8_unicode_ci,
  `entidad` text COLLATE utf8_unicode_ci,
  `link` text COLLATE utf8_unicode_ci,
  `fecha_especial` date DEFAULT NULL,
  `contacto` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `estrategia` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `CARTERAS`
--

CREATE TABLE `CARTERAS` (
  `id_cartera` int(11) UNSIGNED NOT NULL,
  `nom_car` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `activo_car` tinyint(1) DEFAULT NULL,
  `comentario` text COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `CATALOGO_JUZGADOS`
--

CREATE TABLE `CATALOGO_JUZGADOS` (
  `id_juzgado` int(11) NOT NULL,
  `juzgado_principal` varchar(250) COLLATE utf8_unicode_ci DEFAULT NULL,
  `juzgado_asignado` varchar(250) COLLATE utf8_unicode_ci DEFAULT NULL,
  `municipio_juzgado` varchar(55) COLLATE utf8_unicode_ci DEFAULT NULL,
  `estado_juzgado` varchar(55) COLLATE utf8_unicode_ci DEFAULT NULL,
  `num_juzgado` int(11) DEFAULT NULL,
  `num_piso` text COLLATE utf8_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `COSOLICITANTES`
--

CREATE TABLE `COSOLICITANTES` (
  `id_cosolicitante` int(11) UNSIGNED NOT NULL,
  `id_cuenta` int(11) UNSIGNED DEFAULT NULL,
  `nom_col` varchar(80) COLLATE utf8_unicode_ci DEFAULT NULL,
  `rfc_col` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `parentesco_col` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `calle_col` text COLLATE utf8_unicode_ci,
  `num_ext_col` text COLLATE utf8_unicode_ci,
  `num_int_col` text COLLATE utf8_unicode_ci,
  `colonia_col` text COLLATE utf8_unicode_ci,
  `municipio_col` text COLLATE utf8_unicode_ci,
  `estado_col` text COLLATE utf8_unicode_ci,
  `cp_col` text COLLATE utf8_unicode_ci,
  `comentario_col` text COLLATE utf8_unicode_ci,
  `tel1_col` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tel2_col` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `cel_col` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `razon_social_col` text COLLATE utf8_unicode_ci,
  `compania_col` text COLLATE utf8_unicode_ci,
  `dir_trab_col` text COLLATE utf8_unicode_ci,
  `tel_trab1_col` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tel_trab2_col` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `ext_trab_col` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `CREDITOS`
--

CREATE TABLE `CREDITOS` (
  `id_credito` int(11) UNSIGNED NOT NULL,
  `id_cuenta` int(11) UNSIGNED DEFAULT NULL,
  `vencimiento_cre` text COLLATE utf8_unicode_ci,
  `capital_insoluto_cre` float DEFAULT NULL,
  `capital_vencido_cre` float DEFAULT NULL,
  `dias_sin_movimiento_cre` float DEFAULT NULL,
  `dias_vencidos_cre` float DEFAULT NULL,
  `gastos_cobranza_cre` float DEFAULT NULL,
  `iva_gastos_cobranza_cre` float DEFAULT NULL,
  `capital_contable_cre` float DEFAULT NULL,
  `moratorios_cre` float DEFAULT NULL,
  `interes_ordinario_cre` float DEFAULT NULL,
  `iva_interes_ordinario_cre` float DEFAULT NULL,
  `iva_interes_moratorio_cre` float DEFAULT NULL,
  `total_adeudo_cre` float DEFAULT NULL,
  `monto_vencido_cre` float DEFAULT NULL,
  `fecha_asignacion_cre` text COLLATE utf8_unicode_ci,
  `bucket_cre` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `producto_cre` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tipo_credito_cre` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `plazo_pago_cre` float DEFAULT NULL,
  `periodo_cre` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `monto_cre` float DEFAULT NULL,
  `pagos_realizados_cre` float DEFAULT NULL,
  `pago_mensual_cre` float DEFAULT NULL,
  `pago_actual_cre` float DEFAULT NULL,
  `monto_batir_cre` float DEFAULT NULL,
  `monto_corrient_cre` float DEFAULT NULL,
  `monto_contener_cre` float DEFAULT NULL,
  `fecha_disposicion` text COLLATE utf8_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `CUENTAS`
--

CREATE TABLE `CUENTAS` (
  `id_cuenta` int(11) UNSIGNED NOT NULL,
  `id_operacion` int(11) UNSIGNED DEFAULT NULL,
  `id_cliente` int(11) UNSIGNED DEFAULT NULL,
  `id_cartera` int(11) UNSIGNED DEFAULT NULL,
  `id_sucursal` int(11) UNSIGNED DEFAULT NULL,
  `expediente_cu` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `vencimiento_cu` text COLLATE utf8_unicode_ci,
  `activo_cu` int(1) DEFAULT NULL,
  `datos_bancarios_cu` text COLLATE utf8_unicode_ci,
  `nombre_cu` text COLLATE utf8_unicode_ci,
  `rfc_cu` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `curp_cu` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `nss_cu` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `fecha_nacimiento_cu` text COLLATE utf8_unicode_ci,
  `edad_cu` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `direccion_cu` text COLLATE utf8_unicode_ci,
  `tel1_cu` varchar(15) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tel2_cu` varchar(15) COLLATE utf8_unicode_ci DEFAULT NULL,
  `cel_cu` varchar(15) COLLATE utf8_unicode_ci DEFAULT NULL,
  `compania_cu` text COLLATE utf8_unicode_ci,
  `dir_trab_cu` text COLLATE utf8_unicode_ci,
  `jefe_cu` varchar(80) COLLATE utf8_unicode_ci DEFAULT NULL,
  `puesto_cu` varchar(80) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tel_trab1_cu` varchar(15) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tel_trab2_cu` varchar(15) COLLATE utf8_unicode_ci DEFAULT NULL,
  `extencion_trabajo` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `liquidacion` text COLLATE utf8_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `DATOS_CUENTAS`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `DATOS_CUENTAS` (
`ID_DEMANDA` int(11)
,`id_cuenta` int(10) unsigned
,`FECHA_DE_INGRESO` date
,`ABOGADO_ASIGNADO` varchar(255)
,`VALOR_PAGARE` varchar(20)
,`expediente_cu` varchar(30)
,`nombre_cu` text
,`VALOR_15` double
,`VALOR_30` double
);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `DEMANDAS_P`
--

CREATE TABLE `DEMANDAS_P` (
  `ID_DEMANDA` int(11) NOT NULL,
  `id_cuenta` int(10) UNSIGNED DEFAULT NULL,
  `TIPO_PROCEDIMIENTO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `PROCESO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `FECHA_DE_INGRESO` date DEFAULT NULL,
  `JUZGADO_DE_INGRESO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `EXPEDIENTE` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `LUGAR_DE_INGRESO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `USUARIO_INGRESO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `FECHA_INP_USUARIO` datetime DEFAULT NULL,
  `ACTOR_DEM` text COLLATE utf8_unicode_ci,
  `LIC_A_CARGO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `HORA_JA` time DEFAULT NULL,
  `FECHA_AUDICENCIA` date DEFAULT NULL,
  `ABOGADO_ASIGNADO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `DIRECCION_ESCRITO` text COLLATE utf8_unicode_ci,
  `VALOR_PAGARE` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `FECHA_VENC_PAGARE` date DEFAULT NULL,
  `P_AUT` text COLLATE utf8_unicode_ci,
  `FECHA_PROX_REVISION_P1` date DEFAULT NULL,
  `FLAG_ONE` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `FECHA_FIRMA_PAGARE` date DEFAULT NULL,
  `INTERES_MORATORIO` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `INTERES_ORDINARIO` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `FECHA_ENDOSO_PAG` date DEFAULT NULL,
  `FECHA_ENDOSO_PROP` date DEFAULT NULL,
  `BENEFICIARIO_ENDOSO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `TIPO_ENDOSO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `COMENTARIOS_DEM1` text COLLATE utf8_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `DEMANDAS_P2`
--

CREATE TABLE `DEMANDAS_P2` (
  `ID_DEMANDA` int(11) NOT NULL,
  `id_cuenta` int(10) UNSIGNED DEFAULT NULL,
  `PREVIENE` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `CAUSA` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `EXHORTO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `LUGAR` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `JUZGADO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `EXPEDIENTE_EXHORTO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `FECHA_IN_EXHORTO` date DEFAULT NULL,
  `FECHA_RESPUESTA_CAUSA` date DEFAULT NULL,
  `COMENTARIO_DEM` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `USUARIO_INGRESO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `FECHA_INP_USUARIO` datetime DEFAULT NULL,
  `FECHA_CEDULA` date DEFAULT NULL,
  `FECHA_PROX_REVISION_P2` date DEFAULT NULL,
  `FLAG_TWO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `FECHA_CITA_FOLIO` date DEFAULT NULL,
  `FOLIO_CITA` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `COMENTARIOS_DEM2` text COLLATE utf8_unicode_ci,
  `FIN_EXHORTO` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `DEMANDAS_P3`
--

CREATE TABLE `DEMANDAS_P3` (
  `ID_DEMANDA` int(11) NOT NULL,
  `id_cuenta` int(10) UNSIGNED DEFAULT NULL,
  `NOTIFICADO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `CAUSA` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `USUARIO_INGRESO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `FECHA_INP_USUARIO` datetime DEFAULT NULL,
  `CARTA_CONTACTO` varchar(5) COLLATE utf8_unicode_ci DEFAULT NULL,
  `ACUERDO_ACTUARIO` varchar(5) COLLATE utf8_unicode_ci DEFAULT NULL,
  `FECHA_PROX_REVISION_P3` date DEFAULT NULL,
  `TIPO_CONVENIO_P3` varchar(5) COLLATE utf8_unicode_ci DEFAULT NULL,
  `FLAG_THREE` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `COMENTARIOS_DEM3` text COLLATE utf8_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `DEMANDAS_P4`
--

CREATE TABLE `DEMANDAS_P4` (
  `ID_DEMANDA` int(11) NOT NULL,
  `id_cuenta` int(10) UNSIGNED DEFAULT NULL,
  `CONTESTA_EN_8_DIAS` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `ACCION` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `FECHA_PUBLICACION` date DEFAULT NULL,
  `USUARIO_INGRESO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `FECHA_INP_USUARIO` datetime DEFAULT NULL,
  `FECHA_PROX_REVISION_P4` date DEFAULT NULL,
  `FECHA_PROM_REB` date DEFAULT NULL,
  `CAUSA` text COLLATE utf8_unicode_ci,
  `FLAG_FOUR` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `COMENTARIOS_DEM4` text COLLATE utf8_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `DEMANDAS_PACT`
--

CREATE TABLE `DEMANDAS_PACT` (
  `ID_DEMANDA` int(11) NOT NULL,
  `id_cuenta` int(10) UNSIGNED DEFAULT NULL,
  `NOMBRE_ACTUARIO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `TELEFONO_ACTUARIO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `FECHA_CITA` date DEFAULT NULL,
  `HORA` time DEFAULT NULL,
  `FECHA_PROX_REVISION_PACT` date DEFAULT NULL,
  `FECHA_RESPUESTA_CITA` date DEFAULT NULL,
  `FLAG_ACT` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `USUARIO_INGRESO` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `FECHA_INP_USUARIO` datetime DEFAULT NULL,
  `COMENTARIOS_DEMACT` text COLLATE utf8_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ESPECIALES`
--

CREATE TABLE `ESPECIALES` (
  `id_especial` int(11) UNSIGNED NOT NULL,
  `id_cuenta` int(11) UNSIGNED DEFAULT NULL,
  `id_usuario` int(11) UNSIGNED DEFAULT NULL,
  `correo_es` text COLLATE utf8_unicode_ci,
  `fecha_inicio_es` text COLLATE utf8_unicode_ci,
  `estrategia_es` text COLLATE utf8_unicode_ci,
  `contacto_es` text COLLATE utf8_unicode_ci,
  `direccion_es` text COLLATE utf8_unicode_ci,
  `tel1_es` text COLLATE utf8_unicode_ci,
  `tel2_es` text COLLATE utf8_unicode_ci,
  `cel_es` text COLLATE utf8_unicode_ci,
  `compania_es` text COLLATE utf8_unicode_ci,
  `direct_trab_es` text COLLATE utf8_unicode_ci,
  `puesto_es` text COLLATE utf8_unicode_ci,
  `horario_es` text COLLATE utf8_unicode_ci,
  `tel1_trab_es` text COLLATE utf8_unicode_ci,
  `tel2_trab_es` text COLLATE utf8_unicode_ci,
  `extrabajo_es` text COLLATE utf8_unicode_ci,
  `fecha_es` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ESTATUS_PAGOS`
--

CREATE TABLE `ESTATUS_PAGOS` (
  `id_estatus` int(11) NOT NULL,
  `id_hispago` int(11) UNSIGNED DEFAULT NULL,
  `id_cuenta` int(11) UNSIGNED DEFAULT NULL,
  `fecha_validacion` datetime DEFAULT NULL,
  `estatus_pago` tinyint(1) DEFAULT NULL,
  `monto_pagado` float DEFAULT NULL,
  `porcentaje_considerado` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `GESTIONES`
--

CREATE TABLE `GESTIONES` (
  `id_gestion` int(11) UNSIGNED NOT NULL,
  `id_usuario` int(11) UNSIGNED DEFAULT NULL,
  `id_cuenta` int(11) UNSIGNED DEFAULT NULL,
  `id_accion` int(11) UNSIGNED DEFAULT NULL,
  `id_resultado` int(11) UNSIGNED DEFAULT NULL,
  `fecha_ges` datetime DEFAULT NULL,
  `comentario_ges` text COLLATE utf8_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `HISTORICOS_PAGOS`
--

CREATE TABLE `HISTORICOS_PAGOS` (
  `id_hispago` int(11) UNSIGNED NOT NULL,
  `id_cuenta` int(11) UNSIGNED DEFAULT NULL,
  `monto_hp` text COLLATE utf8_unicode_ci,
  `fecha_hp` datetime DEFAULT NULL,
  `sucursal_hp` text COLLATE utf8_unicode_ci,
  `bucket` varchar(15) COLLATE utf8_unicode_ci NOT NULL,
  `cartera` text COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `HISTORICO_PAGOS_SEGAC`
--

CREATE TABLE `HISTORICO_PAGOS_SEGAC` (
  `id_pago` int(11) UNSIGNED NOT NULL,
  `id_cuenta` int(11) UNSIGNED DEFAULT NULL,
  `fecha_ps` date DEFAULT NULL,
  `hora_pago_ps` time DEFAULT NULL,
  `monto_ps` float DEFAULT NULL,
  `folio_ps` text COLLATE utf8_unicode_ci,
  `cuenta_pago_ps` text COLLATE utf8_unicode_ci,
  `tipo_pago` text COLLATE utf8_unicode_ci,
  `id_usuario` int(11) DEFAULT NULL,
  `estatus_ps` text COLLATE utf8_unicode_ci,
  `fecha_validacion_ps` datetime DEFAULT NULL,
  `monto_pendiente_ps` float DEFAULT NULL,
  `fecha_pendiente_ps` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `PAGOS_PENDIENTES`
--

CREATE TABLE `PAGOS_PENDIENTES` (
  `id_pago` int(11) UNSIGNED NOT NULL,
  `id_cuenta` int(11) UNSIGNED DEFAULT NULL,
  `id_acumulado` int(11) UNSIGNED DEFAULT NULL,
  `id_pago_segac` int(11) UNSIGNED DEFAULT NULL,
  `fecha_pp` date DEFAULT NULL,
  `monto_pp` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `REFERENCIAS`
--

CREATE TABLE `REFERENCIAS` (
  `id_referencia` int(11) UNSIGNED NOT NULL,
  `id_cuenta` int(11) UNSIGNED DEFAULT NULL,
  `nom_ref` varchar(80) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tel_ref` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `calle_ref` text COLLATE utf8_unicode_ci,
  `num_ext_ref` text COLLATE utf8_unicode_ci,
  `num_int_ref` text COLLATE utf8_unicode_ci,
  `colonia_ref` text COLLATE utf8_unicode_ci,
  `municipio_ref` text COLLATE utf8_unicode_ci,
  `estado_ref` text COLLATE utf8_unicode_ci,
  `cp_ref` text COLLATE utf8_unicode_ci,
  `comentario_ref` text COLLATE utf8_unicode_ci,
  `parentesco_ref` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registros_consultas`
--

CREATE TABLE `registros_consultas` (
  `id_consulta` int(11) NOT NULL,
  `id_usuario` varchar(18) COLLATE utf8_unicode_ci DEFAULT NULL,
  `expediente` varchar(18) COLLATE utf8_unicode_ci DEFAULT NULL,
  `id_operacion` varchar(18) COLLATE utf8_unicode_ci DEFAULT NULL,
  `fecha_consulta` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `RESULTADOS`
--

CREATE TABLE `RESULTADOS` (
  `id_resultado` int(11) UNSIGNED NOT NULL,
  `nom_re` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `clave_re` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ROLES`
--

CREATE TABLE `ROLES` (
  `id_rol` int(11) UNSIGNED NOT NULL,
  `nom_rol` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `SOLICITUDES_POSPONER_TAREA`
--

CREATE TABLE `SOLICITUDES_POSPONER_TAREA` (
  `id_tar_pos` int(11) NOT NULL,
  `id_tarea` int(11) NOT NULL,
  `usuario_solicita` varchar(30) COLLATE utf8_unicode_ci NOT NULL,
  `nueva_fecha` date NOT NULL,
  `motivo` text COLLATE utf8_unicode_ci NOT NULL,
  `estado` enum('pendiente','aprobado','rechazado') COLLATE utf8_unicode_ci DEFAULT 'pendiente',
  `fecha_solicitud` datetime DEFAULT CURRENT_TIMESTAMP,
  `fecha_respuesta` datetime DEFAULT NULL,
  `usuario_responde` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `SUCURSALES`
--

CREATE TABLE `SUCURSALES` (
  `id_sucursal` int(11) UNSIGNED NOT NULL,
  `id_cartera` int(11) UNSIGNED DEFAULT NULL,
  `contacto_suc` text COLLATE utf8_unicode_ci,
  `correo_suc` text COLLATE utf8_unicode_ci,
  `direccion_suc` text COLLATE utf8_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `TAREAS`
--

CREATE TABLE `TAREAS` (
  `id_tarea` int(11) UNSIGNED NOT NULL,
  `id_cuenta` int(10) UNSIGNED DEFAULT NULL,
  `expediente_cu` varchar(15) COLLATE utf8_unicode_ci DEFAULT NULL,
  `descripcion_tarea` text COLLATE utf8_unicode_ci,
  `estatus_tarea` varchar(15) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tipo_tarea` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `juzgado_tarea` text COLLATE utf8_unicode_ci,
  `id_juzgado_fk` int(11) DEFAULT NULL,
  `expediente_juzgado` varchar(15) COLLATE utf8_unicode_ci DEFAULT NULL,
  `numero_exhorto` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `fecha_tarea` date DEFAULT NULL,
  `usuario_asignado_a_tarea` varchar(15) COLLATE utf8_unicode_ci DEFAULT NULL,
  `comentarios_tarea` text COLLATE utf8_unicode_ci,
  `fecha_inp_usuario` datetime DEFAULT NULL,
  `usuario_ingreso` varchar(15) COLLATE utf8_unicode_ci DEFAULT NULL,
  `secretaria` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `fecha_ultima_publicacion` date DEFAULT NULL,
  `tarea_previa_id` int(11) DEFAULT NULL,
  `id_pago_pendiente` int(11) UNSIGNED DEFAULT NULL,
  `notas_cierre` text COLLATE utf8_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `TAREAS_DIRECCIONES`
--

CREATE TABLE `TAREAS_DIRECCIONES` (
  `id_direccion` int(11) NOT NULL,
  `id_tarea_fk` int(10) UNSIGNED NOT NULL,
  `calle` varchar(150) COLLATE utf8_unicode_ci NOT NULL,
  `no_exterior` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `no_interior` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `colonia` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `cp` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `municipio_alcaldia` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `estado` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `entre_calles` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `referencias` text COLLATE utf8_unicode_ci,
  `coordenadas` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tipo_dir` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `USUARIOS`
--

CREATE TABLE `USUARIOS` (
  `id_usuario` int(11) UNSIGNED NOT NULL,
  `id_rol` int(11) UNSIGNED DEFAULT NULL,
  `usuario` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `nom_u` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `apellidop_u` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `apellidom_u` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `curp_u` varchar(18) COLLATE utf8_unicode_ci DEFAULT NULL,
  `rfc_u` varchar(15) COLLATE utf8_unicode_ci DEFAULT NULL,
  `cuenta_bancaria_u` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
  `password_u` varchar(250) COLLATE utf8_unicode_ci DEFAULT NULL,
  `activo_u` tinyint(1) DEFAULT NULL,
  `salario_u` decimal(8,2) DEFAULT NULL,
  `fecha_creacion_u` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vistabusquedas`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vistabusquedas` (
`id_busqueda` int(11) unsigned
,`expediente_cu` varchar(30)
,`nombre_cu` text
,`direccion_cu` text
,`activo_cu` int(1)
,`id_usuario` int(11) unsigned
,`usuario` varchar(30)
,`id_cuenta` int(11) unsigned
,`clave_ac` varchar(50)
,`id_resultado` int(11) unsigned
,`clave_re` varchar(50)
,`institucion_bsq` varchar(50)
,`curp_bsq` varchar(18)
,`nss_bsq` varchar(15)
,`fecha_alta_bsq` date
,`fecha_baja_bsq` date
,`salario_diario_bsq` float(10,2)
,`salario_mensual_bsq` float(25,2)
,`beneficiario1_bsq` text
,`beneficiario2_bsq` text
,`beneficiario3_bsq` text
,`beneficiario4_bsq` text
,`beneficiario5_bsq` text
,`compania_bsq` varchar(100)
,`calle_bsq` varchar(100)
,`num_ext_bsq` varchar(20)
,`num_int_bsq` varchar(20)
,`colonia_bsq` varchar(100)
,`cp_bsq` varchar(20)
,`municipio_bsq` varchar(100)
,`estado_bsq` varchar(100)
,`horario_bsq` text
,`telefono1_bsq` varchar(10)
,`telefono2_bsq` varchar(10)
,`telefono3_bsq` varchar(10)
,`telefono4_bsq` varchar(10)
,`telefono5_bsq` varchar(10)
,`telefono6_bsq` varchar(10)
,`telefono7_bsq` varchar(10)
,`telefono8_bsq` varchar(10)
,`telefono9_bsq` varchar(10)
,`telefono10_bsq` text
,`extencion_bsq` varchar(50)
,`correo_bsq` text
,`fecha_bsq` datetime
,`comentario_bsq` text
,`fecha_especial` date
,`link` text
,`entidad` text
,`contacto` varchar(30)
,`estrategia` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vistadatoscuenta`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vistadatoscuenta` (
`id_cuenta` int(11) unsigned
,`id_operacion` int(11) unsigned
,`id_cliente` int(11) unsigned
,`nom_car` varchar(30)
,`contacto_suc` text
,`correo_suc` text
,`direccion_suc` text
,`expediente_cu` varchar(30)
,`vencimiento_cu` text
,`activo_cu` int(1)
,`datos_bancarios_cu` text
,`nombre_cu` text
,`rfc_cu` varchar(20)
,`curp_cu` varchar(20)
,`nss_cu` varchar(20)
,`fecha_nacimiento_cu` text
,`edad_cu` varchar(10)
,`direccion_cu` text
,`tel1_cu` varchar(15)
,`tel2_cu` varchar(15)
,`cel_cu` varchar(15)
,`compania_cu` text
,`dir_trab_cu` text
,`jefe_cu` varchar(80)
,`puesto_cu` varchar(80)
,`tel_trab1_cu` varchar(15)
,`tel_trab2_cu` varchar(15)
,`extencion_trabajo` varchar(10)
,`liquidacion` text
,`nom_av` varchar(80)
,`rfc_av` varchar(20)
,`parentesco_av` varchar(30)
,`calle_av` text
,`num_ext_av` text
,`num_int_av` text
,`colonia_av` text
,`municipio_av` text
,`estado_av` text
,`cp_av` text
,`comentario_av` text
,`tel1_av` varchar(20)
,`tel2_av` varchar(20)
,`cel_av` varchar(20)
,`razon_social_av` text
,`compania_av` text
,`dir_trab_av` text
,`jefe_av` varchar(50)
,`puesto_av` varchar(50)
,`tel_trab1_av` varchar(20)
,`tel_trab2_av` varchar(20)
,`ext_trab_av` varchar(20)
,`nom_col` varchar(80)
,`rfc_col` varchar(20)
,`parentesco_col` varchar(30)
,`calle_col` text
,`num_ext_col` text
,`num_int_col` text
,`colonia_col` text
,`municipio_col` text
,`estado_col` text
,`cp_col` text
,`comentario_col` text
,`tel1_col` varchar(30)
,`tel2_col` varchar(30)
,`cel_col` varchar(20)
,`razon_social_col` text
,`compania_col` text
,`dir_trab_col` text
,`tel_trab1_col` varchar(20)
,`tel_trab2_col` varchar(20)
,`ext_trab_col` varchar(20)
,`vencimiento_cre` text
,`capital_insoluto_cre` float
,`capital_vencido_cre` float
,`dias_sin_movimiento_cre` float
,`dias_vencidos_cre` float
,`gastos_cobranza_cre` float
,`iva_gastos_cobranza_cre` float
,`capital_contable_cre` float
,`moratorios_cre` float
,`interes_ordinario_cre` float
,`iva_interes_ordinario_cre` float
,`iva_interes_moratorio_cre` float
,`total_adeudo_cre` float
,`monto_vencido_cre` float
,`fecha_asignacion_cre` text
,`bucket_cre` varchar(50)
,`producto_cre` varchar(50)
,`tipo_credito_cre` varchar(50)
,`plazo_pago_cre` float
,`periodo_cre` varchar(50)
,`monto_cre` float
,`pagos_realizados_cre` float
,`pago_mensual_cre` float
,`pago_actual_cre` float
,`monto_batir_cre` float
,`monto_corrient_cre` float
,`monto_contener_cre` float
,`fecha_disposicion` text
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vistaespeciales`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vistaespeciales` (
`id_especial` int(11) unsigned
,`usuario` varchar(30)
,`id_cuenta` int(11) unsigned
,`expediente_cu` varchar(30)
,`correo_es` text
,`fecha_inicio_es` text
,`nombre_cu` text
,`estrategia_es` text
,`contacto_es` text
,`direccion_es` text
,`tel1_es` text
,`tel2_es` text
,`cel_es` text
,`compania_es` text
,`direct_trab_es` text
,`puesto_es` text
,`horario_es` text
,`tel1_trab_es` text
,`tel2_trab_es` text
,`extrabajo_es` text
,`fecha_es` datetime
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vistagestiones`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vistagestiones` (
`id_gestion` int(11) unsigned
,`nombre_cu` text
,`expediente_cu` varchar(30)
,`id_operacion` int(11) unsigned
,`id_usuario` int(11) unsigned
,`usuario` varchar(30)
,`id_cuenta` int(11) unsigned
,`clave_ac` varchar(50)
,`clave_re` varchar(50)
,`fecha_ges` datetime
,`comentario_ges` text
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vistahiseg`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vistahiseg` (
`id_pago` int(11) unsigned
,`id_cuenta` int(11) unsigned
,`fecha_ps` date
,`hora_pago_ps` time
,`monto_ps` float
,`folio_ps` text
,`cuenta_pago_ps` text
,`tipo_pago` text
,`estatus_ps` text
,`expediente_cu` varchar(30)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vistahispagos`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vistahispagos` (
`expediente_cu` varchar(30)
,`id_hispago` int(11) unsigned
,`monto_hp` text
,`fecha_hp` datetime
,`sucursal_hp` text
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vistareferencias`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vistareferencias` (
`expediente_cu` varchar(30)
,`nom_ref` varchar(80)
,`tel_ref` varchar(20)
,`calle_ref` text
,`num_ext_ref` text
,`num_int_ref` text
,`colonia_ref` text
,`municipio_ref` text
,`estado_ref` text
,`cp_ref` text
,`comentario_ref` text
,`parentesco_ref` varchar(30)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vistausuario`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vistausuario` (
`id_usuario` int(11) unsigned
,`id_rol` int(11) unsigned
,`nom_rol` varchar(30)
,`usuario` varchar(30)
,`nom_u` varchar(30)
,`apellidop_u` varchar(50)
,`apellidom_u` varchar(50)
,`curp_u` varchar(18)
,`rfc_u` varchar(15)
,`cuenta_bancaria_u` varchar(30)
,`password_u` varchar(250)
,`activo_u` tinyint(1)
,`salario_u` decimal(8,2)
,`fecha_creacion_u` datetime
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `VISTA_DEMANDAS_P`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `VISTA_DEMANDAS_P` (
`ID_DEMANDA` int(11)
,`id_cuenta` int(10) unsigned
,`TIPO_PROCEDIMIENTO` varchar(255)
,`PROCESO` varchar(255)
,`FECHA_DE_INGRESO` date
,`JUZGADO_DE_INGRESO` varchar(255)
,`EXPEDIENTE` varchar(255)
,`LUGAR_DE_INGRESO` varchar(255)
,`USUARIO_INGRESO` varchar(255)
,`FECHA_INP_USUARIO` datetime
,`ACTOR_DEM` text
,`FECHA_AUDICENCIA` date
,`HORA_JA` time
,`LIC_A_CARGO` varchar(255)
,`ABOGADO_ASIGNADO` varchar(255)
,`DIRECCION_ESCRITO` text
,`VALOR_PAGARE` varchar(20)
,`FECHA_VENC_PAGARE` date
,`P_AUT` text
,`FECHA_PROX_REVISION_P1` date
,`FLAG_ONE` varchar(255)
,`INTERES_MORATORIO` varchar(20)
,`INTERES_ORDINARIO` varchar(20)
,`FECHA_ENDOSO_PAG` date
,`FECHA_ENDOSO_PROP` date
,`BENEFICIARIO_ENDOSO` varchar(255)
,`COMENTARIOS_DEM1` text
,`TIPO_ENDOSO` varchar(255)
,`FECHA_FIRMA_PAGARE` date
,`expediente_cu` varchar(30)
,`nombre_cu` text
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `VISTA_DEMANDAS_P2`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `VISTA_DEMANDAS_P2` (
`ID_DEMANDA` int(11)
,`id_cuenta` int(10) unsigned
,`PREVIENE` varchar(255)
,`CAUSA` varchar(255)
,`EXHORTO` varchar(255)
,`LUGAR` varchar(255)
,`JUZGADO` varchar(255)
,`EXPEDIENTE_EXHORTO` varchar(255)
,`FECHA_IN_EXHORTO` date
,`FECHA_RESPUESTA_CAUSA` date
,`COMENTARIO_DEM` varchar(255)
,`USUARIO_INGRESO` varchar(255)
,`FECHA_INP_USUARIO` datetime
,`FECHA_PROX_REVISION_P2` date
,`FECHA_CEDULA` date
,`FLAG_TWO` varchar(255)
,`FECHA_CITA_FOLIO` date
,`FOLIO_CITA` varchar(255)
,`COMENTARIOS_DEM2` text
,`FIN_EXHORTO` date
,`expediente_cu` varchar(30)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `VISTA_DEMANDAS_P3`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `VISTA_DEMANDAS_P3` (
`ID_DEMANDA` int(11)
,`id_cuenta` int(10) unsigned
,`NOTIFICADO` varchar(255)
,`CAUSA` varchar(255)
,`USUARIO_INGRESO` varchar(255)
,`FECHA_INP_USUARIO` datetime
,`CARTA_CONTACTO` varchar(5)
,`ACUERDO_ACTUARIO` varchar(5)
,`FECHA_PROX_REVISION_P3` date
,`TIPO_CONVENIO_P3` varchar(5)
,`FLAG_THREE` varchar(255)
,`COMENTARIOS_DEM3` text
,`expediente_cu` varchar(30)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `VISTA_DEMANDAS_P4`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `VISTA_DEMANDAS_P4` (
`ID_DEMANDA` int(11)
,`id_cuenta` int(10) unsigned
,`CONTESTA_EN_8_DIAS` varchar(255)
,`ACCION` varchar(255)
,`FECHA_PUBLICACION` date
,`USUARIO_INGRESO` varchar(255)
,`FECHA_INP_USUARIO` datetime
,`FECHA_PROX_REVISION_P4` date
,`FECHA_PROM_REB` date
,`CAUSA` text
,`FLAG_FOUR` varchar(255)
,`COMENTARIOS_DEM4` text
,`expediente_cu` varchar(30)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `VISTA_DEMANDAS_PACT`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `VISTA_DEMANDAS_PACT` (
`ID_DEMANDA` int(11)
,`id_cuenta` int(10) unsigned
,`NOMBRE_ACTUARIO` varchar(255)
,`TELEFONO_ACTUARIO` varchar(255)
,`FECHA_CITA` date
,`HORA` time
,`USUARIO_INGRESO` varchar(255)
,`FECHA_INP_USUARIO` datetime
,`FECHA_PROX_REVISION_PACT` date
,`FECHA_RESPUESTA_CITA` date
,`FLAG_ACT` varchar(255)
,`COMENTARIOS_DEMACT` text
,`expediente_cu` varchar(30)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `VISTA_ESTATUS_PAGOS`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `VISTA_ESTATUS_PAGOS` (
`id_estatus` int(11)
,`id_hispago` int(11) unsigned
,`id_cuenta` int(11) unsigned
,`fecha_validacion` datetime
,`estatus_pago` tinyint(1)
,`monto_hp` text
,`fecha_hp` datetime
,`sucursal_hp` text
,`monto_pagado` float
);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `ACCIONES`
--
ALTER TABLE `ACCIONES`
  ADD PRIMARY KEY (`id_accion`);

--
-- Indices de la tabla `ACUMULADO`
--
ALTER TABLE `ACUMULADO`
  ADD PRIMARY KEY (`id_acumulado`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_cuenta` (`id_cuenta`);

--
-- Indices de la tabla `ASISTENCIAS`
--
ALTER TABLE `ASISTENCIAS`
  ADD PRIMARY KEY (`id_asistencia`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `AVALES`
--
ALTER TABLE `AVALES`
  ADD PRIMARY KEY (`id_aval`),
  ADD KEY `id_cuenta` (`id_cuenta`);

--
-- Indices de la tabla `BUSQUEDAS`
--
ALTER TABLE `BUSQUEDAS`
  ADD PRIMARY KEY (`id_busqueda`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_cuenta` (`id_cuenta`),
  ADD KEY `id_accion` (`id_accion`),
  ADD KEY `id_resultado` (`id_resultado`);

--
-- Indices de la tabla `CARTERAS`
--
ALTER TABLE `CARTERAS`
  ADD PRIMARY KEY (`id_cartera`);

--
-- Indices de la tabla `CATALOGO_JUZGADOS`
--
ALTER TABLE `CATALOGO_JUZGADOS`
  ADD PRIMARY KEY (`id_juzgado`);

--
-- Indices de la tabla `COSOLICITANTES`
--
ALTER TABLE `COSOLICITANTES`
  ADD PRIMARY KEY (`id_cosolicitante`),
  ADD KEY `id_cuenta` (`id_cuenta`);

--
-- Indices de la tabla `CREDITOS`
--
ALTER TABLE `CREDITOS`
  ADD PRIMARY KEY (`id_credito`),
  ADD KEY `id_cuenta` (`id_cuenta`);

--
-- Indices de la tabla `CUENTAS`
--
ALTER TABLE `CUENTAS`
  ADD PRIMARY KEY (`id_cuenta`),
  ADD KEY `id_cartera` (`id_cartera`),
  ADD KEY `id_sucursal` (`id_sucursal`);

--
-- Indices de la tabla `DEMANDAS_P`
--
ALTER TABLE `DEMANDAS_P`
  ADD PRIMARY KEY (`ID_DEMANDA`),
  ADD KEY `id_cuenta` (`id_cuenta`);

--
-- Indices de la tabla `DEMANDAS_P2`
--
ALTER TABLE `DEMANDAS_P2`
  ADD PRIMARY KEY (`ID_DEMANDA`),
  ADD KEY `id_cuenta` (`id_cuenta`);

--
-- Indices de la tabla `DEMANDAS_P3`
--
ALTER TABLE `DEMANDAS_P3`
  ADD PRIMARY KEY (`ID_DEMANDA`),
  ADD KEY `id_cuenta` (`id_cuenta`);

--
-- Indices de la tabla `DEMANDAS_P4`
--
ALTER TABLE `DEMANDAS_P4`
  ADD PRIMARY KEY (`ID_DEMANDA`),
  ADD KEY `id_cuenta` (`id_cuenta`);

--
-- Indices de la tabla `DEMANDAS_PACT`
--
ALTER TABLE `DEMANDAS_PACT`
  ADD PRIMARY KEY (`ID_DEMANDA`),
  ADD KEY `id_cuenta` (`id_cuenta`);

--
-- Indices de la tabla `ESPECIALES`
--
ALTER TABLE `ESPECIALES`
  ADD PRIMARY KEY (`id_especial`),
  ADD KEY `id_cuenta` (`id_cuenta`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `ESTATUS_PAGOS`
--
ALTER TABLE `ESTATUS_PAGOS`
  ADD PRIMARY KEY (`id_estatus`),
  ADD KEY `id_cuenta` (`id_cuenta`),
  ADD KEY `id_hispago` (`id_hispago`);

--
-- Indices de la tabla `GESTIONES`
--
ALTER TABLE `GESTIONES`
  ADD PRIMARY KEY (`id_gestion`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_cuenta` (`id_cuenta`),
  ADD KEY `id_accion` (`id_accion`),
  ADD KEY `id_resultado` (`id_resultado`);

--
-- Indices de la tabla `HISTORICOS_PAGOS`
--
ALTER TABLE `HISTORICOS_PAGOS`
  ADD PRIMARY KEY (`id_hispago`),
  ADD KEY `id_cuenta` (`id_cuenta`);

--
-- Indices de la tabla `HISTORICO_PAGOS_SEGAC`
--
ALTER TABLE `HISTORICO_PAGOS_SEGAC`
  ADD PRIMARY KEY (`id_pago`),
  ADD KEY `id_cuenta` (`id_cuenta`);

--
-- Indices de la tabla `PAGOS_PENDIENTES`
--
ALTER TABLE `PAGOS_PENDIENTES`
  ADD PRIMARY KEY (`id_pago`),
  ADD KEY `id_acumulado` (`id_acumulado`),
  ADD KEY `id_cuenta` (`id_cuenta`);

--
-- Indices de la tabla `REFERENCIAS`
--
ALTER TABLE `REFERENCIAS`
  ADD PRIMARY KEY (`id_referencia`),
  ADD KEY `id_cuenta` (`id_cuenta`);

--
-- Indices de la tabla `registros_consultas`
--
ALTER TABLE `registros_consultas`
  ADD PRIMARY KEY (`id_consulta`);

--
-- Indices de la tabla `RESULTADOS`
--
ALTER TABLE `RESULTADOS`
  ADD PRIMARY KEY (`id_resultado`);

--
-- Indices de la tabla `ROLES`
--
ALTER TABLE `ROLES`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `SOLICITUDES_POSPONER_TAREA`
--
ALTER TABLE `SOLICITUDES_POSPONER_TAREA`
  ADD PRIMARY KEY (`id_tar_pos`);

--
-- Indices de la tabla `SUCURSALES`
--
ALTER TABLE `SUCURSALES`
  ADD PRIMARY KEY (`id_sucursal`),
  ADD KEY `id_cartera` (`id_cartera`);

--
-- Indices de la tabla `TAREAS`
--
ALTER TABLE `TAREAS`
  ADD PRIMARY KEY (`id_tarea`);

--
-- Indices de la tabla `TAREAS_DIRECCIONES`
--
ALTER TABLE `TAREAS_DIRECCIONES`
  ADD PRIMARY KEY (`id_direccion`),
  ADD KEY `id_tarea_fk` (`id_tarea_fk`);

--
-- Indices de la tabla `USUARIOS`
--
ALTER TABLE `USUARIOS`
  ADD PRIMARY KEY (`id_usuario`),
  ADD KEY `id_rol` (`id_rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `ACCIONES`
--
ALTER TABLE `ACCIONES`
  MODIFY `id_accion` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ACUMULADO`
--
ALTER TABLE `ACUMULADO`
  MODIFY `id_acumulado` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ASISTENCIAS`
--
ALTER TABLE `ASISTENCIAS`
  MODIFY `id_asistencia` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `BUSQUEDAS`
--
ALTER TABLE `BUSQUEDAS`
  MODIFY `id_busqueda` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `CARTERAS`
--
ALTER TABLE `CARTERAS`
  MODIFY `id_cartera` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `CATALOGO_JUZGADOS`
--
ALTER TABLE `CATALOGO_JUZGADOS`
  MODIFY `id_juzgado` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `DEMANDAS_P`
--
ALTER TABLE `DEMANDAS_P`
  MODIFY `ID_DEMANDA` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `DEMANDAS_P2`
--
ALTER TABLE `DEMANDAS_P2`
  MODIFY `ID_DEMANDA` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `DEMANDAS_P3`
--
ALTER TABLE `DEMANDAS_P3`
  MODIFY `ID_DEMANDA` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `DEMANDAS_P4`
--
ALTER TABLE `DEMANDAS_P4`
  MODIFY `ID_DEMANDA` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `DEMANDAS_PACT`
--
ALTER TABLE `DEMANDAS_PACT`
  MODIFY `ID_DEMANDA` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ESPECIALES`
--
ALTER TABLE `ESPECIALES`
  MODIFY `id_especial` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ESTATUS_PAGOS`
--
ALTER TABLE `ESTATUS_PAGOS`
  MODIFY `id_estatus` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `GESTIONES`
--
ALTER TABLE `GESTIONES`
  MODIFY `id_gestion` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `HISTORICOS_PAGOS`
--
ALTER TABLE `HISTORICOS_PAGOS`
  MODIFY `id_hispago` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `HISTORICO_PAGOS_SEGAC`
--
ALTER TABLE `HISTORICO_PAGOS_SEGAC`
  MODIFY `id_pago` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `PAGOS_PENDIENTES`
--
ALTER TABLE `PAGOS_PENDIENTES`
  MODIFY `id_pago` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `registros_consultas`
--
ALTER TABLE `registros_consultas`
  MODIFY `id_consulta` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `RESULTADOS`
--
ALTER TABLE `RESULTADOS`
  MODIFY `id_resultado` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `ROLES`
--
ALTER TABLE `ROLES`
  MODIFY `id_rol` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `SOLICITUDES_POSPONER_TAREA`
--
ALTER TABLE `SOLICITUDES_POSPONER_TAREA`
  MODIFY `id_tar_pos` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `TAREAS`
--
ALTER TABLE `TAREAS`
  MODIFY `id_tarea` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `TAREAS_DIRECCIONES`
--
ALTER TABLE `TAREAS_DIRECCIONES`
  MODIFY `id_direccion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `USUARIOS`
--
ALTER TABLE `USUARIOS`
  MODIFY `id_usuario` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

-- --------------------------------------------------------

--
-- Estructura para la vista `DATOS_CUENTAS`
--
DROP TABLE IF EXISTS `DATOS_CUENTAS`;

CREATE ALGORITHM=UNDEFINED DEFINER=`cahmcomm`@`%` SQL SECURITY DEFINER VIEW `DATOS_CUENTAS`  AS SELECT `d`.`ID_DEMANDA` AS `ID_DEMANDA`, `d`.`id_cuenta` AS `id_cuenta`, `d`.`FECHA_DE_INGRESO` AS `FECHA_DE_INGRESO`, `d`.`ABOGADO_ASIGNADO` AS `ABOGADO_ASIGNADO`, `d`.`VALOR_PAGARE` AS `VALOR_PAGARE`, `c`.`expediente_cu` AS `expediente_cu`, `c`.`nombre_cu` AS `nombre_cu`, (`d`.`VALOR_PAGARE` * 0.15) AS `VALOR_15`, ((`d`.`VALOR_PAGARE` * 0.3) * 0.4) AS `VALOR_30` FROM (`DEMANDAS_P` `d` join `CUENTAS` `c` on((`d`.`id_cuenta` = `c`.`id_cuenta`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vistabusquedas`
--
DROP TABLE IF EXISTS `vistabusquedas`;

CREATE ALGORITHM=UNDEFINED DEFINER=`cahmcomm_admin`@`%` SQL SECURITY DEFINER VIEW `vistabusquedas`  AS SELECT `BUSQUEDAS`.`id_busqueda` AS `id_busqueda`, `CUENTAS`.`expediente_cu` AS `expediente_cu`, `CUENTAS`.`nombre_cu` AS `nombre_cu`, `CUENTAS`.`direccion_cu` AS `direccion_cu`, `CUENTAS`.`activo_cu` AS `activo_cu`, `USUARIOS`.`id_usuario` AS `id_usuario`, `USUARIOS`.`usuario` AS `usuario`, `CUENTAS`.`id_cuenta` AS `id_cuenta`, `ACCIONES`.`clave_ac` AS `clave_ac`, `RESULTADOS`.`id_resultado` AS `id_resultado`, `RESULTADOS`.`clave_re` AS `clave_re`, `BUSQUEDAS`.`institucion_bsq` AS `institucion_bsq`, `BUSQUEDAS`.`curp_bsq` AS `curp_bsq`, `BUSQUEDAS`.`nss_bsq` AS `nss_bsq`, `BUSQUEDAS`.`fecha_alta_bsq` AS `fecha_alta_bsq`, `BUSQUEDAS`.`fecha_baja_bsq` AS `fecha_baja_bsq`, `BUSQUEDAS`.`salario_diario_bsq` AS `salario_diario_bsq`, `BUSQUEDAS`.`salario_mensual_bsq` AS `salario_mensual_bsq`, `BUSQUEDAS`.`beneficiario1_bsq` AS `beneficiario1_bsq`, `BUSQUEDAS`.`beneficiario2_bsq` AS `beneficiario2_bsq`, `BUSQUEDAS`.`beneficiario3_bsq` AS `beneficiario3_bsq`, `BUSQUEDAS`.`beneficiario4_bsq` AS `beneficiario4_bsq`, `BUSQUEDAS`.`beneficiario5_bsq` AS `beneficiario5_bsq`, `BUSQUEDAS`.`compania_bsq` AS `compania_bsq`, `BUSQUEDAS`.`calle_bsq` AS `calle_bsq`, `BUSQUEDAS`.`num_ext_bsq` AS `num_ext_bsq`, `BUSQUEDAS`.`num_int_bsq` AS `num_int_bsq`, `BUSQUEDAS`.`colonia_bsq` AS `colonia_bsq`, `BUSQUEDAS`.`cp_bsq` AS `cp_bsq`, `BUSQUEDAS`.`municipio_bsq` AS `municipio_bsq`, `BUSQUEDAS`.`estado_bsq` AS `estado_bsq`, `BUSQUEDAS`.`horario_bsq` AS `horario_bsq`, `BUSQUEDAS`.`telefono1_bsq` AS `telefono1_bsq`, `BUSQUEDAS`.`telefono2_bsq` AS `telefono2_bsq`, `BUSQUEDAS`.`telefono3_bsq` AS `telefono3_bsq`, `BUSQUEDAS`.`telefono4_bsq` AS `telefono4_bsq`, `BUSQUEDAS`.`telefono5_bsq` AS `telefono5_bsq`, `BUSQUEDAS`.`telefono6_bsq` AS `telefono6_bsq`, `BUSQUEDAS`.`telefono7_bsq` AS `telefono7_bsq`, `BUSQUEDAS`.`telefono8_bsq` AS `telefono8_bsq`, `BUSQUEDAS`.`telefono9_bsq` AS `telefono9_bsq`, `BUSQUEDAS`.`telefono10_bsq` AS `telefono10_bsq`, `BUSQUEDAS`.`extencion_bsq` AS `extencion_bsq`, `BUSQUEDAS`.`correo_bsq` AS `correo_bsq`, `BUSQUEDAS`.`fecha_bsq` AS `fecha_bsq`, `BUSQUEDAS`.`comentario_bsq` AS `comentario_bsq`, `BUSQUEDAS`.`fecha_especial` AS `fecha_especial`, `BUSQUEDAS`.`link` AS `link`, `BUSQUEDAS`.`entidad` AS `entidad`, `BUSQUEDAS`.`contacto` AS `contacto`, `BUSQUEDAS`.`estrategia` AS `estrategia` FROM ((((`BUSQUEDAS` join `USUARIOS` on((`BUSQUEDAS`.`id_usuario` = `USUARIOS`.`id_usuario`))) join `ACCIONES` on((`BUSQUEDAS`.`id_accion` = `ACCIONES`.`id_accion`))) join `RESULTADOS` on((`BUSQUEDAS`.`id_resultado` = `RESULTADOS`.`id_resultado`))) join `CUENTAS` on((`BUSQUEDAS`.`id_cuenta` = `CUENTAS`.`id_cuenta`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vistadatoscuenta`
--
DROP TABLE IF EXISTS `vistadatoscuenta`;

CREATE ALGORITHM=UNDEFINED DEFINER=`cahmcomm`@`%` SQL SECURITY DEFINER VIEW `vistadatoscuenta`  AS SELECT `CUENTAS`.`id_cuenta` AS `id_cuenta`, `CUENTAS`.`id_operacion` AS `id_operacion`, `CUENTAS`.`id_cliente` AS `id_cliente`, `CARTERAS`.`nom_car` AS `nom_car`, `SUCURSALES`.`contacto_suc` AS `contacto_suc`, `SUCURSALES`.`correo_suc` AS `correo_suc`, `SUCURSALES`.`direccion_suc` AS `direccion_suc`, `CUENTAS`.`expediente_cu` AS `expediente_cu`, `CUENTAS`.`vencimiento_cu` AS `vencimiento_cu`, `CUENTAS`.`activo_cu` AS `activo_cu`, `CUENTAS`.`datos_bancarios_cu` AS `datos_bancarios_cu`, `CUENTAS`.`nombre_cu` AS `nombre_cu`, `CUENTAS`.`rfc_cu` AS `rfc_cu`, `CUENTAS`.`curp_cu` AS `curp_cu`, `CUENTAS`.`nss_cu` AS `nss_cu`, `CUENTAS`.`fecha_nacimiento_cu` AS `fecha_nacimiento_cu`, `CUENTAS`.`edad_cu` AS `edad_cu`, `CUENTAS`.`direccion_cu` AS `direccion_cu`, `CUENTAS`.`tel1_cu` AS `tel1_cu`, `CUENTAS`.`tel2_cu` AS `tel2_cu`, `CUENTAS`.`cel_cu` AS `cel_cu`, `CUENTAS`.`compania_cu` AS `compania_cu`, `CUENTAS`.`dir_trab_cu` AS `dir_trab_cu`, `CUENTAS`.`jefe_cu` AS `jefe_cu`, `CUENTAS`.`puesto_cu` AS `puesto_cu`, `CUENTAS`.`tel_trab1_cu` AS `tel_trab1_cu`, `CUENTAS`.`tel_trab2_cu` AS `tel_trab2_cu`, `CUENTAS`.`extencion_trabajo` AS `extencion_trabajo`, `CUENTAS`.`liquidacion` AS `liquidacion`, `AVALES`.`nom_av` AS `nom_av`, `AVALES`.`rfc_av` AS `rfc_av`, `AVALES`.`parentesco_av` AS `parentesco_av`, `AVALES`.`calle_av` AS `calle_av`, `AVALES`.`num_ext_av` AS `num_ext_av`, `AVALES`.`num_int_av` AS `num_int_av`, `AVALES`.`colonia_av` AS `colonia_av`, `AVALES`.`municipio_av` AS `municipio_av`, `AVALES`.`estado_av` AS `estado_av`, `AVALES`.`cp_av` AS `cp_av`, `AVALES`.`comentario_av` AS `comentario_av`, `AVALES`.`tel1_av` AS `tel1_av`, `AVALES`.`tel2_av` AS `tel2_av`, `AVALES`.`cel_av` AS `cel_av`, `AVALES`.`razon_social_av` AS `razon_social_av`, `AVALES`.`compania_av` AS `compania_av`, `AVALES`.`dir_trab_av` AS `dir_trab_av`, `AVALES`.`jefe_av` AS `jefe_av`, `AVALES`.`puesto_av` AS `puesto_av`, `AVALES`.`tel_trab1_av` AS `tel_trab1_av`, `AVALES`.`tel_trab2_av` AS `tel_trab2_av`, `AVALES`.`ext_trab_av` AS `ext_trab_av`, `COSOLICITANTES`.`nom_col` AS `nom_col`, `COSOLICITANTES`.`rfc_col` AS `rfc_col`, `COSOLICITANTES`.`parentesco_col` AS `parentesco_col`, `COSOLICITANTES`.`calle_col` AS `calle_col`, `COSOLICITANTES`.`num_ext_col` AS `num_ext_col`, `COSOLICITANTES`.`num_int_col` AS `num_int_col`, `COSOLICITANTES`.`colonia_col` AS `colonia_col`, `COSOLICITANTES`.`municipio_col` AS `municipio_col`, `COSOLICITANTES`.`estado_col` AS `estado_col`, `COSOLICITANTES`.`cp_col` AS `cp_col`, `COSOLICITANTES`.`comentario_col` AS `comentario_col`, `COSOLICITANTES`.`tel1_col` AS `tel1_col`, `COSOLICITANTES`.`tel2_col` AS `tel2_col`, `COSOLICITANTES`.`cel_col` AS `cel_col`, `COSOLICITANTES`.`razon_social_col` AS `razon_social_col`, `COSOLICITANTES`.`compania_col` AS `compania_col`, `COSOLICITANTES`.`dir_trab_col` AS `dir_trab_col`, `COSOLICITANTES`.`tel_trab1_col` AS `tel_trab1_col`, `COSOLICITANTES`.`tel_trab2_col` AS `tel_trab2_col`, `COSOLICITANTES`.`ext_trab_col` AS `ext_trab_col`, `CREDITOS`.`vencimiento_cre` AS `vencimiento_cre`, `CREDITOS`.`capital_insoluto_cre` AS `capital_insoluto_cre`, `CREDITOS`.`capital_vencido_cre` AS `capital_vencido_cre`, `CREDITOS`.`dias_sin_movimiento_cre` AS `dias_sin_movimiento_cre`, `CREDITOS`.`dias_vencidos_cre` AS `dias_vencidos_cre`, `CREDITOS`.`gastos_cobranza_cre` AS `gastos_cobranza_cre`, `CREDITOS`.`iva_gastos_cobranza_cre` AS `iva_gastos_cobranza_cre`, `CREDITOS`.`capital_contable_cre` AS `capital_contable_cre`, `CREDITOS`.`moratorios_cre` AS `moratorios_cre`, `CREDITOS`.`interes_ordinario_cre` AS `interes_ordinario_cre`, `CREDITOS`.`iva_interes_ordinario_cre` AS `iva_interes_ordinario_cre`, `CREDITOS`.`iva_interes_moratorio_cre` AS `iva_interes_moratorio_cre`, `CREDITOS`.`total_adeudo_cre` AS `total_adeudo_cre`, `CREDITOS`.`monto_vencido_cre` AS `monto_vencido_cre`, `CREDITOS`.`fecha_asignacion_cre` AS `fecha_asignacion_cre`, `CREDITOS`.`bucket_cre` AS `bucket_cre`, `CREDITOS`.`producto_cre` AS `producto_cre`, `CREDITOS`.`tipo_credito_cre` AS `tipo_credito_cre`, `CREDITOS`.`plazo_pago_cre` AS `plazo_pago_cre`, `CREDITOS`.`periodo_cre` AS `periodo_cre`, `CREDITOS`.`monto_cre` AS `monto_cre`, `CREDITOS`.`pagos_realizados_cre` AS `pagos_realizados_cre`, `CREDITOS`.`pago_mensual_cre` AS `pago_mensual_cre`, `CREDITOS`.`pago_actual_cre` AS `pago_actual_cre`, `CREDITOS`.`monto_batir_cre` AS `monto_batir_cre`, `CREDITOS`.`monto_corrient_cre` AS `monto_corrient_cre`, `CREDITOS`.`monto_contener_cre` AS `monto_contener_cre`, `CREDITOS`.`fecha_disposicion` AS `fecha_disposicion` FROM (((((`CUENTAS` join `CARTERAS` on((`CUENTAS`.`id_cartera` = `CARTERAS`.`id_cartera`))) join `SUCURSALES` on((`CUENTAS`.`id_sucursal` = `SUCURSALES`.`id_sucursal`))) join `AVALES` on((`AVALES`.`id_cuenta` = `CUENTAS`.`id_cuenta`))) join `COSOLICITANTES` on((`COSOLICITANTES`.`id_cuenta` = `CUENTAS`.`id_cuenta`))) join `CREDITOS` on((`CREDITOS`.`id_cuenta` = `CUENTAS`.`id_cuenta`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vistaespeciales`
--
DROP TABLE IF EXISTS `vistaespeciales`;

CREATE ALGORITHM=UNDEFINED DEFINER=`cahmcomm_admin`@`%` SQL SECURITY DEFINER VIEW `vistaespeciales`  AS SELECT `ESPECIALES`.`id_especial` AS `id_especial`, `USUARIOS`.`usuario` AS `usuario`, `ESPECIALES`.`id_cuenta` AS `id_cuenta`, `CUENTAS`.`expediente_cu` AS `expediente_cu`, `ESPECIALES`.`correo_es` AS `correo_es`, `ESPECIALES`.`fecha_inicio_es` AS `fecha_inicio_es`, `CUENTAS`.`nombre_cu` AS `nombre_cu`, `ESPECIALES`.`estrategia_es` AS `estrategia_es`, `ESPECIALES`.`contacto_es` AS `contacto_es`, `ESPECIALES`.`direccion_es` AS `direccion_es`, `ESPECIALES`.`tel1_es` AS `tel1_es`, `ESPECIALES`.`tel2_es` AS `tel2_es`, `ESPECIALES`.`cel_es` AS `cel_es`, `ESPECIALES`.`compania_es` AS `compania_es`, `ESPECIALES`.`direct_trab_es` AS `direct_trab_es`, `ESPECIALES`.`puesto_es` AS `puesto_es`, `ESPECIALES`.`horario_es` AS `horario_es`, `ESPECIALES`.`tel1_trab_es` AS `tel1_trab_es`, `ESPECIALES`.`tel2_trab_es` AS `tel2_trab_es`, `ESPECIALES`.`extrabajo_es` AS `extrabajo_es`, `ESPECIALES`.`fecha_es` AS `fecha_es` FROM ((`ESPECIALES` join `CUENTAS` on((`ESPECIALES`.`id_cuenta` = `CUENTAS`.`id_cuenta`))) join `USUARIOS` on((`ESPECIALES`.`id_usuario` = `USUARIOS`.`id_usuario`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vistagestiones`
--
DROP TABLE IF EXISTS `vistagestiones`;

CREATE ALGORITHM=UNDEFINED DEFINER=`cahmcomm_admin`@`%` SQL SECURITY DEFINER VIEW `vistagestiones`  AS SELECT `GESTIONES`.`id_gestion` AS `id_gestion`, `CUENTAS`.`nombre_cu` AS `nombre_cu`, `CUENTAS`.`expediente_cu` AS `expediente_cu`, `CUENTAS`.`id_operacion` AS `id_operacion`, `GESTIONES`.`id_usuario` AS `id_usuario`, `USUARIOS`.`usuario` AS `usuario`, `GESTIONES`.`id_cuenta` AS `id_cuenta`, `ACCIONES`.`clave_ac` AS `clave_ac`, `RESULTADOS`.`clave_re` AS `clave_re`, `GESTIONES`.`fecha_ges` AS `fecha_ges`, `GESTIONES`.`comentario_ges` AS `comentario_ges` FROM ((((`GESTIONES` join `USUARIOS` on((`GESTIONES`.`id_usuario` = `USUARIOS`.`id_usuario`))) join `ACCIONES` on((`GESTIONES`.`id_accion` = `ACCIONES`.`id_accion`))) join `RESULTADOS` on((`GESTIONES`.`id_resultado` = `RESULTADOS`.`id_resultado`))) join `CUENTAS` on((`GESTIONES`.`id_cuenta` = `CUENTAS`.`id_cuenta`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vistahiseg`
--
DROP TABLE IF EXISTS `vistahiseg`;

CREATE ALGORITHM=UNDEFINED DEFINER=`cahmcomm`@`%` SQL SECURITY DEFINER VIEW `vistahiseg`  AS SELECT `hp`.`id_pago` AS `id_pago`, `hp`.`id_cuenta` AS `id_cuenta`, `hp`.`fecha_ps` AS `fecha_ps`, `hp`.`hora_pago_ps` AS `hora_pago_ps`, `hp`.`monto_ps` AS `monto_ps`, `hp`.`folio_ps` AS `folio_ps`, `hp`.`cuenta_pago_ps` AS `cuenta_pago_ps`, `hp`.`tipo_pago` AS `tipo_pago`, `hp`.`estatus_ps` AS `estatus_ps`, `c`.`expediente_cu` AS `expediente_cu` FROM (`HISTORICO_PAGOS_SEGAC` `hp` join `CUENTAS` `c` on((`hp`.`id_cuenta` = `c`.`id_cuenta`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vistahispagos`
--
DROP TABLE IF EXISTS `vistahispagos`;

CREATE ALGORITHM=UNDEFINED DEFINER=`cahmcomm_admin`@`%` SQL SECURITY DEFINER VIEW `vistahispagos`  AS SELECT `CUENTAS`.`expediente_cu` AS `expediente_cu`, `HISTORICOS_PAGOS`.`id_hispago` AS `id_hispago`, `HISTORICOS_PAGOS`.`monto_hp` AS `monto_hp`, `HISTORICOS_PAGOS`.`fecha_hp` AS `fecha_hp`, `HISTORICOS_PAGOS`.`sucursal_hp` AS `sucursal_hp` FROM (`HISTORICOS_PAGOS` join `CUENTAS` on((`HISTORICOS_PAGOS`.`id_cuenta` = `CUENTAS`.`id_cuenta`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vistareferencias`
--
DROP TABLE IF EXISTS `vistareferencias`;

CREATE ALGORITHM=UNDEFINED DEFINER=`cahmcomm_admin`@`%` SQL SECURITY DEFINER VIEW `vistareferencias`  AS SELECT `CUENTAS`.`expediente_cu` AS `expediente_cu`, `REFERENCIAS`.`nom_ref` AS `nom_ref`, `REFERENCIAS`.`tel_ref` AS `tel_ref`, `REFERENCIAS`.`calle_ref` AS `calle_ref`, `REFERENCIAS`.`num_ext_ref` AS `num_ext_ref`, `REFERENCIAS`.`num_int_ref` AS `num_int_ref`, `REFERENCIAS`.`colonia_ref` AS `colonia_ref`, `REFERENCIAS`.`municipio_ref` AS `municipio_ref`, `REFERENCIAS`.`estado_ref` AS `estado_ref`, `REFERENCIAS`.`cp_ref` AS `cp_ref`, `REFERENCIAS`.`comentario_ref` AS `comentario_ref`, `REFERENCIAS`.`parentesco_ref` AS `parentesco_ref` FROM (`REFERENCIAS` join `CUENTAS` on((`REFERENCIAS`.`id_cuenta` = `CUENTAS`.`id_cuenta`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vistausuario`
--
DROP TABLE IF EXISTS `vistausuario`;

CREATE ALGORITHM=UNDEFINED DEFINER=`cahmcomm_admin`@`%` SQL SECURITY DEFINER VIEW `vistausuario`  AS SELECT `USUARIOS`.`id_usuario` AS `id_usuario`, `USUARIOS`.`id_rol` AS `id_rol`, `ROLES`.`nom_rol` AS `nom_rol`, `USUARIOS`.`usuario` AS `usuario`, `USUARIOS`.`nom_u` AS `nom_u`, `USUARIOS`.`apellidop_u` AS `apellidop_u`, `USUARIOS`.`apellidom_u` AS `apellidom_u`, `USUARIOS`.`curp_u` AS `curp_u`, `USUARIOS`.`rfc_u` AS `rfc_u`, `USUARIOS`.`cuenta_bancaria_u` AS `cuenta_bancaria_u`, `USUARIOS`.`password_u` AS `password_u`, `USUARIOS`.`activo_u` AS `activo_u`, `USUARIOS`.`salario_u` AS `salario_u`, `USUARIOS`.`fecha_creacion_u` AS `fecha_creacion_u` FROM (`USUARIOS` join `ROLES` on((`USUARIOS`.`id_rol` = `ROLES`.`id_rol`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `VISTA_DEMANDAS_P`
--
DROP TABLE IF EXISTS `VISTA_DEMANDAS_P`;

CREATE ALGORITHM=UNDEFINED DEFINER=`cahmcomm`@`%` SQL SECURITY DEFINER VIEW `VISTA_DEMANDAS_P`  AS SELECT `d`.`ID_DEMANDA` AS `ID_DEMANDA`, `d`.`id_cuenta` AS `id_cuenta`, `d`.`TIPO_PROCEDIMIENTO` AS `TIPO_PROCEDIMIENTO`, `d`.`PROCESO` AS `PROCESO`, `d`.`FECHA_DE_INGRESO` AS `FECHA_DE_INGRESO`, `d`.`JUZGADO_DE_INGRESO` AS `JUZGADO_DE_INGRESO`, `d`.`EXPEDIENTE` AS `EXPEDIENTE`, `d`.`LUGAR_DE_INGRESO` AS `LUGAR_DE_INGRESO`, `d`.`USUARIO_INGRESO` AS `USUARIO_INGRESO`, `d`.`FECHA_INP_USUARIO` AS `FECHA_INP_USUARIO`, `d`.`ACTOR_DEM` AS `ACTOR_DEM`, `d`.`FECHA_AUDICENCIA` AS `FECHA_AUDICENCIA`, `d`.`HORA_JA` AS `HORA_JA`, `d`.`LIC_A_CARGO` AS `LIC_A_CARGO`, `d`.`ABOGADO_ASIGNADO` AS `ABOGADO_ASIGNADO`, `d`.`DIRECCION_ESCRITO` AS `DIRECCION_ESCRITO`, `d`.`VALOR_PAGARE` AS `VALOR_PAGARE`, `d`.`FECHA_VENC_PAGARE` AS `FECHA_VENC_PAGARE`, `d`.`P_AUT` AS `P_AUT`, `d`.`FECHA_PROX_REVISION_P1` AS `FECHA_PROX_REVISION_P1`, `d`.`FLAG_ONE` AS `FLAG_ONE`, `d`.`INTERES_MORATORIO` AS `INTERES_MORATORIO`, `d`.`INTERES_ORDINARIO` AS `INTERES_ORDINARIO`, `d`.`FECHA_ENDOSO_PAG` AS `FECHA_ENDOSO_PAG`, `d`.`FECHA_ENDOSO_PROP` AS `FECHA_ENDOSO_PROP`, `d`.`BENEFICIARIO_ENDOSO` AS `BENEFICIARIO_ENDOSO`, `d`.`COMENTARIOS_DEM1` AS `COMENTARIOS_DEM1`, `d`.`TIPO_ENDOSO` AS `TIPO_ENDOSO`, `d`.`FECHA_FIRMA_PAGARE` AS `FECHA_FIRMA_PAGARE`, `c`.`expediente_cu` AS `expediente_cu`, `c`.`nombre_cu` AS `nombre_cu` FROM (`DEMANDAS_P` `d` join `CUENTAS` `c` on((`d`.`id_cuenta` = `c`.`id_cuenta`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `VISTA_DEMANDAS_P2`
--
DROP TABLE IF EXISTS `VISTA_DEMANDAS_P2`;

CREATE ALGORITHM=UNDEFINED DEFINER=`cahmcomm`@`%` SQL SECURITY DEFINER VIEW `VISTA_DEMANDAS_P2`  AS SELECT `dp`.`ID_DEMANDA` AS `ID_DEMANDA`, `dp`.`id_cuenta` AS `id_cuenta`, `dp`.`PREVIENE` AS `PREVIENE`, `dp`.`CAUSA` AS `CAUSA`, `dp`.`EXHORTO` AS `EXHORTO`, `dp`.`LUGAR` AS `LUGAR`, `dp`.`JUZGADO` AS `JUZGADO`, `dp`.`EXPEDIENTE_EXHORTO` AS `EXPEDIENTE_EXHORTO`, `dp`.`FECHA_IN_EXHORTO` AS `FECHA_IN_EXHORTO`, `dp`.`FECHA_RESPUESTA_CAUSA` AS `FECHA_RESPUESTA_CAUSA`, `dp`.`COMENTARIO_DEM` AS `COMENTARIO_DEM`, `dp`.`USUARIO_INGRESO` AS `USUARIO_INGRESO`, `dp`.`FECHA_INP_USUARIO` AS `FECHA_INP_USUARIO`, `dp`.`FECHA_PROX_REVISION_P2` AS `FECHA_PROX_REVISION_P2`, `dp`.`FECHA_CEDULA` AS `FECHA_CEDULA`, `dp`.`FLAG_TWO` AS `FLAG_TWO`, `dp`.`FECHA_CITA_FOLIO` AS `FECHA_CITA_FOLIO`, `dp`.`FOLIO_CITA` AS `FOLIO_CITA`, `dp`.`COMENTARIOS_DEM2` AS `COMENTARIOS_DEM2`, `dp`.`FIN_EXHORTO` AS `FIN_EXHORTO`, `c`.`expediente_cu` AS `expediente_cu` FROM (`DEMANDAS_P2` `dp` join `CUENTAS` `c` on((`dp`.`id_cuenta` = `c`.`id_cuenta`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `VISTA_DEMANDAS_P3`
--
DROP TABLE IF EXISTS `VISTA_DEMANDAS_P3`;

CREATE ALGORITHM=UNDEFINED DEFINER=`cahmcomm`@`%` SQL SECURITY DEFINER VIEW `VISTA_DEMANDAS_P3`  AS SELECT `dp`.`ID_DEMANDA` AS `ID_DEMANDA`, `dp`.`id_cuenta` AS `id_cuenta`, `dp`.`NOTIFICADO` AS `NOTIFICADO`, `dp`.`CAUSA` AS `CAUSA`, `dp`.`USUARIO_INGRESO` AS `USUARIO_INGRESO`, `dp`.`FECHA_INP_USUARIO` AS `FECHA_INP_USUARIO`, `dp`.`CARTA_CONTACTO` AS `CARTA_CONTACTO`, `dp`.`ACUERDO_ACTUARIO` AS `ACUERDO_ACTUARIO`, `dp`.`FECHA_PROX_REVISION_P3` AS `FECHA_PROX_REVISION_P3`, `dp`.`TIPO_CONVENIO_P3` AS `TIPO_CONVENIO_P3`, `dp`.`FLAG_THREE` AS `FLAG_THREE`, `dp`.`COMENTARIOS_DEM3` AS `COMENTARIOS_DEM3`, `c`.`expediente_cu` AS `expediente_cu` FROM (`DEMANDAS_P3` `dp` join `CUENTAS` `c` on((`dp`.`id_cuenta` = `c`.`id_cuenta`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `VISTA_DEMANDAS_P4`
--
DROP TABLE IF EXISTS `VISTA_DEMANDAS_P4`;

CREATE ALGORITHM=UNDEFINED DEFINER=`cahmcomm`@`%` SQL SECURITY DEFINER VIEW `VISTA_DEMANDAS_P4`  AS SELECT `dp`.`ID_DEMANDA` AS `ID_DEMANDA`, `dp`.`id_cuenta` AS `id_cuenta`, `dp`.`CONTESTA_EN_8_DIAS` AS `CONTESTA_EN_8_DIAS`, `dp`.`ACCION` AS `ACCION`, `dp`.`FECHA_PUBLICACION` AS `FECHA_PUBLICACION`, `dp`.`USUARIO_INGRESO` AS `USUARIO_INGRESO`, `dp`.`FECHA_INP_USUARIO` AS `FECHA_INP_USUARIO`, `dp`.`FECHA_PROX_REVISION_P4` AS `FECHA_PROX_REVISION_P4`, `dp`.`FECHA_PROM_REB` AS `FECHA_PROM_REB`, `dp`.`CAUSA` AS `CAUSA`, `dp`.`FLAG_FOUR` AS `FLAG_FOUR`, `dp`.`COMENTARIOS_DEM4` AS `COMENTARIOS_DEM4`, `c`.`expediente_cu` AS `expediente_cu` FROM (`DEMANDAS_P4` `dp` join `CUENTAS` `c` on((`dp`.`id_cuenta` = `c`.`id_cuenta`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `VISTA_DEMANDAS_PACT`
--
DROP TABLE IF EXISTS `VISTA_DEMANDAS_PACT`;

CREATE ALGORITHM=UNDEFINED DEFINER=`cahmcomm`@`%` SQL SECURITY DEFINER VIEW `VISTA_DEMANDAS_PACT`  AS SELECT `dp`.`ID_DEMANDA` AS `ID_DEMANDA`, `dp`.`id_cuenta` AS `id_cuenta`, `dp`.`NOMBRE_ACTUARIO` AS `NOMBRE_ACTUARIO`, `dp`.`TELEFONO_ACTUARIO` AS `TELEFONO_ACTUARIO`, `dp`.`FECHA_CITA` AS `FECHA_CITA`, `dp`.`HORA` AS `HORA`, `dp`.`USUARIO_INGRESO` AS `USUARIO_INGRESO`, `dp`.`FECHA_INP_USUARIO` AS `FECHA_INP_USUARIO`, `dp`.`FECHA_PROX_REVISION_PACT` AS `FECHA_PROX_REVISION_PACT`, `dp`.`FECHA_RESPUESTA_CITA` AS `FECHA_RESPUESTA_CITA`, `dp`.`FLAG_ACT` AS `FLAG_ACT`, `dp`.`COMENTARIOS_DEMACT` AS `COMENTARIOS_DEMACT`, `c`.`expediente_cu` AS `expediente_cu` FROM (`DEMANDAS_PACT` `dp` join `CUENTAS` `c` on((`dp`.`id_cuenta` = `c`.`id_cuenta`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `VISTA_ESTATUS_PAGOS`
--
DROP TABLE IF EXISTS `VISTA_ESTATUS_PAGOS`;

CREATE ALGORITHM=UNDEFINED DEFINER=`cahmcomm`@`%` SQL SECURITY DEFINER VIEW `VISTA_ESTATUS_PAGOS`  AS SELECT `ep`.`id_estatus` AS `id_estatus`, `hp`.`id_hispago` AS `id_hispago`, `hp`.`id_cuenta` AS `id_cuenta`, `ep`.`fecha_validacion` AS `fecha_validacion`, `ep`.`estatus_pago` AS `estatus_pago`, `hp`.`monto_hp` AS `monto_hp`, `hp`.`fecha_hp` AS `fecha_hp`, `hp`.`sucursal_hp` AS `sucursal_hp`, `ep`.`monto_pagado` AS `monto_pagado` FROM (`HISTORICOS_PAGOS` `hp` left join `ESTATUS_PAGOS` `ep` on(((`ep`.`id_hispago` = `hp`.`id_hispago`) and (`ep`.`id_cuenta` = `hp`.`id_cuenta`)))) ;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `ACUMULADO`
--
ALTER TABLE `ACUMULADO`
  ADD CONSTRAINT `ACUMULADO_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `USUARIOS` (`id_usuario`),
  ADD CONSTRAINT `ACUMULADO_ibfk_2` FOREIGN KEY (`id_cuenta`) REFERENCES `CUENTAS` (`id_cuenta`);

--
-- Filtros para la tabla `ASISTENCIAS`
--
ALTER TABLE `ASISTENCIAS`
  ADD CONSTRAINT `ASISTENCIAS_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `USUARIOS` (`id_usuario`);

--
-- Filtros para la tabla `AVALES`
--
ALTER TABLE `AVALES`
  ADD CONSTRAINT `AVALES_ibfk_1` FOREIGN KEY (`id_cuenta`) REFERENCES `CUENTAS` (`id_cuenta`);

--
-- Filtros para la tabla `BUSQUEDAS`
--
ALTER TABLE `BUSQUEDAS`
  ADD CONSTRAINT `BUSQUEDAS_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `USUARIOS` (`id_usuario`),
  ADD CONSTRAINT `BUSQUEDAS_ibfk_2` FOREIGN KEY (`id_cuenta`) REFERENCES `CUENTAS` (`id_cuenta`),
  ADD CONSTRAINT `BUSQUEDAS_ibfk_3` FOREIGN KEY (`id_accion`) REFERENCES `ACCIONES` (`id_accion`),
  ADD CONSTRAINT `BUSQUEDAS_ibfk_4` FOREIGN KEY (`id_resultado`) REFERENCES `RESULTADOS` (`id_resultado`);

--
-- Filtros para la tabla `COSOLICITANTES`
--
ALTER TABLE `COSOLICITANTES`
  ADD CONSTRAINT `COSOLICITANTES_ibfk_1` FOREIGN KEY (`id_cuenta`) REFERENCES `CUENTAS` (`id_cuenta`);

--
-- Filtros para la tabla `CREDITOS`
--
ALTER TABLE `CREDITOS`
  ADD CONSTRAINT `CREDITOS_ibfk_1` FOREIGN KEY (`id_cuenta`) REFERENCES `CUENTAS` (`id_cuenta`);

--
-- Filtros para la tabla `CUENTAS`
--
ALTER TABLE `CUENTAS`
  ADD CONSTRAINT `CUENTAS_ibfk_1` FOREIGN KEY (`id_cartera`) REFERENCES `CARTERAS` (`id_cartera`),
  ADD CONSTRAINT `CUENTAS_ibfk_2` FOREIGN KEY (`id_sucursal`) REFERENCES `SUCURSALES` (`id_sucursal`);

--
-- Filtros para la tabla `DEMANDAS_P`
--
ALTER TABLE `DEMANDAS_P`
  ADD CONSTRAINT `DEMANDAS_P_ibfk_1` FOREIGN KEY (`id_cuenta`) REFERENCES `CUENTAS` (`id_cuenta`);

--
-- Filtros para la tabla `DEMANDAS_P2`
--
ALTER TABLE `DEMANDAS_P2`
  ADD CONSTRAINT `DEMANDAS_P2_ibfk_1` FOREIGN KEY (`id_cuenta`) REFERENCES `CUENTAS` (`id_cuenta`);

--
-- Filtros para la tabla `DEMANDAS_P3`
--
ALTER TABLE `DEMANDAS_P3`
  ADD CONSTRAINT `DEMANDAS_P3_ibfk_1` FOREIGN KEY (`id_cuenta`) REFERENCES `CUENTAS` (`id_cuenta`);

--
-- Filtros para la tabla `DEMANDAS_P4`
--
ALTER TABLE `DEMANDAS_P4`
  ADD CONSTRAINT `DEMANDAS_P4_ibfk_1` FOREIGN KEY (`id_cuenta`) REFERENCES `CUENTAS` (`id_cuenta`);

--
-- Filtros para la tabla `DEMANDAS_PACT`
--
ALTER TABLE `DEMANDAS_PACT`
  ADD CONSTRAINT `DEMANDAS_PACT_ibfk_1` FOREIGN KEY (`id_cuenta`) REFERENCES `CUENTAS` (`id_cuenta`);

--
-- Filtros para la tabla `ESPECIALES`
--
ALTER TABLE `ESPECIALES`
  ADD CONSTRAINT `ESPECIALES_ibfk_1` FOREIGN KEY (`id_cuenta`) REFERENCES `CUENTAS` (`id_cuenta`),
  ADD CONSTRAINT `ESPECIALES_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `USUARIOS` (`id_usuario`);

--
-- Filtros para la tabla `ESTATUS_PAGOS`
--
ALTER TABLE `ESTATUS_PAGOS`
  ADD CONSTRAINT `ESTATUS_PAGOS_ibfk_1` FOREIGN KEY (`id_cuenta`) REFERENCES `CUENTAS` (`id_cuenta`),
  ADD CONSTRAINT `ESTATUS_PAGOS_ibfk_2` FOREIGN KEY (`id_hispago`) REFERENCES `HISTORICOS_PAGOS` (`id_hispago`);

--
-- Filtros para la tabla `GESTIONES`
--
ALTER TABLE `GESTIONES`
  ADD CONSTRAINT `GESTIONES_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `USUARIOS` (`id_usuario`),
  ADD CONSTRAINT `GESTIONES_ibfk_2` FOREIGN KEY (`id_cuenta`) REFERENCES `CUENTAS` (`id_cuenta`),
  ADD CONSTRAINT `GESTIONES_ibfk_3` FOREIGN KEY (`id_accion`) REFERENCES `ACCIONES` (`id_accion`),
  ADD CONSTRAINT `GESTIONES_ibfk_4` FOREIGN KEY (`id_resultado`) REFERENCES `RESULTADOS` (`id_resultado`);

--
-- Filtros para la tabla `HISTORICOS_PAGOS`
--
ALTER TABLE `HISTORICOS_PAGOS`
  ADD CONSTRAINT `HISTORICOS_PAGOS_ibfk_1` FOREIGN KEY (`id_cuenta`) REFERENCES `CUENTAS` (`id_cuenta`);

--
-- Filtros para la tabla `HISTORICO_PAGOS_SEGAC`
--
ALTER TABLE `HISTORICO_PAGOS_SEGAC`
  ADD CONSTRAINT `HISTORICO_PAGOS_SEGAC_ibfk_1` FOREIGN KEY (`id_cuenta`) REFERENCES `CUENTAS` (`id_cuenta`);

--
-- Filtros para la tabla `PAGOS_PENDIENTES`
--
ALTER TABLE `PAGOS_PENDIENTES`
  ADD CONSTRAINT `PAGOS_PENDIENTES_ibfk_1` FOREIGN KEY (`id_acumulado`) REFERENCES `ACUMULADO` (`id_acumulado`),
  ADD CONSTRAINT `PAGOS_PENDIENTES_ibfk_2` FOREIGN KEY (`id_cuenta`) REFERENCES `CUENTAS` (`id_cuenta`);

--
-- Filtros para la tabla `REFERENCIAS`
--
ALTER TABLE `REFERENCIAS`
  ADD CONSTRAINT `REFERENCIAS_ibfk_1` FOREIGN KEY (`id_cuenta`) REFERENCES `CUENTAS` (`id_cuenta`);

--
-- Filtros para la tabla `SUCURSALES`
--
ALTER TABLE `SUCURSALES`
  ADD CONSTRAINT `SUCURSALES_ibfk_1` FOREIGN KEY (`id_cartera`) REFERENCES `CARTERAS` (`id_cartera`);

--
-- Filtros para la tabla `TAREAS_DIRECCIONES`
--
ALTER TABLE `TAREAS_DIRECCIONES`
  ADD CONSTRAINT `TAREAS_DIRECCIONES_ibfk_1` FOREIGN KEY (`id_tarea_fk`) REFERENCES `TAREAS` (`id_tarea`) ON DELETE CASCADE;

--
-- Filtros para la tabla `USUARIOS`
--
ALTER TABLE `USUARIOS`
  ADD CONSTRAINT `USUARIOS_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `ROLES` (`id_rol`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
