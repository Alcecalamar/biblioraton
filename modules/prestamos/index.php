
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

verificarRol(['operador']);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

try {

    $pdo = conectarSegunRol($_SESSION['rol']);

    $sql = "SELECT
                p.id_prestamo,
                d.id_detalle,
                s.nombre AS socio,
                l.titulo,
                e.codigo,
                p.fecha_prestamo,
                p.fecha_limite,
                d.fecha_devolucion,
                CASE
                    WHEN d.fecha_devolucion IS NOT NULL
                        THEN 'Devuelto'
                    WHEN p.fecha_limite < CURDATE()
                        THEN 'Vencido'
                    ELSE 'Activo'
                END AS estado
            FROM prestamos p
            INNER JOIN socios s
                ON p.id_socio = s.id_socio
            INNER JOIN detalle_prestamo d
                ON p.id_prestamo = d.id_prestamo
            INNER JOIN ejemplares e
                ON d.id_ejemplar = e.id_ejemplar
            INNER JOIN libros l
                ON e.id_libro = l.id_libro
            ORDER BY p.id_prestamo DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $prestamos = $stmt->fetchAll();

} catch (PDOException $e) {

    error_log($e->getMessage());
    exit('Error al consultar los préstamos');

}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>BiblioRatón | Préstamos</title>

    <link rel="stylesheet" href="../../assets/css/styles.css">
</head>

<body class="bg-slate-100 p-8">

<div class="max-w-7xl mx-auto">

    <a href="../../index.php" class="text-blue-600">
        ← Volver al inicio
    </a>

    <h1 class="text-3xl font-bold mt-5 mb-2">
        Gestión de préstamos
    </h1>

    <p class="text-slate-500 mb-8">
        Control de préstamos y devoluciones
    </p>
    <a href="crear.php"
   class="inline-block bg-slate-800 text-white p-3 rounded-lg mb-5">
    + Nuevo préstamo
</a>
    <div class="bg-white rounded-xl shadow overflow-x-auto">

        <table class="w-full text-left">

            <thead class="bg-slate-800 text-white">

                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Socio</th>
                    <th class="p-4">Libro</th>
                    <th class="p-4">Ejemplar</th>
                    <th class="p-4">Préstamo</th>
                    <th class="p-4">Fecha límite</th>
                    <th class="p-4">Devolución</th>
                    <th class="p-4">Estado</th>
                    <th class="p-4">Acciones</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($prestamos as $p): ?>

                    <tr class="border-b hover:bg-slate-50">

                        <td class="p-4">
                            <?= (int)$p['id_prestamo'] ?>
                        </td>

                        <td class="p-4">
                            <?= htmlspecialchars($p['socio']) ?>
                        </td>

                        <td class="p-4">
                            <?= htmlspecialchars($p['titulo']) ?>
                        </td>

                        <td class="p-4">
                            <?= htmlspecialchars($p['codigo']) ?>
                        </td>

                        <td class="p-4">
                            <?= htmlspecialchars($p['fecha_prestamo']) ?>
                        </td>

                        <td class="p-4">
                            <?= htmlspecialchars($p['fecha_limite']) ?>
                        </td>

                        <td class="p-4">
                            <?= htmlspecialchars($p['fecha_devolucion'] ?? 'Pendiente') ?>
                        </td>

                        <td class="p-4">

                            <?php if ($p['estado'] === 'Devuelto'): ?>

                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                    Devuelto
                                </span>

                            <?php elseif ($p['estado'] === 'Vencido'): ?>

                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">
                                    Vencido
                                </span>

                            <?php else: ?>

                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full">
                                    Activo
                                </span>

                            <?php endif; ?>

                        </td>

<td class="p-4">

    <?php if ($p['fecha_devolucion'] === null): ?>

        <form method="POST"
              action="devolver.php"
              onsubmit="return confirm('¿Confirmar devolución del libro?');">

            <input type="hidden" name="id_detalle"
                value="<?= (int)$p['id_detalle'] ?>">

            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <button type="submit"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">

                Devolver

            </button>

        </form>

    <?php else: ?>

        <span class="text-slate-400">
            Finalizado
        </span>

    <?php endif; ?>

</td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($prestamos)): ?>

                    <tr>
                        <td colspan="8"
                            class="p-8 text-center text-slate-500">
                            No hay préstamos registrados
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

        <div class="p-4 text-slate-500">
            Total de ejemplares en el historial:
            <?= count($prestamos) ?>
        </div>

    </div>

</div>

</body>
</html>
