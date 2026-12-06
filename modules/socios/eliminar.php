
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

verificarRol(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido');
}

$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !is_string($token) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    http_response_code(403);
    exit('Solicitud no válida');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('ID de socio no válido');
}

try {

    $pdo = conectarSegunRol('admin');

    $stmt = $pdo->prepare(
        "DELETE FROM socios WHERE id_socio = :id"
    );

    $stmt->execute(['id' => $id]);

    if ($stmt->rowCount() === 0) {
        exit('Socio no encontrado');
    }

    header('Location: index.php');
    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());

    if (($e->errorInfo[1] ?? 0) == 1451) {

        exit('No puedes eliminar un socio que tiene préstamos registrados.
              <a href="index.php">Volver a socios</a>');

    }

    exit('No se pudo eliminar el socio.
          <a href="index.php">Volver a socios</a>');
}
