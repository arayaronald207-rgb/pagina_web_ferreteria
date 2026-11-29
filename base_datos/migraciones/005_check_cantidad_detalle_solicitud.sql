-- Reparacion de instalaciones existentes donde falta esta restriccion.
-- 001 ya incluye el mismo CHECK: omitir 005 si existe y su definicion coincide.
-- No repetir 001 ni ejecutar este ALTER sin comprobar previamente el esquema.
-- Requisitos: respaldo verificado, cero cantidades <= 0 o NULL y pausa de escrituras.
-- MariaDB debe tener check_constraint_checks = ON; MySQL requiere 8.0.16 o posterior.
-- ALTER TABLE confirma implicitamente: ROLLBACK no revierte este cambio de esquema.

ALTER TABLE detalle_solicitud
    ADD CONSTRAINT chk_detalle_solicitud_cantidad
    CHECK (cantidad > 0);

-- Reversion manual, solo si se autoriza y la restriccion fue agregada por 005:
-- MariaDB: ALTER TABLE detalle_solicitud DROP CONSTRAINT chk_detalle_solicitud_cantidad;
-- MySQL:   ALTER TABLE detalle_solicitud DROP CHECK chk_detalle_solicitud_cantidad;
