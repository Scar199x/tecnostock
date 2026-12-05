<?php
require_once __DIR__ . '/autenticacion.php';
require_once __DIR__ . '/conexion.php';

$productos = $pdo->query(
    'SELECT id_producto, codigo, nombre, stock_actual
     FROM producto
     WHERE estado = 1
     ORDER BY nombre'
)->fetchAll();

if (empty($_SESSION['token_movimiento'])) {
    $_SESSION['token_movimiento'] = bin2hex(random_bytes(32));
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrar movimiento | TecnoStock</title>
</head>
<body>
    <h1>Registrar movimiento de stock</h1>

    <?php if (isset($_GET['registrado'])): ?>
        <p>Movimiento registrado correctamente.</p>
    <?php endif; ?>

    <form action="guardar_movimiento.php" method="post">
        <input type="hidden"
               name="token"
               value="<?= htmlspecialchars(
                   $_SESSION['token_movimiento'],
                   ENT_QUOTES,
                   'UTF-8'
               ) ?>">

        <p>
            <label for="id_producto">Producto:</label>

            <select id="id_producto" name="id_producto" required>
                <option value="">Selecciona un producto</option>

                <?php foreach ($productos as $producto): ?>
                    <option value="<?= (int)$producto['id_producto'] ?>">
                        <?= htmlspecialchars(
                            $producto['codigo'] . ' - ' .
                            $producto['nombre'] . ' (Stock: ' .
                            $producto['stock_actual'] . ')',
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label for="tipo">Tipo de movimiento:</label>

            <select id="tipo" name="tipo" required>
                <option value="">Selecciona una opción</option>
                <option value="entrada">Entrada</option>
                <option value="salida">Salida</option>
            </select>
        </p>

        <p>
            <label for="cantidad">Cantidad:</label>

            <input type="number"
                   id="cantidad"
                   name="cantidad"
                   min="1"
                   max="2147483647"
                   step="1"
                   required>
        </p>

        <p>
            <label for="observacion">Observación:</label>

            <textarea id="observacion"
                      name="observacion"
                      maxlength="250"></textarea>
        </p>

        <button type="submit">Registrar movimiento</button>
    </form>

    <p>
        <a href="listar_productos.php">Volver al listado</a>
    </p>
    <p>
    <a href="listar_movimientos.php">Ver historial de movimientos</a>
</p>

</body>
</html> 