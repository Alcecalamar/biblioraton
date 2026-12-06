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
    exit('ID de libro no válido');
}

$pdo = conectarSegunRol('admin');

try {

    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "SELECT id_libro FROM libros
         WHERE id_libro = :id FOR UPDATE"
    );

    $stmt->execute(['id' => $id]);

    if (!$stmt->fetch()) {
        $pdo->rollBack();
        exit('Libro no encontrado');
    }

    // Proteger libros que tienen ejemplares registrados
    $stmt = $pdo->prepare(
        "SELECT id_ejemplar FROM ejemplares
         WHERE id_libro = :id FOR UPDATE"
    );

    $stmt->execute(['id' => $id]);

    if ($stmt->fetch()) {
        $pdo->rollBack();
        exit('No puedes eliminar un libro que tiene ejemplares registrados.
              <a href="index.php">Volver al catálogo</a>');
    }

    $stmt = $pdo->prepare(
        "DELETE FROM libros WHERE id_libro = :id"
    );

    $stmt->execute(['id' => $id]);

    $pdo->commit();

    header('Location: index.php');
    exit;

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    exit('No se pudo eliminar el libro.
          <a href="index.php">Volver al catálogo</a>');
}
