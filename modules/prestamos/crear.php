
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

verificarRol(['operador']);

$pdo = conectarSegunRol('operador');

$error = '';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Registrar préstamo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Solicitud no válida');
    }

    $socio = filter_input(
        INPUT_POST,
        'id_socio',
        FILTER_VALIDATE_INT
    );

    $ejemplar = filter_input(
        INPUT_POST,
        'id_ejemplar',
        FILTER_VALIDATE_INT
    );

    $usuario = (int)$_SESSION['id_usuario'];

    if (!$socio || $socio < 1 ||
        !$ejemplar || $ejemplar < 1) {

        $error = 'Selecciona un socio y un ejemplar';

    } else {

        try {

            // Iniciar transacción
            $pdo->beginTransaction();

            // Registrar encabezado del préstamo
            $sql = "INSERT INTO prestamos
                    (id_socio, id_usuario,
                     fecha_prestamo, fecha_limite)
                    VALUES
                    (:socio, :usuario,
                     CURDATE(),
                     CURDATE() + INTERVAL 7 DAY)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'socio' => $socio,
                'usuario' => $usuario
            ]);

            $idPrestamo = $pdo->lastInsertId();

            // Registrar el ejemplar prestado
            $sql = "INSERT INTO detalle_prestamo
                    (id_prestamo, id_ejemplar)
                    VALUES
                    (:prestamo, :ejemplar)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'prestamo' => $idPrestamo,
                'ejemplar' => $ejemplar
            ]);

            // Confirmar la transacción
            $pdo->commit();

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($e->getMessage());

            $error = $e->getCode() === '45000'
                ? 'El ejemplar no está disponible'
                : 'No se pudo registrar el préstamo';
        }
    }
}

// Consultar socios
$stmt = $pdo->prepare(
    "SELECT id_socio, nombre
     FROM socios
     ORDER BY nombre"
);

$stmt->execute();

$socios = $stmt->fetchAll();

// Consultar ejemplares disponibles
$stmt = $pdo->prepare(
    "SELECT e.id_ejemplar, e.codigo, l.titulo
     FROM ejemplares e
     INNER JOIN libros l
        ON e.id_libro = l.id_libro
     WHERE e.estado = 'disponible'
     ORDER BY l.titulo, e.codigo"
);

$stmt->execute();

$ejemplares = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>BiblioRatón | Nuevo préstamo</title>

    <link rel="stylesheet" href="../../assets/css/styles.css">
</head>

<body class="bg-slate-100 p-8">

<div class="max-w-xl mx-auto">

    <a href="index.php" class="text-blue-600">
        ← Volver a préstamos
    </a>

    <div class="bg-white shadow rounded-xl p-8 mt-5">

        <h1 class="text-2xl font-bold mb-6">
            Registrar nuevo préstamo
        </h1>

        <?php if ($error !== ''): ?>

            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <label class="block mb-2 font-medium">
                Socio
            </label>

            <select name="id_socio" required
                class="w-full border p-3 rounded-lg mb-5">

                <option value="">Seleccionar socio</option>

                <?php foreach ($socios as $s): ?>

                    <option value="<?= (int)$s['id_socio'] ?>">
                        <?= htmlspecialchars($s['nombre']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label class="block mb-2 font-medium">
                Ejemplar disponible
            </label>

            <select name="id_ejemplar" required
                class="w-full border p-3 rounded-lg mb-5">

                <option value="">Seleccionar ejemplar</option>

                <?php foreach ($ejemplares as $e): ?>

                    <option value="<?= (int)$e['id_ejemplar'] ?>">

                        <?= htmlspecialchars($e['titulo']) ?>
                        -
                        <?= htmlspecialchars($e['codigo']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <div class="bg-blue-50 text-blue-800 p-4 rounded-lg mb-6">

                El préstamo tendrá una duración de 7 días.

            </div>

            <button type="submit"
                <?= empty($ejemplares) || empty($socios) ? 'disabled' : '' ?>
                class="w-full bg-slate-800 text-white p-3 rounded-lg disabled:opacity-50">

                Registrar préstamo

            </button>

        </form>

    </div>

</div>

</body>
</html>
