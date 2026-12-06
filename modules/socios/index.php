
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

verificarRol(['admin', 'operador']);

$rol = $_SESSION['rol'];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

try {

    $pdo = conectarSegunRol($rol);

    $stmt = $pdo->prepare(
        "SELECT id_socio, nombre, correo, telefono
         FROM socios
         ORDER BY id_socio"
    );

    $stmt->execute();

    $socios = $stmt->fetchAll();

} catch (PDOException $e) {

    error_log($e->getMessage());
    exit('Error al consultar los socios');

}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>BiblioRatón | Socios</title>

    <link rel="stylesheet" href="../../assets/css/styles.css">
</head>

<body class="bg-slate-100 p-8">

<div class="max-w-6xl mx-auto">

    <a href="../../index.php" class="text-blue-600">
        ← Volver al inicio
    </a>

    <h1 class="text-3xl font-bold mt-5 mb-2">
        Gestión de socios
    </h1>

    <p class="text-slate-500 mb-8">
        Administración de socios de la biblioteca
    </p>

    <?php if ($rol === 'admin'): ?>

        <a href="crear.php"
           class="inline-block bg-slate-800 text-white p-3 rounded-lg mb-5">
            + Nuevo socio
        </a>

    <?php endif; ?>

    <div class="bg-white rounded-xl shadow overflow-x-auto">

        <table class="w-full text-left">

            <thead class="bg-slate-800 text-white">

                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Nombre</th>
                    <th class="p-4">Correo</th>
                    <th class="p-4">Teléfono</th>
                    <?php if ($rol === 'admin'): ?>
    <th class="p-4">Acciones</th>
<?php endif; ?>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($socios as $socio): ?>

                    <tr class="border-b hover:bg-slate-50">

                        <td class="p-4">
                            <?= (int)$socio['id_socio'] ?>
                        </td>

                        <td class="p-4">
                            <?= htmlspecialchars($socio['nombre']) ?>
                        </td>

                        <td class="p-4">
                            <?= htmlspecialchars($socio['correo']) ?>
                        </td>

                        <td class="p-4">
                            <?= htmlspecialchars($socio['telefono'] ?? 'Sin teléfono') ?>
                        </td>

<?php if ($rol === 'admin'): ?>

    <td class="p-4">

        <a href="editar.php?id=<?= (int)$socio['id_socio'] ?>"
           class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg">

            Editar

        </a>

        <form method="POST"
              action="eliminar.php"
              class="inline-block"
              onsubmit="return confirm('¿Deseas eliminar este socio?');">

            <input type="hidden" name="id"
                value="<?= (int)$socio['id_socio'] ?>">

            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <button type="submit"
                class="bg-red-600 text-white px-4 py-2 rounded-lg">

                Eliminar

            </button>

        </form>

    </td>

<?php endif; ?>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <div class="p-4 text-slate-500">
            Total de socios: <?= count($socios) ?>
        </div>

    </div>

</div>

</body>
</html>
