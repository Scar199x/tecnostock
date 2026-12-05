<?php
// Este archivo solo se ejecuta desde la terminal.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Acceso no permitido.');
}

require_once __DIR__ . '/conexion.php';

$nombre = 'Administrador';
$correo = 'admin@tecnostock.cl';
$clave = password_hash('TecnoStock2026!', PASSWORD_DEFAULT);

$sentencia = $pdo->prepare(
    'SELECT id_usuario FROM usuario WHERE correo = :correo'
);
$sentencia->execute(['correo' => $correo]);

if ($sentencia->fetch()) {
    exit("Ese correo ya existe. No se modificó el usuario.\n");
}

$sentencia = $pdo->prepare(
    'INSERT INTO usuario (nombre, correo, clave, estado)
     VALUES (:nombre, :correo, :clave, 1)'
);

$sentencia->execute([
    'nombre' => $nombre,
    'correo' => $correo,
    'clave' => $clave
]);

echo "Usuario de demostración creado correctamente.\n";