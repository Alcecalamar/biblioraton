<?php

if (PHP_SAPI !== 'cli') {
    exit;
}

$password = $argv[1] ?? '';

if ($password === '') {
    exit("Introduce una contraseña.\n");
}

echo password_hash($password, PASSWORD_DEFAULT);