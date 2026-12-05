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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar producto | TecnoStock</title>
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
        <h1>Editar producto</h1>

        <p class="descripcion-acceso">
            Código:
            <strong>
                <?= htmlspecialchars(
                    $producto['codigo'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </strong>
        </p>

        <form action="actualizar_producto.php"
              method="post"
              class="formulario"
              id="formulario-editar">

            <input type="hidden"
                   name="id_producto"
                   value="<?= (int)$producto['id_producto'] ?>">

            <div class="campo">
                <label for="nombre">Nombre</label>
                <input id="nombre"
                       name="nombre"
                       required
                       minlength="3"
                       maxlength="100"
                       value="<?= htmlspecialchars(
                           $producto['nombre'],
                           ENT_QUOTES,
                           'UTF-8'
                       ) ?>">
            </div>

            <div class="campo">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion"
                          name="descripcion"><?= htmlspecialchars(
                    $producto['descripcion'] ?? '',
                    ENT_QUOTES,
                    'UTF-8'
                ) ?></textarea>
            </div>

            <div class="campo">
                <label for="id_categoria">Categoría</label>
                <select id="id_categoria"
                        name="id_categoria"
                        required>
                    <option value="">Selecciona una categoría</option>

                    <?php foreach ($categorias as $categoria): ?>
                        <option
                            value="<?= (int)$categoria['id_categoria'] ?>"
                            <?= $categoria['id_categoria'] == $producto['id_categoria']
                                ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars(
                                $categoria['nombre'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row">
                <div class="campo col-12 col-md-6">
                    <label for="precio">Precio en pesos</label>
                    <input type="number"
                           id="precio"
                           name="precio"
                           min="0"
                           max="99999999.99"
                           step="0.01"
                           required
                           value="<?= htmlspecialchars(
                               (string)$producto['precio'],
                               ENT_QUOTES,
                               'UTF-8'
                           ) ?>">
                </div>

                <div class="campo col-12 col-md-6">
                    <label for="stock_minimo">Stock mínimo</label>
                    <input type="number"
                           id="stock_minimo"
                           name="stock_minimo"
                           min="0"
                           max="2147483647"
                           step="1"
                           required
                           value="<?= (int)$producto['stock_minimo'] ?>">
                </div>
            </div>

            <p class="ayuda-formulario">
                <strong>
                    Stock actual: <?= (int)$producto['stock_actual'] ?>
                </strong>
                <br>
                Para modificarlo, registra una entrada o salida.
            </p>

            <div class="acciones-principales">
                <button type="submit">Guardar cambios</button>
                <a href="listar_productos.php"
                   class="boton boton-secundario">
                    Volver al listado
                </a>
            </div>
        </form>
    </main>

    <script>
        const formulario = document.getElementById('formulario-editar');
        const nombre = document.getElementById('nombre');

        function validarNombre() {
            nombre.setCustomValidity(
                nombre.value.trim().length < 3
                    ? 'Ingresa un nombre de al menos 3 caracteres, sin contar espacios al inicio y al final.'
                    : ''
            );
        }

        nombre.addEventListener('input', validarNombre);

        formulario.addEventListener('submit', function (evento) {
            nombre.value = nombre.value.trim();
            validarNombre();

            if (!formulario.reportValidity()) {
                evento.preventDefault();
            }
        });
    </script>
</body>
</html>
