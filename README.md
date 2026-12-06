# BiblioRatón

Sistema Web Integral de Gestión Bibliotecaria.

## Autor

Abraham Rangel Aguilar
Instituto Tecnológico de Aguascalientes
Ingeniería en Tecnologías de la Información y Comunicaciones

## Descripción

BiblioRatón es un sistema web para administrar libros,
socios, préstamos, devoluciones, reportes y auditoría.

## Tecnologías

- PHP y PDO
- MySQL 8.0
- Tailwind CSS 3
- HTML5
- Apache
- Git y GitHub
- Bash

## Características

- Autenticación mediante contraseñas cifradas con hash.
- Control de acceso basado en roles.
- Consultas preparadas mediante PDO.
- Protección CSRF.
- Transacciones MySQL.
- 8 tablas relacionales.
- 3 triggers.
- 5 procedimientos almacenados.
- Respaldos y restauración mediante scripts.
- Estilos CSS locales sin dependencia de un CDN.

## Roles

| Función | Administrador | Operador | Auditor |
|---|---|---|---|
| Consultar libros | Sí | Sí | No |
| Administrar libros | Sí | No | No |
| Consultar socios | Sí | Sí | No |
| Administrar socios | Sí | No | No |
| Registrar préstamos | No | Sí | No |
| Registrar devoluciones | No | Sí | No |
| Consultar reportes | Sí | Sí | Sí |
| Consultar auditoría | No | No | Sí |

## Requisitos

- PHP 8.3 o compatible con PDO MySQL.
- MySQL 8.0.18 o superior dentro de la serie 8.0.
- Apache 2.4 con soporte para archivos .htaccess.
- Cliente MySQL y mysqldump.
- Bash para los scripts de respaldo.
- Node.js y npm únicamente para recompilar CSS.

## Instalación

1. Descargar el repositorio.
2. Colocar la carpeta biblioraton en el directorio
   público del servidor Apache.
3. Iniciar Apache y MySQL.
4. Utilizar una instancia MySQL nueva, sin una
   instalación previa de BiblioRatón.
5. Ejecutar los scripts SQL en el siguiente orden:

   - sql/00_usuarios.sql
   - sql/01_estructura.sql
   - sql/02_seguridad.sql
   - sql/03_datos_iniciales.sql

El segundo script debe ejecutarse seleccionando
la base de datos biblioteca.

IMPORTANTE: El script de estructura contiene
instrucciones DROP TABLE. No ejecutarlo sobre
una instalación existente con información importante.

## Configuración de conexión

Copiar config/database.example.php como
config/database.php.

Configurar el servidor, puerto y las contraseñas
generadas durante la creación de los usuarios MySQL.

Las cuentas utilizadas son:

- app_login
- bib_admin
- bib_operador
- bib_auditor

No utilizar root para las conexiones de la aplicación.

## Usuarios web

- admin_demo
- operador_demo
- auditor_demo

Cada usuario necesita una contraseña individual.

Generar los hashes mediante password_hash() de PHP
y actualizar la columna password_hash de la tabla
usuarios utilizando una conexión administrativa.

Los usuarios iniciales no tienen contraseñas válidas
hasta completar esta configuración.

## Acceso

En MAMP con su configuración habitual:

http://localhost:8888/biblioraton/

El puerto puede variar dependiendo del servidor.

## Tailwind CSS

El archivo assets/css/styles.css ya está compilado.

Para modificar y recompilar los estilos:

    npm ci
    npm run build:css

## Respaldos

Crear un archivo privado de configuración en:

    ~/.config/biblioraton/mysql-backup.cnf

Contenido de ejemplo:

    [client]
    host=127.0.0.1
    port=8889
    user=USUARIO_ADMINISTRATIVO
    password=CONTRASENA_PRIVADA

Proteger el archivo:

    chmod 600 ~/.config/biblioraton/mysql-backup.cnf

Generar respaldo:

    bash sql/06_backup.sh

Restaurar en una base de prueba:

    bash sql/07_restore.sh /ruta/al/respaldo.sql

La restauración requiere verificar también los
permisos de los usuarios internos de MySQL.

Los scripts Bash fueron probados en macOS.
En otros sistemas pueden requerir adaptaciones.

## Seguridad

- Las contraseñas reales no se incluyen en Git.
- Los respaldos se almacenan fuera del directorio web.
- Las carpetas internas se protegen mediante .htaccess.
- Se aplica el principio de mínimo privilegio.
- Los identificadores de sesión se regeneran al ingresar.

## Pruebas realizadas

- Validación de sintaxis PHP.
- Autenticación de los tres roles.
- Pruebas de préstamos y devoluciones.
- Respaldo y restauración de la base de datos.
- Protección de archivos mediante HTTP 403.
- Instalación SQL desde cero en una instancia
  independiente de MySQL 8.0.44.

## Finalidad

Proyecto académico de gestión bibliotecaria.
