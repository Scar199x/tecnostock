<?php
require_once __DIR__ . '/autenticacion.php';
require_once __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}

$token = filter_input(INPUT_POST, 'token') ?? '';

if (
    !is_string($token) ||
    empty($_SESSION['token_movimiento']) ||
    !hash_equals($_SESSION['token_movimiento'], $token)
) {
    http_response_code(403);
    exit('Formulario no válido. Vuelve a abrir el formulario.');
}

$idProducto = filter_input(
    INPUT_POST,
    'id_producto',
    FILTER_VALIDATE_INT
);

$tipo = filter_input(INPUT_POST, 'tipo') ?? '';

$cantidad = filter_input(
    INPUT_POST,
    'cantidad',
    FILTER_VALIDATE_INT
);

$observacion = trim(
    filter_input(INPUT_POST, 'observacion') ?? ''
);

$errores = [];

if (!is_int($idProducto) || $idProducto < 1) {
    $errores[] = 'Selecciona un producto válido.';
}

if (!in_array($tipo, ['entrada', 'salida'], true)) {
    $errores[] = 'Selecciona entrada o salida.';
}

if (
    !is_int($cantidad) ||
    $cantidad < 1 ||
    $cantidad > 2147483647
) {
    $errores[] = 'La cantidad debe ser un entero mayor que cero.';
}

if (mb_strlen($observacion) > 250) {
    $errores[] = 'La observación no puede superar 250 caracteres.';
}

if ($errores) {
    http_response_code(422);
    echo '<meta charset="utf-8">';
    echo '<h1>Revisa los datos</h1><ul>';

    foreach ($errores as $error) {
        echo '<li>' .
            htmlspecialchars($error, ENT_QUOTES, 'UTF-8') .
            '</li>';
    }

    echo '</ul>';
    echo '<a href="nuevo_movimiento.php">Volver al formulario</a>';
    exit;
}

try {
    $pdo->beginTransaction();

    // Bloquear el producto mientras se procesa su movimiento.
    $sentencia = $pdo->prepare(
        'SELECT stock_actual
         FROM producto
         WHERE id_producto = :id_producto AND estado = 1
         FOR UPDATE'
    );

    $sentencia->execute(['id_producto' => $idProducto]);
    $producto = $sentencia->fetch();

    if (!$producto) {
        throw new DomainException(
            'El producto no existe o está desactivado.'
        );
    }

    $stockActual = (int)$producto['stock_actual'];

    if ($tipo === 'salida') {
        if ($cantidad > $stockActual) {
            throw new DomainException(
                'Stock insuficiente. Solo hay ' .
                $stockActual . ' unidades disponibles.'
            );
        }

        $nuevoStock = $stockActual - $cantidad;
    } else {
        if ($cantidad > 2147483647 - $stockActual) {
            throw new DomainException(
                'La entrada supera el máximo de stock permitido.'
            );
        }

        $nuevoStock = $stockActual + $cantidad;
    }

    $sentencia = $pdo->prepare(
        'UPDATE producto
         SET stock_actual = :stock
         WHERE id_producto = :id_producto'
    );

    $sentencia->execute([
        'stock' => $nuevoStock,
        'id_producto' => $idProducto
    ]);

    $sentencia = $pdo->prepare(
        'INSERT INTO movimiento
            (tipo, cantidad, observacion, id_producto, id_usuario)
         VALUES
            (:tipo, :cantidad, :observacion, :id_producto, :id_usuario)'
    );

    $sentencia->execute([
        'tipo' => $tipo,
        'cantidad' => $cantidad,
        'observacion' => $observacion !== '' ? $observacion : null,
        'id_producto' => $idProducto,
        'id_usuario' => (int)$_SESSION['id_usuario']
    ]);

    $pdo->commit();

    // Evitar que se vuelva a enviar el mismo formulario.
    unset($_SESSION['token_movimiento']);
} catch (DomainException $error) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(422);
    echo '<meta charset="utf-8">';
    echo '<h1>No se registró el movimiento</h1>';
    echo '<p>' .
        htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8') .
        '</p>';
    echo '<a href="nuevo_movimiento.php">Volver al formulario</a>';
    exit;
} catch (PDOException $error) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(500);
    exit('No fue posible registrar el movimiento.');
}

header('Location: nuevo_movimiento.php?registrado=1', true, 303);
exit; 