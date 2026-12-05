<?php
require_once __DIR__ . '/autenticacion.php';
require_once __DIR__ . '/conexion.php';

$movimientos = $pdo->query(
    'SELECT m.id_movimiento,
            m.fecha_hora,
            m.tipo,
            m.cantidad,
            m.observacion,
            p.codigo,
            p.nombre AS producto,
            u.nombre AS usuario
     FROM movimiento m
     INNER JOIN producto p
         ON p.id_producto = m.id_producto
     INNER JOIN usuario u
         ON u.id_usuario = m.id_usuario
     ORDER BY m.fecha_hora DESC, m.id_movimiento DESC'
)->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Historial de movimientos | TecnoStock</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header class="encabezado">
        <div class="encabezado-interior">
            <p class="marca">TecnoStock</p>
            <p class="lema">Tu inventario, en orden</p>
        </div>
    </header>

    <main class="contenedor">
        <h1>Historial de movimientos</h1>

        <p class="descripcion-acceso">
            Consulta las entradas y salidas, junto con el usuario responsable.
        </p>

        <nav class="acciones-principales"
             aria-label="Acciones del historial">
            <a href="nuevo_movimiento.php" class="boton">
                Registrar entrada o salida
            </a>

            <a href="listar_productos.php"
               class="boton boton-secundario">
                Volver a productos
            </a>
        </nav>

        <?php if (!$movimientos): ?>
            <p class="ayuda-formulario historial-vacio">
                Todavía no hay movimientos registrados.
            </p>
        <?php else: ?>
            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Fecha y hora</th>
                            <th scope="col">Código</th>
                            <th scope="col">Producto</th>
                            <th scope="col">Tipo</th>
                            <th scope="col">Cantidad</th>
                            <th scope="col">Usuario</th>
                            <th scope="col">Observación</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($movimientos as $movimiento): ?>
                            <tr>
                                <td class="fecha-movimiento">
                                    <?= htmlspecialchars(
                                        $movimiento['fecha_hora'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars(
                                        $movimiento['codigo'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars(
                                        $movimiento['producto'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>
                                <td>
                                    <span class="estado <?= $movimiento['tipo'] === 'entrada'
                                        ? 'movimiento-entrada'
                                        : 'movimiento-salida' ?>">
                                        <?= htmlspecialchars(
                                            ucfirst($movimiento['tipo']),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </span>
                                </td>
                                <td>
                                    <?= (int)$movimiento['cantidad'] ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars(
                                        $movimiento['usuario'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>
                                <td class="observacion-movimiento">
                                    <?= htmlspecialchars(
                                        $movimiento['observacion'] ?? '',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
