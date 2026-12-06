<?php

function conectarSegunRol(string $rol): PDO
{
    $host = '127.0.0.1';
    $puerto = '8889';
    $base = 'biblioteca';

    $credenciales = [
        'login' => [
            'usuario' => 'app_login',
            'password' => 'TU_CONTRASENA_LOGIN'
        ],
        'admin' => [
            'usuario' => 'bib_admin',
            'password' => 'TU_CONTRASENA_ADMIN'
        ],
        'operador' => [
            'usuario' => 'bib_operador',
            'password' => 'TU_CONTRASENA_OPERADOR'
        ],
        'auditor' => [
            'usuario' => 'bib_auditor',
            'password' => 'TU_CONTRASENA_AUDITOR'
        ]
    ];

    if (!isset($credenciales[$rol])) {
        throw new InvalidArgumentException('Rol no válido');
    }

    $usuario = $credenciales[$rol]['usuario'];
    $password = $credenciales[$rol]['password'];

    $dsn = "mysql:host=$host;port=$puerto;dbname=$base;charset=utf8mb4";

    return new PDO($dsn, $usuario, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
}