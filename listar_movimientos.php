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
</head>
<body>
    <h1>Historial de movimientos</h1>

    <p>
        <a href="nuevo_movimiento.php">Registrar entrada o salida</a>
        |
        <a href="listar_productos.php">Volver a productos</a>
    </p>

    <?php if (!$movimientos): ?>
        <p>No hay movimientos registrados.</p>
    <?php else: ?>
        <table border="1">
            <thead>
                <tr>
                    <th>Fecha y hora</th>
                    <th>Código</th>
                    <th>Producto</th>
                    <th>Tipo</th>
                    <th>Cantidad</th>
                    <th>Usuario</th>
                    <th>Observación</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($movimientos as $movimiento): ?>
                    <tr>
                        <td>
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
                            <?= htmlspecialchars(
                                ucfirst($movimiento['tipo']),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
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
                        <td>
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
    <?php endif; ?>
</body>
</html>  