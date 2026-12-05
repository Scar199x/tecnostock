<?php
require_once __DIR__ . '/autenticacion.php';
require_once __DIR__ . '/conexion.php';


$idProducto = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!is_int($idProducto) || $idProducto < 1) {
    http_response_code(400);
    exit('El identificador del producto no es válido.');
}

$sentencia = $pdo->prepare(
    'SELECT * FROM producto
     WHERE id_producto = :id AND estado = 1'
);

$sentencia->execute(['id' => $idProducto]);
$producto = $sentencia->fetch();

if (!$producto) {
    http_response_code(404);
    exit('El producto no existe.');
}

$categorias = $pdo->query(
    'SELECT id_categoria, nombre
     FROM categoria
     WHERE estado = 1
     ORDER BY nombre'
)->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Editar producto | TecnoStock</title>
</head>
<body>
    <h1>Editar producto</h1>

    <p>
        Código:
        <?= htmlspecialchars(
            $producto['codigo'], ENT_QUOTES, 'UTF-8'
        ) ?>
    </p>

    <form action="actualizar_producto.php" method="post">
        <input type="hidden" name="id_producto"
               value="<?= (int) $producto['id_producto'] ?>">

        <p>
            <label>Nombre:
                <input name="nombre"
                       required minlength="3" maxlength="100"
                       value="<?= htmlspecialchars(
                           $producto['nombre'], ENT_QUOTES, 'UTF-8'
                       ) ?>">
            </label>
        </p>

        <p>
            <label>Descripción:
                <textarea name="descripcion"><?= htmlspecialchars(
                    $producto['descripcion'] ?? '',
                    ENT_QUOTES,
                    'UTF-8'
                ) ?></textarea>
            </label>
        </p>

        <p>
            <label>Categoría:
                <select name="id_categoria" required>
                    <option value="">Selecciona una categoría</option>

                    <?php foreach ($categorias as $categoria): ?>
                        <option
                            value="<?= (int) $categoria['id_categoria'] ?>"
                            <?= $categoria['id_categoria'] == $producto['id_categoria']
                                ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars(
                                $categoria['nombre'], ENT_QUOTES, 'UTF-8'
                            ) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>

        <p>
            <label>Precio:
                <input type="number" name="precio"
                       min="0" max="99999999.99" step="0.01" required
                       value="<?= htmlspecialchars(
                           (string) $producto['precio'],
                           ENT_QUOTES,
                           'UTF-8'
                       ) ?>">
            </label>
        </p>

        <p>
            <label>Stock actual:
                <input type="number" name="stock_actual"
                       min="0" max="2147483647" step="1" required
                       value="<?= (int) $producto['stock_actual'] ?>">
            </label>
        </p>

        <p>
            <label>Stock mínimo:
                <input type="number" name="stock_minimo"
                       min="0" max="2147483647" step="1" required
                       value="<?= (int) $producto['stock_minimo'] ?>">
            </label>
        </p>

        <button type="submit">Guardar cambios</button>
    </form>

    <p><a href="listar_productos.php">Volver al listado</a></p>
</body>
</html> 