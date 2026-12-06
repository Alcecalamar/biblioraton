
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

verificarRol(['admin']);

$pdo = conectarSegunRol('admin');

$error = '';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)) {

        http_response_code(403);
        exit('Solicitud no válida');
    }

    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');

    if ($nombre === '' ||
        !filter_var($correo, FILTER_VALIDATE_EMAIL)) {

        $error = 'Introduce un nombre y un correo válido';

    } elseif (
        mb_strlen($nombre) > 120 ||
        mb_strlen($correo) > 150 ||
        mb_strlen($telefono) > 25
    ) {

        $error = 'Los datos exceden la longitud permitida';

    } else {

        try {

            $sql = "INSERT INTO socios
                    (nombre, correo, telefono)
                    VALUES
                    (:nombre, :correo, :telefono)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'nombre' => $nombre,
                'correo' => $correo,
                'telefono' => $telefono === '' ? null : $telefono
            ]);

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            error_log($e->getMessage());

            if (($e->errorInfo[1] ?? 0) == 1062) {
                $error = 'El correo ya está registrado';
            } else {
                $error = 'No se pudo registrar el socio';
            }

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

    <title>BiblioRatón | Nuevo socio</title>

    <link rel="stylesheet" href="../../assets/css/styles.css">
</head>

<body class="bg-slate-100 p-8">

<div class="max-w-xl mx-auto">

    <a href="index.php" class="text-blue-600">
        ← Volver a socios
    </a>

    <div class="bg-white shadow rounded-xl p-8 mt-5">

        <h1 class="text-2xl font-bold mb-6">
            Registrar nuevo socio
        </h1>

        <?php if ($error !== ''): ?>

            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <label class="block mb-2">Nombre completo</label>

            <input type="text" name="nombre"
                   maxlength="120" required
                   class="w-full border p-3 rounded-lg mb-4">

            <label class="block mb-2">Correo electrónico</label>

            <input type="email" name="correo"
                   maxlength="150" required
                   class="w-full border p-3 rounded-lg mb-4">

            <label class="block mb-2">Teléfono</label>

            <input type="tel" name="telefono"
                   maxlength="25"
                   class="w-full border p-3 rounded-lg mb-6">

            <button type="submit"
                    class="w-full bg-slate-800 text-white p-3 rounded-lg">

                Guardar socio

            </button>

        </form>

    </div>

</div>

</body>
</html>
