
<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

verificarRol(['admin', 'operador', 'auditor']);

$pdo = conectarSegunRol($_SESSION['rol']);

$error = '';
$reportes = [];
$total = null;

$socio = filter_input(INPUT_GET, 'socio', FILTER_VALIDATE_INT);
$socio = $socio && $socio > 0 ? $socio : 1;

$desde = $_GET['desde'] ?? date('Y-m-01');
$hasta = $_GET['hasta'] ?? date('Y-m-d');

// Función para ejecutar procedimientos almacenados
function ejecutarReporte($pdo, $sql, $parametros = [])
{
    $stmt = $pdo->prepare($sql);

    $stmt->execute($parametros);

    $datos = $stmt->fetchAll();

    $stmt->closeCursor();

    return $datos;
}

try {

    $reportes['Préstamos activos'] =
        ejecutarReporte($pdo, "CALL reporte_activos()");

    $reportes['Préstamos vencidos'] =
        ejecutarReporte($pdo, "CALL reporte_vencidos()");

    $reportes['Historial del socio'] =
        ejecutarReporte(
            $pdo,
            "CALL reporte_historial_socio(?)",
            [$socio]
        );

    $reportes['Libros más prestados'] =
        ejecutarReporte(
            $pdo,
            "CALL reporte_libros_mas_prestados()"
        );

    // Procedimiento con parámetros IN y OUT
    ejecutarReporte(
        $pdo,
        "CALL reporte_total_periodo(?, ?, @total)",
        [$desde, $hasta]
    );

    $stmt = $pdo->query("SELECT @total");

    $total = $stmt->fetchColumn();

    $stmt->closeCursor();

} catch (PDOException $e) {

    error_log($e->getMessage());

    $error = $e->getCode() === '45000'
        ? 'Indica un periodo de fechas válido'
        : 'Error al generar los reportes';

}

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>BiblioRatón | Reportes</title>

    <link rel="stylesheet" href="../assets/css/styles.css">

</head>

<body class="bg-slate-100 p-8">

<div class="max-w-7xl mx-auto">

    <a href="../index.php" class="text-blue-600">
        ← Volver al inicio
    </a>

    <h1 class="text-3xl font-bold mt-5 mb-2">
        Dashboard de reportes
    </h1>

    <p class="text-slate-500 mb-8">
        Estadísticas y actividad de la biblioteca
    </p>

    <?php if ($error !== ''): ?>

        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>

    <!-- Tarjetas de estadísticas -->

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

        <div class="bg-white rounded-xl shadow p-6">

            <p class="text-slate-500">
                Registros activos
            </p>

            <h2 class="text-4xl font-bold text-blue-600 mt-3">
                <?= isset($reportes['Préstamos activos'])
                    ? count($reportes['Préstamos activos'])
                    : '—' ?>
            </h2>

        </div>

        <div class="bg-white rounded-xl shadow p-6">

            <p class="text-slate-500">
                Registros vencidos
            </p>

            <h2 class="text-4xl font-bold text-red-600 mt-3">
                <?= isset($reportes['Préstamos vencidos'])
                    ? count($reportes['Préstamos vencidos'])
                    : '—' ?>
            </h2>

        </div>

        <div class="bg-white rounded-xl shadow p-6">

            <p class="text-slate-500">
                Total de préstamos del periodo
            </p>

            <h2 class="text-4xl font-bold text-green-600 mt-3">
                <?= $total === null ? '—' : (int)$total ?>
            </h2>

        </div>

    </div>

    <!-- Filtros -->

    <form method="GET"
          class="bg-white rounded-xl shadow p-6 mb-8">

        <h2 class="text-xl font-bold mb-5">
            Filtros de reportes
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <div>

                <label class="block mb-2">
                    ID del socio
                </label>

                <input type="number"
                       name="socio"
                       min="1"
                       required
                       value="<?= (int)$socio ?>"
                       class="w-full border rounded-lg p-3">

            </div>

            <div>

                <label class="block mb-2">
                    Desde
                </label>

                <input type="date"
                       name="desde"
                       required
                       value="<?= htmlspecialchars($desde) ?>"
                       class="w-full border rounded-lg p-3">

            </div>

            <div>

                <label class="block mb-2">
                    Hasta
                </label>

                <input type="date"
                       name="hasta"
                       required
                       value="<?= htmlspecialchars($hasta) ?>"
                       class="w-full border rounded-lg p-3">

            </div>

        </div>

        <button type="submit"
                class="bg-slate-800 text-white p-3 rounded-lg mt-5">

            Generar reportes

        </button>

    </form>

    <!-- Tablas dinámicas -->

    <?php foreach ($reportes as $titulo => $filas): ?>

        <div class="bg-white rounded-xl shadow mb-8 overflow-x-auto">

            <h2 class="text-xl font-bold p-5">
                <?= htmlspecialchars($titulo) ?>
            </h2>

            <?php if (empty($filas)): ?>

                <p class="p-5 text-slate-500">
                    No hay registros para mostrar.
                </p>

            <?php else: ?>

                <table class="w-full text-left">

                    <thead class="bg-slate-800 text-white">

                        <tr>

                            <?php foreach (array_keys($filas[0]) as $columna): ?>

                                <th class="p-4">

                                    <?= htmlspecialchars(
                                        ucfirst(str_replace('_', ' ', $columna))
                                    ) ?>

                                </th>

                            <?php endforeach; ?>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($filas as $fila): ?>

                            <tr class="border-b hover:bg-slate-50">

                                <?php foreach ($fila as $valor): ?>

                                    <td class="p-4">

                                        <?= htmlspecialchars(
                                            (string)($valor ?? 'Pendiente')
                                        ) ?>

                                    </td>

                                <?php endforeach; ?>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            <?php endif; ?>

        </div>

    <?php endforeach; ?>

</div>

</body>
</html>
