
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

verificarRol(['admin', 'operador']);
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$rol = $_SESSION['rol'];

try {

    $pdo = conectarSegunRol($rol);

    $sql = "SELECT id_libro, titulo, autor, isbn
            FROM libros
            ORDER BY id_libro";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $libros = $stmt->fetchAll();

} catch (PDOException $e) {

    error_log($e->getMessage());
    exit('Error al consultar los libros');

}

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>BiblioRatón | Libros</title>

    <link rel="stylesheet" href="../../assets/css/styles.css">

</head>

<body class="bg-slate-100 p-8">

    <div class="max-w-6xl mx-auto">

        <a href="../../index.php"
           class="text-blue-600">
            ← Volver al inicio
        </a>

        <h1 class="text-3xl font-bold mt-5 mb-2">
            Catálogo de libros
        </h1>

        <p class="text-slate-500 mb-8">
            Consulta de libros registrados
        </p>
        <?php if ($_SESSION['rol'] === 'admin'): ?>

    <a href="crear.php"
       class="inline-block bg-slate-800 text-white p-3 rounded-lg mb-5">
        + Nuevo libro
    </a>

<?php endif; ?>
        <div class="bg-white rounded-xl shadow overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-slate-800 text-white">

                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">Título</th>
                        <th class="p-4">Autor</th>
                        <th class="p-4">ISBN</th>
                        <?php if ($_SESSION['rol'] === 'admin'): ?>
    <th class="p-4">Acciones</th>
<?php endif; ?>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($libros as $libro): ?>

                        <tr class="border-b hover:bg-slate-50">

                            <td class="p-4">
                                <?= $libro['id_libro'] ?>
                            </td>

                            <td class="p-4">
                                <?= htmlspecialchars($libro['titulo']) ?>
                            </td>

                            <td class="p-4">
                                <?= htmlspecialchars($libro['autor']) ?>
                            </td>

                            <td class="p-4">
                                <?= htmlspecialchars($libro['isbn'] ?? 'Sin ISBN') ?>
                            </td>
                            <?php if ($_SESSION['rol'] === 'admin'): ?>

    <td class="p-4">

        <a href="editar.php?id=<?= (int)$libro['id_libro'] ?>"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg">

            Editar

        </a>
            <form method="POST"
      action="eliminar.php"
      class="inline-block"
      onsubmit="return confirm('¿Seguro que deseas eliminar este libro?');">

    <input type="hidden" name="id"
           value="<?= (int)$libro['id_libro'] ?>">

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
                Total de libros: <?= count($libros) ?>
            </div>

        </div>

    </div>

</body>
</html>
