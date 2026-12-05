<?php
require_once __DIR__ . '/autenticacion.php';
require_once __DIR__ . '/conexion.php';


$categorias = $pdo->query('SELECT id_categoria, nombre FROM categoria ORDER BY nombre')->fetchAll();
?>
<!doctype html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Nuevo producto | TecnoStock</title>
    </head>
    <body>
        <h1>Nuevo producto</h1>
        <form action="guardar_producto.php" method="post">
            <p><label>Código: <input name="codigo" required></label></p>
            <p><label>Nombre: <input name="nombre" required></label></p>
            <p><label>Descripción: <textarea name="descripcion" required></textarea></label></p>
            <p> 
                <label>Categoría
                    <select name="id_categoria" required>
                        <option value="">Seleccione una categoría</option>
                        <?php foreach ($categorias as $categoria): ?>
                            <option value="<?= (int) $categoria['id_categoria'] ?>">
                                <?= htmlspecialchars($categoria['nombre']) ?>
                            </option>
                            <?php endforeach;?>
                    </select>
                    </label>
            </p>
            <p><label>Precio en pesos: <input type="number" name="precio" min="0" step="0.01" required></label></p>
            <p><label>Stock actual: <input type="number" name="stock_actual" min="0" step="1" required></label></p>
            <p><label>Stock minimo: <input type="number" name="stock_minimo" min="0" step="1" required></label></p>
            <button type="submit">Guardar productos</button>
        </form>
        <p><a href="listar_productos.php">Volver al listado</a></p>
    </body>
</html>