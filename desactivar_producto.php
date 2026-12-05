<?php
require_once __DIR__ . '/autenticacion.php';
require_once __DIR__ . '/conexion.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}

$idProducto = filter_input(
    INPUT_POST,
    'id_producto',
    FILTER_VALIDATE_INT
);

if (!is_int($idProducto) || $idProducto < 1) {
    http_response_code(400);
    exit('El identificador del producto no es válido.');
}

try {
    $sentencia = $pdo->prepare(
        'UPDATE producto
         SET estado = 0
         WHERE id_producto = :id_producto AND estado = 1'
    );

    $sentencia->execute(['id_producto' => $idProducto]);

    if ($sentencia->rowCount() === 0) {
        http_response_code(404);
        exit('El producto no existe o ya está desactivado.');
    }
} catch (PDOException $error) {
    http_response_code(500);
    exit('No fue posible desactivar el producto.');
}

header('Location: listar_productos.php?desactivado=1', true, 303);
exit;
