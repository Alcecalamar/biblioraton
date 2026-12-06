
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

verificarRol(['operador']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido');
}

// Validar token de seguridad
$token = $_POST['csrf_token'] ?? '';

if (
    empty($_SESSION['csrf_token']) ||
    !is_string($token) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    http_response_code(403);
    exit('Solicitud no válida');
}

// Obtener el ID del detalle
$id = filter_input(
    INPUT_POST,
    'id_detalle',
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    exit('ID de préstamo no válido');
}

try {

    $pdo = conectarSegunRol('operador');

    $pdo->beginTransaction();

    $sql = "UPDATE detalle_prestamo
            SET fecha_devolucion = CURDATE()
            WHERE id_detalle = :id
            AND fecha_devolucion IS NULL";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id' => $id
    ]);

    if ($stmt->rowCount() === 0) {

        $pdo->rollBack();

        exit('El préstamo no existe o ya fue devuelto.
              <a href="index.php">Volver</a>');
    }

    $pdo->commit();

    header('Location: index.php');
    exit;

} catch (PDOException $e) {

    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    exit('No se pudo registrar la devolución.
          <a href="index.php">Volver</a>');
}
