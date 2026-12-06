-- =========================================
-- BIBLIORATÓN
-- Datos iniciales de demostración
-- =========================================

USE biblioteca;

START TRANSACTION;

-- =========================================
-- CATEGORÍAS
-- =========================================

INSERT INTO categorias
    (id_categoria, nombre, descripcion)
VALUES
    (1, 'Literatura', 'Obras literarias'),
    (2, 'Tecnología', 'Informática y programación'),
    (3, 'Ciencia', 'Libros científicos'),
    (4, 'Historia', 'Historia universal');


-- =========================================
-- LIBROS
-- =========================================

INSERT INTO libros
    (id_libro, id_categoria, titulo, autor, isbn)
VALUES
    (1, 1, 'El principito',
     'Antoine de Saint-Exupéry', NULL),

    (2, 1, 'Don Quijote de la Mancha',
     'Miguel de Cervantes Saavedra', NULL),

    (3, 1, 'Cien años de soledad',
     'Gabriel García Márquez', NULL),

    (4, 2, 'Clean Code',
     'Robert C. Martin', NULL),

    (5, 1, '1984',
     'George Orwell', NULL);


-- =========================================
-- EJEMPLARES
-- =========================================

INSERT INTO ejemplares
    (id_ejemplar, id_libro, codigo, estado)
VALUES
    (1, 1, 'E001', 'disponible'),
    (2, 1, 'E002', 'disponible'),
    (3, 2, 'E003', 'disponible'),
    (4, 3, 'E004', 'disponible'),
    (5, 4, 'E005', 'disponible'),
    (6, 5, 'E006', 'disponible');


-- =========================================
-- SOCIOS FICTICIOS
-- =========================================

INSERT INTO socios
    (id_socio, nombre, correo, telefono)
VALUES
    (1, 'Ana López', 'ana@example.com', NULL),
    (2, 'Juan Pérez', 'juan@example.com', NULL),
    (3, 'María García', 'maria@example.com', NULL);


-- =========================================
-- USUARIOS DE DEMOSTRACIÓN
-- =========================================
-- Requieren configurar una contraseña
-- mediante password_hash() antes de ingresar.

INSERT INTO usuarios
    (id_usuario, nombre, nombre_usuario,
     password_hash, rol)
VALUES
    (1, 'Operador', 'operador_demo',
     'PENDIENTE_CONFIGURAR', 'operador'),

    (2, 'Administrador', 'admin_demo',
     'PENDIENTE_CONFIGURAR', 'admin'),

    (3, 'Auditor', 'auditor_demo',
     'PENDIENTE_CONFIGURAR', 'auditor');

COMMIT;