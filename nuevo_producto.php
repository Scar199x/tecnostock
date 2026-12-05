<?php
require_once __DIR__ . '/autenticacion.php';
require_once __DIR__ . '/conexion.php';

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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nuevo producto | TecnoStock</title>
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
        <h1>Registrar producto</h1>
        <p class="descripcion-acceso">
            Completa los datos del nuevo producto.
        </p>

        <form action="guardar_producto.php"
              method="post"
              class="formulario"
              id="formulario-producto">

            <div class="campo">
                <label for="codigo">Código</label>
                <input id="codigo"
                       name="codigo"
                       maxlength="30"
                       placeholder="Ejemplo: AUD-002"
                       required>
            </div>

            <div class="campo">
                <label for="nombre">Nombre</label>
                <input id="nombre"
                       name="nombre"
                       maxlength="100"
                       placeholder="Ejemplo: Audífonos inalámbricos"
                       required>
            </div>

            <div class="campo">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion"
                          name="descripcion"
                          required></textarea>
            </div>

            <div class="campo">
                <label for="id_categoria">Categoría</label>
                <select id="id_categoria"
                        name="id_categoria"
                        required>
                    <option value="">Selecciona una categoría</option>

                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?= (int)$categoria['id_categoria'] ?>">
                            <?= htmlspecialchars(
                                $categoria['nombre'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo">
                <label for="precio">Precio en pesos</label>
                <input type="number"
                       id="precio"
                       name="precio"
                       min="0"
                       max="99999999.99"
                       step="0.01"
                       required>
            </div>

            <div class="row">
                <div class="campo col-12 col-md-6">
                    <label for="stock_actual">Stock inicial</label>
                    <input type="number"
                           id="stock_actual"
                           name="stock_actual"
                           min="0"
                           max="2147483647"
                           step="1"
                           required>
                </div>

                <div class="campo col-12 col-md-6"> 
                    <label for="stock_minimo">Stock mínimo</label>
                    <input type="number"
                           id="stock_minimo"
                           name="stock_minimo"
                           min="0"
                           max="2147483647"
                           step="1"
                           required>
                </div>
            </div>

            <p class="ayuda-formulario">
                Después del registro, modifica las existencias
                mediante entradas y salidas.
            </p>

            <div class="acciones-principales">
                <button type="submit">Guardar producto</button>
                <a href="listar_productos.php"
                   class="boton boton-secundario">
                    Volver al listado
                </a>
            </div>
        </form>
    </main>

    <script>
        const formulario = document.getElementById('formulario-producto');

        const camposTexto = formulario.querySelectorAll(
            '[name="codigo"], [name="nombre"], [name="descripcion"]'
        );

        camposTexto.forEach(function (campo) {
            campo.addEventListener('input', function () {
                campo.setCustomValidity(
                    campo.value.trim() === ''
                        ? 'Completa este campo; no uses solo espacios.'
                        : ''
                );
            });
        });

        formulario.addEventListener('submit', function (evento) {
            camposTexto.forEach(function (campo) {
                campo.value = campo.value.trim();

                campo.setCustomValidity(
                    campo.value === ''
                        ? 'Completa este campo; no uses solo espacios.'
                        : ''
                );
            });

            if (!formulario.reportValidity()) {
                evento.preventDefault();
            }
        });
    </script>
</body>
</html>
