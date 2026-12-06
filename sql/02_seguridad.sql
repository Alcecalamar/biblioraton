USE biblioteca;

-- =========================================
-- PERMISOS DEL ADMINISTRADOR
-- =========================================

GRANT SELECT, INSERT, UPDATE, DELETE
ON biblioteca.categorias
TO 'bib_rol_admin'@'%';

GRANT SELECT, INSERT, UPDATE, DELETE
ON biblioteca.ejemplares
TO 'bib_rol_admin'@'%';

GRANT SELECT, INSERT, UPDATE, DELETE
ON biblioteca.libros
TO 'bib_rol_admin'@'%';

GRANT SELECT, INSERT, UPDATE, DELETE
ON biblioteca.socios
TO 'bib_rol_admin'@'%';


-- =========================================
-- PERMISOS DEL OPERADOR
-- =========================================

GRANT SELECT, INSERT, UPDATE (fecha_devolucion)
ON biblioteca.detalle_prestamo
TO 'bib_rol_operador'@'%';

GRANT SELECT
ON biblioteca.ejemplares
TO 'bib_rol_operador'@'%';

GRANT SELECT
ON biblioteca.libros
TO 'bib_rol_operador'@'%';

GRANT SELECT, INSERT
ON biblioteca.prestamos
TO 'bib_rol_operador'@'%';

GRANT SELECT
ON biblioteca.socios
TO 'bib_rol_operador'@'%';


-- =========================================
-- PERMISOS DEL AUDITOR
-- =========================================

GRANT SELECT
ON biblioteca.auditoria
TO 'bib_rol_auditor'@'%';


-- =========================================
-- PERMISOS DE AUTENTICACIÓN
-- =========================================

GRANT SELECT (
    id_usuario,
    nombre_usuario,
    password_hash,
    rol
)
ON biblioteca.usuarios
TO 'app_login'@'localhost';


-- =========================================
-- PERMISOS PARA LOS TRIGGERS
-- =========================================

GRANT INSERT
ON biblioteca.auditoria
TO 'trigger_runner'@'localhost';

GRANT SELECT, TRIGGER
ON biblioteca.detalle_prestamo
TO 'trigger_runner'@'localhost';

GRANT SELECT, UPDATE (estado)
ON biblioteca.ejemplares
TO 'trigger_runner'@'localhost';

GRANT SELECT, TRIGGER
ON biblioteca.prestamos
TO 'trigger_runner'@'localhost';


-- =========================================
-- PERMISOS PARA LOS REPORTES
-- =========================================

GRANT SELECT
ON biblioteca.detalle_prestamo
TO 'report_runner'@'localhost';

GRANT SELECT
ON biblioteca.ejemplares
TO 'report_runner'@'localhost';

GRANT SELECT
ON biblioteca.libros
TO 'report_runner'@'localhost';

GRANT SELECT
ON biblioteca.prestamos
TO 'report_runner'@'localhost';

GRANT SELECT (id_socio, nombre)
ON biblioteca.socios
TO 'report_runner'@'localhost';


-- =========================================
-- EJECUCIÓN DE PROCEDIMIENTOS ALMACENADOS
-- =========================================

GRANT EXECUTE
ON PROCEDURE biblioteca.reporte_activos
TO 'bib_rol_admin'@'%',
   'bib_rol_operador'@'%',
   'bib_rol_auditor'@'%',
   'report_runner'@'localhost';

GRANT EXECUTE
ON PROCEDURE biblioteca.reporte_historial_socio
TO 'bib_rol_admin'@'%',
   'bib_rol_operador'@'%',
   'bib_rol_auditor'@'%',
   'report_runner'@'localhost';

GRANT EXECUTE
ON PROCEDURE biblioteca.reporte_libros_mas_prestados
TO 'bib_rol_admin'@'%',
   'bib_rol_operador'@'%',
   'bib_rol_auditor'@'%',
   'report_runner'@'localhost';

GRANT EXECUTE
ON PROCEDURE biblioteca.reporte_total_periodo
TO 'bib_rol_admin'@'%',
   'bib_rol_operador'@'%',
   'bib_rol_auditor'@'%',
   'report_runner'@'localhost';

GRANT EXECUTE
ON PROCEDURE biblioteca.reporte_vencidos
TO 'bib_rol_admin'@'%',
   'bib_rol_operador'@'%',
   'bib_rol_auditor'@'%',
   'report_runner'@'localhost';


-- =========================================
-- ASIGNACIÓN DE ROLES
-- =========================================

GRANT 'bib_rol_admin'@'%'
TO 'bib_admin'@'localhost';

GRANT 'bib_rol_operador'@'%'
TO 'bib_operador'@'localhost';

GRANT 'bib_rol_auditor'@'%'
TO 'bib_auditor'@'localhost';


-- =========================================
-- ACTIVACIÓN AUTOMÁTICA DE ROLES
-- =========================================

SET DEFAULT ROLE 'bib_rol_admin'@'%'
TO 'bib_admin'@'localhost';

SET DEFAULT ROLE 'bib_rol_operador'@'%'
TO 'bib_operador'@'localhost';

SET DEFAULT ROLE 'bib_rol_auditor'@'%'
TO 'bib_auditor'@'localhost';