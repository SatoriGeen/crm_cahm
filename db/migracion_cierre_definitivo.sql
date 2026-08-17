-- =====================================================================
-- Script de migración: Módulo Cierre Definitivo de Tareas
-- Ejecutar en phpMyAdmin o MySQL Workbench sobre la BD del CRM
-- =====================================================================

-- 1. Agregar columna notas_cierre a la tabla TAREAS
--    (IF NOT EXISTS es compatible con MySQL 8+; en 5.7 remover la cláusula si da error)
ALTER TABLE TAREAS ADD COLUMN notas_cierre TEXT NULL;

-- Verificar que quedó:
-- SHOW COLUMNS FROM TAREAS LIKE 'notas_cierre';
