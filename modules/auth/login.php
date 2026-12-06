
<?php

session_start();

require_once __DIR__ . '/../../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    try {

        $pdo = conectarSegunRol('login');

        $sql = "SELECT id_usuario, nombre_usuario,
                       password_hash, rol
                FROM usuarios
                WHERE nombre_usuario = :usuario";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'usuario' => $usuario
        ]);

        $datos = $stmt->fetch();

        if (
            $datos &&
            password_verify($password, $datos['password_hash']) &&
            in_array($datos['rol'], ['admin', 'operador', 'auditor'], true)
        ) {

            session_regenerate_id(true);

            $_SESSION['id_usuario'] = $datos['id_usuario'];
            $_SESSION['usuario'] = $datos['nombre_usuario'];
            $_SESSION['rol'] = $datos['rol'];

            header('Location: ../../index.php');
            exit;

        } else {

            $error = 'Usuario o contraseña incorrectos';

        }

    } catch (PDOException $e) {

        error_log($e->getMessage());
        $error = 'Error al iniciar sesión';

    }

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>BiblioRatón | Inicio de sesión</title>

    <link rel="stylesheet" href="../../assets/css/styles.css">

</head>

<body class="bg-slate-100 min-h-screen flex items-center justify-center p-6">

    <div class="bg-white rounded-2xl shadow-xl p-8 w-full max-w-md">

        <div class="text-center mb-8">

            <div class="text-5xl mb-4">📚</div>

            <h1 class="text-3xl font-bold text-slate-800">
                BiblioRatón
            </h1>

            <p class="text-slate-500 mt-2">
                Sistema de gestión bibliotecaria
            </p>

        </div>

        <h2 class="text-xl font-semibold mb-6">
            Iniciar sesión
        </h2>

        <?php if ($error !== ''): ?>

            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">

                <?= htmlspecialchars($error) ?>

            </div>

        <?php endif; ?>

        <form method="POST">

            <label class="block mb-2 font-medium">
                Usuario
            </label>

            <input
                type="text"
                name="usuario"
                placeholder="Introduce tu usuario"
                autocomplete="username"
                required
                class="w-full border rounded-lg p-3 mb-5"
            >

            <label class="block mb-2 font-medium">
                Contraseña
            </label>

            <input
                type="password"
                name="password"
                placeholder="Introduce tu contraseña"
                autocomplete="current-password"
                required
                class="w-full border rounded-lg p-3 mb-6"
            >

            <button
                type="submit"
                class="w-full bg-slate-800 hover:bg-slate-700 text-white font-semibold p-3 rounded-lg"
            >
                Iniciar sesión
            </button>

        </form>

        <p class="text-center text-sm text-slate-400 mt-8">
            © 2026 BiblioRatón
        </p>

    </div>

</body>

</html>
