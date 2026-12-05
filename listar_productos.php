<?php 
require_once __DIR__ . '/autenticacion.php';
require_once __DIR__ . '/conexion.php';


$busqueda = trim(filter_input(INPUT_GET, 'buscar')?? '');

$sql = 'SELECT
            p.id_producto,
            p.codigo,
            p.nombre,
            c.nombre AS categoria,
            p.precio,
            p.stock_actual,
            p.stock_minimo
        FROM producto p
        INNER JOIN categoria c
            ON c.id_categoria = p.id_categoria
            WHERE p.estado = 1';


if ($busqueda !== '') {
    $sql .= ' AND (
        p.nombre LIKE :nombre
        OR p.codigo LIKE :codigo
        OR c.nombre LIKE :categoria
    )';
}

$sql .=  ' ORDER BY p.id_producto DESC';

$sentencia = $pdo ->prepare($sql);

if ($busqueda !== '') {
    $sentencia->execute([
    'nombre' => '%' . $busqueda . '%',
    'codigo' => '%' . $busqueda . '%',
    'categoria' => '%' . $busqueda . '%',
    ]);
    } else {
        $sentencia->execute();
    }
    
    $productos = $sentencia->fetchAll();
    ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Productos registrados | TecnoStock</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
    crossorigin="anonymous">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header class="encabezado">
        <div class="encabezado-interior">
            <img src="imagenes/logo-tecnostock-nuevo.png"
     alt="TecnoStock"
     class="logo">
            <p class="lema">Tu inventario, en orden</p>
        </div>
    </header>

    <main class="contenedor">
    <h1>Productos registrados</h1>
    <p>
    Usuario:
    <?= htmlspecialchars(
        $_SESSION['nombre_usuario'],
        ENT_QUOTES,
        'UTF-8'
    ) ?>
</p>

<form action="cerrar_sesion.php" method="post">
    <button type="submit">Cerrar sesión</button>
</form>
    <?php if (isset($_GET['desactivado'])): ?>
    <p>Producto desactivado correctamente.</p>
<?php endif; ?>
    <?php if (isset($_GET['actualizado'])): ?>
    <p>Producto actualizado correctamente.</p>
<?php endif; ?>
<form action="listar_productos.php" method="get">
    <label for="buscar">Buscar por nombre, código o categoría:</label>

    <input
        type="search"
        id="buscar"
        name="buscar"
        value="<?=  htmlspecialchars($busqueda, ENT_QUOTES, 'UTF-8') ?>"
        >

        <button type="submit">Buscar</button>
        <a href="listar_productos.php">Ver todos</a>
</form>
<?php if (!$productos): ?>
    <p>No se encontraron productos.</p>
    <?php endif; ?>

    <?php if (isset($_GET['creado'])): ?>
        <p>Producto guardado correctamente.</p>
    <?php endif; ?>

    <div class="tabla-contenedor">
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Alerta de stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $producto): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars(
                            $producto['codigo'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    
                    </td>
                    <td>
                        <?= htmlspecialchars(
                            $producto['nombre'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>
                    <td>
                        <?= htmlspecialchars(
                            $producto['categoria'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </td>
                    <td>
                        $<?= number_format(
                            (float) $producto['precio'],
                            2,
                            ',',
                            '.'
                        ) ?>
                    </td>
                    <td>
                        <?= (int) $producto['stock_actual'] ?>
                    </td>
                    <td>
                       <?php if ($producto['stock_actual'] < $producto['stock_minimo']): ?>
    <span class="estado estado-bajo">Stock bajo</span>
<?php else: ?>
    <span class="estado estado-disponible">Disponible</span>
<?php endif; ?>
                    </td>
                  <td>
    <a href="editar_producto.php?id=<?= (int)$producto['id_producto'] ?>">
        Editar
    </a>

    <form action="desactivar_producto.php"
          method="post"
          style="display: inline;"
          onsubmit="return confirm('¿Deseas desactivar este producto?');">

        <input type="hidden"
               name="id_producto"
               value="<?= (int)$producto['id_producto'] ?>">

        <button type="submit">Desactivar</button>
    </form>
</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<nav class="acciones-principales" aria-label="Acciones del inventario">
    <a href="nuevo_producto.php" class="boton">
        Registrar producto
    </a>

    <a href="nuevo_movimiento.php" class="boton boton-secundario">
        Registrar entrada o salida
    </a>

    <a href="listar_movimientos.php" class="boton boton-secundario">
        Ver historial
    </a>
</nav>
   
 </main>
</body>
</html> 
