<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function verificarSesion(): void
{
    if (!isset($_SESSION['id_usuario'])) {
        header('Location: /biblioraton/modules/auth/login.php');
        exit;
    }
}

function verificarRol(array $roles): void
{
    verificarSesion();

    if (!in_array($_SESSION['rol'] ?? '', $roles, true)) {
        http_response_code(403);
        exit('Acceso no autorizado');
    }
}