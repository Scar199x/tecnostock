<?php
require_once __DIR__ . '/autenticacion.php';
require_once __DIR__ . '/conexion.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}

$idProducto = filter_input(INPUT_POST, 'id_producto', FILTER_VALIDATE_INT);
$nombre = trim(filter_input(INPUT_POST, 'nombre') ?? '');
$descripcion = trim(filter_input(INPUT_POST, 'descripcion') ?? '');
$idCategoria = filter_input(INPUT_POST, 'id_categoria', FILTER_VALIDATE_INT);
$precio = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);
$stockActual = filter_input(INPUT_POST, 'stock_actual', FILTER_VALIDATE_INT);
$stockMinimo = filter_input(INPUT_POST, 'stock_minimo', FILTER_VALIDATE_INT);

$errores = [];

if (!is_int($idProducto) || $idProducto < 1) {
    $errores[] = 'El identificador del producto no es válido.';
}

if (mb_strlen($nombre) < 3 || mb_strlen($nombre) > 100) {
    $errores[] = 'El nombre debe tener entre 3 y 100 caracteres.';
}

if (!is_int($idCategoria) || $idCategoria < 1) {
    $errores[] = 'Selecciona una categoría válida.';
}

if (
    $precio === false ||
    $precio === null ||
    $precio < 0 ||
    $precio > 99999999.99
) {
    $errores[] = 'El precio debe estar entre 0 y 99999999.99.';
}

if (
    !is_int($stockActual) ||
    $stockActual < 0 ||
    $stockActual > 2147483647
) {
    $errores[] = 'El stock actual debe ser un entero no negativo.';
}

if (
    !is_int($stockMinimo) ||
    $stockMinimo < 0 ||
    $stockMinimo > 2147483647
) {
    $errores[] = 'El stock mínimo debe ser un entero no negativo.';
}

if ($errores) {
    http_response_code(422);
    echo '<meta charset="utf-8">';
    echo '<h1>Revisa los datos</h1>';
    echo '<ul>';

    foreach ($errores as $error) {
        echo '<li>' .
            htmlspecialchars($error, ENT_QUOTES, 'UTF-8') .
            '</li>';
    }

    echo '</ul>';

    if (is_int($idProducto) && $idProducto > 0) {
        echo '<a href="editar_producto.php?id=' .
            $idProducto .
            '">Volver al formulario</a>';
    } else {
        echo '<a href="listar_productos.php">Volver al listado</a>';
    }

    exit;
}

try {
    // Comprobar que el producto existe.
    $sentencia = $pdo->prepare(
        'SELECT id_producto
         FROM producto
         WHERE id_producto = :id'
    );

    $sentencia->execute(['id' => $idProducto]);

    if (!$sentencia->fetch()) {
        http_response_code(404);
        exit('El producto no existe.');
    }

    // Comprobar que la categoría está activa.
    $sentencia = $pdo->prepare(
        'SELECT id_categoria
         FROM categoria
         WHERE id_categoria = :id AND estado = 1'
    );

    $sentencia->execute(['id' => $idCategoria]);

    if (!$sentencia->fetch()) {
        http_response_code(422);
        exit('La categoría seleccionada no es válida.');
    }

    // Actualizar únicamente el producto indicado.
    $sentencia = $pdo->prepare(
        'UPDATE producto
         SET nombre = :nombre,
             descripcion = :descripcion,
             id_categoria = :id_categoria,
             precio = :precio,
             stock_actual = :stock_actual,
             stock_minimo = :stock_minimo
         WHERE id_producto = :id_producto'
    );

    $sentencia->execute([
        'nombre' => $nombre,
        'descripcion' => $descripcion !== '' ? $descripcion : null,
        'id_categoria' => $idCategoria,
        'precio' => $precio,
        'stock_actual' => $stockActual,
        'stock_minimo' => $stockMinimo,
        'id_producto' => $idProducto
    ]);
} catch (PDOException $error) {
    http_response_code(500);
    exit('No fue posible actualizar el producto.');
}

header('Location: listar_productos.php?actualizado=1', true, 303);
exit;
