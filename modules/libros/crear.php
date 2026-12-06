
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

verificarRol(['admin']);

$pdo = conectarSegunRol('admin');

$error = '';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$stmt = $pdo->prepare(
    "SELECT id_categoria, nombre
     FROM categorias
     ORDER BY nombre"
);

$stmt->execute();

$categorias = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Solicitud no válida');
    }

    $titulo = trim($_POST['titulo'] ?? '');
    $autor = trim($_POST['autor'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');

    $categoria = filter_input(
        INPUT_POST,
        'categoria',
        FILTER_VALIDATE_INT
    );

    if ($titulo === '' || $autor === '' || !$categoria) {

        $error = 'Completa los campos obligatorios';

    } else {

        try {

            $sql = "INSERT INTO libros
                    (id_categoria, titulo, autor, isbn)
                    VALUES
                    (:categoria, :titulo, :autor, :isbn)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'categoria' => $categoria,
                'titulo' => $titulo,
                'autor' => $autor,
                'isbn' => $isbn === '' ? null : $isbn
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            error_log($e->getMessage());
            $error = 'No se pudo registrar el libro';

        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>BiblioRatón | Nuevo libro</title>
    <link rel="stylesheet" href="../../assets/css/styles.css">
</head>

<body class="bg-slate-100 p-8">

<div class="max-w-xl mx-auto">

    <a href="index.php" class="text-blue-600">
        ← Volver al catálogo
    </a>

    <div class="bg-white shadow rounded-xl p-8 mt-5">

        <h1 class="text-2xl font-bold mb-6">
            Registrar nuevo libro
        </h1>

        <?php if ($error !== ''): ?>
            <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <label class="block mb-2">Título</label>

            <input type="text" name="titulo" required
                   class="w-full border p-3 rounded-lg mb-4">

            <label class="block mb-2">Autor</label>

            <input type="text" name="autor" required
                   class="w-full border p-3 rounded-lg mb-4">

            <label class="block mb-2">ISBN</label>

            <input type="text" name="isbn"
                   class="w-full border p-3 rounded-lg mb-4">

            <label class="block mb-2">Categoría</label>

            <select name="categoria" required
                    class="w-full border p-3 rounded-lg mb-6">

                <option value="">Seleccionar categoría</option>

                <?php foreach ($categorias as $c): ?>

                    <option value="<?= (int)$c['id_categoria'] ?>">
                        <?= htmlspecialchars($c['nombre']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit"
                    class="w-full bg-slate-800 text-white p-3 rounded-lg">
                Guardar libro
            </button>

        </form>

    </div>

</div>

</body>
</html>
