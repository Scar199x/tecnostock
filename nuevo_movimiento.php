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

    <main class="contenedor ficha-formulario">
        <h1>Registrar movimiento</h1>
        <p class="descripcion-acceso">
            Registra una entrada o salida para actualizar las existencias.
        </p>

        <?php if (isset($_GET['registrado'])): ?>
            <p class="mensaje-exito" role="status">
                Movimiento registrado correctamente.
            </p>
        <?php endif; ?>

        <form action="guardar_movimiento.php"
              method="post"
              class="formulario"
              id="formulario-movimiento">

            <input type="hidden"
                   name="token"
                   value="<?= htmlspecialchars(
                       $_SESSION['token_movimiento'],
                       ENT_QUOTES,
                       'UTF-8'
                   ) ?>">

            <div class="campo">
                <label for="id_producto">Producto</label>

                <select id="id_producto" name="id_producto" required>
                    <option value="">Selecciona un producto</option>

                    <?php foreach ($productos as $producto): ?>
                        <option
                            value="<?= (int)$producto['id_producto'] ?>"
                            data-stock="<?= (int)$producto['stock_actual'] ?>"
                        >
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
            </div>

            <div class="row">
                <div class="campo col-12 col-md-6">
                    <label for="tipo">Tipo de movimiento</label>
                    <select id="tipo" name="tipo" required>
                        <option value="">Selecciona una opción</option>
                        <option value="entrada">Entrada</option>
                        <option value="salida">Salida</option>
                    </select>
                </div>

                <div class="campo col-12 col-md-6">
                    <label for="cantidad">Cantidad</label>
                    <input type="number"
                           id="cantidad"
                           name="cantidad"
                           min="1"
                           max="2147483647"
                           step="1"
                           required>
                </div>
            </div>

            <div class="campo">
                <label for="observacion">Observación (opcional)</label>
                <textarea id="observacion"
                          name="observacion"
                          maxlength="250"
                          placeholder="Ejemplo: Recepción de mercadería"></textarea>
            </div>

            <p class="ayuda-formulario">
                Las entradas aumentan el stock y las salidas lo disminuyen.
                No puedes retirar más unidades de las disponibles.
            </p>

            <div class="acciones-principales">
                <button type="submit">Registrar movimiento</button>

                <a href="listar_productos.php"
                   class="boton boton-secundario">
                    Volver al listado
                </a>

                <a href="listar_movimientos.php"
                   class="boton boton-secundario">
                    Ver historial
                </a>
            </div>
        </form>
    </main>

    <script>
        const formulario = document.getElementById('formulario-movimiento');
        const producto = document.getElementById('id_producto');
        const tipo = document.getElementById('tipo');
        const cantidad = document.getElementById('cantidad');

        function validarCantidad() {
            cantidad.setCustomValidity('');

            if (
                producto.value === '' ||
                tipo.value === '' ||
                cantidad.value === ''
            ) {
                return;
            }

            const unidades = Number(cantidad.value);
            const stock = Number(
                producto.options[producto.selectedIndex].dataset.stock
            );

            if (!Number.isInteger(unidades) || unidades < 1) {
                cantidad.setCustomValidity(
                    'Ingresa una cantidad entera mayor que cero.'
                );
            } else if (tipo.value === 'salida' && unidades > stock) {
                cantidad.setCustomValidity(
                    'Stock insuficiente. Hay ' + stock + ' unidades disponibles.'
                );
            } else if (
                tipo.value === 'entrada' &&
                unidades > 2147483647 - stock
            ) {
                cantidad.setCustomValidity(
                    'La entrada supera el límite de stock permitido.'
                );
            }
        }

        producto.addEventListener('change', validarCantidad);
        tipo.addEventListener('change', validarCantidad);
        cantidad.addEventListener('input', validarCantidad);

        formulario.addEventListener('submit', function (evento) {
            validarCantidad();

            if (!formulario.reportValidity()) {
                evento.preventDefault();
            }
        });
    </script>
</body>
</html>
