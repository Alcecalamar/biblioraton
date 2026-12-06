
<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

verificarRol(['auditor']);

try {

    $pdo = conectarSegunRol('auditor');

    $sql = "SELECT id_auditoria,
                   id_usuario,
                   accion,
                   descripcion,
                   fecha_evento
            FROM auditoria
            ORDER BY id_auditoria DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $registros = $stmt->fetchAll();

} catch (PDOException $e) {

    error_log($e->getMessage());
    exit('Error al consultar la auditoría');

}

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>BiblioRatón | Auditoría</title>

    <link rel="stylesheet" href="../assets/css/styles.css">

</head>

<body class="bg-slate-100 p-8">

<div class="max-w-7xl mx-auto">

    <a href="../index.php" class="text-blue-600">
        ← Volver al inicio
    </a>

    <h1 class="text-3xl font-bold mt-5 mb-2">
        Registro de auditoría
    </h1>

    <p class="text-slate-500 mb-8">
        Historial de movimientos del sistema
    </p>

    <div class="bg-white rounded-xl shadow p-6 mb-6">

        <p class="text-slate-500">
            Total de movimientos registrados
        </p>

        <h2 class="text-4xl font-bold text-blue-600 mt-2">
            <?= count($registros) ?>
        </h2>

    </div>

    <div class="bg-white rounded-xl shadow overflow-x-auto">

        <table class="w-full text-left">

            <thead class="bg-slate-800 text-white">

                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Usuario</th>
                    <th class="p-4">Acción</th>
                    <th class="p-4">Descripción</th>
                    <th class="p-4">Fecha y hora</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($registros as $r): ?>

                    <tr class="border-b hover:bg-slate-50">

                        <td class="p-4">
                            <?= (int)$r['id_auditoria'] ?>
                        </td>

                        <td class="p-4">
                            <?= (int)$r['id_usuario'] ?>
                        </td>

                        <td class="p-4">

                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-lg">

                                <?= htmlspecialchars($r['accion']) ?>

                            </span>

                        </td>

                        <td class="p-4">
                            <?= htmlspecialchars($r['descripcion']) ?>
                        </td>

                        <td class="p-4">
                            <?= htmlspecialchars($r['fecha_evento']) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($registros)): ?>

                    <tr>
                        <td colspan="5"
                            class="p-8 text-center text-slate-500">
                            No hay movimientos registrados
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    <p class="text-slate-500 text-sm mt-5">
        Módulo de solo lectura. Los registros son
        generados automáticamente por MySQL.
    </p>

</div>

</body>
</html>
