
<?php

require_once __DIR__ . '/includes/auth.php';

verificarSesion();

$usuario = htmlspecialchars($_SESSION['usuario']);
$rol = htmlspecialchars($_SESSION['rol']);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiblioRatón | Dashboard</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body class="bg-slate-100">

<div class="min-h-screen flex">

    <!-- Menu lateral -->
    <aside class="w-64 bg-slate-900 text-white p-6">

        <h1 class="text-2xl font-bold mb-10">
            📚 BiblioRatón
        </h1>

        
<nav class="space-y-3">

    <a href="index.php"
       class="block bg-slate-700 p-3 rounded-lg">
        🏠 Inicio
    </a>

    <?php if (in_array($_SESSION['rol'], ['admin', 'operador'], true)): ?>

        <a href="modules/libros/index.php"
           class="block p-3 hover:bg-slate-700 rounded-lg">
            📖 Libros
        </a>

        <a href="modules/socios/index.php"
           class="block p-3 hover:bg-slate-700 rounded-lg">
            👥 Socios
        </a>

    <?php endif; ?>

    <?php if ($_SESSION['rol'] === 'operador'): ?>

        <a href="modules/prestamos/index.php"
           class="block p-3 hover:bg-slate-700 rounded-lg">
            📋 Préstamos
        </a>

    <?php endif; ?>

    <a href="modules/reportes.php"
       class="block p-3 hover:bg-slate-700 rounded-lg">
        📊 Reportes
    </a>

    <?php if ($_SESSION['rol'] === 'auditor'): ?>

        <a href="modules/auditoria.php"
           class="block p-3 hover:bg-slate-700 rounded-lg">
            🔍 Auditoría
        </a>

    <?php endif; ?>

</nav>


        <form method="POST"
              action="modules/auth/logout.php"
              class="mt-10">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <button class="w-full bg-red-600 hover:bg-red-700 p-3 rounded-lg">
                Cerrar sesión
            </button>

        </form>

    </aside>

    <!-- Contenido principal -->
    <main class="flex-1 p-8">

        <h2 class="text-3xl font-bold text-slate-800">
            Panel principal
        </h2>

        <p class="text-slate-500 mt-2 mb-8">
            Bienvenido, <?= $usuario ?>
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

            <div class="bg-white shadow rounded-xl p-6">
                <div class="text-4xl mb-3">📚</div>
                <h3 class="text-xl font-bold">Libros</h3>
                <p class="text-slate-500">Catálogo bibliotecario</p>
            </div>

            <div class="bg-white shadow rounded-xl p-6">
                <div class="text-4xl mb-3">👥</div>
                <h3 class="text-xl font-bold">Socios</h3>
                <p class="text-slate-500">Gestión de socios</p>
            </div>

            <div class="bg-white shadow rounded-xl p-6">
                <div class="text-4xl mb-3">📋</div>
                <h3 class="text-xl font-bold">Préstamos</h3>
                <p class="text-slate-500">Préstamos y devoluciones</p>
            </div>

            <div class="bg-white shadow rounded-xl p-6">
                <div class="text-4xl mb-3">📊</div>
                <h3 class="text-xl font-bold">Reportes</h3>
                <p class="text-slate-500">Estadísticas del sistema</p>
            </div>

        </div>

        <div class="bg-white shadow rounded-xl p-6 mt-8">

            <h3 class="text-xl font-bold mb-4">
                Información de sesión
            </h3>

            <p>Usuario: <?= $usuario ?></p>

            <p>Rol: <?= $rol ?></p>

            <p class="text-green-600 mt-3">
                ● Sesión activa
            </p>

        </div>

    </main>

</div>

</body>
</html>
